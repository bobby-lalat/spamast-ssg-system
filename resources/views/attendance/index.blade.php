@extends('layouts.app')
@section('title', 'Attendance')
@section('content')
    <div class="head">
        <h1>Attendance: {{ $event->title }}</h1>
        <a href="{{ route('events.show', $event) }}" class="btn small ghost">Back to event</a>
    </div>

    @include('partials.errors')

    {{-- Officer only: add a missing record --}}
    @can('manage-ssg')
        <div class="card">
            <h3 style="margin-bottom:12px;color:#ede9fe">Add missing record</h3>
            <form method="POST" action="{{ route('officer.attendance.store') }}" class="filters">
                @csrf
                <select name="student_id" required>
                    <option value="">Student</option>
                    @foreach ($students as $s)
                        <option value="{{ $s->id }}">{{ $s->student_no }} - {{ $s->user->last_name }}, {{ $s->user->first_name }}</option>
                    @endforeach
                </select>
                <select name="event_session_id" required>
                    @foreach ($event->sessions as $session)
                        <option value="{{ $session->id }}">{{ Str::headline($session->period) }}</option>
                    @endforeach
                </select>
                <input type="datetime-local" name="check_in_at" title="Check-in">
                <input type="datetime-local" name="check_out_at" title="Check-out">
                <button type="submit" class="btn">Add</button>
            </form>
        </div>
    @endcan

    <div class="card">
        <form method="GET" action="{{ route('attendance.index', $event) }}" class="filters">
            <select name="session_id">
                <option value="">All sessions</option>
                @foreach ($event->sessions as $session)
                    <option value="{{ $session->id }}" @selected(request('session_id') == $session->id)>{{ Str::headline($session->period) }}</option>
                @endforeach
            </select>
            <select name="institute_id">
                <option value="">All institutes</option>
                @foreach ($institutes as $institute)
                    <option value="{{ $institute->id }}" @selected($instituteId == $institute->id)>{{ $institute->code }}</option>
                @endforeach
            </select>
            <select name="program_id">
                <option value="">All programs</option>
                @foreach ($programs as $program)
                    <option value="{{ $program->id }}" @selected($programId == $program->id)>{{ $program->code }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn">Filter</button>
            <a href="{{ route('attendance.index', [$event, 'clear' => 1]) }}" class="btn ghost">Clear Filters</a>
        </form>

        <table>
            <thead><tr><th>Student No.</th><th>Name</th><th>Program</th><th>Session</th><th>Check-in</th><th>Check-out</th>@can('manage-ssg')<th>Actions</th>@endcan</tr></thead>
            <tbody>
            @forelse ($records as $record)
                <tr>
                    <td><strong>{{ $record->student->student_no }}</strong></td>
                    <td>{{ $record->student->user->full_name }}</td>
                    <td>{{ $record->student->program->code }}<small>{{ $record->student->program->institute->code }}</small></td>
                    <td>{{ Str::headline($record->session->period) }}</td>
                    @can('manage-ssg')
                        {{-- Officer: correct times inline --}}
                        <form id="upd{{ $record->id }}" method="POST" action="{{ route('officer.attendance.update', $record) }}">@csrf @method('PUT')</form>
                        <td><input form="upd{{ $record->id }}" type="datetime-local" name="check_in_at" value="{{ $record->check_in_at?->format('Y-m-d\TH:i') }}"></td>
                        <td><input form="upd{{ $record->id }}" type="datetime-local" name="check_out_at" value="{{ $record->check_out_at?->format('Y-m-d\TH:i') }}"></td>
                        <td><div class="actions">
                            <button form="upd{{ $record->id }}" type="submit" class="btn small">Save</button>
                            <form method="POST" action="{{ route('officer.attendance.destroy', $record) }}" onsubmit="return confirm('Delete this record?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn small danger">Delete</button>
                            </form>
                        </div></td>
                    @else
                        {{-- Adviser: read only --}}
                        <td>{{ $record->check_in_at?->format('M d, g:i A') ?? '-' }}</td>
                        <td>{{ $record->check_out_at?->format('M d, g:i A') ?? '-' }}</td>
                    @endcan
                </tr>
            @empty
                <tr><td colspan="7" class="empty">No attendance records yet.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $records->links() }}
    </div>
@endsection
