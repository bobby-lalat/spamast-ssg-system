@extends('layouts.app')
@section('title', 'Announcements')
@section('content')
    <div class="head">
        <h1>Announcements</h1>
        @can('manage-ssg')<a href="{{ route('officer.announcements.create') }}" class="btn">+ New Announcement</a>@endcan
    </div>
    @forelse ($announcements as $announcement)
        <div class="card">
            <div class="head" style="margin-bottom:6px">
                <h3 style="color:#c4b5fd">{{ $announcement->title }}</h3>
                <small style="color:#8a8aa3">{{ $announcement->user->full_name }} &middot; {{ $announcement->created_at->format('M d, Y g:i A') }}</small>
            </div>
            <p style="color:#b4b4c8;margin-bottom:12px">{{ Str::limit($announcement->body, 120) }}</p>
            <div class="actions">
                <a href="{{ route('announcements.show', $announcement) }}" class="btn small ghost">Read more</a>
                @if ($announcement->attachment)
                    <a href="{{ asset('storage/' . $announcement->attachment) }}" target="_blank" class="btn small ghost">Attachment</a>
                @endif
                @can('manage-ssg')
                    <a href="{{ route('officer.announcements.edit', $announcement) }}" class="btn small ghost">Edit</a>
                    <form method="POST" action="{{ route('officer.announcements.destroy', $announcement) }}" onsubmit="return confirm('Delete this announcement?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn small danger">Delete</button>
                    </form>
                @endcan
            </div>
        </div>
    @empty
        <div class="card empty">No announcements yet.</div>
    @endforelse
    {{ $announcements->links() }}
@endsection
