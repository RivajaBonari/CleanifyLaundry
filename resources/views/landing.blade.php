<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cleanify - Laundry Cepat & Modern</title>

    <link rel="shortcut icon" href="{{ asset('assets/images/logos/logoutama.png') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}" />
    {{-- untuk animasi pop up success --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-minimal@5/minimal.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Google Font (Poppins) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body,
        .swal2-popup,
        .swal2-title,
        .swal2-html-container {
            font-family: 'Poppins', sans-serif !important;
            font-family: "Poppins", sans-serif;
            background-color: #f5f7fa;
            color: #1e293b;
        }

        .navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 15px 40px;
        }

        .navbar-brand {
            font-weight: 700;
            color: #2563eb;
            font-size: 1.8rem;
        }

        .nav-link {
            color: #334155 !important;
            font-weight: 500;
            margin-left: 20px;
        }

        .nav-link:hover {
            color: #2563eb !important;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(120deg, #2563eb, #60a5fa);
            color: white;
            padding: 100px 20px;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
        }

        .hero p {
            font-size: 1.1rem;
            margin-top: 15px;
            color: #e0f2fe;
        }

        .hero img {
            width: 450px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        /* Fitur Section */
        .fitur {
            padding: 90px 0;
            background-color: #fff;
        }

        .fitur-card {
            background: #f1f5f9;
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            transition: 0.3s;
        }

        .fitur-card:hover {
            background: #e0f2fe;
            transform: translateY(-6px);
        }

        /* Driver Section */
        .driver-section {
            background: #1e3a8a;
            color: white;
            padding: 90px 20px;
            text-align: center;
        }

        .driver-section h2 {
            font-weight: 700;
            margin-bottom: 20px;
        }

        .driver-section .btn-light {
            border-radius: 30px;
            font-weight: 600;
            padding: 10px 30px;
            margin-top: 25px;
        }

        /* Modal Driver */
        .modal-content {
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .modal-header {
            background-color: #2563eb;
            color: white;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }

        .form-label {
            font-weight: 500;
        }

        /* Contact Section */
        .contact {
            background: #f1f5f9;
            padding: 90px 20px;
        }

        .contact h2 {
            color: #1e3a8a;
            font-weight: 700;
            margin-bottom: 30px;
        }

        /* Footer */
        footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 30px;
            text-align: center;
        }

        .terms-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
            max-height: 180px;
            overflow-y: auto;
        }

        .terms-box h6 {
            color: #1e3a8a;
            font-weight: 600;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Cleanify</a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navmenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navmenu">
                <ul class="navbar-nav">
                    <li class="nav-item"><a href="#" class="nav-link">Beranda</a></li>
                    <li class="nav-item"><a href="#fitur" class="nav-link">Fitur</a></li>
                    <li class="nav-item"><a href="#driver" class="nav-link">Driver</a></li>
                    <li class="nav-item"><a href="#contact" class="nav-link">Kontak</a></li>
                    <li class="nav-item"><a href="{{ route('login') }}" class="btn btn-primary ms-3">Masuk</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero text-center text-md-start">
        <div class="container d-flex flex-wrap align-items-center justify-content-between">
            <div class="col-md-6">
                <h1>Cleanify — Cuci Lebih Mudah, Hidup Lebih Ringan 🧺</h1>
                <p>Platform laundry digital dengan layanan antar jemput terpercaya dan harga bersahabat.</p>
                <a href="{{ route('login') }}" class="btn btn-light">Mulai Sekarang</a>
            </div>
            <div class="col-md-5 text-center mt-4 mt-md-0">
                <img src="https://cdn-icons-png.flaticon.com/512/4081/4081871.png" alt="Laundry App">
            </div>
        </div>
    </section>

    <!-- Ajakan Driver -->
    <section id="driver" class="driver-section">
        <div class="container">
            <h2>Gabung Jadi Driver Cleanify 🚗</h2>
            <p>Bantu pelanggan menjaga kebersihan pakaian mereka sambil mendapatkan penghasilan tambahan.
                Jadilah bagian dari tim Cleanify dan nikmati sistem kerja fleksibel, bonus menarik, serta pelatihan
                gratis!</p>
            <div class="d-flex gap-2">
                <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modalDriver">Daftar
                    Sekarang</button>

                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalLoginDriver">
                    Login
                </button>

            </div>

        </div>
    </section>

    <!-- Modal Pendaftaran Driver -->
    <div class="modal fade" id="modalDriver" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Formulir Pendaftaran Driver Cleanify</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="{{ route('driver.register') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nomor HP / WhatsApp</label>
                                    <input type="text" name="phone" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <input type="text" name="address" class="form-control">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nomor Plat Kendaraan</label>
                                    <input type="text" name="plate" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Upload SIM</label>
                                    <input type="file" name="sim" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Upload STNK</label>
                                    <input type="file" name="stnk" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Upload KTP</label>
                                    <input type="file" name="ktp" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <!-- Syarat & Ketentuan -->
                        <div class="terms-box mt-4">
                            <h6>Syarat dan Ketentuan Menjadi Driver Cleanify:</h6>
                            <ul class="text-start small">
                                <li>Memiliki kendaraan pribadi (motor atau mobil) dalam kondisi baik.</li>
                                <li>Memiliki SIM aktif dan KTP yang masih berlaku.</li>
                                <li>Bersedia mengikuti pelatihan singkat mengenai pelayanan pelanggan Cleanify.</li>
                                <li>Menjaga sopan santun dan profesionalisme saat mengantar/menjemput laundry pelanggan.
                                </li>
                                <li>Tidak memiliki catatan kriminal atau pelanggaran berat lalu lintas.</li>
                            </ul>
                        </div>

                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" id="agree" required>
                            <label class="form-check-label" for="agree">
                                Saya telah membaca dan menyetujui syarat & ketentuan di atas.
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mt-3">Kirim Pendaftaran</button>
                    </form>
                    @if (session('success'))
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Pendaftaran Berhasil',
                                    text: '{{ session('success') }}',
                                    showConfirmButton: false,
                                    timer: 3500,
                                    background: '#ffffff',
                                    color: '#1e3a8a',
                                    iconColor: '#22c55e',
                                    customClass: {
                                        popup: 'animate__animated animate__fadeInDown',
                                        title: 'swal-title',
                                        htmlContainer: 'swal-text'
                                    },
                                    didOpen: () => {
                                        const popup = Swal.getPopup();
                                        popup.style.borderRadius = '20px';
                                        popup.style.boxShadow = '0 10px 30px rgba(0,0,0,0.1)';
                                    }
                                });
                            });
                        </script>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <!-- Modal Login Driver -->
    <div class="modal fade" id="modalLoginDriver" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 15px;">

                <div class="modal-header">
                    <h5 class="modal-title">Login Driver Cleanify</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="text-center mb-3">
                        <h4 class="fw-bold text-primary">Cleanify Driver</h4>
                        <small class="text-muted">Masuk untuk mulai bekerja 🚗</small>
                    </div>

                    <form action="{{ route('driver.login.submit') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Email / No HP</label>
                            <input type="text" name="login" class="form-control"
                                placeholder="Email atau Nomor HP" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required minlength="6">
                        </div>

                        <button class="btn btn-primary w-100 py-2">Masuk</button>
                    </form>

                    <div class="text-center mt-3">
                        <small>Belum punya akun?</small><br>
                        <a href="#" data-bs-dismiss="modal" data-bs-toggle="modal"
                            data-bs-target="#modalDriver">
                            Daftar Sekarang
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- Contact Section -->
    <section id="contact" class="contact text-center">
        <div class="container">
            <h2>Hubungi Kami</h2>
            <div class="row g-4 justify-content-center">
                <div class="col-md-4">
                    <div class="info-box">
                        <h5>📍 Alamat</h5>
                        <p>Jl. Merdeka No. 45, Medan, Sumatera Utara</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box">
                        <h5>📞 Telepon</h5>
                        <p>+62 812-3456-7890</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box">
                        <h5>📧 Email</h5>
                        <p>support@cleanify.id</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        © 2025 Cleanify. Dibuat dengan 💙 menggunakan Modernize Template.
    </footer>

    <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Login Gagal',
                    text: '{{ session('error') }}',
                    confirmButtonColor: '#d33'
                });

                // Buka modal login otomatis
                var loginModal = new bootstrap.Modal(document.getElementById('modalLoginDriver'));
                loginModal.show();
            });
        </script>
    @endif

</body>

</html>
