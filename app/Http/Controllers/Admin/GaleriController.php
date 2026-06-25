<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Galeri;
use App\Models\Destination;
use App\Models\User;

class GaleriController extends Controller
{
    public function index()
    {
        $galeri = Galeri::latest()->get();
        $user = User::all();
        $destinations = Destination::all();

        return view('admin.galeri.index', compact('galeri', 'user', 'destinations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'destination_id' => 'required|exists:destination,id',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $fotoPath = null;

        if ($request->hasFile('foto')) {

            $foto = $request->file('foto');

            $filename = time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();

            $folderPath = public_path('img/galeri');

            if (!File::exists($folderPath)) {
                File::makeDirectory($folderPath, 0755, true);
            }

            $foto->move($folderPath, $filename);

            $fotoPath = 'img/galeri/' . $filename;
        }

        Galeri::create([
            'destination_id' => $request->destination_id,
            'foto' => $fotoPath,
            'user_id' => Auth::id(),
            'status' => 'disetujui',       // Default status
        ]);

        return redirect()->back()->with('success', 'Foto berhasil ditambahkan.');
    }

    public function updateStatus(Request $request, $id)
    {
        $galeri = Galeri::findOrFail($id);
        $galeri->status = $request->status;
        $galeri->save();

        return redirect()->route('admin.galeri.index')->with('success', 'Status berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);

        if (
            $galeri->foto &&
            File::exists(public_path($galeri->foto))
        ) {
            File::delete(public_path($galeri->foto));
        }

        $galeri->delete();

        return redirect()->back()->with('success', 'Foto berhasil dihapus.');
    }
}
