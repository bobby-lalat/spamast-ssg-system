<?php

namespace App\Http\Controllers\Officer;

use App\Support\DashboardCache;
use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    private const FIELDS = ['check_in_start', 'check_in_end', 'check_out_start', 'check_out_end'];

    /** Periods that exist for a day type. */
    private function periods(?string $dayType): array
    {
        return $dayType === 'whole_day' ? ['morning', 'afternoon'] : ['half_day'];
    }

    private function rules(Request $request): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'venue' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'day_type' => ['required', Rule::in(['whole_day', 'half_day'])],
            'availability' => ['required', Rule::in(['scheduled', 'manual'])],
            'fine_per_miss' => ['required', 'numeric', 'min:0', 'max:99999'],
        ];

        // Times are required only for scheduled events. Each end time must be after its start.
        $scheduled = $request->input('availability') === 'scheduled';

        foreach ($this->periods($request->input('day_type')) as $period) {
            foreach (self::FIELDS as $field) {
                $rules["sessions.$period.$field"] = $scheduled
                    ? ['required', 'date_format:H:i']
                    : ['nullable', 'date_format:H:i'];
            }

            if ($scheduled) {
                $rules["sessions.$period.check_in_end"][] = "after:sessions.$period.check_in_start";
                $rules["sessions.$period.check_out_end"][] = "after:sessions.$period.check_out_start";
            }
        }

        return $rules;
    }

    private function sessionTimes(array $data, string $period): array
    {
        $times = $data['sessions'][$period] ?? [];

        return Arr::only($times + array_fill_keys(self::FIELDS, null), self::FIELDS);
    }

    public function create()
    {
        return view('officer.events.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules($request));

        DB::transaction(function () use ($data, $request) {
            $event = Event::create([
                ...Arr::except($data, 'sessions'),
                'created_by' => $request->user()->id,
            ]);

            // Whole day = morning + afternoon, half day = one session.
            foreach ($this->periods($data['day_type']) as $period) {
                $event->sessions()->create(['period' => $period, ...$this->sessionTimes($data, $period)]);
            }
        });

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('events.index')->with('success', 'Event created.');
    }

    public function edit(Event $event)
    {
        Gate::authorize('update', $event);

        $event->load('sessions');

        return view('officer.events.edit', [
            'event' => $event,
            'sessionMap' => $event->sessions->keyBy('period'),
        ]);
    }

    public function update(Request $request, Event $event)
    {
        Gate::authorize('update', $event);

        $data = $request->validate($this->rules($request));

        // Changing the day type would delete sessions, so it is blocked once attendance exists.
        $dayTypeChanged = $data['day_type'] !== $event->day_type;
        if ($dayTypeChanged && $event->attendances()->exists()) {
            return back()->withInput()->with('error', 'Day type cannot change after attendance has been recorded.');
        }

        DB::transaction(function () use ($event, $data, $dayTypeChanged) {
            $event->update(Arr::except($data, 'sessions'));

            if ($dayTypeChanged) {
                $event->sessions()->delete();
            }

            // Same day type: keep the existing session rows (and their attendance), update times only.
            foreach ($this->periods($data['day_type']) as $period) {
                $event->sessions()->updateOrCreate(['period' => $period], $this->sessionTimes($data, $period));
            }
        });

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('events.show', $event)->with('success', 'Event updated.');
    }

    public function destroy(Event $event)
    {
        Gate::authorize('delete', $event); // EventPolicy: blocked when attendance exists

        $event->delete();

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('events.index')->with('success', 'Event deleted.');
    }
}
