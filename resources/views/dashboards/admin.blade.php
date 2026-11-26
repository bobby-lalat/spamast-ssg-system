@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
    <div class="head"><h1>Welcome, {{ auth()->user()->first_name }}</h1></div>
    <div class="stats">
        <div class="stat"><small>Pending approvals</small><strong>{{ $stats['pending'] }}</strong></div>
        <div class="stat"><small>Institutes</small><strong>{{ $stats['institutes'] }}</strong></div>
        <div class="stat"><small>Programs</small><strong>{{ $stats['programs'] }}</strong></div>
    </div>
    <div class="card">
        <h3 style="margin-bottom:10px;color:#ede9fe">Users per role</h3>
        <div class="stats" style="margin-bottom:0">
            @foreach ($stats['roles'] as $role => $count)
                <div class="stat"><small>{{ $role }}</small><strong>{{ $count }}</strong></div>
            @endforeach
        </div>
    </div>
    @include('partials.weather')
@endsection
