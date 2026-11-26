@include('partials.errors')
<div class="field"><label for="code">Code</label>
    <input type="text" id="code" name="code" value="{{ old('code', $institute->code ?? '') }}" required></div>
<div class="field"><label for="name">Name</label>
    <input type="text" id="name" name="name" value="{{ old('name', $institute->name ?? '') }}" required></div>
