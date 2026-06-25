<!-- Modal Tambah Galeri -->
<div class="modal fade" id="addGaleriModals" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header text-white p-4 rounded-top"
                style="background: linear-gradient(90deg, #2563eb, #1e40af);">
                <h5 class="modal-title">Tambah Foto Galeri</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Body -->
                <div class="modal-body row g-3">
                    {{-- Pilih Wisata --}}
                    <div class="col-12">
                        <label for="destination_id" class="form-label fw-semibold">Nama Tempat Wisata</label>
                        <select id="destination_id" name="destination_id" class="form-select" required>
                            <option value="">-- Pilih Wisata --</option>
                            @foreach ($destinations as $destination)
                                <option value="{{ $destination->id }}">
                                    {{ $destination->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Upload Foto --}}
                    <div class="col-12">
                        <label for="foto" class="form-label fw-semibold">Foto Galeri</label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required>
                        <!-- Preview -->
                        <img id="previewFoto" class="mt-3 rounded shadow-sm d-none" style="max-height:200px;">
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

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const input = document.getElementById('foto');
            const preview = document.getElementById('previewFoto');

            input.addEventListener('change', function () {
                const file = this.files[0];

                if (file) {
                    preview.src = URL.createObjectURL(file);
                    preview.classList.remove('d-none');
                }
            });
        });
    </script>
@endpush