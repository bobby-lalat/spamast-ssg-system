@extends('layouts.app')
@section('title', 'Manage Users')
@section('content')
    <div class="head">
        <h1>User Accounts</h1>
        <a href="{{ route('admin.users.create') }}" class="btn">+ New Account</a>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('admin.users.index') }}" class="filters">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or email">
            <select name="role">
                <option value="">All roles</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->id }}" @selected(request('role') == $role->id)>{{ $role->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn">Filter</button>
            <a href="{{ route('admin.users.index') }}" class="btn ghost">Reset</a>
        </form>

        <table>
            <thead><tr><th>Name</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->full_name }}<small>{{ $user->email }}</small></td>
                    <td>{{ $user->role?->name }}</td>
                    <td>
                        @if ($user->is_active)<span class="badge on">Active</span>
                        @else<span class="badge off">Inactive / Pending</span>@endif
                    </td>
                    <td>
                        <div class="actions">
                            @unless ($user->is(auth()->user()))
                                <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn small ghost">{{ $user->is_active ? 'Deactivate' : 'Activate' }}</button>
                                </form>
                            @endunless
                            @unless ($user->hasRole('Admin'))
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn small ghost">Edit</a>
                            @endunless
                            @can('delete', $user)
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this account?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn small danger">Delete</button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty">No accounts found.</td></tr>
            @endforelse
            </tbody>
        </table>

        {{ $users->links() }}
    </div>
@endsection
