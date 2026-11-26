<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use Illuminate\Http\Request;

/** Shared by Officer, Adviser and Student (read-only list and detail). */
class EventController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->input('tab') === 'past' ? 'past' : 'upcoming';

        $events = Event::withCount('sessions')
            ->when($tab === 'upcoming',
                fn ($q) => $q->whereDate('event_date', '>=', today())->orderBy('event_date'),
                fn ($q) => $q->whereDate('event_date', '<', today())->orderByDesc('event_date'))
            ->when(filled($request->date), fn ($q) => $q->whereDate('event_date', $request->date))
            ->paginate(10)
            ->withQueryString();

        return view('events.index', compact('events', 'tab'));
    }

    public function show(Request $request, Event $event)
    {
        $event->load('sessions');

        // Give each session its event, so isCheckInOpen() does not query again.
        $event->sessions->each->setRelation('event', $event);

        $student = $request->user()->student;
        $myAttendances = collect();

        if ($student) {
            $myAttendances = Attendance::where('student_id', $student->id)
                ->whereIn('event_session_id', $event->sessions->pluck('id'))
                ->get()
                ->keyBy('event_session_id');
        }

        return view('events.show', compact('event', 'student', 'myAttendances'));
    }
}
