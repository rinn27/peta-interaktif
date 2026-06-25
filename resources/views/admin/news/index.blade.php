@extends('layouts.admin')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-primary d-flex align-items-center gap-2 shadow-lg" data-bs-toggle="modal"
                data-bs-target="#addNewsModals">
                <i class="fa-solid fa-circle-plus"></i> Tambah Berita
            </button>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-3 shadow-sm">
            <!-- Header -->
            <div class="bg-primary text-white px-3 py-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-semibold mb-0">Daftar Berita Wisata</h5>
                <div class="d-flex align-items-center gap-2">
                    <select id="roleFilter" class="form-select form-select-sm me-2" style="max-width: 150px;">
                        <option value="semua">Semua Pembuat</option>
                        <option value="admin">Admin</option>
                        <option value="owner">Owner</option>
                    </select>
                    <div class="position-relative flex-grow-1" style="max-width: 180px;">
                        <input type="text" id="searchInput" class="form-control form-control-sm ps-4"
                            placeholder="Cari judul atau pembuat...">
                        <i
                            class="fa-solid fa-search position-absolute top-50 start-0 translate-middle-y ms-2 text-muted"></i>
                    </div>
                    <button type="reset" id="resetBtn" class="btn btn-light border">
                        <i class="fa-solid fa-rotate"></i>
                    </button>
                    <button type="button" id="applyBtn" class="btn btn-light">
                        <i class="fa-solid fa-filter"></i>
                    </button>
                </div>
            </div>

            <!-- Content -->
            <div class="p-4">
                <div class="table-responsive">
                    <table class="table align-middle table-bordered table-hover">
                        <thead class="table-light">
                            <tr class="border-bottom">
                                <th class="text-center">Foto</th>
                                <th class="text-center">Judul</th>
                                <th class="text-center">Pembuat</th>
                                <th class="text-center">Tempat Wisata</th>
                                <th class="text-center">Dibuat</th>
                                <th class="text-center">Diubah</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($news as $item)
                                @php
                                    $isAdmin = strtolower(optional($item->user)->role ?? '') === 'admin';
                                @endphp
                                <tr class="border-bottom">
                                    <td>
                                        @if ($item->foto)
                                            <img src="{{ asset($item->foto) }}" alt="Foto berita" class="rounded"
                                                width="60" height="45" style="object-fit: cover;">
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
    User ID: {{ $item->user_id }} <br>
    Role: {{ optional($item->user)->role }} <br>
    IsAdmin: {{ $isAdmin ? 'YA' : 'TIDAK' }}
</td>
                                    <td class="fw-semibold text-start">{{ $item->judul }}</td>
                                    <td class="text-center">{{ optional($item->user)->role ?? '-' }}</td>
                                    <td class="text-center">
                                        {{ optional(optional($item->user)->destination)->name ?? '-' }}
                                    </td>
                                    <td>{{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}</td>
                                    <td>{{ $item->updated_at ? $item->updated_at->format('d M Y') : '-' }}</td>
                                    <td class="text-end">
                                        <div class="btn-group gap-1" role="group" aria-label="Aksi Berita">
                                            <!-- Tombol Detail -->
                                            <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal"
                                                data-bs-target="#detailNewsModal{{ $item->id }}">
                                                <i class="fa-solid fa-eye"></i>
                                            </button>

                                            @if($isAdmin)
                                                <!-- Tombol Edit -->
                                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                                    data-bs-target="#editNewsModal{{ $item->id }}">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                            @endif

                                            <!-- Tombol Hapus -->
                                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                                data-bs-target="#deleteNewsModal{{ $item->id }}">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">Belum ada berita ditambahkan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Footer -->
            <div class="card-footer d-flex justify-content-between align-items-center">
                <small class="text-muted">Menampilkan <b>{{ $news->count() }}</b> berita</small>
            </div>
        </div>
    </div>

    @include('admin.news.add')
    @include('admin.news.detail')
    @include('admin.news.edit')
    @include('admin.news.delete')
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const roleSelect = document.querySelector('#roleFilter');
            const searchInput = document.querySelector('#searchInput');
            const applyBtn = document.querySelector('#applyBtn');
            const resetBtn = document.querySelector('#resetBtn');
            const tableRows = document.querySelectorAll('tbody tr');

            function filterTable() {
                const selectedRole = roleSelect.value.toLowerCase();
                const searchText = searchInput.value.toLowerCase();

                tableRows.forEach(row => {
                    const titleCell = row.querySelector('td:nth-child(2)')?.textContent.toLowerCase() || '';
                    const creatorCell = row.querySelector('td:nth-child(3)')?.textContent.toLowerCase() || '';

                    // Tentukan "role" berdasarkan isi kolom pembuat
                    const roleType = creatorCell === 'admin' ? 'admin' : 'owner';

                    const matchesRole = selectedRole === 'semua' || roleType === selectedRole;
                    const matchesSearch = titleCell.includes(searchText) || creatorCell.includes(searchText);

                    row.style.display = (matchesRole && matchesSearch) ? '' : 'none';
                });
            }

            function resetFilters() {
                roleSelect.value = 'semua';
                searchInput.value = '';
                tableRows.forEach(row => row.style.display = '');
            }

            applyBtn.addEventListener('click', filterTable);
            resetBtn.addEventListener('click', resetFilters);

            searchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    filterTable();
                }
            });
        });
    </script>
@endpush