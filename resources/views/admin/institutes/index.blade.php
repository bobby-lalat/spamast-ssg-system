@extends('layouts.app')
@section('title', 'Institutes')
@section('content')
    <div class="head"><h1>Institutes</h1><a href="{{ route('admin.institutes.create') }}" class="btn">+ New Institute</a></div>
    <div class="card">
        <form method="GET" action="{{ route('admin.institutes.index') }}" class="filters">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code or name">
            <button type="submit" class="btn">Search</button>
            <a href="{{ route('admin.institutes.index') }}" class="btn ghost">Reset</a>
        </form>
        <table>
            <thead><tr><th>Code</th><th>Name</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse ($institutes as $institute)
                <tr>
                    <td><strong>{{ $institute->code }}</strong></td>
                    <td>{{ $institute->name }}</td>
                    <td><div class="actions">
                        <a href="{{ route('admin.institutes.edit', $institute->id) }}" class="btn small ghost">Edit</a>
                        <form method="POST" action="{{ route('admin.institutes.destroy', $institute->id) }}" onsubmit="return confirm('Delete this institute?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn small danger">Delete</button>
                        </form>
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="3" class="empty">No institutes found.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $institutes->links() }}
    </div>
@endsection
