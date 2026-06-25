<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Destination;
use App\Models\Kelurahan;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::query();
        $kelurahan = Kelurahan::all();

        // 🔍 Filter pencarian nama atau alamat
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('address', 'like', '%' . $request->search . '%');
            });
        }

        // 🏝️ Filter berdasarkan kategori
        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        // Ambil data hasil filter
        $destinations = $query->orderBy('name')->get();

        return view('frontend.destination.index', compact('destinations', 'kelurahan'));
    }


    public function detail($id)
    {
        // cari berdasarkan slug
        $destination = Destination::where('id', $id)->firstOrFail();

        return view('frontend.destination.detail', compact('destination'));
    }
}
