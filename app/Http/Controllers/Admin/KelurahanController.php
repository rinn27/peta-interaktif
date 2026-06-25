<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kelurahan;

class KelurahanController extends Controller
{
    public function index()
    {
        $kelurahan = Kelurahan::all();
        return view('admin.kelurahan.index', compact('kelurahan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelurahan' => 'required|string|max:100',
        ]);

        Kelurahan::create([
            'nama_kelurahan' => $request->nama_kelurahan,
        ]);

        return redirect()->back()->with('success', 'Kelurahan berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kelurahan' => 'required|string|max:255',
        ]);

        $kelurahan = Kelurahan::findOrFail($id);

        $kelurahan->update([
            'nama_kelurahan' => $request->nama_kelurahan,
        ]);

        return redirect()->route('admin.kelurahan.index')->with('success', 'Kelurahan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kelurahan = Kelurahan::findOrFail($id);

        $kelurahan->delete();

        return redirect()->back()->with('success', 'Kelurahan berhasil dihapus!');
    }
}
