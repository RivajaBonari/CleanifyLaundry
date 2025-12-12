<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cleanify - Customer</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logos/logoutama.png') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}" />

    <style>
        /* === NAVBAR STYLE === */
        .navbar-custom {
            background-color: #1e44af;
            /* biru tua */
            padding: 12px 30px;
            border-radius: 20px;
            margin: 20px auto;
            max-width: 95%;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);
        }

        .navbar-brand {
            font-size: 1.6rem;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
        }

        .navbar-brand span {
            color: #60a5fa;
        }

        .navbar-nav .nav-link {
            color: #e5e7eb !important;
            font-weight: 500;
            margin: 0 10px;
            transition: color 0.3s ease;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: #60a5fa !important;
        }

        /* Tombol Masuk */
        .btn-login {
            color: #fff;
            background-color: #3b82f6;
            border-radius: 20px;
            padding: 6px 16px;
            font-weight: 500;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: background-color 0.3s;
        }

        .btn-login:hover {
            background-color: #2563eb;
        }

        /* Ikon */
        .nav-icon {
            color: #e5e7eb;
            font-size: 25px;
            margin: 0 10px;
            transition: color 0.3s;
        }

        .nav-icon:hover {
            color: #60a5fa;
        }

        /* Dropdown Bahasa */
        .dropdown-toggle {
            color: #fff;
            font-weight: 500;
        }

        .dropdown-toggle::after {
            display: none;
        }

        .dropdown-menu {
            background-color: #1e3a8a;
            border: none;
            border-radius: 10px;
        }

        .dropdown-menu a {
            color: #fff !important;
        }

        .dropdown-menu a:hover {
            background-color: #3b82f6;
        }

        /* Responsif */
        @media (max-width: 991px) {
            .navbar-custom {
                flex-direction: column;
                align-items: flex-start;
                border-radius: 10px;
            }
        }


        #mapOverlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: white;
            z-index: 2147483647 !important;
            /* DI ATAS SEMUA BOOTSTRAP */
            display: none;
            flex-direction: column;
        }

        #mapHeader {
            padding: 12px;
            background: #0d6efd;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        #leafletMap {
            flex: 1;
            width: 100%;
            height: 100%;
        }

        .close-btn {
            background: transparent;
            border: none;
            color: white;
            font-size: 22px;
        }

        #autocomplete-list .list-group-item {
            cursor: pointer;
        }

        #autocomplete-list .list-group-item:hover {
            background: #f1f1f1;
        }
    </style>
</head>

<body style="background-color: #eff3ff;">
    <header>
        @include('customer.layout.navbar')
    </header>


    @yield('content')

    @include('customer.layout.footer')
    <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- <script src="{{ asset('assets/js/payment.js') }}"></script> --}}
    <script src="{{ asset('assets/js/openMapCs.js') }}"></script>
    <script>
        const searchInput = document.getElementById("searchMitra");
        const lokasiFilter = document.getElementById("filterLokasi");
        const cards = document.querySelectorAll(".mitra-card");
        const noMitraMessage = document.getElementById("noMitraMessage");

        function filterMitra() {
            let keyword = searchInput.value.toLowerCase();
            let lokasi = lokasiFilter.value.toLowerCase();
            let visibleCount = 0;

            cards.forEach(card => {
                let nama = card.getAttribute("data-nama");
                let alamat = card.getAttribute("data-alamat");
                let lokasiData = card.getAttribute("data-lokasi");

                let cocokNama = nama.includes(keyword);
                let cocokAlamat = alamat.includes(keyword);
                let cocokLokasi = lokasi === "" || lokasiData.includes(lokasi);

                if ((cocokNama || cocokAlamat) && cocokLokasi) {
                    card.style.display = "block";
                    visibleCount++;
                } else {
                    card.style.display = "none";
                }
            });

            // Tampilkan pesan jika tidak ada mitra yang cocok
            if (visibleCount === 0) {
                noMitraMessage.style.display = "block";
            } else {
                noMitraMessage.style.display = "none";
            }
        }

        searchInput.addEventListener("keyup", filterMitra);
        lokasiFilter.addEventListener("change", filterMitra);

        // Panggil sekali saat load untuk cek awal
        filterMitra();
    </script>
    @stack('scripts')

    <script>
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: "{{ session('error') }}",
                confirmButtonText: 'Ok'
            });
        @endif
    </script>

</body>

</html>
