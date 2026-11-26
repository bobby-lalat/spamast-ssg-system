@extends('layouts.app')
@section('title', 'Edit Student')
@section('content')
    <div class="card form-card">
        <form method="POST" action="{{ route('officer.students.update', $student) }}">
            @csrf @method('PUT')
            @include('officer.students._form')
            <button type="submit" class="btn">Save Changes</button>
            <a href="{{ route('officer.students.index') }}" class="btn ghost">Cancel</a>
        </form>
    </div>
@endsection
