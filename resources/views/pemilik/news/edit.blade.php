{{-- resources/views/admin/news/edit.blade.php --}}
@foreach($news as $item)
    <div class="modal fade" id="editNewsModal{{ $item->id }}" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content mx-auto my-4">

                {{-- Modal Header --}}
                <div class="text-white p-4 rounded-top" style="background: linear-gradient(90deg, #2563eb, #1e40af);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Edit Berita: {{ $item->judul }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                </div>

                {{-- Form --}}
                <form action="{{ route('owner.news.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="p-4">
                        <div class="row g-4">

                            {{-- Left Column --}}
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label for="judul{{ $item->id }}" class="form-label fw-semibold">Judul</label>
                                    <input type="text" class="form-control" id="judul{{ $item->id }}" name="judul"
                                        value="{{ $item->judul }}">
                                </div>

                                <div class="mb-3">
                                    <label for="deskripsi{{ $item->id }}" class="form-label fw-semibold">Deskripsi</label>
                                    <textarea class="form-control" id="deskripsi{{ $item->id }}" name="deskripsi"
                                        rows="4">{{ $item->deskripsi }}</textarea>
                                </div>
                            </div>

                            {{-- Right Column --}}
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Foto Berita</label>
                                    <div class="border border-2 border-dashed border-secondary rounded-3 p-4 text-center">
                                        <img id="preview{{ $item->id }}" src="{{ $item->foto ? asset($item->foto) : '' }}"
                                            alt="Foto {{ $item->judul }}" class="mx-auto mb-3 d-block"
                                            style="max-height: 200px;">

                                        <span id="noImageText{{ $item->id }}"
                                            class="text-muted {{ $item->foto ? 'd-none' : '' }}">
                                            Belum ada foto
                                        </span>

                                        <p class="text-muted small mt-2">
                                            Unggah foto baru jika ingin mengganti foto saat ini.
                                        </p>

                                        <input type="file" class="form-control mt-2 fotoInput" name="foto" accept="image/*"
                                            data-id="{{ $item->id }}">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top px-4 pb-3">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endforeach

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            document.querySelectorAll('.fotoInput').forEach(input => {
                input.addEventListener('change', function () {

                    const id = this.dataset.id;
                    const preview = document.getElementById('preview' + id);
                    const text = document.getElementById('noImageText' + id);

                    const file = this.files[0];

                    if (file) {
                        preview.src = URL.createObjectURL(file);
                        preview.style.display = 'block';

                        if (text) text.style.display = 'none';
                    }
                });
            });

        });
    </script>
@endpush