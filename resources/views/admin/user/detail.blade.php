{{-- resources/views/admin/users/detail.blade.php --}}
@foreach($users as $user)
    <div class="modal fade" id="detailUserModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content destinasi-modal-content mx-auto my-4">

                {{-- Modal Header --}}
                <div class="bg-info text-white p-4 rounded-top">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Detail {{ $user->name }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                </div>

                {{-- Modal Body --}}
                <div class="p-4">
                    <div class="row g-4">

                        {{-- Left Column --}}
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <h6 class="fw-semibold mb-1">Nama Pengguna :</h6>
                                <p class="mb-0">{{ $user->name }}</p>
                            </div>

                            <div class="mb-3 ">
                                <h6 class="fw-semibold mb-1">Email :</h6>
                                <p class="mb-0">{{ $user->email }}</p>
                            </div>

                            <div class="mb-3 ">
                                <h6 class="fw-semibold mb-1">Tanggal Bergabung :</h6>
                                <p class="mb-0">{{ $user->created_at->format('d M Y') }}</p>
                            </div>

                            <div class="mb-3 ">
                                <h6 class="fw-semibold mb-1">Role :</h6>
                                <p class="mb-0">{{ $user->role }}</p>
                            </div>

                        </div>

                        {{-- Right Column --}}
                        <div class="col-lg-6 text-center">
                            <div class="mb-3">
                                <h6 class="fw-semibold mb-2">Foto Profil :</h6>
                                <img src="{{ asset('storage/profile/' . $user->profile_photo) }}" alt="{{ $user->name }}"
                                    class="rounded-3 shadow-sm img-fluid" style="max-height: 250px; object-fit: cover;">
                            </div>

                            <div class="mb-3">
                                <label for="bio{{ $user->bio }}" class="form-label fw-semibold">Bio</label>
                                <textarea id="descriptionTextarea{{ $user->id }}" name="description" class="form-control"
                                    rows="2" placeholder="Deskripsikan destinasi wisata ini...">{{ $user->bio }}</textarea>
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