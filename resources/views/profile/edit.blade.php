@extends('layouts.app')
@section('title', 'My Profile')
@section('content')
    <div class="card form-card">
        @if ($errors->any())
            <div class="alert bad"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="photo">Profile photo (JPG, PNG or WEBP, max 2 MB)</label>
                <div style="display:flex;align-items:center;gap:14px">
                    <div class="avatar" style="width:64px;height:64px;font-size:20px">
                        @if ($user->photo)<img src="{{ asset('storage/' . $user->photo) }}" alt="Photo">@else{{ $user->initials }}@endif
                    </div>
                    <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp">
                </div>
            </div>

            <div class="row">
                <div class="field"><label for="first_name">First Name</label>
                    <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}" required></div>
                <div class="field"><label for="middle_name">Middle Name</label>
                    <input type="text" id="middle_name" name="middle_name" value="{{ old('middle_name', $user->middle_name) }}"></div>
            </div>
            <div class="field"><label for="last_name">Last Name</label>
                <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}" required></div>
            <div class="field"><label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required></div>

            <h3 style="margin:24px 0 6px;color:#ede9fe">Change password (optional)</h3>
            <p class="hint" style="margin-bottom:14px">Leave blank to keep your current password.</p>
            <div class="field"><label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" autocomplete="current-password"></div>
            <div class="field"><label for="password">New Password</label>
                <input type="password" id="password" name="password" autocomplete="new-password"></div>
            <div class="field"><label for="password_confirmation">Confirm New Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"></div>

            <button type="submit" class="btn">Save Changes</button>
        </form>
    </div>
@endsection
