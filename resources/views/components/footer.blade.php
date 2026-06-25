<footer class="text-light pt-5 pb-4">
    <div class="container">
        <div class="row">
            <!-- Tentang -->
            <div class="col-md-3 mb-4">
                <h5 class="fw-bold">Tentang Explore Bitung</h5>
                <p class="small">
                    Platform digital untuk menjelajahi destinasi wisata, budaya, dan kuliner Kota Bitung.
                </p>
            </div>

            <!-- Tautan Cepat -->
            <div class="col-md-3 mb-4 text-center">
                <h5 class="fw-bold">Tautan Cepat</h5>
                <ul class="list-unstyled small ">
                    <li><a href="{{ route('frontend.map.index') }}">Peta</a></li>
                    <li><a href="{{ route('frontend.destinations.index') }}">Destinasi</a></li>
                    <li><a href="{{ route('frontend.tentang') }}">Tentang</a></li>
                    <li><a href="{{ route('frontend.galeri') }}">Galeri</a></li>
                </ul>
            </div>

            <!-- Kontak -->
            <div class="col-md-3 mb-4">
                <h5 class="fw-bold">Kontak Kami</h5>
                <ul class="list-unstyled small">
                    <li><i class="fa-solid fa-envelope me-2"></i> info@explorebitung.com</li>
                    <li><i class="fa-solid fa-phone me-2"></i> +62 812 3456 7890</li>
                    <li><i class="fa-solid fa-location-dot me-2"></i> Kota Bitung, Sulawesi Utara</li>
                </ul>
            </div>

            <!-- Mini Map -->
            <div class="col-md-3 mb-4">
                <div id="mini-map"></div>
            </div>
        </div>

        <div class="border-top pt-3 text-center small text-light">
            &copy; 2025 Explore Bitung — Jelajahi Keindahan Alam Nusantara.
        </div>
    </div>
</footer>


@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Inisialisasi mini map
            var miniMap = L.map('mini-map', {
                center: [1.4451034968282812, 125.18057275632884], // Bitung
                zoom: 16,
                zoomControl: false,
                attributionControl: false,
                scrollWheelZoom: false,
                doubleClickZoom: false,
                dragging: false
            });

            // Tambahkan tile layer
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19
            }).addTo(miniMap);

            // 🔹 Koordinat Dinas Pariwisata Kota Bitung
            var dinasPariwisataCoords = [1.4462172325645781, 125.18332069445319]; // Lokasi kantor (perkirakan akurat)

            // Tambahkan marker
            var marker = L.marker(dinasPariwisataCoords).addTo(miniMap);

            // Tambahkan popup ke marker
            marker.bindPopup(`
                            <div class="text-center">
                                <strong>Dinas Pariwisata Kota Bitung</strong><br>
                                Jl. Sam Ratulangi No.45, Bitung Tengah<br>
                                <a href="https://maps.app.goo.gl/J6KAgvWfjD4X3DkN8" target="_blank" class="text-decoration-none text-primary small">
                                    📍 Lihat di Google Maps
                                </a>
                            </div>
                        `).openPopup();
        });
    </script>
@endpush