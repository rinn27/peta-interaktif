{{-- resources/views/admin/destinations/add.blade.php --}}
<div class="modal fade" id="addDestinationModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content mx-auto my-4" style="min-height: 90vh;">

      {{-- Modal Header --}}
      <div class="modal-header text-white p-4" style="background: linear-gradient(90deg, #2563eb, #1e40af);">
        <h5 class="modal-title fw-bold">Tambah Destinasi Baru</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      {{-- Form --}}
      <form action="{{ route('admin.destination.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- BODY --}}
        <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
          <div class="row g-4">

            {{-- LEFT COLUMN --}}
            <div class="col-lg-6">
              <div class="mb-3">
                <label class="form-label fw-semibold">Nama Destinasi Wisata</label>
                <input type="text" name="name" class="form-control" placeholder="Masukkan nama destinasi">
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Kelurahan</label>
                <select name="id_kelurahan" class="form-select">
                  <option value="" disabled selected>Pilih Kelurahan</option>
                  @foreach ($kelurahan as $kel)
                    <option value="{{ $kel->id }}">{{ $kel->nama_kelurahan }}</option>
                  @endforeach
                </select>
              </div>

              <div class="row g-3 mb-3">
                <div class="col-6">
                  <label class="form-label fw-semibold">Latitude</label>
                  <input type="text" id="latitude" name="latitude" class="form-control">
                </div>
                <div class="col-6">
                  <label class="form-label fw-semibold">Longitude</label>
                  <input type="text" id="longitude" name="longitude" class="form-control">
                </div>
              </div>

              <div class="row g-3 mb-3">
                <div class="col-6">
                  <label class="form-label fw-semibold">Harga Tiket</label>
                  <input type="number" name="price" class="form-control">
                </div>
                <div class="col-6">
                  <label class="form-label fw-semibold">Kategori</label>
                  <select name="category" class="form-select">
                    <option disabled selected>Pilih kategori</option>
                    <option value="Alam">Alam</option>
                    <option value="Bahari">Bahari</option>
                    <option value="Budaya">Budaya</option>
                    <option value="Buatan">Buatan</option>
                    <option value="Kuliner">Kuliner</option>
                  </select>
                </div>
              </div>

              <div class="row g-3 mb-3">
                <div class="col-6">
                  <label class="form-label fw-semibold">Jam Buka</label>
                  <input type="time" name="opening_hours" class="form-control" placeholder="Contoh: 08.00">
                </div>

                <div class="col-6">
                  <label class="form-label fw-semibold">Jam Tutup</label>
                  <input type="time" name="close_hours" class="form-control" placeholder="Contoh: 17.00">
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Fasilitas</label>
                <div class="d-flex gap-4 mt-2">
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="fasilitas" value="1">
                    <label class="form-check-label">Ada</label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="fasilitas" value="0" checked>
                    <label class="form-check-label">Tidak Ada</label>
                  </div>
                </div>
              </div>
            </div>

            {{-- RIGHT COLUMN --}}
            <div class="col-lg-6">
              <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="description" rows="6" class="form-control"></textarea>
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Foto Destinasi</label>

                <div class="border border-2 border-dashed border-secondary rounded-3 p-4 text-center">

                  <img id="imagePreviewAdd" class="mx-auto mb-3 rounded shadow-sm d-none" style="max-height:200px;">

                  <span id="noImageTextAdd" class="text-muted">
                    Belum Ada Foto
                  </span>

                  <p class="text-muted small mt-2">
                    Pilih foto destinasi yang akan ditampilkan.
                  </p>

                  <input type="file" name="image" id="imageUploadAdd" class="form-control" accept="image/*">
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold">Lokasi Peta</label>
                <div id="addMap" class="rounded border" style="height: 450px;"></div>
              </div>
            </div>

          </div>
        </div>

        {{-- FOOTER --}}
        <div class="modal-footer">
          <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save me-2"></i>Simpan Destinasi
          </button>
        </div>

      </form>
    </div>
  </div>
</div>

@push('scripts')

  <script>
    document.addEventListener("DOMContentLoaded", function () {

      const imageInput = document.getElementById("imageUploadAdd");
      const preview = document.getElementById("imagePreviewAdd");
      const noImage = document.getElementById("noImageTextAdd");

      imageInput.addEventListener("change", function () {

        const file = this.files[0];

        if (file) {

          preview.src = URL.createObjectURL(file);
          preview.classList.remove("d-none");

          if (noImage) {
            noImage.style.display = "none";
          }
        }
      });

    });
  </script>
@endpush