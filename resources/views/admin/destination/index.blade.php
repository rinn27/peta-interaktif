@extends('layouts.admin')

@section('content')

@section('content')

    {{-- 🔥 NOTIFIKASI SUCCESS --}}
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

    <!-- Tombol dan Tab -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div class="btn-group" role="group" aria-label="Tab buttons">
            <button type="button" class="destinasi-tab-button active" onclick="switchDestinationTab('list')">
                <i class="fa-solid fa-list me-2"></i>Daftar Destinasi
            </button>
            <button type="button" class="destinasi-tab-button" onclick="switchDestinationTab('map')">
                <i class="fa-solid fa-map me-2"></i>Peta
            </button>
        </div>
        <button id="addDestinationBtn" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDestinationModal">
            <i class="fa-solid fa-circle-plus me-2"></i>Tambah Destinasi Baru
        </button>
    </div>

    <!-- List View (Table) -->
    <div id="listView" class="bg-white rounded-3 shadow-sm">

        <!-- Header Table + Filter -->
        <div class="bg-primary text-white px-3 py-2 border-bottom">
            <form id="filterForm" class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <!-- Judul -->
                <h6 class="fw-semibold mb-0">
                    Daftar Destinasi Wisata
                </h6>

                <!-- Filter -->
                <div class="d-flex align-items-center gap-2 flex-wrap">

                    <!-- Kategori -->
                    <select id="kategoriSelect" class="form-select form-select-sm py-1"
                        style="width: 120px; font-size: 0.8rem;">
                        <option value="all">Kategori</option>
                        <option value="alam">Alam</option>
                        <option value="bahari">Bahari</option>
                        <option value="budaya">Budaya</option>
                        <option value="buatan">Buatan</option>
                        <option value="kuliner">Kuliner</option>
                    </select>

                    <!-- Kelurahan -->
                    <select id="kelurahanSelect" class="form-select form-select-sm py-1"
                        style="width: 140px; font-size: 0.8rem;">
                        <option value="all">Kelurahan</option>
                        @foreach($kelurahan as $item)
                            <option value="{{ strtolower($item->nama_kelurahan) }}">
                                {{ $item->nama_kelurahan }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Search -->
                    <div class="position-relative">
                        <input type="text" id="searchEvent" class="form-control form-control-sm ps-4"
                            style="width: 180px; font-size: 0.8rem;" placeholder="Cari...">
                        <i class="fa-solid fa-search position-absolute
                                                                                        top-50 start-0 translate-middle-y ms-2 text-muted"
                            style="font-size: 0.75rem;"></i>
                    </div>

                    <!-- Reset -->
                    <button type="reset" id="resetBtn" class="btn btn-light border btn-sm px-2">
                        <i class="fa-solid fa-rotate"></i>
                    </button>

                    <!-- Terapkan -->
                    <button type="submit" class="btn btn-light btn-sm px-2">
                        <i class="fa-solid fa-filter"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Content -->
        <div class="p-4">
            <div class="table-responsive">
                <table class="table align-middle table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama Destinasi</th>
                            <th class="text-center">Kategori</th>
                            <th>Kelurahan</th>
                            <th class="text-center">Jam Operasional</th>
                            <th class="text-center">HTM</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($destinations as $destination)
                            <tr class="destination-item" data-category="{{ strtolower($destination->category) }}"
                                data-name="{{ strtolower($destination->name) }}"
                                data-kelurahan="{{ strtolower($destination->kelurahan->nama_kelurahan) }}">

                                <td class="text-center">{{ $loop->iteration }}</td>

                                <td>
                                    <div class="fw-semibold">{{ $destination->name }}</div>
                                </td>

                                <td class="text-center">
                                    <span class="badge category-badge {{ strtolower($destination->category) }}">
                                        {{ $destination->category }}
                                    </span>
                                </td>


                                <td>{{ $destination->kelurahan->nama_kelurahan }}</td>

                                <td class="text-center">
                                    {{ date('H:i', strtotime($destination->opening_hours)) }} -
                                    {{ date('H:i', strtotime($destination->close_hours)) }}
                                </td>

                                <td class="text-center fw-semibold text-success">
                                    {{ number_format($destination->price, 0, ',', '.') }}
                                </td>

                                <td class="text-center">
                                    <div class="btn-group gap-1">
                                        <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal"
                                            data-bs-target="#detailDestinationModal{{ $destination->id }}">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                            data-bs-target="#editDestinationModal{{ $destination->id }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteDestinationModal{{ $destination->id }}">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                        @if($destinations->count() === 0)
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Belum ada destinasi wisata
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div class="card-footer">
            <small class="text-muted">
                Menampilkan <b>{{ $destinations->count() }}</b> destinasi
            </small>
        </div>
    </div>


    <!-- Map View -->
    <div id="mapView" class="d-none">
        <div class="bg-white rounded-3 shadow p-4">
            <h2 class="h5 fw-semibold mb-4">Peta Lokasi Destinasi Wisata</h2>
            <div id="map" class="w-100"></div>
        </div>
    </div>

    {{-- include modal --}}
    @include('admin.destination.add')
    @include('admin.destination.edit')
    @include('admin.destination.detail')
    @include('admin.destination.delete')
@endsection

@push('scripts')
    <style>
        #map {
            height: 350px;
        }

        .category-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .alam {
            background-color: #198754;
            color: white;
        }

        .bahari {
            background-color: #0d6efd;
            color: white;
        }

        .budaya {
            background-color: #6f42c1;
            color: white;
        }

        .kuliner {
            background-color: #fd7e14;
            color: white;
        }

        .buatan {
            background-color: #dc3545;
            color: white;
        }
    </style>

    <script>
        window.destinations = @json($mapData);

        document.addEventListener('DOMContentLoaded', function () {
            const kategoriSelect = document.getElementById('kategoriSelect');
            const kelurahanSelect = document.getElementById('kelurahanSelect');
            const searchEvent = document.getElementById('searchEvent');
            const resetBtn = document.getElementById('resetBtn');
            const form = document.getElementById('filterForm');
            const items = document.querySelectorAll('.destination-item');

            // Fungsi utama filter
            function applyFilter() {
                const kategori = kategoriSelect.value.toLowerCase();
                const kelurahan = kelurahanSelect.value.toLowerCase();
                const searchText = searchEvent.value.trim().toLowerCase();

                items.forEach(item => {
                    const itemKategori = item.dataset.category.toLowerCase();
                    const itemKelurahan = item.dataset.kelurahan.toLowerCase();
                    const itemName = item.dataset.name.toLowerCase();

                    const matchKategori = (kategori === 'all' || itemKategori === kategori);
                    const matchKelurahan = (kelurahan === 'all' || itemKelurahan === kelurahan);
                    const matchSearch = itemName.includes(searchText);

                    if (matchKategori && matchKelurahan && matchSearch) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                });
            }

            // Tombol "Terapkan"
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                applyFilter();
            });

            // Tombol "Reset"
            resetBtn.addEventListener('click', function () {
                kategoriSelect.value = 'all';
                kelurahanSelect.value = 'all';
                searchEvent.value = '';

                items.forEach(item => item.style.display = '');
            });

            // 🔥 Toast auto hide
            const toastEl = document.getElementById('successToast');
            if (toastEl) {
                setTimeout(() => {
                    toastEl.classList.remove('show');
                }, 3000);
            }
        });
    </script>

@endpush