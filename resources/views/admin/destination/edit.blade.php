@foreach($destinations as $destination)
    <div class="modal fade" id="editDestinationModal{{ $destination->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content mx-auto my-4" style="min-height: 90vh;">

                {{-- HEADER --}}
                <div class="modal-header text-white p-4" style="background: linear-gradient(90deg, #2563eb, #1e40af);">
                    <h5 class="modal-title fw-bold">
                        Edit {{ $destination->name }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                {{-- FORM --}}
                <form action="{{ route('admin.destination.update', $destination->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- BODY (SCROLLABLE) --}}
                    <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                        <div class="row g-4">

                            {{-- LEFT COLUMN --}}
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nama Destinasi</label>
                                    <input type="text" name="name" class="form-control" value="{{ $destination->name }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Kelurahan</label>
                                    <select name="id_kelurahan" class="form-select">
                                        @foreach($kelurahan as $kel)
                                            <option value="{{ $kel->id }}" {{ $destination->id_kelurahan == $kel->id ? 'selected' : '' }}>
                                                {{ $kel->nama_kelurahan }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-6">
                                        <label class="form-label fw-semibold">Latitude</label>
                                        <input type="text" id="latitudeInput{{ $destination->id }}" name="latitude"
                                            class="form-control" value="{{ $destination->latitude }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-semibold">Longitude</label>
                                        <input type="text" id="longitudeInput{{ $destination->id }}" name="longitude"
                                            class="form-control" value="{{ $destination->longitude }}">
                                    </div>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-6">
                                        <label class="form-label fw-semibold">Harga Tiket</label>
                                        <input type="number" name="price" class="form-control"
                                            value="{{ preg_replace('/[^0-9]/', '', $destination->price) }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-semibold">Kategori</label>
                                        <select id="category{{ $destination->id }}" name="category" class="form-select">
                                            <option value="Alam" {{ $destination->category == 'Alam' ? 'selected' : '' }}>Alam
                                            </option>
                                            <option value="Bahari" {{ $destination->category == 'Bahari' ? 'selected' : '' }}>
                                                Bahari</option>
                                            <option value="Budaya" {{ $destination->category == 'Budaya' ? 'selected' : '' }}>
                                                Budaya</option>
                                            <option value="Buatan" {{ $destination->category == 'Buatan' ? 'selected' : '' }}>
                                                Buatan</option>
                                            <option value="Kuliner" {{ $destination->category == 'Kuliner' ? 'selected' : '' }}>Kuliner</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-6">
                                        <label class="form-label fw-semibold">Jam Buka</label>
                                        <input type="time" name="opening_hours" class="form-control"
                                            value="{{ $destination->opening_hours }}">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-semibold">Jam Tutup</label>
                                        <input type="time" name="close_hours" class="form-control"
                                            value="{{ $destination->close_hours }}">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Fasilitas</label>

                                    <div class="d-flex gap-4 mt-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="fasilitas"
                                                id="fasilitasAda{{ $destination->id }}" value="1" {{ $destination->fasilitas == 1 ? 'checked' : '' }}>
                                            <label class="form-check-label" for="fasilitasAda{{ $destination->id }}">
                                                Ada
                                            </label>
                                        </div>

                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="fasilitas"
                                                id="fasilitasTidak{{ $destination->id }}" value="0" {{ $destination->fasilitas == 0 ? 'checked' : '' }}>
                                            <label class="form-check-label" for="fasilitasTidak{{ $destination->id }}">
                                                Tidak Ada
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- RIGHT COLUMN --}}
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Deskripsi</label>
                                    <textarea name="description" rows="6"
                                        class="form-control">{{ $destination->description }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Foto Destinasi</label>
                                    <div class="border border-2 border-dashed border-secondary rounded-3 p-4 text-center">
                                        <img id="preview{{ $destination->id }}" src="{{ asset($destination->image) }}"
                                            class="mx-auto mb-3 rounded shadow-sm" style="max-height:200px;">

                                        <span id="noImageText{{ $destination->id }}"
                                            class="text-muted {{ $destination->image ? 'd-none' : '' }}">
                                            Belum Ada Foto
                                        </span>

                                        <p class="text-muted small mt-2">
                                            Unggah foto baru jika ingin mengganti foto saat ini.
                                        </p>

                                        <input type="file" name="image" class="form-control imageInput"
                                            data-id="{{ $destination->id }}" accept="image/*">

                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Lokasi Peta</label>
                                    <div id="editMap{{ $destination->id }}" class="rounded border" style="height: 450px;">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- FOOTER --}}
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Destinasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach


