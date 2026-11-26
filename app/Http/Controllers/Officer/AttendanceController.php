<?php

namespace App\Http\Controllers\Officer;

use App\Support\DashboardCache;
use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\EventSession;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /** Add a missing attendance record. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'event_session_id' => ['required', 'exists:event_sessions,id'],
            'student_id' => ['required', 'exists:students,id'],
            'check_in_at' => ['nullable', 'date'],
            'check_out_at' => ['nullable', 'date', 'after_or_equal:check_in_at'],
        ]);

        $exists = Attendance::where('event_session_id', $data['event_session_id'])
            ->where('student_id', $data['student_id'])
            ->exists();

        $eventId = EventSession::findOrFail($data['event_session_id'])->event_id;

        if ($exists) {
            return redirect()->route('attendance.index', $eventId)
                ->with('error', 'This student already has a record for that session. Edit it instead.');
        }

        Attendance::create($data);

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('attendance.index', $eventId)->with('success', 'Attendance record added.');
    }

    /** Correct the check-in / check-out times. */
    public function update(Request $request, Attendance $attendance)
    {
        $data = $request->validate([
            'check_in_at' => ['nullable', 'date'],
            'check_out_at' => ['nullable', 'date', 'after_or_equal:check_in_at'],
        ]);

        $attendance->update($data);

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('attendance.index', $attendance->session->event_id)
            ->with('success', 'Attendance corrected.');
    }

    public function destroy(Attendance $attendance)
    {
        $eventId = $attendance->session->event_id;
        $attendance->delete();

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('attendance.index', $eventId)->with('success', 'Attendance record deleted.');
    }
}
