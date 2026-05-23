<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Clinic;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('clinic');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $users = $query->orderBy('name')->paginate(20)->appends($request->query());
        $roles = User::$roleLabels;

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $clinics = Clinic::where('is_active', true)->orderBy('name')->get();
        $roles = User::$roleLabels;
        return view('admin.users.create', compact('clinics', 'roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users',
            'password'  => ['required', 'confirmed', Password::min(8)],
            'role'      => 'required|in:' . implode(',', array_keys(User::$roleLabels)),
            'clinic_id' => 'nullable|exists:clinics,id',
            'phone'     => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = $request->boolean('is_active', true);

        $user = User::create($validated);

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'create_user',
            'model_type'  => 'User',
            'model_id'    => $user->id,
            'description' => 'User ' . $user->name . ' dibuat',
            'ip_address'  => $request->ip(),
            'created_at'  => now(),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "User {$user->name} berhasil dibuat.");
    }

    public function edit(User $user)
    {
        $clinics = Clinic::where('is_active', true)->orderBy('name')->get();
        $roles = User::$roleLabels;
        return view('admin.users.edit', compact('user', 'clinics', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password'  => ['nullable', 'confirmed', Password::min(8)],
            'role'      => 'required|in:' . implode(',', array_keys(User::$roleLabels)),
            'clinic_id' => 'nullable|exists:clinics,id',
            'phone'     => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_active'] = $request->boolean('is_active');
        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', "User {$user->name} berhasil diupdate.");
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $user->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }

    public function toggleStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "User {$user->name} berhasil {$status}.");
    }
}
