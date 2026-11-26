{{-- Shared by create and edit. $user is null when creating. --}}
@if ($errors->any())
    <div class="alert bad"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="row">
    <div class="field"><label for="first_name">First Name</label>
        <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $user?->first_name) }}" required></div>
    <div class="field"><label for="middle_name">Middle Name</label>
        <input type="text" id="middle_name" name="middle_name" value="{{ old('middle_name', $user?->middle_name) }}"></div>
</div>
<div class="field"><label for="last_name">Last Name</label>
    <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $user?->last_name) }}" required></div>
<div class="field"><label for="email">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email', $user?->email) }}" required></div>
<div class="field"><label for="role_id">Role</label>
    <select id="role_id" name="role_id" required>
        <option value="">Select role</option>
        @foreach ($roles as $role)
            <option value="{{ $role->id }}" @selected(old('role_id', $user?->role_id) == $role->id)>{{ $role->name }}</option>
        @endforeach
    </select></div>
<div class="field"><label for="password">Password {{ $user ? '(leave blank to keep)' : '' }}</label>
    <input type="password" id="password" name="password" {{ $user ? '' : 'required' }} autocomplete="new-password"></div>
<div class="field"><label for="password_confirmation">Confirm Password</label>
    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"></div>
<div class="field">
    <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user?->is_active ?? true))> Account is active</label>
</div>
