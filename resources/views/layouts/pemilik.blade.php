<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemilik</title>

    <link rel="stylesheet" href="{{ asset('css/owner.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>

    <div class="d-flex">
        <x-sidebar-pemilik></x-sidebar-pemilik>

        <!-- Main Content -->
        <div class="flex-grow-1 d-flex flex-column">
            <!-- Header -->
            <header class="bg-white shadow-sm p-3 d-flex justify-content-between align-items-center border-bottom">
                <div class="d-flex align-items-center">
                    <button class="btn btn-link d-md-none me-3" type="button" id="toggleSidebar">
                        <i class="fa-solid fa-bars fs-4"></i>
                    </button>
                    <h2 class="dashboard-title fw-bold mb-1">Dashboard Overview</h2>
                    <small class="text-muted ms-4">Selamat datang kembali, Admin! Ini ringkasan performa hari
                        ini.</small>
                </div>
            </header>

            <!-- Content -->
            <main class="p-4 flex-grow-1 overflow-auto">
                @yield('content')
                @stack('scripts')
            </main>
        </div>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="{{ asset('js/owner.js') }}"></script>

    @stack('script')

</body>

</html>