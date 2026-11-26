@extends('layouts.app')
@section('title', 'Events')
@section('content')
    <div class="head">
        <h1>Events</h1>
        @can('manage-ssg')<a href="{{ route('officer.events.create') }}" class="btn">+ New Event</a>@endcan
    </div>
    <div class="card">
        <div class="filters">
            <a href="{{ route('events.index', ['tab' => 'upcoming']) }}" class="btn {{ $tab === 'upcoming' ? '' : 'ghost' }}">Upcoming</a>
            <a href="{{ route('events.index', ['tab' => 'past']) }}" class="btn {{ $tab === 'past' ? '' : 'ghost' }}">Past</a>
        </div>
        <form method="GET" action="{{ route('events.index') }}" class="filters">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="date" name="date" value="{{ request('date') }}">
            <button type="submit" class="btn">Search date</button>
            <a href="{{ route('events.index', ['tab' => $tab]) }}" class="btn ghost">Reset</a>
        </form>
        <table>
            <thead><tr><th>Date</th><th>Event</th><th>Venue</th><th>Type</th><th></th></tr></thead>
            <tbody>
            @forelse ($events as $event)
                <tr>
                    <td>{{ $event->event_date->format('M d, Y') }}</td>
                    <td><strong>{{ $event->title }}</strong></td>
                    <td>{{ $event->venue }}</td>
                    <td>{{ Str::headline($event->day_type) }}</td>
                    <td><a href="{{ route('events.show', $event) }}" class="btn small ghost">View</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">No {{ $tab }} events found.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $events->links() }}
    </div>
@endsection
