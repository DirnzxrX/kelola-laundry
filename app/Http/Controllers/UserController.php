<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Outlet;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('outlets')->paginate(15);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $outlets = Outlet::all();
        return view('users.create', compact('outlets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:30|unique:users,username',
            'password' => 'required|string|min:6',
            'id_outlet' => 'nullable|exists:outlets,id',
            'role' => 'required|in:admin,kasir,owner',
        ]);

        User::create($validated);
        return redirect()->route('users.index')->with('success','Pengguna berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        $outlets = Outlet::all();
        return view('users.edit', compact('user','outlets'));
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:30|unique:users,username,'.$user->id,
            'password' => 'nullable|string|min:6',
            'id_outlet' => 'nullable|exists:outlets,id',
            'role' => 'required|in:admin,kasir,owner',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);
        return redirect()->route('users.index')->with('success','Pengguna berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('users.index')->with('success','Pengguna berhasil dihapus');
    }
}

