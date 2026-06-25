@foreach ($news as $item)
    <div class="modal fade" id="deleteNewsModal{{ $item->id }}" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <!-- Header -->
                <div class="text-white p-4 rounded-top" style="background: linear-gradient(90deg, #2563eb, #1e40af);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">
                            <i class="fas fa-exclamation-triangle me-2"></i> Hapus Berita
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                </div>

                <!-- Body -->
                <div class="modal-body">
                    <p>
                        Apakah Anda yakin ingin menghapus berita
                        <strong>{{ $item->judul }}</strong>?
                    </p>
                </div>

                <!-- Footer -->
                <div class="modal-footer">
                    <form action="{{ route('owner.news.destroy', $item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endforeach