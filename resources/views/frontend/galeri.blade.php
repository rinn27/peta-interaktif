@extends('layouts.frontend')

@section('content')

<x-header title="Galeri Wisata Kota Bitung"
    subtitle="Setiap foto bercerita tentang keajaiban alam dan keramahan masyarakat Bitung. Temukan inspirasi untuk petualanganmu berikutnya di kota bahari yang memikat ini.">
</x-header>

<div class="d-flex justify-content-end mb-4">
    <div class="bg-white rounded-3 shadow-sm p-3">
        <form id="galeriForm" class="d-flex align-items-center flex-wrap gap-3">
            <!-- Dropdown kategori -->
            <div>
                <select id="galeriSelect" name="category" class="form-select" style="min-width: 180px;">
                    <option value="all">Semua Kategori</option>
                    <option value="alam">Alam</option>
                    <option value="bahari">Bahari</option>
                    <option value="budaya">Budaya</option>
                    <option value="buatan">Buatan</option>
                    <option value="kuliner">Kuliner</option>
                </select>
            </div>

            <!-- Tombol -->
            <div class="d-flex gap-2 align-items-end">
                <button type="reset" class="btn btn-light border">
                    <i class="fa-solid fa-rotate"></i>
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-filter"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<div class="container mt-5 mb-4">
    <div class="gallery-grid">
        @foreach ($galery as $items)
        <div class="gallery-item">
            <img src="{{ asset('storage/' . $items->foto) }}" alt="{{ $items->nama_wisata }}">
            <div class="p-2">
                <h5 class="text-center">{{ $items->nama_wisata }}</h5>
                <small class="text-muted">{{ $items->created_at }}</small>
            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection