@include('partials.errors')
@php $selectedInstitute = old('institute_id', isset($student) ? $student->program->institute_id : ''); @endphp
<div class="row">
    <div class="field"><label for="first_name">First Name</label>
        <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $student->user->first_name ?? '') }}" required></div>
    <div class="field"><label for="middle_name">Middle Name</label>
        <input type="text" id="middle_name" name="middle_name" value="{{ old('middle_name', $student->user->middle_name ?? '') }}"></div>
</div>
<div class="field"><label for="last_name">Last Name</label>
    <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $student->user->last_name ?? '') }}" required></div>
<div class="field"><label for="email">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email', $student->user->email ?? '') }}" required></div>
<div class="field"><label for="student_no">Student No.</label>
    <input type="text" id="student_no" name="student_no" value="{{ old('student_no', $student->student_no ?? '') }}" required>
    @unless (isset($student))<div class="hint">The student number is also the temporary password.</div>@endunless</div>
<div class="row">
    <div class="field"><label for="institute_id">Institute</label>
        <select id="institute_id" name="institute_id">
            <option value="">Select institute</option>
            @foreach ($institutes as $institute)
                <option value="{{ $institute->id }}" @selected($selectedInstitute == $institute->id)>{{ $institute->code }}</option>
            @endforeach
        </select></div>
    <div class="field"><label for="program_id">Program</label>
        <select id="program_id" name="program_id" required>
            <option value="">Select program</option>
            @foreach ($programs as $program)
                <option value="{{ $program->id }}" data-institute="{{ $program->institute_id }}" @selected(old('program_id', $student->program_id ?? '') == $program->id)>{{ $program->code }}</option>
            @endforeach
        </select></div>
</div>
<div class="row">
    <div class="field"><label for="sex">Sex</label>
        <select id="sex" name="sex" required>
            <option value="">Select</option>
            @foreach (['Male', 'Female'] as $sex)
                <option value="{{ $sex }}" @selected(old('sex', $student->sex ?? '') === $sex)>{{ $sex }}</option>
            @endforeach
        </select></div>
    <div class="field"><label for="year_level">Year Level</label>
        <select id="year_level" name="year_level" required>
            @foreach (range(1, 6) as $y)
                <option value="{{ $y }}" @selected(old('year_level', $student->year_level ?? 1) == $y)>{{ $y }}</option>
            @endforeach
        </select></div>
</div>
<script>
    // The institute dropdown limits the program dropdown (display only, not saved).
    const inst = document.getElementById('institute_id'), prog = document.getElementById('program_id');
    function filterPrograms() {
        [...prog.options].forEach(o => { if (o.value) o.hidden = inst.value && o.dataset.institute !== inst.value; });
        if (prog.selectedOptions[0] && prog.selectedOptions[0].hidden) prog.value = '';
    }
    inst.addEventListener('change', filterPrograms); filterPrograms();
</script>
