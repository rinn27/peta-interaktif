@foreach($users as $user)

    <div class="modal fade" id="deleteUserModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content mx-auto my-4">

                
                {{-- HEADER --}}
                <div class="modal-header text-white p-4" style="background: linear-gradient(90deg, #2563eb, #1e40af);">

                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-exclamation-triangle me-2 text-warning"></i>
                        Konfirmasi Hapus Pengguna
                    </h5>

                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal">
                    </button>

                </div>

                {{-- BODY --}}
                <div class="modal-body p-4">

                    <div class="alert alert-warning d-flex align-items-start gap-3">

                        <i class="fas fa-triangle-exclamation fs-3 mt-1"></i>

                        <div>
                            <p class="mb-1 fw-semibold">
                                Apakah Anda yakin ingin menghapus pengguna:
                            </p>

                            <h6 class="fw-bold text-danger mb-0">
                                {{ $user->username }}
                            </h6>

                            <small class="text-muted">
                                Tindakan ini tidak dapat dibatalkan.
                            </small>
                        </div>

                    </div>

                </div>

                {{-- FOOTER --}}
                <div class="modal-footer px-4">

                    <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" class="d-flex gap-2">

                        @csrf
                        @method('DELETE')

                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>
                            Hapus Pengguna
                        </button>

                    </form>

                </div>

            </div>
        </div>

    </div>
@endforeach