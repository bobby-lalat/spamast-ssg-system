<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ReportController extends Controller
{
    public function index()
    {
        Gate::authorize('view-reports');

        return view('reports.index', [
            'events' => Event::orderByDesc('event_date')->paginate(10),
        ]);
    }

    public function show(Event $event)
    {
        Gate::authorize('view-reports');

        // Query Builder: join attendance -> session -> student -> program -> institute.
        // COUNT(DISTINCT student) means a whole-day student (2 sessions) counts once.
        $rows = DB::table('attendances as a')
            ->join('event_sessions as es', 'es.id', '=', 'a.event_session_id')
            ->join('students as s', 's.id', '=', 'a.student_id')
            ->join('programs as p', 'p.id', '=', 's.program_id')
            ->join('institutes as i', 'i.id', '=', 'p.institute_id')
            ->where('es.event_id', $event->id)
            ->whereNotNull('a.check_in_at')
            ->groupBy('i.code', 'p.code')
            ->selectRaw("i.code as institute_code, p.code as program_code,
                COUNT(DISTINCT a.student_id) as total,
                COUNT(DISTINCT CASE WHEN s.sex = 'Male' THEN a.student_id END) as male,
                COUNT(DISTINCT CASE WHEN s.sex = 'Female' THEN a.student_id END) as female")
            ->orderBy('i.code')
            ->orderBy('p.code')
            ->get();

        // Subtotals per institute and grand totals (each student belongs to one program, so no double count).
        $institutes = $rows->groupBy('institute_code')->map(fn ($group) => (object) [
            'total' => $group->sum('total'),
            'male' => $group->sum('male'),
            'female' => $group->sum('female'),
            'programs' => $group,
        ]);

        $grand = (object) [
            'total' => $rows->sum('total'),
            'male' => $rows->sum('male'),
            'female' => $rows->sum('female'),
        ];

        // One row per attending student with their fine.
        $students = DB::table('students as s')
            ->join('users as u', 'u.id', '=', 's.user_id')
            ->join('programs as p', 'p.id', '=', 's.program_id')
            ->leftJoin('penalties as pe', function ($join) use ($event) {
                $join->on('pe.student_id', '=', 's.id')->where('pe.event_id', '=', $event->id);
            })
            ->whereExists(function ($q) use ($event) {
                $q->select(DB::raw(1))
                    ->from('attendances as a')
                    ->join('event_sessions as es', 'es.id', '=', 'a.event_session_id')
                    ->whereColumn('a.student_id', 's.id')
                    ->where('es.event_id', $event->id)
                    ->whereNotNull('a.check_in_at');
            })
            ->select('s.student_no', 'u.first_name', 'u.last_name', 'p.code as program_code',
                'pe.missed_scans', 'pe.amount', 'pe.sanction', 'pe.status')
            ->orderBy('u.last_name')
            ->get();

        // Fine summary with a Support Collection (each step in simple words).
        $penalties = $event->penalties()->with('student.program')->get(); // 1. load the fines

        $fineSummary = collect($penalties)
            ->groupBy(fn ($penalty) => $penalty->student->program->code)   // 2. group them by program
            ->map(fn ($group, $program) => [                               // 3. one summary row per program
                'program' => $program,
                'students' => $group->count(),
                'total' => $group->sum('amount'),
            ])
            ->sortByDesc('total')                                           // 4. biggest total first
            ->values();                                                     // 5. reset the keys 0,1,2...

        $grandTotal = $fineSummary->sum('total');                           // 6. add all program totals

        return view('reports.show', compact('event', 'institutes', 'grand', 'students', 'fineSummary', 'grandTotal'));
    }
}
