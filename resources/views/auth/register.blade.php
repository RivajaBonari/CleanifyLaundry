<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun - Getwash Laundry</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logos/logoutama.png') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}" />
    <style>
        .hidden {
            display: none;
        }
    </style>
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
                                <p class="text-center text-muted mb-4">Buat akun baru untuk Getwash Laundry</p>

                                <!-- FORM REGISTER -->
                                <form method="POST" action="{{ route('register.post') }}">
                                    @csrf

                                    <!-- Role -->
                                    <div class="mb-3">
                                        <label for="role" class="form-label">Daftar Sebagai</label>
                                        <select name="role" id="role"
                                            class="form-control @error('role') is-invalid @enderror" required>
                                            <option value="">-- Pilih Role --</option>
                                            <option value="mitra" {{ old('role') == 'mitra' ? 'selected' : '' }}>Mitra
                                            </option>
                                            <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>
                                                Pelanggan</option>
                                        </select>
                                        @error('role')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Nama -->
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Nama Lengkap</label>
                                        <input type="text" name="name" id="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            value="{{ old('name') }}" required autofocus>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Email -->
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" name="email" id="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            value="{{ old('email') }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Phone -->
                                    <div class="mb-3">
                                        <label for="phone" class="form-label">No. HP</label>
                                        <input type="tel" name="phone" id="phone"
                                            class="form-control @error('phone') is-invalid @enderror"
                                            value="{{ old('phone') }}" required>
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Tambahan untuk Mitra -->
                                    <div id="mitraFields" class="hidden">
                                        <div class="mb-3">
                                            <label for="address" class="form-label">Alamat Lengkap</label>
                                            <input type="text" name="address" id="address"
                                                class="form-control @error('address') is-invalid @enderror"
                                                value="{{ old('address') }}">
                                            @error('address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="business_name" class="form-label">Nama Usaha</label>
                                            <input type="text" name="business_name" id="business_name"
                                                class="form-control @error('business_name') is-invalid @enderror"
                                                value="{{ old('business_name') }}">
                                            @error('business_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Password -->
                                    <div class="mb-3">
                                        <label for="password" class="form-label">Password</label>
                                        <input type="password" name="password" id="password"
                                            class="form-control @error('password') is-invalid @enderror" required>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Konfirmasi Password -->
                                    <div class="mb-3">
                                        <label for="password_confirmation" class="form-label">Konfirmasi
                                            Password</label>
                                        <input type="password" name="password_confirmation"
                                            id="password_confirmation" class="form-control" required>
                                    </div>

                                    <!-- Tombol Daftar -->
                                    <button type="submit" class="btn btn-primary w-100 py-2 fs-5 rounded-2 mb-3">
                                        Daftar Sekarang
                                    </button>

                                    <!-- Link ke Login -->
                                    <div class="text-center">
                                        <p class="mb-0">Sudah punya akun?
                                            <a href="{{ route('login') }}" class="text-primary fw-bold">Masuk di
                                                sini</a>
                                        </p>
                                    </div>
                                </form>

                                <!-- Alert Error Global -->
                                @if ($errors->any())
                                    <div class="alert alert-danger mt-3 mb-0">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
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

    <script>
        // Toggle form tambahan untuk mitra
        document.getElementById('role').addEventListener('change', function() {
            const mitraFields = document.getElementById('mitraFields');
            if (this.value === 'mitra') {
                mitraFields.classList.remove('hidden');
            } else {
                mitraFields.classList.add('hidden');
            }
        });
    </script>
</body>

</html>
