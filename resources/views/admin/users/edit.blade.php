@extends('layouts.app')
@section('title', 'Edit Account')
@section('content')
    <div class="card form-card">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')
            @include('admin.users._form')
            <button type="submit" class="btn">Save Changes</button>
            <a href="{{ route('admin.users.index') }}" class="btn ghost">Cancel</a>
        </form>
    </div>
@endsection
