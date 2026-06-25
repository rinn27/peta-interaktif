<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                    ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        $news = $query->latest()->get();

        return view('frontend.news.index', compact('news'));
    }

    public function show($id)
    {
        // 🔥 GANTI destination -> user
        $item = News::with('user')
            ->where('id', $id)
            ->firstOrFail();

        return view('frontend.news.show', compact('item'));
    }
}
