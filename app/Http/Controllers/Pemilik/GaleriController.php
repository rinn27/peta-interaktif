<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Galeri;
use Illuminate\Support\Facades\File;

class GaleriController extends Controller
{
    public function index()
    {
        $galeri = Galeri::with('destination')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('pemilik.galeri.index', compact('galeri'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|max:2048',
        ]);

        $fotoPath = null;

        if ($request->hasFile('foto')) {

            $foto = $request->file('foto');

            $filename = time() . '_' . uniqid() . '.' .
                $foto->getClientOriginalExtension();

            $folderPath = public_path('img/galeri');

            if (!File::exists($folderPath)) {
                File::makeDirectory($folderPath, 0755, true);
            }

            $foto->move($folderPath, $filename);

            $fotoPath = 'img/galeri/' . $filename;
        }

        Galeri::create([
            'user_id' => auth()->id(),
            'destination_id' => auth()->user()->destination->id,
            'foto' => $fotoPath,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('pemilik.galeri.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }
}
