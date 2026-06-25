<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Peta Wisata Bitung') }}</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="row border rounded-5 p-3 bg-white shadow box-area">

            <!-- Left Box -->
            <div class="col-md-6 rounded-4 d-flex justify-content-center align-items-center flex-column left-box"
                style="background: #103cbe;">
                <div class="featured-image mb-3">
                    <img src="{{ asset('img/bg/1.jpg') }}" class="img-fluid" style="width: 250px;" alt="">
                </div>
                <p class="text-white fs-2" style="font-family: 'Courier New', Courier, monospace; font-weight: 600;">Be
                    Verified</p>
                <small class="text-white text-wrap text-center"
                    style="width: 17rem; font-family: 'Courier New', Courier, monospace;">
                    Join experienced travelers and explorers on this platform.
                </small>
            </div>

            <!-- Right Box -->
            <div class="col-md-6 right-box">
                <div class="row align-items-center">
                    <div class="header-text mb-4">
                        <h3>Register</h3>
                    </div>

                    <form action="{{ route('register') }}" method="POST">
                        @csrf

                        <div class="input-group mb-3">
                            <input type="text" name="username" class="form-control form-control-lg bg-light fs-6"
                                placeholder="Full Name" value="{{ old('username') }}" required>
                        </div>

                        <div class="input-group mb-3">
                            <input type="email" name="email" class="form-control form-control-lg bg-light fs-6"
                                placeholder="Email address" value="{{ old('email') }}" required>
                        </div>

                        <div class="input-group mb-3">
                            <input type="password" name="password" id="password"
                                class="form-control form-control-lg bg-light fs-6" placeholder="Password" required>

                            <button class="btn btn-outline-secondary toggle-password" type="button"
                                data-target="password">
                                <i class='bx bx-show'></i>
                            </button>
                        </div>

                        <div class="input-group mb-3">
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-control form-control-lg bg-light fs-6" placeholder="Confirm Password"
                                required>

                            <button class="btn btn-outline-secondary toggle-password" type="button"
                                data-target="password_confirmation">
                                <i class='bx bx-show'></i>
                            </button>
                        </div>

                        <div class="input-group mb-3">
                            <button type="submit" class="btn btn-lg btn-primary w-100 fs-6">Daftar</button>
                        </div>

                        <div class="row">
                            <small>Sudah punya akun? <a href="{{ route('login') }}">Login</a></small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', () => {
                const targetId = button.getAttribute('data-target');
                const input = document.getElementById(targetId);
                const icon = button.querySelector('i');

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.replace('bx-show', 'bx-hide');
                } else {
                    input.type = 'password';
                    icon.classList.replace('bx-hide', 'bx-show');
                }
            });
        });
    </script>

</body>

</html>