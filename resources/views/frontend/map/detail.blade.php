@extends('layouts.frontend')

@section('content')

<main class="container my-5">
    <div class="detail-destinasis col-lg-10 offset-lg-1">
        <div class="row g-4 align-items-start">

            <!-- KIRI : DETAIL DESTINASI -->
            <div class="col-md-6">
                <h2 class="destinations-title fw-bold mb-3">
                    {{ $destination->name }}
                </h2>

                <div class="date-info mb-3 text-muted">
                    <i class="fa-solid fa-location-dot text-danger me-1"></i>
                    {{ $destination->kelurahan->nama_kelurahan ?? 'Tidak ada data kelurahan' }}
                </div>

                <p class="mb-4">{{ $destination->description }}</p>

                <!-- Informasi Tiket -->
                <div class="border-top pt-3 mt-3">
                    <h6 class="fw-semibold mb-1">
                        <i class="fa-solid fa-ticket-alt me-2 text-warning"></i>
                        Informasi Tiket
                    </h6>
                    <p class="mb-0">
                        Tiket Masuk:
                        <span class="fw-bold text-success">
                            Rp {{ number_format($destination->price, 0, ',', '.') }}
                        </span>
                    </p>
                </div>

                <!-- Jam Operasional -->
                <div class="border-top pt-3 mt-3">
                    <h6 class="fw-semibold mb-1">
                        <i class="fa-solid fa-clock me-2 text-warning"></i>
                        Jam Operasional
                    </h6>
                    <p class="mb-0">
                        {{ date('H:i', strtotime($destination->opening_hours)) }} -
                        {{ date('H:i', strtotime($destination->close_hours)) }}
                    </p>
                </div>

                <!-- Fasilitas (BOOLEAN) -->
                <div class="border-top pt-3 mt-3">
                    <h6 class="fw-semibold mb-2">
                        <i class="fa-solid fa-cubes me-2 text-warning"></i>
                        Fasilitas
                    </h6>

                    @if($destination->fasilitas)
                    <p class="text-success fw-semibold mb-0">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        Fasilitas tersedia
                    </p>
                    @else
                    <p class="text-danger fw-semibold mb-0">
                        <i class="fa-solid fa-circle-xmark me-2"></i>
                        Fasilitas tidak tersedia
                    </p>
                    @endif
                </div>

                <!-- Tombol -->
                <div class="mt-4 d-flex gap-3">
                    <a href="{{ route('user.map.index') }}" class="btn btn-outline-secondary">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                    </a>

                    <a href="{{ route('user.map.ruts', $destination->id) }}" class="btn btn-primary">
                        <i class="fa-solid fa-route me-1"></i> Lihat Rute
                    </a>
                </div>
            </div>

            <!-- KANAN : PETA (GANTI FOTO) -->
            <div class="col-md-6">
                <h6 class="fw-semibold mb-3">
                    <i class="fa-solid fa-map-location-dot me-2 text-primary"></i>
                    Peta Lokasi Destinasi
                </h6>
                <div id="map"></div>
            </div>

        </div>
    </div>
</main>

@endsection

@push('scripts')
<style>
.detail-destinasis {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    margin-top: 6rem;
}

.destinations-title {
    border-bottom: 3px solid #44505e;
    padding-bottom: 10px;
}

#map {
    height: 350px;
    width: 100%;
    border-radius: .375rem;
    box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const latitude = {
        {
            $destination - > latitude ?? 0
        }
    };
    const longitude = {
        {
            $destination - > longitude ?? 0
        }
    };
    const category = "{{ strtolower($destination->category ?? 'default') }}";
    const imageUrl = "{{ asset($destination->image) }}";

    const map = L.map("map").setView([latitude, longitude], 13);

    L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: 'Map data © <a href="https://openstreetmap.org">OpenStreetMap</a> contributors',
    }).addTo(map);

    const icons = {
        'bahari': L.icon({
            iconUrl: "{{ asset('img/icon/bahari.png') }}",
            iconSize: [40, 40],
            iconAnchor: [20, 40],
            popupAnchor: [0, -35]
        }),
        'alam': L.icon({
            iconUrl: "{{ asset('img/icon/alam.png') }}",
            iconSize: [40, 40],
            iconAnchor: [20, 40],
            popupAnchor: [0, -35]
        }),
        'budaya': L.icon({
            iconUrl: "{{ asset('img/icon/budaya.png') }}",
            iconSize: [40, 40],
            iconAnchor: [20, 40],
            popupAnchor: [0, -35]
        }),
        'default': L.icon({
            iconUrl: "{{ asset('img/icon/default.png') }}",
            iconSize: [35, 35],
            iconAnchor: [17, 35],
            popupAnchor: [0, -30]
        })
    };

    // Pilih ikon sesuai kategori
    const selectedIcon = icons[category] || icons['default'];

    // Tambahkan marker dengan popup info
    const popupContent = `
                            <div style="font-size:14px; text-align:center;">
                                <b>{{ $destination->name }}</b><br>
                                <img src="${imageUrl}" alt="{{ $destination->name }}" 
                                     style="width:100px; height:70px; object-fit:cover; border-radius:4px; margin:5px 0;"><br>
                                <span class="text-muted">{{ ucfirst($destination->category) }}</span><br>
                                {{ $destination->address }}
                            </div>
                        `;

    const marker = L.marker([latitude, longitude], {
        icon: selectedIcon
    }).addTo(map);
    marker.bindPopup(popupContent).openPopup();
});
</script>
@endpush