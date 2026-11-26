@extends('layouts.app')
@section('title', 'Programs')
@section('content')
    <div class="head"><h1>Programs</h1><a href="{{ route('admin.programs.create') }}" class="btn">+ New Program</a></div>
    <div class="card">
        <form method="GET" action="{{ route('admin.programs.index') }}" class="filters">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search code or name">
            <button type="submit" class="btn">Search</button>
            <a href="{{ route('admin.programs.index') }}" class="btn ghost">Reset</a>
        </form>
        <table>
            <thead><tr><th>Institute</th><th>Code</th><th>Name</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse ($programs as $program)
                <tr>
                    <td><span class="badge on">{{ $program->institute_code }}</span></td>
                    <td><strong>{{ $program->code }}</strong></td>
                    <td>{{ $program->name }}</td>
                    <td><div class="actions">
                        <a href="{{ route('admin.programs.edit', $program->id) }}" class="btn small ghost">Edit</a>
                        <form method="POST" action="{{ route('admin.programs.destroy', $program->id) }}" onsubmit="return confirm('Delete this program?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn small danger">Delete</button>
                        </form>
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty">No programs found.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $programs->links() }}
    </div>
@endsection
