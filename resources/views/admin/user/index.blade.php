@extends('layouts.admin')

@section('content')

  {{-- 🔥 NOTIFIKASI SUCCESS --}}
  @if(session('success'))
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
      <div id="successToast" class="toast align-items-center text-bg-success border-0 show">
        <div class="d-flex">
          <div class="toast-body">
            {{ session('success') }}
          </div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
      </div>
    </div>
  @endif


  <div id="users">

    <div class="d-flex justify-content-end mb-3">
      <button class="btn btn-primary d-flex align-items-center gap-2 shadow-lg" data-bs-toggle="modal"
        data-bs-target="#addUserModal">
        <i class="fa-solid fa-circle-plus"></i> Tambah Pengguna
      </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3 shadow-sm">
      <!-- Header -->
      <div class="bg-primary text-white px-3 py-3 border-bottom d-flex justify-content-between align-items-center">
        <h5 class="fw-semibold mb-0">Daftar Pengguna</h5>
        <div class="d-flex align-items-center gap-2 ">
          <select class="form-select form-select-sm me-2" style="max-width: 150px;">
            <option>Semua Role</option>
            <option value="user">User</option>
            <option value="owner">Owner</option>
            <option value="admin">Admin</option>
          </select>
          <div class="position-relative flex-grow-1" style="max-width: 150px;">
            <input type="text" class="form-control form-control-sm ps-4" placeholder="Cari nama, email atau ID...">
            <i class="fa-solid fa-search position-absolute top-50 start-0 translate-middle-y ms-2 text-muted"></i>
          </div>
          <button type="reset" class="btn btn-light border">
            <i class="fa-solid fa-rotate"></i>
          </button>
          <button type="submit" class="btn btn-light">
            <i class="fa-solid fa-filter"></i>
          </button>
        </div>
      </div>

      <!-- Content -->
      <div class="p-4">
        <div class="table-responsive">
          <table class="table align-middle table-bordered table-hover">
            <thead class="table-light">
              <tr class="border-bottom">
                <th class="text-center">NO</th>
                <th class="text-center">Pengguna</th>
                <th class="text-center">Email</th>
                <th class="text-center">Role</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($users as $user)
                <tr class="border-bottom user-card text-center">
                  <td>{{ $user->id }}</td>
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="{{ asset($user->profile_photo) }}" alt="Foto profil"
                        class="rounded-circle me-2" width="40" height="40">
                      <div class="fw-semibold">{{ $user->username }}</div>
                    </div>
                  </td>
                  <td>{{ $user->email }}</td>
                  <td >
                    @if ($user->role === 'admin')
                      <span class="badge bg-danger">Admin</span>
                    @else ($user->role === 'owner')
                      <span class="badge bg-warning text-dark">Owner</span>
                    @endif
                  </td>
                  <td class="text-center">
                    @if (Auth::id() != $user->id)
                      <!-- Tombol Edit -->
                      <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal"
                        data-bs-target="#editUserModal{{ $user->id }}">
                        <i class="fa-solid fa-pen-to-square"></i>
                      </button>
                      <!-- Tombol Hapus -->
                      <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                        data-bs-target="#deleteUserModal{{ $user->id }}">
                        <i class="fa-solid fa-trash"></i>
                      </button>
                    @endif

                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      <!-- Footer -->
      <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">Menampilkan <b>{{ $user->count() }}</b> pengguna</small>
      </div>
    </div>

  </div>

  {{-- include modal --}}
  @include('admin.user.add')
  @include('admin.user.detail')
  @include('admin.user.edit')
  @include('admin.user.delete')
@endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const roleSelect = document.querySelector('select.form-select');
      const searchInput = document.querySelector('input[placeholder*="Cari"]');
      const applyBtn = document.querySelector('button[type="submit"]'); // tombol terapkan
      const resetBtn = document.querySelector('button[type="reset"]'); // tombol reset
      const tableRows = document.querySelectorAll('tbody tr.user-card');

      // Fungsi filter
      function filterTable() {
        const selectedRole = roleSelect.value.toLowerCase();
        const searchText = searchInput.value.toLowerCase();

        tableRows.forEach(row => {
          const roleCell = row.querySelector('td:nth-child(6) span').textContent.toLowerCase();
          const nameCell = row.querySelector('td:nth-child(2) .fw-semibold').textContent.toLowerCase();
          const emailCell = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
          const idCell = row.querySelector('td:nth-child(1)').textContent.toLowerCase();

          const matchesRole = selectedRole === "semua role" || roleCell.includes(selectedRole);
          const matchesSearch = nameCell.includes(searchText) || emailCell.includes(searchText) || idCell.includes(searchText);

          row.style.display = (matchesRole && matchesSearch) ? '' : 'none';
        });
      }

      // Fungsi reset
      function resetFilters() {
        roleSelect.value = "Semua Role";
        searchInput.value = "";
        tableRows.forEach(row => row.style.display = '');
      }

      // Event listener
      applyBtn.addEventListener('click', filterTable);
      resetBtn.addEventListener('click', resetFilters);

      // Opsional: tekan Enter di input search bisa sama dengan klik tombol Terapkan
      searchInput.addEventListener('keydown', function (e) {
        if (e.key === "Enter") {
          e.preventDefault();
          filterTable();
        }
      });

      // 🔥 Toast auto hide
      const toastEl = document.getElementById('successToast');
      if (toastEl) {
        setTimeout(() => {
          toastEl.classList.remove('show');
        }, 3000);
      }

    });
  </script>

@endpush