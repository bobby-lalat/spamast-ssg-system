<?php

namespace App\Http\Controllers;

use App\Support\DashboardCache;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function index()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // Public registrants are always Students and must wait for Admin approval.
        User::create([
            ...$data,
            'role_id' => Role::where('name', 'Student')->value('id'),
            'is_active' => false,
            'is_admin' => false,
        ]);

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('login')
            ->with('success', 'Registration successful. Your account is awaiting Admin approval.');
    }
}
