@extends('layouts.app')
@section('title', 'Edit Announcement')
@section('content')
    <div class="card form-card">
        <form method="POST" action="{{ route('officer.announcements.update', $announcement) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('officer.announcements._form')
            <button type="submit" class="btn">Save Changes</button>
            <a href="{{ route('announcements.index') }}" class="btn ghost">Cancel</a>
        </form>
    </div>
@endsection
