@extends('layouts.pemilik')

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
    <div class="bg-primary text-white px-3 py-3 border-bottom">
        <h5 class="fw-semibold mb-0">Galeri Wisata Saya</h5>
    </div>

    <!-- Table -->
    <div class="p-4">
        <div class="table-responsive">
            <table class="table align-middle table-bordered table-hover">
                <thead class="table-light">
                    <tr class="text-center">
                        <th>Foto</th>
                        <th>Nama Tempat Wisata</th>
                        <th>Tanggal Upload</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($galeri as $item)
                    <tr>
                        <td class="text-center">
                            <img src="{{ asset($item->foto) }}" alt="Foto Galeri" class="rounded"
                                style="width: 80px; height: 60px; object-fit: cover;">
                        </td>

                        <td class="text-center">
                            {{ optional($item->destination)->name ?? '-' }}
                        </td>

                        <td class="text-center">
                            {{ $item->created_at?->format('d M Y') ?? '-' }}
                        </td>

                        <td class="text-center">
                            @if ($item->status === 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                            @elseif ($item->status === 'disetujui')
                            <span class="badge bg-succes">Disetujui</span>
                            @else
                            <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            Belum ada foto galeri yang ditambahkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <!-- Header -->
            <div class="modal-header text-white p-4 rounded-top"
                style="background: linear-gradient(90deg, #2563eb, #1e40af);">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <div class="modal-body text-center py-4">
                <i class="fa-solid fa-triangle-exclamation text-warning fs-1 mb-3"></i>
                <p class="fw-semibold fs-5">
                    Apakah Anda yakin ingin menghapus foto ini?
                </p>
            </div>

            <!-- Footer -->
            <div class="modal-footer justify-content-center">
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-danger">
                        Ya, Hapus
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>


{{-- Modal Tambah Galeri --}}
@include('pemilik.galeri.add')
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');

    deleteModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');

        deleteForm.action = `/owner/galeri/${id}`;
    });

    const toastEl = document.getElementById('successToast');
    if (toastEl) {
        setTimeout(() => {
            toastEl.classList.remove('show');
        }, 3000);
    }
});
</script>
@endpush