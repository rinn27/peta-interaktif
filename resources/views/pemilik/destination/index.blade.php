@extends('layouts.pemilik')

@section('content')

    @if(session('success'))
        <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
            <div id="successToast" class="toast align-items-center text-bg-success border-0 show">
                <div class="d-flex">
                    <div class="toast-body">
                        {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        </div>
    @endif

    @foreach ($destinations as $destination)
        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                data-bs-target="#editDestinationModal{{ $destination->id }}">
                <i class="fa-solid fa-pen"></i> Edit
            </button>
        </div>

        <div class="container my-4">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="row g-0">

                    <!-- KIRI -->
                    <div class="col-md-6 p-4">
                        <h2 class="fw-bold mb-3">{{ $destination->name }}</h2>

                        <div class="mb-3">
                            <i class="fa-solid fa-location-dot text-danger me-1"></i>
                            {{ $destination->kelurahan->nama_kelurahan ?? '-' }}
                        </div>

                        <p class="mb-4">{{ $destination->description }}</p>

                        <!-- Tiket -->
                        <div class="border-top pt-3">
                            <h6 class="fw-semibold mb-1">
                                <i class="fa-solid fa-ticket text-warning me-2"></i>
                                Informasi Tiket
                            </h6>
                            <p class="fw-bold text-success">
                                Rp {{ number_format($destination->price, 0, ',', '.') }}
                            </p>
                        </div>

                        <!-- Jam -->
                        <div class="border-top pt-3 mt-3">
                            <h6 class="fw-semibold mb-1">
                                <i class="fa-solid fa-clock text-warning me-2"></i>
                                Jam Operasional
                            </h6>
                            <p>
                                {{ date('H:i', strtotime($destination->opening_hours)) }} -
                                {{ date('H:i', strtotime($destination->close_hours)) }}
                            </p>
                        </div>

                        <!-- Fasilitas -->
                        <div class="border-top pt-3 mt-3">
                            <h6 class="fw-semibold mb-2">
                                <i class="fa-solid fa-cubes text-warning me-2"></i>
                                Fasilitas
                            </h6>

                            @if($destination->fasilitas)
                                <span class="badge bg-success">Fasilitas Tersedia</span>
                            @else
                                <span class="badge bg-secondary">Fasilitas Tidak Tersedia</span>
                            @endif
                        </div>
                    </div>

                    <!-- KANAN -->
                    <div class="col-md-6 p-4">

                        <!-- Gambar -->
                        <div class="mb-3">
                            <img src="{{ asset($destination->image) }}" class="img-fluid rounded-3 shadow-sm w-100"
                                style="max-height: 240px; object-fit: cover;" alt="{{ $destination->name }}">
                        </div>

                        <!-- Peta -->
                        @if($destination->latitude && $destination->longitude)
                            <div id="map-{{ $destination->id }}" class="w-100 rounded-3 border" style="height: 280px;">
                            </div>
                        @else
                            <p class="text-muted">Lokasi peta belum tersedia.</p>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    @endforeach

    @include('pemilik.destination.edit')
@endsection

@push('scripts')

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            @foreach($destinations as $destination)
                @if($destination->latitude && $destination->longitude)

                    const mapId{{ $destination->id }} = "map-{{ $destination->id }}";
                    const mapEl{{ $destination->id }} = document.getElementById(mapId{{ $destination->id }});

                    if (mapEl{{ $destination->id }}.dataset.mapInitialized) return;

                    const lat = {{ $destination->latitude }};
                    const lng = {{ $destination->longitude }};
                    const category = "{{ strtolower($destination->category ?? 'default') }}";

                    const map{{ $destination->id }} = L.map(mapId{{ $destination->id }}, {
                        zoomControl: false
                    }).setView([lat, lng], 14);

                    L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
                        attribution: '&copy; OpenStreetMap contributors'
                    }).addTo(map{{ $destination->id }});

                    // ICON BERDASARKAN KATEGORI
                    const icons = {
                        bahari: L.icon({
                            iconUrl: "{{ asset('img/icon/bahari.png') }}",
                            iconSize: [38, 38],
                            iconAnchor: [19, 38],
                            popupAnchor: [0, -32]
                        }),
                        alam: L.icon({
                            iconUrl: "{{ asset('img/icon/alam.png') }}",
                            iconSize: [38, 38],
                            iconAnchor: [19, 38],
                            popupAnchor: [0, -32]
                        }),
                        budaya: L.icon({
                            iconUrl: "{{ asset('img/icon/budaya.png') }}",
                            iconSize: [38, 38],
                            iconAnchor: [19, 38],
                            popupAnchor: [0, -32]
                        }),
                        default: L.icon({
                            iconUrl: "{{ asset('img/icon/default.png') }}",
                            iconSize: [34, 34],
                            iconAnchor: [17, 34],
                            popupAnchor: [0, -28]
                        }),
                    };

                    const selectedIcon = icons[category] || icons.default;

                    const popupContent = `
                                <div style="font-size:14px">
                                  <strong>{{ $destination->name }}</strong><br>
                                  <span class="text-muted">{{ ucfirst($destination->category) }}</span><br>
                                  {{ $destination->address ?? '' }}
                                </div>
                              `;

                    L.marker([lat, lng], { icon: selectedIcon })
                        .addTo(map{{ $destination->id }})
                        .bindPopup(popupContent);

                    mapEl{{ $destination->id }}.dataset.mapInitialized = true;

                @endif
            @endforeach

          const toastEl = document.getElementById('successToast');
            if (toastEl) {
                setTimeout(() => {
                    toastEl.classList.remove('show');
                }, 3000);
            }

        });
    </script>

@endpush