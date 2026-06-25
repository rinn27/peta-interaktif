<!-- Modal Tambah Berita -->
<div class="modal fade" id="addNewsModals" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Header -->
            <div class="modal-header bg-gradient-to-r from-blue-600 to-blue-800 text-white p-4 rounded-top"
                style="background: linear-gradient(90deg, #2563eb, #1e40af);">
                <h5 class="modal-title">Tambah Berita Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Body -->
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label for="judul" class="form-label fw-semibold">Judul Berita</label>
                        <input type="text" class="form-control" id="judul" name="judul"
                            placeholder="Masukkan judul berita..." required>
                    </div>

                    <div class="col-12">
                        <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"
                            placeholder="Tulis deskripsi berita..." required></textarea>
                    </div>

                    <div class="col-12">
                        <label for="foto" class="form-label fw-semibold">Foto Berita</label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>