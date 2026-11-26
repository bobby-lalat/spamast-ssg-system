@extends('layouts.app')
@section('title', 'Students')
@section('content')
    <div class="head"><h1>Students</h1><a href="{{ route('officer.students.create') }}" class="btn">+ Add Student</a></div>
    <div class="card">
        <form method="GET" action="{{ route('officer.students.index') }}" class="filters" id="filterForm">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or student no.">
            <select name="institute_id" id="f_institute">
                <option value="">All institutes</option>
                @foreach ($institutes as $institute)
                    <option value="{{ $institute->id }}" @selected(request('institute_id') == $institute->id)>{{ $institute->code }}</option>
                @endforeach
            </select>
            <select name="program_id" id="f_program">
                <option value="">All programs</option>
                @foreach ($programs as $program)
                    <option value="{{ $program->id }}" data-institute="{{ $program->institute_id }}" @selected(request('program_id') == $program->id)>{{ $program->code }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn">Filter</button>
            <a href="{{ route('officer.students.index') }}" class="btn ghost">Reset</a>
        </form>
        <table>
            <thead><tr><th>Student No.</th><th>Name</th><th>Program</th><th>Sex</th><th>Year</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse ($students as $student)
                <tr>
                    <td><strong>{{ $student->student_no }}</strong></td>
                    <td>{{ $student->user->full_name }}<small>{{ $student->user->email }}</small></td>
                    <td>{{ $student->program->code }}<small>{{ $student->program->institute->code }}</small></td>
                    <td>{{ $student->sex }}</td>
                    <td>{{ $student->year_level }}</td>
                    <td><div class="actions">
                        <a href="{{ route('officer.students.edit', $student) }}" class="btn small ghost">Edit</a>
                        <form method="POST" action="{{ route('officer.students.destroy', $student) }}" onsubmit="return confirm('Delete this student and their account?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn small danger">Delete</button>
                        </form>
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">No students found.</td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $students->links() }}
    </div>
    <script>
        // Only show programs that belong to the chosen institute.
        const inst = document.getElementById('f_institute'), prog = document.getElementById('f_program');
        function filterPrograms() {
            [...prog.options].forEach(o => { if (o.value) o.hidden = inst.value && o.dataset.institute !== inst.value; });
            if (prog.selectedOptions[0] && prog.selectedOptions[0].hidden) prog.value = '';
        }
        inst.addEventListener('change', filterPrograms); filterPrograms();
    </script>
@endsection
