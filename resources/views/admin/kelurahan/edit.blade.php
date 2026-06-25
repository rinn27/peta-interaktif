@foreach($kelurahan as $item)
    <div class="modal fade" id="editKelurahanModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content mx-auto my-4">

                {{-- Modal Header --}}
                <div class="modal-header bg-gradient-to-r from-blue-600 to-blue-800 text-white p-4 rounded-top"
                    style="background: linear-gradient(90deg, #2563eb, #1e40af);">
                    <h5 class="modal-title">Edit Kelurahan: {{ $item->nama_kelurahan }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                {{-- Form --}}
                <form action="{{ route('admin.kelurahan.update', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="p-4">
                        <div class="mb-3">
                            <label for="nama_kelurahan{{ $item->id }}" class="form-label fw-semibold">
                                Nama Kelurahan
                            </label>
                            <input type="text" class="form-control" id="nama_kelurahan{{ $item->id }}" name="nama_kelurahan"
                                value="{{ $item->nama_kelurahan }}" required>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="d-flex justify-content-end gap-3 mt-3 pt-3 border-top px-4 pb-3">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endforeach