<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Getwash Laundry</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logos/logoutama.png') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

</head>

<body>
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">

        <div
            class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
            <div class="d-flex align-items-center justify-content-center w-100">
                <div class="row justify-content-center w-100">
                    <div class="col-md-8 col-lg-6 col-xxl-3">
                        <div class="card mb-0 shadow-lg rounded-3">
                            <div class="card-body">
                                <!-- Logo -->
                                <a href="#" class="text-nowrap logo-img text-center d-block py-3 w-100">
                                    <img src="{{ asset('assets/images/logos/logo2.svg') }}" width="180"
                                        alt="Logo">
                                </a>
                                <p class="text-center text-muted mb-4">Masuk untuk melanjutkan ke Getwash Laundry</p>

                                <!-- Form Login -->
                                <form method="POST" action="{{ route('login.post') }}">
                                    @csrf

                                    <!-- Email -->
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" name="email" id="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            value="{{ old('email') }}" required autofocus>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Password -->
                                    <div class="mb-4">
                                        <label for="password" class="form-label">Password</label>
                                        <input type="password" name="password" id="password"
                                            class="form-control @error('password') is-invalid @enderror" required>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Remember Me + Forgot -->
                                    <div class="d-flex align-items-center justify-content-between mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input primary" type="checkbox" name="remember"
                                                id="remember">
                                            <label class="form-check-label text-dark" for="remember">Ingat saya</label>
                                        </div>
                                        <a class="text-primary fw-bold small" href="#">Lupa password?</a>
                                    </div>

                                    <!-- Button -->
                                    <button type="submit"
                                        class="btn btn-primary w-100 py-2 fs-5 mb-3 rounded-2">Masuk</button>

                                    <!-- Register -->
                                    <div class="d-flex align-items-center justify-content-center">
                                        <p class="mb-0 fw-semibold">Belum punya akun?</p>
                                        <a class="text-primary fw-bold ms-2" href="{{ route('register') }}">Daftar
                                            Sekarang</a>
                                    </div>
                                </form>

                                <!-- Error Message -->
                                @if (session('error'))
                                    <div class="alert alert-danger mt-3 mb-0 text-center">
                                        {{ session('error') }}
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    @if (session('success'))
        <script>
            // Jalankan SweetAlert setelah sedikit delay untuk memastikan DOM & event fokus sudah siap
            setTimeout(() => {
                const swalInstance = Swal.fire({
                    icon: 'success',
                    title: 'Pendaftaran Berhasil',
                    text: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    background: '#ffffff',
                    color: '#1e3a8a',
                    iconColor: '#22c55e',
                    customClass: {
                        popup: 'animate__animated animate__fadeInDown animate__faster',
                    },
                    didOpen: (popup) => {
                        popup.style.borderRadius = '20px';
                        popup.style.boxShadow = '0 10px 30px rgba(0,0,0,0.1)';
                        // tambahkan listener timer progress
                        const timerProgress = Swal.getTimerProgressBar();
                        if (timerProgress) timerProgress.style.background = '#22c55e';
                    },
                    showClass: {
                        popup: 'animate__animated animate__fadeInDown animate__faster'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOutUp animate__faster'
                    }
                });

                // Tutup paksa bila timer gagal jalan
                setTimeout(() => Swal.close(), 3500);
            }, 400); // delay 0.4s agar fokus tidak terjebak di input
        </script>
    @endif

</body>
</html>
