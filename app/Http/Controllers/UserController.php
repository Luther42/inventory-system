<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
{
    $query = User::with('role');

    if ($request->filled('search')) {
        $query->where(function($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('email', 'like', '%' . $request->search . '%');
        });
    }

    if ($request->filled('role_id')) {
        $query->where('role_id', $request->role_id);
    }

    $users = $query->orderBy('created_at', 'desc')
                   ->paginate(10)
                   ->withQueryString();

    $roles = \App\Models\Role::orderBy('name')->get();

    return view('users.index', compact('users', 'roles'));
}

    public function create()
    {
        $roles = Role::orderBy('name')->get();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role_id'  => 'required|exists:roles,role_id',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated);

        ActivityLog::create([
            'user_id'    => auth()->id(),
            'action'     => 'created',
            'table_name' => 'users',
            'record_id'  => $user->id,
            'old_values' => null,
            'new_values' => $user->only(['name', 'email', 'role_id']),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.users.index')
                         ->with('success', 'User created successfully!');
    }

    public function show(User $user)
    {
        $user->load('role');
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('name')->get();
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,role_id',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $oldValues = $user->only(['name', 'email', 'role_id']);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        ActivityLog::create([
            'user_id'    => auth()->id(),
            'action'     => 'updated',
            'table_name' => 'users',
            'record_id'  => $user->id,
            'old_values' => $oldValues,
            'new_values' => $user->fresh()->only(['name', 'email', 'role_id']),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.users.index')
                         ->with('success', 'User updated successfully!');
    }

    public function destroy(Request $request, User $user)
    {
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                             ->with('error', 'You cannot delete your own account!');
        }

        $oldValues = $user->only(['name', 'email', 'role_id']);
        $user->delete();

        ActivityLog::create([
            'user_id'    => auth()->id(),
            'action'     => 'deleted',
            'table_name' => 'users',
            'record_id'  => $user->id,
            'old_values' => $oldValues,
            'new_values' => null,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.users.index')
                         ->with('success', 'User deleted successfully!');
    }
}