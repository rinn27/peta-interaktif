<!-- Modal Info Akun -->
@if(session('user_created'))
    <!-- Overlay -->
    <div id="alertOverlay" class="position-fixed top-0 start-0 w-100 h-100"
        style="background: rgba(0,0,0,0.45); z-index: 1050;">
    </div>


    <!-- Alert Card -->
    <div class="position-fixed top-50 start-50 translate-middle shadow-lg rounded-3 bg-white p-4"
        style="z-index: 1055; width: 420px; max-width: 90%;" role="alert">

        <!-- Header -->
        <div class="d-flex align-items-center mb-3">
            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                style="width: 42px; height: 42px;">
                <i class="fa-solid fa-check"></i>
            </div>
            <h5 class="mb-0 fw-bold text-success">Akun Berhasil Dibuat</h5>

            <button type="button" class="btn-close ms-auto" onclick="this.closest('[role=alert]').remove();
                             document.getElementById('alertOverlay').remove();">
            </button>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="text" class="form-control" value="{{ session('created_email') }}" readonly>
        </div>

        <!-- Password + Copy -->
        <div class="mb-2">
            <label class="form-label fw-semibold">Password</label>
            <div class="input-group">
                <input type="text" id="createdPassword" class="form-control" value="{{ session('created_password') }}"
                    readonly>
                <button class="btn btn-outline-secondary" type="button" onclick="navigator.clipboard.writeText(
                            document.getElementById('createdPassword').value
                        )">
                    <i class="fa-regular fa-copy"></i>
                </button>
            </div>
            <small class="text-success d-none" id="copySuccess">
                Password berhasil disalin
            </small>
        </div>

        <hr>

        <!-- Warning -->
        <div class="alert alert-warning py-2 mb-3">
            <small>
                ⚠️ Simpan informasi ini dengan aman.<br>
                Password hanya ditampilkan satu kali.
            </small>
        </div>

        <!-- Footer -->
        <div class="text-end">
            <button class="btn btn-success" onclick="this.closest('[role=alert]').remove();
                             document.getElementById('alertOverlay').remove();">
                Saya Sudah Menyimpan
            </button>
        </div>
    </div>

    <script>
        const copyBtn = document.querySelector('.fa-copy');
        if (copyBtn) {
            copyBtn.parentElement.addEventListener('click', () => {
                document.getElementById('copySuccess').classList.remove('d-none');
                setTimeout(() => {
                    document.getElementById('copySuccess').classList.add('d-none');
                }, 2000);
            });
        }
    </script>
@endif

<!-- Modal Tambah User -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-gradient-to-r from-blue-600 to-blue-800 text-white p-4 rounded-top"
                style="background: linear-gradient(90deg, #2563eb, #1e40af);">
                <h5 class="modal-title">Tambah Pengguna Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.user.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="" disabled selected>Pilih Role</option>
                            <option value="owner">Pengelola</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <!-- Nama Wisata -->
                    <div class="col-md-6">
                        <label class="form-label">Nama Wisata</label>
                        <select name="destination_id" class="form-select">
                            <option value="" disabled selected>Pilih Wisata</option>
                            @foreach($destinations as $destination)
                                <option value="{{ $destination->id }}">
                                    {{ $destination->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>