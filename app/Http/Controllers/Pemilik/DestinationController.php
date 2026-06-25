<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\Destination;
use App\Models\Kelurahan;

class DestinationController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Ambil destinasi milik user (one to one)
        $destination = $user->destination()
            ->with('kelurahan')
            ->first();

        // Bungkus ke collection agar @foreach aman
        $destinations = $destination
            ? collect([$destination])
            : collect();

        $kelurahan = Kelurahan::all();

        // Data khusus untuk map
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

        return view('pemilik.destination.index', [
            'destinations' => $destinations,
            'mapData' => $destinationsForMap,
            'kelurahan' => $kelurahan,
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
            'category' => 'nullable|string|max:100',
            'opening_hours' => 'nullable|string|max:100',
            'close_hours' => 'nullable|string|max:100',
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
            'description'
        ]);

        if ($request->hasFile('image')) {

            $image = $request->file('image');

            $filename = time() . '_' .
                Str::slug($request->name) . '.' .
                $image->getClientOriginalExtension();

            $folderPath = public_path('img/destinasi');

            if (!File::exists($folderPath)) {
                File::makeDirectory($folderPath, 0755, true);
            }

            $image->move($folderPath, $filename);

            $data['image'] = 'img/destinasi/' . $filename;
        }

        $user = auth()->user();

        $destination = Destination::create($data);

        $user->destination()->associate($destination);
        $user->save();

        return redirect()->route('pemilik.destination.index')
            ->with('success', 'Destinasi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $destinations = Destination::findOrFail($id);
        return view('pemilik.destination.edit', compact('destinations'));
    }

    public function update(Request $request, $id)
    {
        $destinations = Destination::findOrFail($id);

        // Validasi data input
        $request->validate([
            'name' => 'required|string|max:255',
            'id_kelurahan' => 'required|exists:kelurahan,id',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'price' => 'nullable|integer',
            'category' => 'nullable|string|max:100',
            'opening_hours' => 'nullable|string|max:100',
            'close_hours' => 'nullable|string|max:100',
            'fasilitas' => 'required|boolean',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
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
            'description'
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

            $folderPath = public_path('img/destinasi');

            if (!File::exists($folderPath)) {
                File::makeDirectory($folderPath, 0755, true);
            }

            $image->move($folderPath, $filename);

            $data['image'] = 'img/destinasi/' . $filename;
        }

        $destinations->update($data);

        return redirect()->route('pemilik.destination.index')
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

        return redirect()->route('pemilik.destination.index')
            ->with('success', 'Destinasi berhasil dihapus!');
    }
}
