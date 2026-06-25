<div class="sidebar p-4" tabindex="-1" id="sidebar">
    <!-- Header Sidebar -->
    <div class="p-3 d-flex align-items-center border-bottom border-dark">
        <img src="{{ Auth::user()->profile_photo ? asset(Auth::user()->profile_photo) : asset('images/default-avatar.png') }}"
            alt="Foto profil {{ Auth::user()->username }}" class="rounded-circle me-2" width="40" height="40">
        <h1 class="fs-5 fw-bold mb-0 text-white">{{ Auth::user()->username }}</h1>
    </div>

    <!-- Menu Sidebar -->
    <nav class="p-3">
        <div class="mb-4">
            <p class="text-white-50 text-uppercase small fw-semibold mb-2">Menu Utama</p>
            <ul class="nav flex-column">
                <li class="nav-item mb-1">
                    <a href="{{ route('admin.user.index') }}">
                        <i class="fa-solid fa-users-gear me-2"></i> Manajemen User
                    </a>
                </li>

                <li class="nav-item mb-1">
                    <a href="{{ route('admin.destination.index') }}">
                        <i class="fa-solid fa-map-location-dot me-2"></i> Tempat Wisata
                    </a>
                </li>

                <li class="nav-item mb-1">
                    <a href="{{ route('admin.kelurahan.index') }}">
                        <i class="fa-solid fa-newspaper me-2"></i> Kelurahan
                    </a>
                </li>

                <li class="nav-item mb-1">
                    <a href="{{ route('admin.tentang') }}">
                        <i class="fa-solid fa-images me-2"></i> Tentang
                    </a>
                </li>

                <!-- 
                <li class="nav-item mb-1">
                    <a href="{{ route('admin.news.index') }}">
                        <i class="fa-solid fa-images me-2"></i> Berita
                    </a>
                </li>
                -->

                <li class="nav-item mb-1">
                    <a href="{{ route('admin.galeri.index') }}">
                        <i class="fa-solid fa-images me-2"></i> Galeri
                    </a>
                </li>


            </ul>
        </div>

        <!-- Akun -->
        <div>
            <p class="text-white-50 text-uppercase small fw-semibold mb-2">Akun</p>
            <ul class="nav flex-column">
                <li class=" nav-item mb-1">
                    <a href="{{ route('admin.pengaturan') }}">
                        <i class="fa-solid fa-gear me-2"></i> Pengaturan
                    </a>
                </li>
                <li class="nav-item mb-1">
                    <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fa-solid fa-right-from-bracket me-2"></i> Keluar
                    </a>
                </li>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </ul>
        </div>
    </nav>
</div>