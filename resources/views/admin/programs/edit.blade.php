@extends('layouts.app')
@section('title', 'Edit Program')
@section('content')
    <div class="card form-card">
        <form method="POST" action="{{ route('admin.programs.update', $program->id) }}">
            @csrf @method('PUT')
            @include('admin.programs._form')
            <button type="submit" class="btn">Save Changes</button>
            <a href="{{ route('admin.programs.index') }}" class="btn ghost">Cancel</a>
        </form>
    </div>
@endsection
