@extends('layouts.pemilik')

@section('content')

    {{-- NOTIFIKASI --}}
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

        {{-- BUTTON --}}
        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-primary shadow-lg" data-bs-toggle="modal" data-bs-target="#addNewsModals">
                <i class="fa-solid fa-circle-plus"></i> Tambah Berita
            </button>
        </div>

        {{-- TABLE --}}
        <div class="bg-white rounded-3 shadow-sm">

            {{-- HEADER --}}
            <div class="bg-primary text-white px-3 py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-semibold mb-0">Daftar Berita Wisata</h5>

                <div class="d-flex gap-2">
                    <input type="text" id="searchEvent" class="form-control form-control-sm" placeholder="Cari judul...">

                    <button id="resetFilter" class="btn btn-light">
                        <i class="fa-solid fa-rotate"></i>
                    </button>

                    <button id="applyFilter" class="btn btn-light">
                        <i class="fa-solid fa-filter"></i>
                    </button>
                </div>
            </div>

            {{-- CONTENT --}}
            <div class="p-4">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">Foto</th>
                                <th class="text-center">Judul</th>
                                <th class="text-center">Dibuat</th>
                                <th class="text-center">Diubah</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="newsTable">
                            @forelse ($news as $item)
                                <tr>
                                    <td class="text-center">
                                        @if ($item->foto)
                                            <img src="{{ asset($item->foto) }}" width="60" height="45" style="object-fit: cover;"
                                                class="rounded">
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td class="judul">{{ $item->judul }}</td>

                                    <td class="text-center">
                                        {{ $item->created_at?->format('d M Y') }}
                                    </td>

                                    <td class="text-center">
                                        {{ $item->updated_at?->format('d M Y') }}
                                    </td>

                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal"
                                            data-bs-target="#detailNewsModal{{ $item->id }}">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>

                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                            data-bs-target="#editNewsModal{{ $item->id }}">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>

                                        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteNewsModal{{ $item->id }}">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        Belum ada berita
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- FOOTER --}}
            <div class="card-footer">
                <small class="text-muted">
                    Total berita: <b>{{ $news->count() }}</b>
                </small>
            </div>

        </div>
    </div>

    @include('owner.news.add')
    @include('owner.news.detail')
    @include('owner.news.edit')
    @include('owner.news.delete')

@endsection

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            const searchInput = document.getElementById("searchEvent");
            const rows = document.querySelectorAll("#newsTable tr");

            function applySearch() {
                const keyword = searchInput.value.toLowerCase();

                rows.forEach(row => {
                    const title = row.querySelector(".judul")?.textContent.toLowerCase() || "";

                    if (title.includes(keyword)) {
                        row.style.display = "";
                    } else {
                        row.style.display = "none";
                    }
                });
            }

            document.getElementById("applyFilter").addEventListener("click", applySearch);

            document.getElementById("resetFilter").addEventListener("click", function () {
                searchInput.value = "";
                rows.forEach(row => row.style.display = "");
            });

            searchInput.addEventListener("keyup", function (e) {
                if (e.key === "Enter") applySearch();
            });

            // Toast auto hide
            const toast = document.getElementById("successToast");
            if (toast) {
                setTimeout(() => toast.classList.remove("show"), 3000);
            }
        });
    </script>
@endpush