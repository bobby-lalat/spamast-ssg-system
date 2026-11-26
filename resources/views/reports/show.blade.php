@extends('layouts.app')
@section('title', 'Event Report')

@push('styles')
<style>
    /* Print cleanly: hide the menu and buttons, use black on white. */
    @media print {
        .sidebar, .topbar, .no-print, .alert { display: none !important; }
        body, .card, .stat { background: #fff !important; color: #000 !important; border: none !important; box-shadow: none !important; }
        th, td, h1, h3, strong, small { color: #000 !important; }
        td, th { border-bottom: 1px solid #999 !important; }
        .content { padding: 0 !important; max-width: none !important; }
    }
</style>
@endpush

@section('content')
    <div class="head">
        <h1>Report: {{ $event->title }}</h1>
        <div class="actions no-print">
            <button type="button" class="btn small" onclick="window.print()">Print</button>
            <a href="{{ route('events.show', $event) }}" class="btn small ghost">Back to event</a>
        </div>
    </div>
    <p style="margin-bottom:16px;color:#a1a1b5">{{ $event->event_date->format('F d, Y') }} &middot; {{ $event->venue }}</p>

    <div class="stats">
        <div class="stat"><small>Total attendees</small><strong>{{ $grand->total }}</strong></div>
        <div class="stat"><small>Male</small><strong>{{ $grand->male }}</strong></div>
        <div class="stat"><small>Female</small><strong>{{ $grand->female }}</strong></div>
    </div>

    <div class="card">
        <h3 style="margin-bottom:12px;color:#ede9fe">Attendees per institute and program</h3>
        <table>
            <thead><tr><th>Institute</th><th>Program</th><th>Male</th><th>Female</th><th>Total</th></tr></thead>
            <tbody>
            @forelse ($institutes as $code => $institute)
                @foreach ($institute->programs as $row)
                    <tr>
                        <td>{{ $loop->first ? $code : '' }}</td>
                        <td>{{ $row->program_code }}</td>
                        <td>{{ $row->male }}</td><td>{{ $row->female }}</td><td>{{ $row->total }}</td>
                    </tr>
                @endforeach
                <tr style="font-weight:700">
                    <td colspan="2">{{ $code }} subtotal</td>
                    <td>{{ $institute->male }}</td><td>{{ $institute->female }}</td><td>{{ $institute->total }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">No check-ins recorded for this event.</td></tr>
            @endforelse
            <tr style="font-weight:700">
                <td colspan="2">GRAND TOTAL</td>
                <td>{{ $grand->male }}</td><td>{{ $grand->female }}</td><td>{{ $grand->total }}</td>
            </tr>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h3 style="margin-bottom:12px;color:#ede9fe">Fine summary per program</h3>
        <table>
            <thead><tr><th>Program</th><th>Students fined</th><th>Total fines</th></tr></thead>
            <tbody>
            @forelse ($fineSummary as $row)
                <tr><td>{{ $row['program'] }}</td><td>{{ $row['students'] }}</td><td>&#8369;{{ number_format($row['total'], 2) }}</td></tr>
            @empty
                <tr><td colspan="3" class="empty">No fines generated for this event.</td></tr>
            @endforelse
            <tr style="font-weight:700"><td colspan="2">GRAND TOTAL</td><td>&#8369;{{ number_format($grandTotal, 2) }}</td></tr>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h3 style="margin-bottom:12px;color:#ede9fe">Attending students</h3>
        <table>
            <thead><tr><th>Student No.</th><th>Name</th><th>Program</th><th>Missed</th><th>Fine</th><th>Sanction</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($students as $s)
                <tr>
                    <td>{{ $s->student_no }}</td>
                    <td>{{ Str::of($s->first_name . ' ' . $s->last_name)->squish() }}</td>
                    <td>{{ $s->program_code }}</td>
                    <td>{{ $s->missed_scans ?? 0 }}</td>
                    <td>&#8369;{{ number_format($s->amount ?? 0, 2) }}</td>
                    <td>{{ $s->sanction ?: '-' }}</td>
                    <td>{{ $s->status ? Str::headline($s->status) : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty">No attending students.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
