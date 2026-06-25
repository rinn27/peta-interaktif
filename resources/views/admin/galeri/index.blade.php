@extends('layouts.admin')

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

    <div class="d-flex justify-content-end mb-3">
        <button class="btn btn-primary d-flex align-items-center gap-2 shadow-lg" data-bs-toggle="modal"
            data-bs-target="#addGaleriModals">
            <i class="fa-solid fa-circle-plus"></i> Tambah Foto
        </button>
    </div>

    <div class="bg-white rounded-3 shadow-sm">
        <!-- Header -->
        <div class="bg-primary text-white px-3 py-3 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="fw-semibold mb-0">Daftar Galeri Wisata</h5>
            <div class="d-flex align-items-center gap-2">
                <select class="form-select form-select-sm me-2" style="max-width: 150px;">
                    <option>Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="ditolak">Ditolak</option>
                </select>
                <div class="position-relative flex-grow-1" style="max-width: 150px;">
                    <input type="text" class="form-control form-control-sm ps-4" placeholder="Cari nama wisata...">
                    <i class="fa-solid fa-search position-absolute top-50 start-0 translate-middle-y ms-2 text-muted"></i>
                </div>
                <button type="reset" class="btn btn-light border">
                    <i class="fa-solid fa-rotate"></i>
                </button>
                <button type="submit" class="btn btn-light">
                    <i class="fa-solid fa-filter"></i>
                </button>
            </div>
        </div>

        <!-- Table Content -->
        <div class="p-4">
            <div class="table-responsive">
                <table class="table align-middle table-bordered table-hover">
                    <thead class="table-light">
                        <tr class="border-bottom text-center">
                            <th>Foto</th>
                            <th>Nama Tempat Wisata</th>
                            <th>Pengupload</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($galeri as $item)
                            <tr class="border-bottom">
                                <td class="text-center">
                                    <img src="{{ asset($item->foto) }}" alt="{{ $item->nama_wisata }}" class="rounded"
                                        style="width: 80px; height: 60px; object-fit: cover;">
                                </td>
                                <td class="text-center">{{ $item->destination->name }}</td>
                                <td class="text-center">{{ $item->user->username ?? '-' }}</td>
                                <td class="text-center">
                                    @if ($item->status === 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif ($item->status === 'disetujui')
                                        <span class="badge bg-success">Disetujui</span>
                                    @else
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($item->status === 'pending')
                                        <button type="button" class="btn btn-success btn-sm me-1" data-bs-toggle="modal"
                                            data-bs-target="#confirmModal" data-id="{{ $item->id }}" data-status="disetujui">
                                            <i class="fa-solid fa-check"></i> Terima
                                        </button>

                                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#confirmModal" data-id="{{ $item->id }}" data-status="ditolak">
                                            <i class="fa-solid fa-xmark"></i> Tolak
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal" data-id="{{ $item->id }}">
                                            <i class="fa-solid fa-trash"></i> Hapus
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Tidak ada data galeri ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer Pagination -->

    </div>

    <!-- Modal Konfirmasi Terima / Tolak -->
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="confirmModalLabel">Konfirmasi Aksi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="fa-solid fa-circle-exclamation text-warning fs-1 mb-3"></i>
                    <p id="confirmMessage" class="fw-semibold fs-5"></p>
                </div>
                <div class="modal-footer justify-content-center">
                    <form id="confirmForm" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" id="confirmStatus">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Ya, Lanjutkan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header text-white p-4 rounded-top"
                    style="background: linear-gradient(90deg, #2563eb, #1e40af);">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="fa-solid fa-triangle-exclamation text-warning fs-1 mb-3"></i>
                    <p class="fw-semibold fs-5">Apakah Anda yakin ingin menghapus galeri ini?</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('admin.galeri.add')
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // ===== HEADER FILTER =====
            const statusSelect = document.querySelector('select.form-select');
            const searchInput = document.querySelector('input[placeholder*="Cari"]');
            const applyBtn = document.querySelector('button[type="submit"]'); // tombol Terapkan
            const resetBtn = document.querySelector('button[type="reset"]'); // tombol Reset
            const tableRows = document.querySelectorAll('tbody tr');

            function filterTable() {
                const selectedStatus = statusSelect.value.toLowerCase();
                const searchText = searchInput.value.toLowerCase();

                tableRows.forEach(row => {
                    const statusCell = row.querySelector('td:nth-child(4) span')?.textContent.toLowerCase() || '';
                    const wisataCell = row.querySelector('td:nth-child(2)')?.textContent.toLowerCase() || '';

                    const matchesStatus = selectedStatus === "semua status" || statusCell.includes(selectedStatus);
                    const matchesSearch = wisataCell.includes(searchText);

                    row.style.display = (matchesStatus && matchesSearch) ? '' : 'none';
                });
            }

            function resetFilters() {
                statusSelect.value = "Semua Status";
                searchInput.value = "";
                tableRows.forEach(row => row.style.display = '');
            }

            applyBtn.addEventListener('click', filterTable);
            resetBtn.addEventListener('click', resetFilters);

            searchInput.addEventListener('keydown', function (e) {
                if (e.key === "Enter") {
                    e.preventDefault();
                    filterTable();
                }
            });

            // ===== MODAL KONFIRMASI TERIMA/TOLAK =====
            const confirmModal = document.getElementById('confirmModal');
            const confirmForm = document.getElementById('confirmForm');
            const confirmMessage = document.getElementById('confirmMessage');
            const confirmStatus = document.getElementById('confirmStatus');

            const deleteModal = document.getElementById('deleteModal');
            const deleteForm = document.getElementById('deleteForm');

            confirmModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const id = button.getAttribute('data-id');
                const status = button.getAttribute('data-status');

                confirmForm.action = `/admin/galeri/${id}/update-status`;
                confirmStatus.value = status;

                confirmMessage.textContent = status === 'disetujui'
                    ? "Apakah Anda yakin ingin MENERIMA galeri ini?"
                    : "Apakah Anda yakin ingin MENOLAK galeri ini?";
            });

            deleteModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const id = button.getAttribute('data-id');
                deleteForm.action = `/admin/galeri/${id}`;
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