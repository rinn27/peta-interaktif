<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Destination;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        $destinations = Destination::orderBy('name')->get();
        return view('admin.user.index', compact('users', 'destinations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:100',
            'email' => 'required|email|unique:user,email',
            'role' => 'required|in:user,owner,admin',
            'destination_id' => 'nullable|exists:destination,id',
        ]);

        $password = Str::random(10);

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($password),
            'role' => $request->role,
            'destination_id' => $request->destination_id,
        ]);

        // KIRIM KE SESSION
        return redirect()->back()->with([
            'user_created' => true,
            'created_email' => $request->email,
            'created_password' => $password,
        ]);
    }

    public function edit($id)
    {
        $users = User::findOrFail($id);
        return view('admin.user.edit', compact('users'));
    }

    public function update(Request $request, $id)
    {
        $users = User::findOrFail($id);

        $request->validate([
            'username' => 'required|string|max:100',
            'email' => 'required|email|unique:user,email,' . $id,
            'role' => 'required|in:user,owner,admin',
        ]);

        $users->update([
            'username' => $request->username,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        return redirect()->route('admin.user.index')->with('success', 'Pengguna berhasil diperbarui.');
    }


    public function destroy($id)
    {
        $users = User::findOrFail($id);
        $users->delete();

        return redirect()->route('admin.user.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
