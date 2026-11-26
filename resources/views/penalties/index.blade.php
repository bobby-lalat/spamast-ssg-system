@extends('layouts.app')
@section('title', 'Fines and Sanctions')
@section('content')
    <div class="head">
        <h1>Fines: {{ $event->title }}</h1>
        <div class="actions">
            @can('manage-ssg')
                <form method="POST" action="{{ route('officer.penalties.generate', $event) }}">
                    @csrf <button type="submit" class="btn small">Generate Fines</button>
                </form>
            @endcan
            <a href="{{ route('events.show', $event) }}" class="btn small ghost">Back to event</a>
        </div>
    </div>

    @include('partials.errors')

    <div class="stats">
        <div class="stat"><small>Fine per miss</small><strong>&#8369;{{ number_format($event->fine_per_miss, 2) }}</strong></div>
        <div class="stat"><small>Total fines</small><strong>&#8369;{{ number_format($total, 2) }}</strong></div>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('penalties.index', $event) }}" class="filters">
            <select name="institute_id">
                <option value="">All institutes</option>
                @foreach ($institutes as $institute)
                    <option value="{{ $institute->id }}" @selected(request('institute_id') == $institute->id)>{{ $institute->code }}</option>
                @endforeach
            </select>
            <select name="program_id">
                <option value="">All programs</option>
                @foreach ($programs as $program)
                    <option value="{{ $program->id }}" @selected(request('program_id') == $program->id)>{{ $program->code }}</option>
                @endforeach
            </select>
            <select name="status">
                <option value="">All statuses</option>
                @foreach (['unpaid', 'paid', 'served'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ Str::headline($status) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn">Filter</button>
            <a href="{{ route('penalties.index', $event) }}" class="btn ghost">Reset</a>
        </form>

        <table>
            <thead><tr><th>Student No.</th><th>Name</th><th>Program</th><th>Missed</th><th>Amount</th><th>Sanction</th><th>Status</th>@can('manage-ssg')<th>Actions</th>@endcan</tr></thead>
            <tbody>
            @forelse ($penalties as $penalty)
                <tr>
                    <td><strong>{{ $penalty->student->student_no }}</strong></td>
                    <td>{{ $penalty->student->user->full_name }}</td>
                    <td>{{ $penalty->student->program->code }}<small>{{ $penalty->student->program->institute->code }}</small></td>
                    <td>{{ $penalty->missed_scans }}</td>
                    @can('manage-ssg')
                        <form id="pen{{ $penalty->id }}" method="POST" action="{{ route('officer.penalties.update', $penalty) }}">@csrf @method('PUT')</form>
                        <td><input form="pen{{ $penalty->id }}" type="number" step="0.01" min="0" name="amount" value="{{ $penalty->amount }}" style="width:100px"></td>
                        <td><input form="pen{{ $penalty->id }}" type="text" name="sanction" value="{{ $penalty->sanction }}" placeholder="e.g. Community service"></td>
                        <td>
                            <select form="pen{{ $penalty->id }}" name="status">
                                @foreach (['unpaid', 'paid', 'served'] as $status)
                                    <option value="{{ $status }}" @selected($penalty->status === $status)>{{ Str::headline($status) }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td><div class="actions">
                            <button form="pen{{ $penalty->id }}" type="submit" class="btn small">Save</button>
                            <form method="POST" action="{{ route('officer.penalties.destroy', $penalty) }}" onsubmit="return confirm('Delete this fine?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn small danger">Delete</button>
                            </form>
                        </div></td>
                    @else
                        <td>&#8369;{{ number_format($penalty->amount, 2) }}</td>
                        <td>{{ $penalty->sanction ?: '-' }}</td>
                        <td><span class="badge {{ $penalty->status === 'unpaid' ? 'off' : 'on' }}">{{ Str::headline($penalty->status) }}</span></td>
                    @endcan
                </tr>
            @empty
                <tr><td colspan="8" class="empty">No fines yet. An Officer can press Generate Fines.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $penalties->links() }}
    </div>
@endsection
