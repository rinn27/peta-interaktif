{{-- resources/views/admin/news/detail.blade.php --}}
@foreach($news as $item)
    <div class="modal fade" id="detailNewsModal{{ $item->id }}" tabindex="-1" aria-hidden="true">

        <!-- DIUBAH: modal diperlebar -->
        <div class="modal-dialog modal-dialog-centered" style="max-width: 95vw;">

            <div class="modal-content destinasi-modal-content mx-auto my-4">

                {{-- Modal Header --}}
                <div class="text-white p-4 rounded-top" style="background: linear-gradient(90deg, #2563eb, #1e40af);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Detail Berita: {{ $item->judul }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                </div>

                {{-- Modal Body --}}
                <div class="p-4">
                    <div class="row g-4">

                        {{-- Left Column --}}
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <h6 class="fw-semibold mb-1">Judul :</h6>
                                <p class="mb-0">{{ $item->judul }}</p>
                            </div>

                            <div class="mb-3">
                                <h6 class="fw-semibold mb-1">Deskripsi :</h6>
                                <p class="mb-0">{{ $item->deskripsi }}</p>
                            </div>

                            <div class="mb-3">
                                <h6 class="fw-semibold mb-1">Pembuat :</h6>
                                <p class="mb-0">{{ optional($item->user)->role ?? '-' }}</p>
                            </div>

                            <div class="mb-3">
                                <h6 class="fw-semibold mb-1">Tempat Wisata :</h6>
                                <p class="mb-0">
                                    {{ optional(optional($item->user)->destination)->name ?? '-' }}
                                </p>
                            </div>

                            <div class="mb-3 d-flex gap-4">
                                <div>
                                    <h6 class="fw-semibold mb-1">Tanggal Dibuat :</h6>
                                    <p class="mb-0">
                                        {{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}
                                    </p>
                                </div>
                                <div>
                                    <h6 class="fw-semibold mb-1">Tanggal Diubah :</h6>
                                    <p class="mb-0">
                                        {{ $item->updated_at ? $item->updated_at->format('d M Y') : '-' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Right Column --}}
                        <div class="col-lg-6 text-center">
                            <div class="mb-3">
                                <h6 class="fw-semibold mb-2">Foto Berita :</h6>
                                @if($item->foto)
                                    <img src="{{ asset($item->foto) }}" alt="{{ $item->judul }}"
                                        class="rounded-3 shadow-sm img-fluid" style="max-height: 250px; object-fit: cover;">
                                @else
                                    <span class="text-muted">Tidak ada foto</span>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top px-4 pb-3">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>

            </div>
        </div>
    </div>
@endforeach