@extends('layouts.frontend')

@section('content')
    <x-header title="Berita Terbaru" subtitle="Temukan update terkini dari seluruh dunia"></x-header>

    <div class="bg-white rounded-3 shadow-sm p-4 mb-4">
        <form id="newsForm" action="{{ route('frontend.news.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-12 d-flex align-items-center justify-content-between flex-wrap gap-2">
                <!-- Kolom pencarian di kiri -->
                <div class="flex-grow-1 me-2">
                    <input type="text" id="newsSearch" name="search" class="form-control" placeholder="Cari berita..."
                        style="width: 100%; max-width: 500px;">
                </div>

                <!-- Tombol di kanan -->
                <div class="d-flex gap-2">
                    <button type="reset" class="btn btn-light border ">
                        <i class="fa-solid fa-rotate"></i>
                    </button>
                    <button type="submit" class="btn btn-primary  ">
                        <i class="fa-solid fa-filter "></i>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="container py-4">
        <div class="row justify-content-center">
            @foreach ($news as $item)
                <div class="col-12 col-md-6 col-lg-4 mb-4">
                    <div class="template-card rounded-3 p-4 shadow-sm h-100 d-flex flex-column">

                        <!-- Gambar Berita -->
                        <div class="position-relative mb-3">
                            <img src="{{ asset('storage/' . $item->foto) }}" class="image-preview w-100 rounded-3"
                                alt="{{ $item->judul }}">
                        </div>

                        <!-- Konten -->
                        <div class="flex-grow-1 d-flex flex-column">
                            <h3 class="fw-bold text-dark mb-2">{{ $item->judul }}</h3>

                            <div class="text-secondary mb-2 small d-flex align-items-center gap-3">
                                <span>
                                    <i class="fa-solid fa-user text-primary me-1"></i>
                                    {{ $item->destination->owner->name ?? 'Dinas Pariwisata' }}
                                </span>
                                @php
                                    \Carbon\Carbon::setLocale('id');
                                @endphp
                                <span>
                                    <i class="fa-solid fa-calendar-days text-danger me-1"></i>
                                    {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('l, d F Y') }}
                                </span>
                            </div>

                            <p class="text-secondary flex-grow-1 mb-3">
                                {{ Str::limit($item->deskripsi, 100) }}
                            </p>

                            <!-- Tombol -->
                            <a href="{{ route('frontend.news.show', $item->judul) }}" class="btn btn-primary mt-auto">Baca
                                Selengkapnya</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection