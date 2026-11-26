@extends('layouts.app')
@section('title', 'New Event')
@section('content')
    <div class="card" style="max-width:760px">
        <form method="POST" action="{{ route('officer.events.store') }}">
            @csrf
            @php $sessionMap = collect(); @endphp
            @include('officer.events._form')
            <button type="submit" class="btn">Create Event</button>
            <a href="{{ route('events.index') }}" class="btn ghost">Cancel</a>
        </form>
    </div>
@endsection
