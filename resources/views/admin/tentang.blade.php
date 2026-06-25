@extends('layouts.admin')

@section('content')

    {{-- 🔥 TOAST SUCCESS --}}
    @if(session('success'))
        <div class="position-fixed top-0 end-0 p-3" style="z-index:9999">
            <div id="successToast" class="toast align-items-center text-bg-success border-0 show">

                <div class="d-flex">
                    <div class="toast-body">
                        {{ session('success') }}
                    </div>

                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast">
                    </button>
                </div>

            </div>
        </div>
    @endif

    {{-- CARD --}}
    <div class="setting-card mb-4">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h4 class="fw-bold text-dark mb-1">
                    Kelola Halaman Tentang
                </h4>

                <p class="text-muted mb-0">
                    Perbarui informasi halaman Tentang Kota Bitung yang tampil di sisi user
                </p>
            </div>

        </div>

        <form action="{{ route('admin.tentang.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-4 shadow-sm p-4">

                <h5 class="fw-semibold mb-4">
                    Informasi Tentang Kota
                </h5>

                <div class="row g-4">

                    {{-- FOTO --}}
                    <div class="col-lg-4">

                        <div class="text-center">

                            <img id="previewImage"
                                src="{{ $about && $about->image ? asset($about->image) : asset('img/no-image.png') }}"
                                class="img-fluid rounded-4 shadow-sm mb-3" style="height:250px;width:100%;object-fit:cover;">

                        </div>

                        <label class="form-label fw-semibold">
                            Gambar Kota
                        </label>

                        <input type="file" class="form-control" id="imageInput" name="image" accept="image/*">

                    </div>

                    {{-- FORM --}}
                    <div class="col-lg-8">

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Judul
                            </label>

                            <input type="text" class="form-control" name="judul"
                                value="{{ old('judul', $about->judul ?? '') }}">

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Deskripsi
                            </label>

                            <textarea class="form-control" rows="10"
                                name="description">{{ old('description', $about->description ?? '') }}</textarea>

                        </div>

                    </div>

                </div>

            </div>

            <div class="d-flex justify-content-end mt-4">

                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-floppy-disk me-2"></i>
                    Simpan Perubahan
                </button>

            </div>

        </form>
        
    </div>

@endsection

@push('scripts')

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            // Preview Image
            const imageInput = document.getElementById('imageInput');

            if (imageInput) {

                imageInput.addEventListener('change', function (event) {

                    const file = event.target.files[0];

                    if (file) {
                        document.getElementById('previewImage').src =
                            URL.createObjectURL(file);
                    }

                });

            }

            // Toast auto hide
            const toastEl = document.getElementById('successToast');

            if (toastEl) {

                setTimeout(() => {
                    toastEl.classList.remove('show');
                }, 3000);

            }

        });
    </script>

@endpush