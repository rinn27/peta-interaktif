@foreach($destinations as $destination)
    <div class="modal fade" id="detailDestinationModal{{ $destination->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content mx-auto my-4" style="min-height: 90vh;">

                {{-- HEADER --}}
                <div class="modal-header text-white p-4" style="background: linear-gradient(90deg, #2563eb, #1e40af);">
                    <h5 class="modal-title fw-bold">
                        Detail {{ $destination->name }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                {{-- BODY --}}
                <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                    <div class="row g-4">

                        {{-- LEFT COLUMN --}}
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <h6 class="fw-semibold">Nama Destinasi</h6>
                                <p>{{ $destination->name }}</p>
                            </div>

                            <div class="mb-3">
                                <h6 class="fw-semibold">Kelurahan</h6>
                                <p>{{ $destination->kelurahan->nama_kelurahan ?? '-' }}</p>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <h6 class="fw-semibold">Latitude</h6>
                                    <p>{{ $destination->latitude }}</p>
                                </div>
                                <div class="col-6">
                                    <h6 class="fw-semibold">Longitude</h6>
                                    <p>{{ $destination->longitude }}</p>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <h6 class="fw-semibold">Harga Tiket</h6>
                                    <p>Rp {{ number_format($destination->price, 0, ',', '.') }}</p>
                                </div>
                                <div class="col-6">
                                    <h6 class="fw-semibold">Kategori</h6>
                                    <span class="badge bg-primary">{{ $destination->category }}</span>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <h6 class="fw-semibold">Jam Buka</h6>
                                    <p>{{ date('H:i', strtotime($destination->opening_hours)) }}</p>
                                </div>
                                <div class="col-6">
                                    <h6 class="fw-semibold">Jam Tutup</h6>
                                    <p>{{ date('H:i', strtotime($destination->close_hours)) }}</p>
                                </div>
                            </div>

                            <div class="mb-3">
                                <h6 class="fw-semibold">Fasilitas</h6>
                                @if($destination->fasilitas)
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Tersedia</span>
                                @endif
                            </div>
                        </div>

                        {{-- RIGHT COLUMN --}}
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <h6 class="fw-semibold">Deskripsi</h6>
                                <p>{{ $destination->description }}</p>
                            </div>

                            <div class="mb-3">
                                <h6 class="fw-semibold">Foto Destinasi</h6>
                                <img src="{{ asset($destination->image) }}" class="w-100 rounded-3 shadow"
                                    style="max-height: 300px; object-fit: cover;">
                            </div>

                            <div class="mb-3">
                                <h6 class="fw-semibold">Lokasi Peta</h6>
                                <div id="detailMap{{ $destination->id }}" class="rounded border" style="height: 450px;">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- FOOTER --}}
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>

            </div>
        </div>
    </div>
@endforeach


@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            @foreach($destinations as $destination)
                const modal{{ $destination->id }} = document.getElementById("detailDestinationModal{{ $destination->id }}");

                modal{{ $destination->id }}.addEventListener("shown.bs.modal", function () {
                    const mapId = "detailMap{{ $destination->id }}";
                    const mapEl = document.getElementById(mapId);
                    if (mapEl.dataset.mapInitialized) return;

                    // Ambil data koordinat
                    const lat = parseFloat("{{ $destination->latitude ?? 0 }}") || 1.4406;
                    const lng = parseFloat("{{ $destination->longitude ?? 0 }}") || 125.1282;
                    const category = "{{ strtolower($destination->category ?? 'default') }}";

                    // Inisialisasi peta
                    const map = L.map(mapId).setView([lat, lng], 13);
                    L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors'
                    }).addTo(map);

                    // Ikon berdasarkan kategori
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
                    <div style="font-size:14px;">
                      <b>{{ $destination->name }}</b><br>
                      <span class="text-muted">{{ ucfirst($destination->category) }}</span><br>
                      {{ $destination->address }}
                    </div>
                  `;

                    const marker = L.marker([lat, lng], { icon: selectedIcon }).addTo(map);
                    marker.bindPopup(popupContent).openPopup();

                    // Tandai map sudah dibuat agar tidak duplikat
                    mapEl.dataset.mapInitialized = true;
                });
            @endforeach
      });
    </script>
@endpush