@extends('layouts.app')
@section('title', 'New Institute')
@section('content')
    <div class="card form-card">
        <form method="POST" action="{{ route('admin.institutes.store') }}">
            @csrf
            @include('admin.institutes._form')
            <button type="submit" class="btn">Save</button>
            <a href="{{ route('admin.institutes.index') }}" class="btn ghost">Cancel</a>
        </form>
    </div>
@endsection
