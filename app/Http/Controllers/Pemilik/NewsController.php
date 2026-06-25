<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $news = News::where('user_id', $user->id)
            ->latest()
            ->get();

        return view('pemilik.news.index', compact('news'));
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

        News::create($data);

        return redirect()->back()->with('success', 'Berita berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $news = News::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('pemilik.news.edit', compact('news'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $news = News::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Data dasar
        $data = [
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ];

        // Jika upload foto baru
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

            $data['image'] = 'img/berita/' . $filename;
        }

        $news->update($data);

        return redirect()->route('pemilik.news.index')->with('success', 'Berita berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $news = News::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if (
            $news->image &&
            File::exists(public_path($news->image))
        ) {
            File::delete(public_path($news->image));
        }

        $news->delete();

        return redirect()->back()->with('success', 'Berita berhasil dihapus!');
    }
}
