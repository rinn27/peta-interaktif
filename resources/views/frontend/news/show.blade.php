@extends('layouts.frontend')

@section('content')
    <!-- Konten Artikel -->
    <main class="container my-5">
        <article class="detail-berita col-lg-10 offset-lg-1">
            <img src="{{asset('storage/' . $item->foto)}}" class="detail-image" alt="Juara Liga Champions">

            <h1 class="article-title fw-bold mb-3">
                {{ $item->judul}}
            </h1>

            <div class="date-info mb-2 text-muted d-flex align-items-center gap-3">
                <span>
                    <i class="fa-solid fa-user text-primary me-1"></i>
                    {{ $item->destination->owner->name ?? 'Dinas Pariwisata' }}
                </span>
                </span>
                @php
                    \Carbon\Carbon::setLocale('id');
                @endphp
                <span>
                    <i class="fa-solid fa-calendar-days text-danger me-1"></i>
                    {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('l, d F Y') }}
                </span>
            </div>

            <div class="article-body">
                {{ $item->deskripsi }}
                <div class="mt-4">
                    <a href="{{ route('frontend.news.index') }}" class="btn btn-share">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </article>
    </main>

@endsection