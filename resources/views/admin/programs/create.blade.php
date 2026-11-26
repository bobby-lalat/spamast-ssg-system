@extends('layouts.app')
@section('title', 'New Program')
@section('content')
    <div class="card form-card">
        <form method="POST" action="{{ route('admin.programs.store') }}">
            @csrf
            @include('admin.programs._form')
            <button type="submit" class="btn">Save</button>
            <a href="{{ route('admin.programs.index') }}" class="btn ghost">Cancel</a>
        </form>
    </div>
@endsection
