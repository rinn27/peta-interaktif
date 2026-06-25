<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Galeri;

class GaleriController extends Controller
{
    public function index()
    {
        $galery = Galeri::with(['user', 'destination'])
            ->where('status', 'disetujui')
            ->latest()
            ->get();

        return view('frontend.galeri', compact('galery'));
    }
}
