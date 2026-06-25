<!-- Modal Tambah Kelurahan -->
<div class="modal fade" id="addKelurahanModals" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header bg-gradient-to-r from-blue-600 to-blue-800 text-white p-4 rounded-top"
                style="background: linear-gradient(90deg, #2563eb, #1e40af);">
                <h5 class="modal-title">Tambah Kelurahan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.kelurahan.store') }}" method="POST">
                @csrf

                <!-- Body -->
                <div class="modal-body">
                    <label for="nama_kelurahan" class="form-label fw-semibold">Nama Kelurahan</label>
                    <input type="text" class="form-control" id="nama_kelurahan" name="nama_kelurahan"
                        placeholder="Masukkan nama kelurahan..." required>
                </div>

                <!-- Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk me-2"></i>Simpan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>