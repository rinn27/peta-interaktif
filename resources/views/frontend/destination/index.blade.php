@extends('layouts.frontend')

@section('content')

<x-header title="Daftar Tempat Wisata" subtitle="Eksplorasi berbagai wisata alam, budaya, dan bahari di Bitung">
</x-header>

<!-- Filter Section -->
<div class="bg-white rounded-3 shadow-sm p-4 mb-4">
    <form id="destinasiForm" class="row g-3">

        <!-- Pilihan kategori -->
        <div class="col-12 col-md-3">
            <label for="destinasiSelect" class="form-label fw-semibold">Destinasi</label>
            <select id="destinasiSelect" name="category" class="form-select">
                <option value="all">Semua Kategori</option>
                <option value="alam">Alam</option>
                <option value="bahari">Bahari</option>
                <option value="budaya">Budaya</option>
                <option value="buatan">Buatan</option>
                <option value="kuliner">Kuliner</option>
            </select>
        </div>

        <!-- Pilihan kelurahan -->
        <div class="col-12 col-md-3">
            <label for="kelurahanSelect" class="form-label fw-semibold">Kelurahan</label>
            <select id="kelurahanSelect" class="form-select">
                <option value="all">Semua Kelurahan</option>
                @foreach($kelurahan as $item)
                <option value="{{ strtolower($item->nama_kelurahan) }}">
                    {{ $item->nama_kelurahan }}
                </option>
                @endforeach
            </select>
        </div>

        <!-- Input pencarian -->
        <div class="col-12 col-md-6">
            <label class="form-label fw-semibold">Pencarian</label>
            <input type="text" id="searchInput" name="search" class="form-control" placeholder="Cari wisata...">
        </div>

        <!-- Tombol Reset & Terapkan (kiri kosong, kanan tombol) -->
        <div class="col-12 d-flex justify-content-end gap-2 mt-2">
            <button type="reset" class="btn btn-light border">
                <i class="fa-solid fa-rotate me-1"></i> Reset
            </button>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-filter me-1"></i> Terapkan
            </button>
        </div>

    </form>
</div>

<!-- Grid Daftar Wisata -->
<div class="container pb-4">
    <div id="listView" class="row g-3">
        @foreach($destinations as $destination)
        <div class="destination-item col-12 col-md-6 col-lg-4 " data-category="{{ strtolower($destination->category) }}"
            data-kelurahan="{{ strtolower($destination->kelurahan->nama_kelurahan) }}"
            data-name="{{ strtolower($destination->name) }}">

            <div class="template-card rounded-3 p-3 shadow-sm h-100 d-flex flex-column">

                <!-- Gambar -->
                <div class="position-relative mb-3">
                    <img src="{{ asset($destination->image) }}" class="image-preview w-100 rounded-3"
                        alt="{{ $destination->name }}">
                    <span class="position-absolute top-0 end-0 bg-primary text-white px-3 py-1 rounded-pill small m-2">
                        {{ $destination->category }}
                    </span>
                </div>

                <!-- Body -->
                <div class="flex-grow-1">
                    <h5 class="fw-bold text-dark mb-2">{{ $destination->name }}</h5>
                    <p class="text-secondary small mb-2">
                        <i
                            class="fa-solid fa-location-dot text-danger me-2"></i>{{ $destination->kelurahan->nama_kelurahan }}
                    </p>
                    <p class="text-muted small mb-3">{{ Str::limit($destination->description, 70) }}</p>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-secondary small">
                            <i class="fa-solid fa-clock text-primary me-1"></i>
                            {{ date('H:i', strtotime($destination->opening_hours)) }} -
                            {{ date('H:i', strtotime($destination->close_hours)) }}
                        </span>
                        <span class="fw-semibold small">HTM:
                            <span class="text-success">{{ number_format($destination->price, 0, ',', '.') }}</span>
                        </span>
                    </div>

                    <div class="text-end">
                        <a href="{{ route('frontend.destinations.detail', $destination->id) }}"
                            class="btn btn-sm btn-outline-info">
                            <i class="fa-solid fa-eye"></i> Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const kategoriSelect = document.getElementById('destinasiSelect');
    const kelurahanSelect = document.getElementById('kelurahanSelect');
    const searchInput = document.getElementById('searchInput');
    const form = document.getElementById('destinasiForm');
    const items = document.querySelectorAll('.destination-item');

    function applyFilter() {
        const kategori = kategoriSelect.value.toLowerCase();
        const kelurahan = kelurahanSelect.value.toLowerCase();
        const searchText = searchInput.value.trim().toLowerCase();

        items.forEach(item => {
            const itemKategori = item.dataset.category.toLowerCase();
            const itemKelurahan = item.dataset.kelurahan.toLowerCase();
            const itemName = item.dataset.name.toLowerCase();

            const matchKategori = (kategori === 'all' || itemKategori === kategori);
            const matchKelurahan = (kelurahan === 'all' || itemKelurahan === kelurahan);
            const matchSearch = itemName.includes(searchText);

            item.style.display = (matchKategori && matchKelurahan && matchSearch) ?
                '' :
                'none';
        });
    }

    // Submit filter
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        applyFilter();
    });

    // Reset filter
    form.addEventListener('reset', function() {
        setTimeout(() => {
            kategoriSelect.value = 'all';
            kelurahanSelect.value = 'all';
            searchInput.value = '';
            items.forEach(item => item.style.display = '');
        }, 10);
    });
});
</script>

@endpush