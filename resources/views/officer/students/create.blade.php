@extends('layouts.app')
@section('title', 'Add Student')
@section('content')
    <div class="card form-card">
        <form method="POST" action="{{ route('officer.students.store') }}">
            @csrf
            @include('officer.students._form')
            <button type="submit" class="btn">Save Student</button>
            <a href="{{ route('officer.students.index') }}" class="btn ghost">Cancel</a>
        </form>
    </div>
@endsection
