<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Institute;
use App\Models\Penalty;
use App\Models\Program;
use Illuminate\Http\Request;

/** Fines list for Officer and Adviser. */
class PenaltyController extends Controller
{
    /** Sidebar "Fines and Sanctions" tab: pick an event, then open its fines. */
    public function events()
    {
        return view('attendance.events', [
            'events' => Event::orderByDesc('event_date')->paginate(10),
            'mode' => 'fines',
        ]);
    }

    public function index(Request $request, Event $event)
    {
        $query = Penalty::with(['student.user', 'student.program.institute'])
            ->where('event_id', $event->id)
            ->when(filled($request->institute_id), fn ($q) => $q->whereHas('student.program', fn ($p) => $p->where('institute_id', $request->institute_id)))
            ->when(filled($request->program_id), fn ($q) => $q->whereHas('student', fn ($s) => $s->where('program_id', $request->program_id)))
            ->when(filled($request->status), fn ($q) => $q->where('status', $request->status));

        $total = (clone $query)->sum('amount'); // total of all filtered rows, not just this page

        return view('penalties.index', [
            'event' => $event,
            'penalties' => $query->orderBy('id')->paginate(20)->withQueryString(),
            'total' => $total,
            'institutes' => Institute::orderBy('code')->get(),
            'programs' => Program::orderBy('code')->get(),
        ]);
    }
}
