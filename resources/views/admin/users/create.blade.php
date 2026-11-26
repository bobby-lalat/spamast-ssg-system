@extends('layouts.app')
@section('title', 'New Account')
@section('content')
    <div class="card form-card">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            @include('admin.users._form', ['user' => null])
            <button type="submit" class="btn">Create Account</button>
            <a href="{{ route('admin.users.index') }}" class="btn ghost">Cancel</a>
        </form>
    </div>
@endsection
