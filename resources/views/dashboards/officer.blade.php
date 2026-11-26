@extends('layouts.app')
@section('title', 'Officer Dashboard')
@section('content')
    <div class="head"><h1>Welcome, {{ auth()->user()->first_name }}</h1></div>
    <div class="stats">
        <div class="stat"><small>Students</small><strong>{{ $stats['students'] }}</strong></div>
        <div class="stat"><small>Upcoming events</small><strong>{{ $stats['upcoming'] }}</strong></div>
        <div class="stat"><small>Unpaid fines</small><strong>{{ $stats['unpaid'] }}</strong></div>
        <div class="stat"><small>Announcements</small><strong>{{ $stats['announcements'] }}</strong></div>
    </div>
    @include('partials.latest-announcements')
    @include('partials.weather')
@endsection
