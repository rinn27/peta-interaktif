<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\About;

class TentangController extends Controller
{
    public function index()
    {
        $about = About::first();

        return view('frontend.tentang', compact('about'));
    }
}
