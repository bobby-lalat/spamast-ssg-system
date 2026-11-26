@extends('layouts.app')
@section('title', $mode === 'fines' ? 'Fines and Sanctions' : 'Attendance')
@section('content')
    <div class="head"><h1>{{ $mode === 'fines' ? 'Fines and Sanctions' : 'Attendance' }}: choose an event</h1></div>
    <div class="card">
        <table>
            <thead><tr><th>Date</th><th>Event</th><th>Type</th><th></th></tr></thead>
            <tbody>
            @forelse ($events as $event)
                <tr>
                    <td>{{ $event->event_date->format('M d, Y') }}</td>
                    <td><strong>{{ $event->title }}</strong></td>
                    <td>{{ Str::headline($event->day_type) }}</td>
                    <td>
                        <a href="{{ $mode === 'fines' ? route('penalties.index', $event) : route('attendance.index', $event) }}" class="btn small">
                            Open {{ $mode === 'fines' ? 'fines' : 'attendance' }}
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty">No events yet.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $events->links() }}
    </div>
@endsection
