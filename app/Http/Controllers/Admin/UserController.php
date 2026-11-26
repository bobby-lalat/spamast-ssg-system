<?php

namespace App\Http\Controllers\Admin;

use App\Support\DashboardCache;
use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /** Roles an Admin may assign to staff and student accounts. */
    private function assignableRoles()
    {
        return Role::whereIn('name', ['Officer', 'Adviser', 'Student'])->orderBy('name')->get();
    }

    public function index(Request $request)
    {
        $users = User::with('role')
            ->when(filled($request->search), function ($query) use ($request) {
                $term = $request->search;
                $query->where(function ($q) use ($term) {
                    $q->where('first_name', 'like', "%{$term}%")
                        ->orWhere('last_name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                });
            })
            ->when(filled($request->role), fn ($query) => $query->where('role_id', $request->role))
            ->orderBy('last_name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => Role::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.users.create', ['roles' => $this->assignableRoles()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:255', 'unique:users,email'],
            'role_id' => ['required', Rule::in($this->assignableRoles()->pluck('id'))],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        User::create([...$data, 'is_active' => $request->boolean('is_active'), 'is_admin' => false]);

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('admin.users.index')->with('success', 'Account created.');
    }

    public function edit(User $user)
    {
        if ($user->hasRole('Admin')) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Admin accounts are changed from the Profile page.');
        }

        return view('admin.users.edit', ['user' => $user, 'roles' => $this->assignableRoles()]);
    }

    public function update(Request $request, User $user)
    {
        if ($user->hasRole('Admin')) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Admin accounts are changed from the Profile page.');
        }

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role_id' => ['required', Rule::in($this->assignableRoles()->pluck('id'))],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        if (blank($data['password'] ?? null)) {
            unset($data['password']); // keep the old password
        }

        $user->update([...$data, 'is_active' => $request->boolean('is_active')]);

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('admin.users.index')->with('success', 'Account updated.');
    }

    /** Activate or deactivate an account (approves public registrants). */
    public function toggle(User $user)
    {
        if ($user->is(auth()->user())) {
            return redirect()->route('admin.users.index')->with('error', 'You cannot deactivate your own account.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('admin.users.index')
            ->with('success', $user->is_active ? 'Account activated.' : 'Account deactivated.');
    }

    public function destroy(User $user)
    {
        Gate::authorize('delete', $user); // UserPolicy@delete: Admin only, never own account

        $user->delete();

        DashboardCache::forgetAll(); // dashboard numbers changed

        return redirect()->route('admin.users.index')->with('success', 'Account deleted.');
    }
}