@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            @foreach($destinations as $destination)
                const modalEl{{ $destination->id }} = document.getElementById("editDestinationModal{{ $destination->id }}");

                modalEl{{ $destination->id }}.addEventListener("shown.bs.modal", function () {
                    const mapId = "editMap{{ $destination->id }}";
                    const mapContainer = document.getElementById(mapId);
                    if (mapContainer.dataset.mapInitialized) return;

                    // Input elemen
                    const latInput = document.getElementById("latitudeInput{{ $destination->id }}");
                    const lngInput = document.getElementById("longitudeInput{{ $destination->id }}");
                    const categorySelect = document.getElementById("category{{ $destination->id }}");

                    // Default koordinat Bitung
                    let lat = parseFloat(latInput.value) || 1.4406;
                    let lng = parseFloat(lngInput.value) || 125.1282;

                    // Inisialisasi Map
                    const map = L.map(mapId).setView([lat, lng], 13);
                    L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors'
                    }).addTo(map);

                    // Kumpulan ikon berdasarkan kategori
                    const icons = {
                        "Bahari": L.icon({
                            iconUrl: "{{ asset('img/icon/bahari.png') }}",
                            iconSize: [40, 40],
                            iconAnchor: [20, 40],
                            popupAnchor: [0, -35]
                        }),
                        "Alam": L.icon({
                            iconUrl: "{{ asset('img/icon/alam.png') }}",
                            iconSize: [40, 40],
                            iconAnchor: [20, 40],
                            popupAnchor: [0, -35]
                        }),
                        "Budaya": L.icon({
                            iconUrl: "{{ asset('img/icon/budaya.png') }}",
                            iconSize: [40, 40],
                            iconAnchor: [20, 40],
                            popupAnchor: [0, -35]
                        }),
                        "Default": L.icon({
                            iconUrl: "{{ asset('img/icon/default.png') }}",
                            iconSize: [40, 40],
                            iconAnchor: [20, 40],
                            popupAnchor: [0, -35]
                        })
                    };

                    // Tentukan ikon awal berdasarkan kategori
                    const selectedCategory = categorySelect.value || "Default";
                    let marker = L.marker([lat, lng], {
                        draggable: true,
                        icon: icons[selectedCategory] || icons["Default"]
                    }).addTo(map);

                    marker.bindPopup("<b>{{ $destination->name }}</b>").openPopup();

                    // Saat marker digeser
                    marker.on("dragend", function () {
                        const pos = marker.getLatLng();
                        latInput.value = pos.lat.toFixed(6);
                        lngInput.value = pos.lng.toFixed(6);
                        marker.setPopupContent(`<b>{{ $destination->name }}</b><br>Lat: ${pos.lat.toFixed(6)}, Lng: ${pos.lng.toFixed(6)}`);
                    });

                    // Saat user ubah input manual
                    function updateMarker() {
                        const newLat = parseFloat(latInput.value);
                        const newLng = parseFloat(lngInput.value);
                        if (!isNaN(newLat) && !isNaN(newLng)) {
                            marker.setLatLng([newLat, newLng]);
                            map.setView([newLat, newLng]);
                        }
                    }
                    latInput.addEventListener("change", updateMarker);
                    lngInput.addEventListener("change", updateMarker);

                    // Saat kategori berubah → ganti ikon marker
                    categorySelect.addEventListener("change", function () {
                        const newCategory = categorySelect.value;
                        const newIcon = icons[newCategory] || icons["Default"];
                        marker.setIcon(newIcon);
                    });

                    // Tandai peta sudah dibuat
                    mapContainer.dataset.mapInitialized = true;
                });
            @endforeach

            document.querySelectorAll('.imageInput').forEach(input => {
                input.addEventListener('change', function () {

                    const id = this.dataset.id;
                    const preview = document.getElementById('preview' + id);
                    const text = document.getElementById('noImageText' + id);

                    const file = this.files[0];

                    if (file) {
                        preview.src = URL.createObjectURL(file);
                        preview.style.display = 'block';

                        if (text) text.style.display = 'none';
                    }
                });
            });
        });
    </script>
@endpush