<nav class="navbar navbar-expand-lg fixed-top bg-light shadow-sm">
    <div class="container d-flex align-items-center justify-content-between">
        <!-- Logo -->
        <div class="navbar-brand d-flex align-items-center fw-bold">
            <img src="{{ asset('img/bg/logo.jpeg') }}" alt="Logo" width="40" height="40"
                class="me-2 rounded-circle">
            <span>Explore</span>&nbsp;<span style="color: #ffb703;">Bitung</span>
        </div>

        <!-- Toggle Button (Mobile) -->
        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu Tengah -->
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav align-items-center gap-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('map*') ? 'active' : '' }}" href="{{ url('/') }}">Peta</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('destinations*') ? 'active' : '' }}"
                        href="{{ url('/destinations') }}">Destinasi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('tentang*') ? 'active' : '' }}"
                        href="{{ url('/tentang') }}">Tentang</a>
                </li>
                <!-- 
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('news*') ? 'active' : '' }}"
                        href="{{ url('/berita') }}">Berita</a>
                </li>
                -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('galeri*') ? 'active' : '' }}"
                        href="{{ url('/galeri') }}">Galeri</a>
                </li>
            </ul>
        </div>


    </div>
</nav>