<?php

namespace App\Http\Controllers\Officer;

use App\Support\DashboardCache;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Penalty;
use App\Models\Student;
use Illuminate\Http\Request;

class PenaltyController extends Controller
{
    /** Build or refresh fines: missed scans x fine per miss, for every student. */
    public function generate(Event $event)
    {
        $event->load('sessions.attendances');

        // Whole day = 2 sessions x 2 scans = 4. Half day = 2.
        $required = $event->sessions->count() * 2;

        // Count the scans (non-null check-in and check-out) each student has made.
        $scans = [];
        foreach ($event->sessions as $session) {
            foreach ($session->attendances as $attendance) {
                $scans[$attendance->student_id] = ($scans[$attendance->student_id] ?? 0)
                    + (filled($attendance->check_in_at) ? 1 : 0)
                    + (filled($attendance->check_out_at) ? 1 : 0);
            }
        }

        foreach (Student::pluck('id') as $studentId) {
            $missed = max($required - ($scans[$studentId] ?? 0), 0);

            if ($missed === 0) {
                Penalty::where('event_id', $event->id)->where('student_id', $studentId)->delete();
                continue;
            }

            // updateOrCreate keeps any sanction and status the Officer already set.
            Penalty::updateOrCreate(
                ['event_id' => $event->id, 'student_id' => $studentId],
                ['missed_scans' => $missed, 'amount' => $missed * $event->fine_per_miss]
            );
        }

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('penalties.index', $event)->with('success', 'Fines generated.');
    }

    public function update(Request $request, Penalty $penalty)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0', 'max:999999'],
            'sanction' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:unpaid,paid,served'],
        ]);

        $penalty->update($data);

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('penalties.index', $penalty->event_id)->with('success', 'Fine updated.');
    }

    public function destroy(Penalty $penalty)
    {
        $eventId = $penalty->event_id;
        $penalty->delete();

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('penalties.index', $eventId)->with('success', 'Fine deleted.');
    }
}
