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

    <div class="setting-card mb-4">
        <h5 class="fw-semibold text-dark mb-4">Pengaturan Akun</h5>

        <form action="{{ route('admin.pengaturan.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Foto Profil -->
            <div class="text-center mb-3">
                <img id="previewImage" src="{{ asset('storage/' . $admin->profile_photo) }}" width="120"
                    class="mb-2 rounded-circle shadow-sm border"><br>

            </div>


            <div class="mb-3">
                <label for="profile_photo" class="form-label fw-semibold text-secondary">Foto Profil</label>
                <input type="file" class="form-control" id="profile_photo" name="profile_photo" accept="image/*">
            </div>

            <!-- Nama -->
            <div class="mb-3">
                <label for="name" class="form-label fw-semibold text-secondary">Nama Pengguna</label>
                <input type="text" id="name" name="username" class="form-control"
                    value="{{ old('username', $admin->username) }}">
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold text-secondary">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $admin->email) }}">
            </div>

            <!-- Password Baru -->
            <div class="mb-3">
                <label for="newPassword" class="form-label fw-semibold text-secondary">Password Baru</label>
                <div class="input-group">
                    <input type="password" id="newPassword" name="password" class="form-control"
                        placeholder="Kosongkan jika tidak ingin mengubah password">
                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="newPassword">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

            <!-- Konfirmasi Password -->
            <div class="mb-3">
                <label for="confirmPassword" class="form-label fw-semibold text-secondary">Konfirmasi Password Baru</label>
                <div class="input-group">
                    <input type="password" id="confirmPassword" name="password_confirmation" class="form-control"
                        placeholder="Ulangi password baru">
                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="confirmPassword">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            // Toggle password
            document.querySelectorAll('.toggle-password').forEach(button => {
                button.addEventListener('click', () => {
                    const targetId = button.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    const icon = button.querySelector('i');

                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.replace('fa-eye', 'fa-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.replace('fa-eye-slash', 'fa-eye');
                    }
                });
            });

            // Preview foto profil
            const inputFoto = document.getElementById('profile_photo');
            if (inputFoto) {
                inputFoto.addEventListener('change', function (event) {
                    const file = event.target.files[0];

                    if (file) {
                        document.getElementById('previewImage').src = URL.createObjectURL(file);
                    }
                });
            }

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