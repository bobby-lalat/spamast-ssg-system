@extends('layouts.app')
@section('title', $event->title)
@section('content')
    <div class="head">
        <h1>{{ $event->title }}</h1>
        <div class="actions">
            {{-- Officer controls --}}
            @can('manage-ssg')
                @can('update', $event)<a href="{{ route('officer.events.edit', $event) }}" class="btn small ghost">Edit</a>@endcan
                @can('delete', $event)
                    <form method="POST" action="{{ route('officer.events.destroy', $event) }}" onsubmit="return confirm('Delete this event?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn small danger">Delete</button>
                    </form>
                @endcan
                <form method="POST" action="{{ route('officer.penalties.generate', $event) }}">
                    @csrf
                    <button type="submit" class="btn small">Generate Fines</button>
                </form>
            @endcan
            {{-- Officer and Adviser links --}}
            @can('view-reports')
                <a href="{{ route('attendance.index', $event) }}" class="btn small ghost">Attendance</a>
                <a href="{{ route('penalties.index', $event) }}" class="btn small ghost">Fines</a>
                <a href="{{ route('reports.show', $event) }}" class="btn small ghost">Report</a>
            @endcan
        </div>
    </div>

    <div class="card">
        <p style="margin-bottom:8px">{{ $event->description ?: 'No description.' }}</p>
        <table>
            <tr><th>Date</th><td>{{ $event->event_date->format('F d, Y') }}</td></tr>
            <tr><th>Venue</th><td>{{ $event->venue }}</td></tr>
            <tr><th>Type</th><td>{{ Str::headline($event->day_type) }}</td></tr>
            <tr><th>Attendance opens</th><td>{{ Str::headline($event->availability) }}</td></tr>
            @can('view-reports')
                <tr><th>Fine per miss</th><td>&#8369;{{ number_format($event->fine_per_miss, 2) }}</td></tr>
            @endcan
        </table>
    </div>

    @can('use-attendance')
        @unless ($student)
            <div class="alert bad">Your account has no linked student record yet. Please ask an Officer to add you as a student.</div>
        @endunless
    @endcan

    <div class="card">
        <h3 style="margin-bottom:14px;color:#ede9fe">Sessions</h3>
        <table>
            <thead><tr><th>Session</th><th>Check-in</th><th>Check-out</th>
                @can('use-attendance')<th>My times</th><th></th>@endcan
                @can('manage-ssg')<th>Manual control</th>@endcan
            </tr></thead>
            <tbody>
            @foreach ($event->sessions as $session)
                @php $mine = $myAttendances->get($session->id); @endphp
                <tr>
                    <td><strong>{{ Str::headline($session->period) }}</strong></td>
                    <td>{{ $session->windowLabel('check_in') }}
                        <small>{{ $session->isCheckInOpen() ? 'Open now' : 'Closed' }}</small></td>
                    <td>{{ $session->windowLabel('check_out') }}
                        <small>{{ $session->isCheckOutOpen() ? 'Open now' : 'Closed' }}</small></td>

                    {{-- Student: own logged times and only the buttons that are open --}}
                    @can('use-attendance')
                        <td>
                            In: {{ $mine?->check_in_at?->format('g:i A') ?? '-' }}<br>
                            Out: {{ $mine?->check_out_at?->format('g:i A') ?? '-' }}
                        </td>
                        <td>
                            @if ($student)
                                <div class="actions">
                                    @if ($session->isCheckInOpen() && blank($mine?->check_in_at))
                                        <form method="POST" action="{{ route('student.attendance.check-in', $session) }}">
                                            @csrf <button type="submit" class="btn small">Check In</button>
                                        </form>
                                    @endif
                                    @if ($session->isCheckOutOpen() && filled($mine?->check_in_at) && blank($mine?->check_out_at))
                                        <form method="POST" action="{{ route('student.attendance.check-out', $session) }}">
                                            @csrf <button type="submit" class="btn small">Check Out</button>
                                        </form>
                                    @endif
                                </div>
                            @endif
                        </td>
                    @endcan

                    {{-- Officer: open/close buttons for manual events --}}
                    @can('manage-ssg')
                        <td>
                            @if ($event->availability === 'manual')
                                <div class="actions">
                                    @foreach (['check_in' => 'Check-in', 'check_out' => 'Check-out'] as $type => $label)
                                        <form method="POST" action="{{ route('officer.sessions.toggle', $session) }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="type" value="{{ $type }}">
                                            <button type="submit" class="btn small {{ $session->{$type . '_open'} ? 'danger' : 'ghost' }}">
                                                {{ $session->{$type . '_open'} ? 'Close ' : 'Open ' }}{{ $label }}
                                            </button>
                                        </form>
                                    @endforeach
                                </div>
                            @else
                                <small>Scheduled</small>
                            @endif
                        </td>
                    @endcan
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
