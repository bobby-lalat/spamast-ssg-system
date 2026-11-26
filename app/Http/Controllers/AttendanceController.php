<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\Institute;
use App\Models\Program;
use App\Models\Student;
use Illuminate\Http\Request;

/** Attendance list for Officer and Adviser (Officer controls are hidden from the Adviser). */
class AttendanceController extends Controller
{
    /** Sidebar "Attendance" tab: pick an event, then open its attendance. */
    public function events()
    {
        return view('attendance.events', [
            'events' => Event::orderByDesc('event_date')->paginate(10),
            'mode' => 'attendance',
        ]);
    }

    public function index(Request $request, Event $event)
    {
        // Clear Filters link: forget the saved filters, then show the plain list.
        if ($request->boolean('clear')) {
            session()->forget(['filters.institute_id', 'filters.program_id']);

            return redirect()->route('attendance.index', $event);
        }

        // Use the submitted filter, or the one saved in the session from the last visit.
        $instituteId = $request->has('institute_id') ? $request->input('institute_id') : session('filters.institute_id');
        $programId = $request->has('program_id') ? $request->input('program_id') : session('filters.program_id');

        // Save them back so the user returns to the same view.
        session(['filters.institute_id' => $instituteId, 'filters.program_id' => $programId]);

        $event->load('sessions');

        $records = Attendance::with(['student.user', 'student.program.institute', 'session'])
            ->whereIn('event_session_id', $event->sessions->pluck('id'))
            ->when(filled($request->session_id), fn ($q) => $q->where('event_session_id', $request->session_id))
            ->when(filled($instituteId), fn ($q) => $q->whereHas('student.program', fn ($p) => $p->where('institute_id', $instituteId)))
            ->when(filled($programId), fn ($q) => $q->whereHas('student', fn ($s) => $s->where('program_id', $programId)))
            ->orderBy('event_session_id')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        return view('attendance.index', [
            'event' => $event,
            'records' => $records,
            'instituteId' => $instituteId,
            'programId' => $programId,
            'institutes' => Institute::orderBy('code')->get(),
            'programs' => Program::orderBy('code')->get(),
            // Officers pick a student when adding a missing record.
            'students' => $request->user()->can('manage-ssg')
                ? Student::with('user')->get()->sortBy('user.last_name')
                : collect(),
        ]);
    }
}
