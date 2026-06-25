@extends ('layouts.admin')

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

    <div class="container py-4">
        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-primary d-flex align-items-center gap-2 shadow-lg" data-bs-toggle="modal"
                data-bs-target="#addKelurahanModals">
                <i class="fa-solid fa-circle-plus"></i> Tambah Kelurahan
            </button>
        </div>

        <div class="bg-white rounded-3 shadow-sm">
            <!-- Header -->
            <div class="bg-primary text-white px-3 py-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-semibold mb-0">Daftar Berita Wisata</h5>
                <div class="d-flex align-items-center gap-2">
                    <div class="position-relative flex-grow-1" style="max-width: 180px;">
                        <input type="text" id="searchInput" class="form-control form-control-sm ps-4"
                            placeholder="Cari nama kelurahan...">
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
                                <th class="text-center">NO</th>
                                <th class="text-center">Nama Kelurahan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kelurahan as $item)
                                <tr class="border-bottom">
                                    <td class="text-center">{{ $item->id }}</td>
                                    <td class="text-center">{{ $item->nama_kelurahan }}</td>
                                    <td class="text-center">
                                        <div class="btn-group gap-1" role="group" aria-label="Aksi Kelurahan">
                                            <!-- Tombol Edit -->
                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                                data-bs-target="#editKelurahanModal{{ $item->id }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>

                                            <!-- Tombol Hapus -->
                                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                                data-bs-target="#deleteKelurahanModal{{ $item->id }}">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">Belum ada kelurahan yang ditambahkan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Footer -->
            <div class="card-footer d-flex justify-content-between align-items-center">
                <small class="text-muted">Menampilkan <b>{{ $kelurahan->count() }}</b> kelurahan</small>
            </div>
        </div>
    </div>

    @include('admin.kelurahan.add')
    @include('admin.kelurahan.edit')
    @include('admin.kelurahan.delete')

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', Function() {
            // 🔥 Toast auto hide
            const toastEl = document.getElementById('successToast');
            if(toastEl) {
                setTimeout(() => {
                    toastEl.classList.remove('show');
                }, 3000);
            }
        });
    </script>
@endpush