<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('unitKerja')->orderBy('name')->get();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $unitKerjaList = UnitKerja::where('aktif', true)->orderBy('nama')->get();
        $roles = ['super_admin', 'admin_unit', 'operator', 'viewer'];

        return view('admin.users.create', compact('unitKerjaList', 'roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email',
            'password'       => 'required|string|min:8|confirmed',
            'role'           => 'required|in:super_admin,admin_unit,operator,viewer',
            'unit_kerja_id'  => 'nullable|exists:unit_kerja,id',
            'status'         => 'required|boolean',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $unitKerjaList = UnitKerja::where('aktif', true)->orderBy('nama')->get();
        $roles = ['super_admin', 'admin_unit', 'operator', 'viewer'];

        return view('admin.users.edit', compact('user', 'unitKerjaList', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password'       => 'nullable|string|min:8|confirmed',
            'role'           => 'required|in:super_admin,admin_unit,operator,viewer',
            'unit_kerja_id'  => 'nullable|exists:unit_kerja,id',
            'status'         => 'required|boolean',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil diperbarui.');
    }
}
