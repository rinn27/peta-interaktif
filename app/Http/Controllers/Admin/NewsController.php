<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with('user')->latest()->get();
        return view('admin.news.index', compact('news'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'judul',
            'deskripsi',
            'foto'
        ]);

        // Upload foto jika ada
        if ($request->hasFile('foto')) {

            $file = $request->file('foto');

            $filename = time() . '_' .
                Str::slug($request->name) . '.' .
                $file->getClientOriginalExtension();

            $newsPath = public_path('img/berita');

            if (!File::exists($newsPath)) {
                File::makeDirectory($newsPath, 0755, true);
            }
            
            $file->move($newsPath, $filename);

            $data['foto'] = 'img/berita/' . $filename;
        }

        // Simpan ke database
        News::create($data);

        return redirect()->back()->with('success', 'Berita berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $news = News::findOrFail($id);

        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'judul',
            'deskripsi',
            'foto'
        ]);
        
        $data['user_id'] = Auth::id();

        if ($request->hasFile('foto')) {
            // Hapus gambar lama
            if (
                $news->foto &&
                File::exists(public_path($news->foto))
            ) {
                File::delete(public_path($news->foto));
            }

            $file = $request->file('foto');

            $filename = time() . '_' .
                Str::slug($request->name) . '.' .
                $file->getClientOriginalExtension();

            $newsPath = public_path('img/berita');

            if (!File::exists($newsPath)) {
                File::makeDirectory($newsPath, 0755, true);
            }

            $file->move($newsPath, $filename);

            $data['foto'] = 'img/berita/' . $filename;
        }

        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);

        if (
            $news->image &&
            File::exists(public_path($news->foto))
        ) {
            File::delete(public_path($news->foto));
        }

        $news->delete();

        return redirect()->back()->with('success', 'Berita berhasil dihapus!');
    }
}
