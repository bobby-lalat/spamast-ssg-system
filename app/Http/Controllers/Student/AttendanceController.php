<?php

namespace App\Http\Controllers\Student;

use App\Support\DashboardCache;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\EventSession;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function checkIn(Request $request, EventSession $session)
    {
        $student = $request->user()->student;
        abort_unless($student, 403);
        abort_unless($session->isCheckInOpen(), 403); // closed session

        // One row per student per session: checking in twice never creates a second row.
        $attendance = Attendance::firstOrCreate(
            ['event_session_id' => $session->id, 'student_id' => $student->id],
            ['check_in_at' => now()]
        );

        if (! $attendance->wasRecentlyCreated) {
            if (blank($attendance->check_in_at)) {
                $attendance->update(['check_in_at' => now()]);
            } else {
                return back()->with('error', 'You already checked in for this session.');
            }
        }

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('events.show', $session->event_id)->with('success', 'Checked in successfully.');
    }

    public function checkOut(Request $request, EventSession $session)
    {
        $student = $request->user()->student;
        abort_unless($student, 403);
        abort_unless($session->isCheckOutOpen(), 403);

        $attendance = Attendance::where('event_session_id', $session->id)
            ->where('student_id', $student->id)
            ->first();

        // Check-out before check-in is rejected.
        if (! $attendance || blank($attendance->check_in_at)) {
            return back()->with('error', 'You must check in before you can check out.');
        }

        if (filled($attendance->check_out_at)) {
            return back()->with('error', 'You already checked out for this session.');
        }

        $attendance->update(['check_out_at' => now()]);

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('events.show', $session->event_id)->with('success', 'Checked out successfully.');
    }
}
