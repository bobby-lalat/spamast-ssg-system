@include('partials.errors')
<div class="field"><label for="institute_id">Institute</label>
    <select id="institute_id" name="institute_id" required>
        <option value="">Select institute</option>
        @foreach ($institutes as $institute)
            <option value="{{ $institute->id }}" @selected(old('institute_id', $program->institute_id ?? '') == $institute->id)>{{ $institute->code }} - {{ $institute->name }}</option>
        @endforeach
    </select></div>
<div class="field"><label for="code">Code</label>
    <input type="text" id="code" name="code" value="{{ old('code', $program->code ?? '') }}" required></div>
<div class="field"><label for="name">Name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $program->name ?? '') }}" required></div>
