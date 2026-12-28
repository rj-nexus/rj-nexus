<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->latest()->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::ordered()->get();

        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::defaults()],
            'role' => ['nullable', 'in:admin,user'],
            'status' => ['required', 'in:active,inactive'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['integer', 'exists:rj_roles,id'],
        ]);

        $roleIds = $data['roles'] ?? [];
        $legacyRole = $this->resolveLegacyRole($roleIds, $data['role'] ?? null);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $legacyRole,
            'status' => $data['status'],
        ]);

        $user->syncRoles($roleIds);

        return redirect()->route('admin.users.index')->with('success', __('User created.'));
    }

    public function edit(User $user)
    {
        $user->load('roles');
        $roles = Role::ordered()->get();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', Password::defaults()],
            'role' => ['nullable', 'in:admin,user'],
            'status' => ['required', 'in:active,inactive'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['integer', 'exists:rj_roles,id'],
            'roles_present' => ['nullable', 'boolean'],
        ]);

        $hasRolesInput = $request->boolean('roles_present') || $request->has('roles');

        if ($hasRolesInput) {
            $roleIds = $data['roles'] ?? [];
            $data['role'] = $this->resolveLegacyRole($roleIds, null);
        } else {
            $roleIds = null;
            $data['role'] = $data['role'] ?? $user->role;
        }

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        unset($data['roles'], $data['roles_present']);

        $user->update($data);

        if ($roleIds !== null) {
            $user->syncRoles($roleIds);
        }

        return redirect()->route('admin.users.index')->with('success', __('User updated.'));
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', __('You cannot delete yourself.'));
        }

        $user->roles()->detach();
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', __('User deleted.'));
    }

    protected function resolveLegacyRole(array $roleIds, ?string $fallback = null): string
    {
        if (!empty($roleIds)) {
            $hasAdmin = Role::whereIn('id', $roleIds)
                ->where(function ($q) {
                    $q->whereIn('slug', ['super-admin', 'admin'])
                        ->orWhere('level', '>=', 90);
                })
                ->exists();

            return $hasAdmin ? 'admin' : 'user';
        }

        return $fallback ?: 'user';
    }
}