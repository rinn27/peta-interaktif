<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PengaturanController extends Controller
{
    public function index()
    {
        $owner = Auth::user();
        return view('pemilik.Pengaturan', compact('owner'));
    }

    public function update(Request $request)
    {
        $owner = Auth::user();

        // Validasi input
        $validated = $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:user,email,' . $owner->id,
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'password' => 'nullable|min:6|confirmed',
        ]);

        if ($request->hasFile('profile_photo')) {

            // Hapus foto lama
            if (
                $owner->profile_photo &&
                File::exists(public_path($owner->profile_photo))
            ) {
                File::delete(public_path($owner->profile_photo));
            }

            $photo = $request->file('profile_photo');

            $filename = time() . '_' .
                Str::slug($validated['username']) . '.' .
                $photo->getClientOriginalExtension();

            $folderPath = public_path('img/foto-profil/pemilik');

            if (!File::exists($folderPath)) {
                File::makeDirectory($folderPath, 0755, true);
            }

            $photo->move($folderPath, $filename);

            $owner->profile_photo = 'img/foto-profil/pemilik/' . $filename;
        }

        // Update nama & email
        $owner->username = $validated['username'];
        $owner->email = $validated['email'];

        // Update password jika diisi
        if (!empty($validated['password'])) {
            $owner->password = Hash::make($validated['password']);
        }

        $owner->save();

        return redirect()->route('pemilik.pengaturan')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
