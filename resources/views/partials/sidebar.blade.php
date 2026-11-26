<div class="brand">SPAMAST SSG <span>EVENT MANAGEMENT</span></div>

<a href="{{ route(auth()->user()->dashboardRoute()) }}" class="{{ request()->routeIs('*.dashboard') ? 'active' : '' }}">Dashboard</a>

@if (auth()->user()->hasRole('Admin'))
    <div class="group">Admin</div>
    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Manage Users</a>
    <a href="{{ route('admin.institutes.index') }}" class="{{ request()->routeIs('admin.institutes.*') ? 'active' : '' }}">Institutes</a>
    <a href="{{ route('admin.programs.index') }}" class="{{ request()->routeIs('admin.programs.*') ? 'active' : '' }}">Programs</a>
@endif

{{-- Attendance and Fines tabs list events first, then open the chosen event --}}
@can('manage-ssg')
    <div class="group">Officer</div>
    <a href="{{ route('officer.students.index') }}" class="{{ request()->routeIs('officer.students.*') ? 'active' : '' }}">Students</a>
    <a href="{{ route('events.index') }}" class="{{ request()->routeIs('events.*') ? 'active' : '' }}">Events</a>
    <a href="{{ route('attendance.events') }}" class="{{ request()->routeIs('attendance.*') ? 'active' : '' }}">Attendance</a>
    <a href="{{ route('penalties.events') }}" class="{{ request()->routeIs('penalties.*') ? 'active' : '' }}">Fines and Sanctions</a>
    <a href="{{ route('announcements.index') }}" class="{{ request()->routeIs('announcements.*', 'officer.announcements.*') ? 'active' : '' }}">Announcements</a>
@endcan

@can('view-reports')
    <div class="group">{{ auth()->user()->hasRole('Adviser') ? 'Adviser' : 'Reports' }}</div>
    @cannot('manage-ssg')
        <a href="{{ route('events.index') }}" class="{{ request()->routeIs('events.*') ? 'active' : '' }}">Events</a>
        <a href="{{ route('attendance.events') }}" class="{{ request()->routeIs('attendance.*') ? 'active' : '' }}">Attendance</a>
        <a href="{{ route('penalties.events') }}" class="{{ request()->routeIs('penalties.*') ? 'active' : '' }}">Fines and Sanctions</a>
        <a href="{{ route('announcements.index') }}" class="{{ request()->routeIs('announcements.*') ? 'active' : '' }}">Announcements</a>
    @endcannot
    <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">Reports</a>
@endcan

@can('use-attendance')
    <div class="group">Student</div>
    <a href="{{ route('events.index') }}" class="{{ request()->routeIs('events.*') ? 'active' : '' }}">Events</a>
    <a href="{{ route('announcements.index') }}" class="{{ request()->routeIs('announcements.*') ? 'active' : '' }}">Announcements</a>
@endcan

<div class="bottom">
    <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">Profile</a>
    {{-- Logout is a POST form with @csrf, never a plain link --}}
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="link">Logout</button>
    </form>
</div>
