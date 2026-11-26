@extends('layouts.app')
@section('title', 'Student Dashboard')
@section('content')
    <div class="head"><h1>Welcome, {{ auth()->user()->first_name }}</h1></div>
    <div class="stats">
        <div class="stat"><small>Upcoming events</small><strong>{{ $stats['upcoming'] }}</strong></div>
        <div class="stat"><small>My attendance records</small><strong>{{ $stats['attendance'] }}</strong></div>
    </div>
    @include('partials.latest-announcements')
    @include('partials.weather')
@endsection
