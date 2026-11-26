@extends('layouts.app')
@section('title', $announcement->title)
@section('content')
    <div class="head">
        <h1>{{ $announcement->title }}</h1>
        <a href="{{ route('announcements.index') }}" class="btn small ghost">Back</a>
    </div>
    <div class="card">
        <small style="color:#8a8aa3">{{ $announcement->user->full_name }} &middot; {{ $announcement->created_at->format('F d, Y g:i A') }}</small>
        <div style="margin:14px 0;white-space:pre-line">{{ $announcement->body }}</div>
        @if ($announcement->attachment)
            @if (Str::of($announcement->attachment)->lower()->endsWith(['.jpg', '.jpeg', '.png', '.webp']))
                <img src="{{ asset('storage/' . $announcement->attachment) }}" alt="Attachment" style="max-width:100%;border-radius:12px;margin-bottom:12px">
            @endif
            <a href="{{ asset('storage/' . $announcement->attachment) }}" target="_blank" class="btn small">Open attachment</a>
        @endif
    </div>
@endsection
