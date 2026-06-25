{{-- resources/views/admin/users/edit.blade.php --}}
@foreach($users as $user)
    <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content mx-auto my-4">

                {{-- Modal Header --}}
                <div class="modal-header text-white p-4" style="background: linear-gradient(90deg, #2563eb, #1e40af);">

                    <h5 class="modal-title fw-bold">
                        Edit {{ $user->username }}
                    </h5>

                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal">
                    </button>

                </div>

                {{-- Form --}}
                <form action="{{ route('admin.user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="p-4">
                        <div class="row g-4">
                            {{-- Left Column --}}
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label for="name{{ $user->id }}" class="form-label fw-semibold">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="name{{ $user->id }}" name="username"
                                        value="{{ $user->username }}">
                                </div>

                                <div class="mb-3">
                                    <label for="email{{ $user->id }}" class="form-label fw-semibold">Email</label>
                                    <input type="email" class="form-control" id="email{{ $user->id }}" name="email"
                                        value="{{ $user->email }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Tanggal Bergabung</label>
                                    <input type="text" class="form-control" value="{{ $user->created_at->format('d M Y') }}"
                                        readonly>
                                </div>

                                <div class="mb-3">
                                    <label for="role{{ $user->id }}" class="form-label fw-semibold">Role</label>
                                    <select id="role{{ $user->id }}" name="role" class="form-select">
                                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="owner" {{ $user->role == 'owner' ? 'selected' : '' }}>Owner</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Right Column --}}
                            <div class="col-lg-6" style="max-height: 500px; overflow-y: auto;">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Foto Profil</label>
                                    <div class="border border-2 border-dashed border-secondary rounded-3 p-4 text-center">
                                        <img src="{{ asset($user->profile_photo ?? 'images/default-profile.png') }}"
                                            alt="Foto {{ $user->name }}" class="mx-auto mb-3" style="max-height: 200px;" />
                                        <p class="text-muted small mt-2">Foto profil hanya bisa diperbarui oleh pengguna.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="modal-footer">

                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-floppy-disk me-2"></i>
                            Simpan Perubahan
                        </button>

                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach