@extends('layouts.app')
@section('title', 'New Announcement')
@section('content')
    <div class="card form-card">
        <form method="POST" action="{{ route('officer.announcements.store') }}" enctype="multipart/form-data">
            @csrf
            @include('officer.announcements._form')
            <button type="submit" class="btn">Post</button>
            <a href="{{ route('announcements.index') }}" class="btn ghost">Cancel</a>
        </form>
    </div>
@endsection
