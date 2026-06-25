@extends('layouts.frontend')

@section('content')

{{-- Header --}}
<x-header title="Tentang Kota Bitung"
    subtitle="Kota Bahari yang kaya akan wisata alam, budaya, dan pesona laut Sulawesi Utara">
</x-header>

{{-- Section Tentang --}}
<div class="container py-4">

    {{-- Tentang Kota --}}
    <div class="bg-white rounded-4 shadow-sm p-4 mb-4">

        <div class="row align-items-center g-4">

            {{-- Gambar --}}
            <div class="col-lg-6">

                <img src="{{ asset($about->image) }}" alt="{{ $about->judul }}"
                    class="img-fluid rounded-4 shadow-sm w-100" style="height: 350px; object-fit: cover;">

            </div>

            {{-- Informasi --}}
            <div class="col-lg-6">

                {{-- Judul --}}
                <h2 class="fw-bold mb-3 text-dark">
                    {{ $about->judul }}
                </h2>

                {{-- Deskripsi 1 --}}
                <p class="text-secondary lh-lg">
                    {{ $about->description }}
                </p>

                {{-- Statistik --}}
                <div class="d-flex flex-wrap gap-3 mt-4">

                    {{-- Statistik 1 --}}
                    <div class="bg-light rounded-3 px-4 py-3 text-center">

                        <h5 class="fw-bold text-primary mb-1">
                            {{ $about->stat_1_value }}
                        </h5>

                        <small class="text-muted">
                            {{ $about->stat_1_title }}
                        </small>

                    </div>

                    {{-- Statistik 2 --}}
                    <div class="bg-light rounded-3 px-4 py-3 text-center">

                        <h5 class="fw-bold text-success mb-1">
                            {{ $about->stat_2_value }}
                        </h5>

                        <small class="text-muted">
                            {{ $about->stat_2_title }}
                        </small>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Keunggulan --}}
    <div class="row g-4 mb-4">

        {{-- Keunggulan 1 --}}
        <div class="col-md-4">

            <div class="bg-white rounded-4 shadow-sm p-4 h-100 text-center">

                <div class="icon-box bg-success bg-opacity-10 text-success mx-auto mb-3">

                    <i class="fa-solid fa-2x"></i>

                </div>

                <h5 class="fw-bold mb-3">
                    {{ $about->advantage_1_title }}
                </h5>

                <p class="text-muted small lh-lg">
                    {{ $about->advantage_1_description }}
                </p>

            </div>

        </div>

        {{-- Keunggulan 2 --}}
        <div class="col-md-4">

            <div class="bg-white rounded-4 shadow-sm p-4 h-100 text-center">

                <div class="icon-box bg-info bg-opacity-10 text-info mx-auto mb-3">

                    <i class="fa-solid fa-2x"></i>

                </div>

                <h5 class="fw-bold mb-3">
                    {{ $about->advantage_2_title }}
                </h5>

                <p class="text-muted small lh-lg">
                    {{ $about->advantage_2_description }}
                </p>

            </div>

        </div>

        {{-- Keunggulan 3 --}}
        <div class="col-md-4">

            <div class="bg-white rounded-4 shadow-sm p-4 h-100 text-center">

                <div class="icon-box bg-warning bg-opacity-10 text-warning mx-auto mb-3">

                    <i class="fa-solid fa-2x"></i>

                </div>

                <h5 class="fw-bold mb-3">
                    {{ $about->advantage_3_title }}
                </h5>

                <p class="text-muted small lh-lg">
                    {{ $about->advantage_3_description }}
                </p>

            </div>

        </div>

    </div>


</div>

@endsection

@push('scripts')

<style>
.icon-box {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.lh-lg {
    line-height: 1.8;
}
</style>

@endpush