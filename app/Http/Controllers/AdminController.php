<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index()
    {
        $admins = User::all();

        return view('admin.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        return redirect()->route('admin.index')
            ->with('success', 'Admin berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $admin = User::findOrFail($id);

        return view('admin.edit', compact('admin'));
    }

    public function update(Request $request, string $id)
    {
        $admin = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($admin->id),
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($admin->id),
            ],
            'password' => 'nullable|string|min:6',
        ]);

        $data = $request->only(['name', 'username', 'email']);

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $admin->update($data);

        return redirect()->route('admin.index')
            ->with('success', 'Data admin berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $admin = User::findOrFail($id);

        if ($admin->id == Auth::id()) {
            return back()->with('error', 'Akun yang sedang digunakan tidak bisa dihapus.');
        }

        $admin->delete();

        return redirect()->route('admin.index')
            ->with('success', 'Admin berhasil dihapus.');
    }
}
