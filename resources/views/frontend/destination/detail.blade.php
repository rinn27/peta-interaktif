@extends('layouts.frontend')

@section('content')
<main class="container my-5">
    <div class="detail-destinasi col-lg-10 offset-lg-1">
        <div class="row g-4 align-items-start">

            <!-- Kolom Kiri -->
            <div class="col-md-6">
                <h2 class="destination-title fw-bold mb-3">{{ $destination->name }}</h2>
                <div class="date-info mb-3">
                    <i class="fa-solid fa-location-dot text-danger me-1"></i>
                    {{ $destination->kelurahan->nama_kelurahan ?? 'Tidak ada data kelurahan' }}
                </div>

                <p class="mb-4">{{ $destination->description }}</p>

                <!-- Informasi Tiket -->
                @if ($destination->category != 'Kuliner')
                <div class="border-top pt-3 mt-3">
                    <h6 class="fw-semibold mb-1">
                        <i class="fa-solid fa-ticket-alt me-2 text-warning"></i>Informasi Tiket
                    </h6>
                    <p class="mb-0">
                        Tiket Masuk:
                        <span class="fw-bold text-success">
                            Rp {{ number_format($destination->price, 0, ',', '.') }}
                        </span>
                    </p>
                </div>
                @endif


                <!-- Jam Operasional -->
                <div class="border-top pt-3 mt-3">
                    <h6 class="fw-semibold mb-1">
                        <i class="fa-solid fa-clock me-2 text-warning"></i>Jam Operasional
                    </h6>
                    <p class="mb-0">
                        {{ date('H:i', strtotime($destination->opening_hours)) }} -
                        {{ date('H:i', strtotime($destination->close_hours)) }}
                    </p>
                </div>

                <!-- Fasilitas -->
                @if ($destination->category != 'Kuliner')
                <div class="border-top pt-3 mt-3">
                    <h6 class="fw-semibold mb-2">
                        <i class="fa-solid fa-cubes me-2 text-warning"></i>Fasilitas
                    </h6>

                    @if($destination->fasilitas)
                    <p class="text-success fw-semibold">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        Fasilitas tersedia
                    </p>
                    @else
                    <p class="text-danger fw-semibold">
                        <i class="fa-solid fa-circle-xmark me-2"></i>
                        Fasilitas tidak tersedia
                    </p>
                    @endif
                </div>
                @endif



                <!-- Tombol Kembali -->
                <div class="mt-4">
                    <a href="{{ route('frontend.destinations.index') }}" class="btn btn-share">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>

            <!-- Kolom Kanan: Foto Utama -->
            <div class="col-md-6 d-flex justify-content-end">
                <img src="{{ asset($destination->image) }}" alt="{{ $destination->name }}" class="destination-image">
            </div>

        </div>
    </div>
</main>
@endsection