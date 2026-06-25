<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use App\Models\Destination;
use App\Models\Kelurahan;
use Illuminate\Support\Str;

class DestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::with('kelurahan')->get();
        $kelurahan = Kelurahan::all();

        $destinationsForMap = $destinations->map(function ($d) {
            return [
                'id' => $d->id,
                'name' => $d->name,
                'description' => $d->description,
                'latitude' => $d->latitude,
                'longitude' => $d->longitude,
                'category' => $d->category,
                'image_url' => asset($d->image),
            ];
        });

        return view('admin.destination.index', [
            'destinations' => $destinations,
            'mapData' => $destinationsForMap,
            'kelurahan' => $kelurahan, // <-- WAJIB dikirim
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'id_kelurahan' => 'required|exists:kelurahan,id',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'price' => 'nullable|integer',
            'category' => 'required|in:Alam,Bahari,Budaya,Buatan,Kuliner',
            'opening_hours' => 'nullable',
            'close_hours' => 'nullable',
            'fasilitas' => 'required|boolean',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'name',
            'id_kelurahan',
            'latitude',
            'longitude',
            'price',
            'category',
            'opening_hours',
            'close_hours',
            'fasilitas',
            'description',
        ]);

        // Upload image
        if ($request->hasFile('image')) {

            $image = $request->file('image');

            $filename = time() . '_' .
                Str::slug($request->name) . '.' .
                $image->getClientOriginalExtension();

            $destinationPath = public_path('img/destinasi');

            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $filename);

            $data['image'] = 'img/destinasi/' . $filename;
        }

        Destination::create($data);

        return redirect()->route('admin.destination.index')
            ->with('success', 'Destinasi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $destinations = Destination::findOrFail($id);
        return view('admin.destination.edit', compact('destinations'));
    }

    public function update(Request $request, $id)
    {
        $destinations = Destination::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'id_kelurahan' => 'required|exists:kelurahan,id',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'price' => 'nullable|integer',
            'category' => 'required|in:Alam,Bahari,Budaya,Buatan,Kuliner',
            'opening_hours' => 'nullable',
            'close_hours' => 'nullable',
            'fasilitas' => 'required|boolean',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'name',
            'id_kelurahan',
            'latitude',
            'longitude',
            'price',
            'category',
            'opening_hours',
            'close_hours',
            'fasilitas',
            'description',
        ]);

        if ($request->hasFile('image')) {

            // Hapus gambar lama
            if (
                $destinations->image &&
                File::exists(public_path($destinations->image))
            ) {
                File::delete(public_path($destinations->image));
            }

            $image = $request->file('image');

            $filename = time() . '_' .
                Str::slug($request->name) . '.' .
                $image->getClientOriginalExtension();

            $destinationPath = public_path('img/destinasi');

            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $filename);

            $data['image'] = 'img/destinasi/' . $filename;
        }

        $destinations->update($data);

        return redirect()->route('admin.destination.index')
            ->with('success', 'Destinasi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        // logika hapus data
        $destinations = Destination::findOrFail($id);

        if (
            $destinations->image &&
            File::exists(public_path($destinations->image))
        ) {
            File::delete(public_path($destinations->image));
        }

        $destinations->delete();

        return redirect()->route('admin.destination.index')
            ->with('success', 'Destinasi berhasil dihapus!');
    }
}
