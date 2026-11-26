@include('partials.errors')
@php
    $periods = [
        'morning' => 'Morning session',
        'afternoon' => 'Afternoon session',
        'half_day' => 'Half-day session',
    ];
    $fields = ['check_in_start' => 'Check-in starts', 'check_in_end' => 'Check-in ends', 'check_out_start' => 'Check-out starts', 'check_out_end' => 'Check-out ends'];
    $t = function ($period, $field) use ($sessionMap) {
        $saved = isset($sessionMap[$period]) ? substr((string) $sessionMap[$period]->$field, 0, 5) : '';
        return old("sessions.$period.$field", $saved);
    };
    $dayType = old('day_type', $event->day_type ?? 'whole_day');
@endphp

<div class="field"><label for="title">Title</label>
    <input type="text" id="title" name="title" value="{{ old('title', $event->title ?? '') }}" required></div>
<div class="field"><label for="description">Description (optional)</label>
    <textarea id="description" name="description" rows="3" style="width:100%">{{ old('description', $event->description ?? '') }}</textarea></div>
<div class="row">
    <div class="field"><label for="venue">Venue</label>
        <input type="text" id="venue" name="venue" value="{{ old('venue', $event->venue ?? '') }}" required></div>
    <div class="field"><label for="event_date">Date</label>
        <input type="date" id="event_date" name="event_date" value="{{ old('event_date', isset($event) ? $event->event_date->format('Y-m-d') : '') }}" required></div>
</div>
<div class="row">
    <div class="field"><label for="day_type">Day type</label>
        <select id="day_type" name="day_type" required>
            <option value="whole_day" @selected($dayType === 'whole_day')>Whole day (morning and afternoon)</option>
            <option value="half_day" @selected($dayType === 'half_day')>Half day (one session)</option>
        </select></div>
    <div class="field"><label for="availability">Attendance opens</label>
        <select id="availability" name="availability" required>
            <option value="scheduled" @selected(old('availability', $event->availability ?? 'scheduled') === 'scheduled')>By schedule (date and time)</option>
            <option value="manual" @selected(old('availability', $event->availability ?? 'scheduled') === 'manual')>Manually by the Officer</option>
        </select></div>
</div>
<div class="field"><label for="fine_per_miss">Fine per missed scan (&#8369;)</label>
    <input type="number" step="0.01" min="0" id="fine_per_miss" name="fine_per_miss" value="{{ old('fine_per_miss', $event->fine_per_miss ?? 0) }}" required></div>

<p class="hint" style="margin-bottom:12px">Time windows are required only when attendance opens by schedule.</p>

@foreach ($periods as $period => $label)
    <div class="card session-block" data-for="{{ $period === 'half_day' ? 'half_day' : 'whole_day' }}" style="padding:16px;background:#0e0e14">
        <strong style="color:#c4b5fd">{{ $label }}</strong>
        <div class="row" style="margin-top:12px">
            @foreach ($fields as $field => $fieldLabel)
                <div class="field"><label>{{ $fieldLabel }}</label>
                    <input type="time" name="sessions[{{ $period }}][{{ $field }}]" value="{{ $t($period, $field) }}"></div>
            @endforeach
        </div>
    </div>
@endforeach

<script>
    // Show morning + afternoon for a whole-day event, or one session for a half-day event.
    const dayType = document.getElementById('day_type');
    function showSessions() {
        document.querySelectorAll('.session-block').forEach(b => b.style.display = b.dataset.for === dayType.value ? '' : 'none');
    }
    dayType.addEventListener('change', showSessions); showSessions();
</script>
