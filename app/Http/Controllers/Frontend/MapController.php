<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Destination;

class MapController extends Controller
{
    public function index()
    {
        $destinations = Destination::with('kelurahan')
            ->get()
            ->map(function ($d) {
                return [
                    'id' => $d->id,
                    'name' => $d->name,
                    'description' => $d->description,
                    'latitude' => $d->latitude,
                    'longitude' => $d->longitude,
                    'category' => $d->category,
                    'opening_hours' => $d->opening_hours,
                    'price' => $d->price,
                    'image_url' => asset($d->image),

                    // TAMBAHAN
                    'kelurahan' => $d->kelurahan->nama_kelurahan ?? '-',
                ];
            });

        return view('frontend.map.index', compact('destinations'));
    }

    public function detail($id)
    {
        $destination = Destination::where('id', $id)->firstOrFail();
        return view('frontend.map.detail', compact('destination'));
    }

    public function ruts($id)
    {
        $destination = Destination::where('id', $id)->firstOrFail();
        return view('frontend.map.rute', compact('destination'));
    }
}
