@extends('layouts.app')
@section('title', 'Edit Event')
@section('content')
    <div class="card" style="max-width:760px">
        <form method="POST" action="{{ route('officer.events.update', $event) }}">
            @csrf @method('PUT')
            @include('officer.events._form')
            <button type="submit" class="btn">Save Changes</button>
            <a href="{{ route('events.show', $event) }}" class="btn ghost">Cancel</a>
        </form>
    </div>
@endsection
