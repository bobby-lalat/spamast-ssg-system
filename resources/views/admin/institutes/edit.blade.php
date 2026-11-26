@extends('layouts.app')
@section('title', 'Edit Institute')
@section('content')
    <div class="card form-card">
        <form method="POST" action="{{ route('admin.institutes.update', $institute->id) }}">
            @csrf @method('PUT')
            @include('admin.institutes._form')
            <button type="submit" class="btn">Save Changes</button>
            <a href="{{ route('admin.institutes.index') }}" class="btn ghost">Cancel</a>
        </form>
    </div>
@endsection
