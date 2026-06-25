<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PengaturanController extends Controller
{
    public function index()
    {
        $admin = Auth::user();
        return view('admin.pengaturan', compact('admin'));
    }

    public function update(Request $request)
    {
        $admin = Auth::user();

        // Validasi input
        $validated = $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:user,email,' . $admin->id,
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password' => 'nullable|min:6|confirmed',
        ]);

        // Update foto profil jika ada file baru
        if ($request->hasFile('profile_photo')) {

            // Hapus foto lama
            if (
                $admin->profile_photo &&
                File::exists(public_path($admin->profile_photo))
            ) {
                File::delete(public_path($admin->profile_photo));
            }

            $photo = $request->file('profile_photo');

            $filename = time() . '_' .
                Str::slug($admin->username) . '.' .
                $photo->getClientOriginalExtension();

            $folderPath = public_path('img/foto-profil/admin');

            if (!File::exists($folderPath)) {
                File::makeDirectory($folderPath, 0755, true);
            }

            $photo->move($folderPath, $filename);

            $admin->profile_photo = 'img/foto-profil/admin/' . $filename;
        }

        // Update nama & email
        $admin->username = $validated['username'];
        $admin->email = $validated['email'];

        // Update password jika diisi
        if (!empty($validated['password'])) {
            $admin->password = Hash::make($validated['password']);
        }

        $admin->save();

        return redirect()->route('admin.pengaturan')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
