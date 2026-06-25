<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\About;

class TentangController extends Controller
{
    public function index()
    {
        $about = About::first();

        return view('admin.tentang', compact('about'));
    }

    public function update(Request $request)
    {
        $about = About::first();

        $request->validate([

            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'judul' => 'required',

            'description' => 'required',
        ]);

        // Upload gambar
        if ($request->hasFile('image')) {

            // Hapus gambar lama
            if (
                $about->image &&
                File::exists(public_path($about->image))
            ) {
                File::delete(public_path($about->image));
            }

            $image = $request->file('image');

            $filename = time() . '_tentang.' .
                $image->getClientOriginalExtension();

            $folderPath = public_path('img/tentang');

            if (!File::exists($folderPath)) {
                File::makeDirectory($folderPath, 0755, true);
            }

            $image->move($folderPath, $filename);

            $imagePath = 'img/tentang/' . $filename;

        } else {

            $imagePath = $about->image;
        }

        // Update data
        $about->update([

            'image' => $imagePath,

            'judul' => $request->judul,

            'description' => $request->description,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Data halaman tentang berhasil diperbarui');
    }
}
