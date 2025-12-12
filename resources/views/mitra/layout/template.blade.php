<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cleanify - Mitra</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logos/logoutama.png') }}" />
    {{-- <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet"> --}}
    <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}" />
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.3/css/dataTables.bootstrap5.min.css">
    <style>
        .profile-offcanvas {
            width: 350px;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
        }

        .profile-offcanvas .list-group-item {
            border: none;
            padding: 12px 10px;
            background: #f8f9fa;
            margin-bottom: 8px;
            border-radius: 8px;

            .business-name-wrapper {
                background: #111;
                padding: 10px 25px;
                border-radius: 14px;
                display: inline-block;
                box-shadow: 0 0 15px rgba(0, 255, 170, 0.7);
            }

            .business-name {
                font-family: 'Montserrat', sans-serif;
                font-weight: 700;
                font-size: 18px;
                color: #000;
                text-shadow: 0 0 8px rgba(0, 255, 170, 0.9);
            }
        }
    </style>
</head>

<body>
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        <!-- Sidebar Start -->
        @include('mitra.layout.sidebar')
        <!--  Sidebar End -->
        <!--  Main wrapper -->
        <div class="body-wrapper">
            <!--  Header Start -->
            @include('mitra.layout.navbar')
            <!--  Header End -->
            <div class="container-fluid">

                {{-- isi konten --}}
                @yield('content')

                @include('mitra.layout.footer')
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/sidebarmenu.js') }}"></script>
    <script src="{{ asset('assets/js/app.min.js') }}"></script>
    <script src="{{ asset('assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/dist/simplebar.js') }}"></script>
    <script src="{{ asset('assets/js/dashboard.js') }}"></script>
    <script src="{{ asset('assets/js/table.js') }}"></script>
    <script>
        $('#modalEditProfile form').on('submit', function(e) {
            e.preventDefault(); // cegah form submit default

            var formData = new FormData(this);

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    if (response.success) {
                        // tutup modal
                        $('#modalEditProfile').modal('hide');

                        // update logo sidebar
                        $('.logo-img img').attr('src', response.logo_url);

                        // opsional: tampilkan alert
                        alert('Profil berhasil diperbarui!');
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });
    </script>

    <!-- MAPLIBRE -->
    <link href="https://unpkg.com/maplibre-gl@3.6.1/dist/maplibre-gl.css" rel="stylesheet" />
    <script src="https://unpkg.com/maplibre-gl@3.6.1/dist/maplibre-gl.js"></script>
    <!-- DataTables -->
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables untuk Bootstrap 5 (versi 1.13.6 yang stabil) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        let map, marker;

        function toggleMap() {
            const container = document.getElementById("mapContainer");
            container.style.display = container.style.display === "none" ? "block" : "none";

            if (!map) initMap();
        }

        function initMap() {
            map = new maplibregl.Map({
                container: "map",
                style: "https://tiles.openfreemap.org/styles/liberty",
                center: [{{ $user->longitude ?? 98.64672 }}, {{ $user->latitude ?? 3.545099 }}],
                zoom: 13
            });

            // Jika user sudah punya lokasi → tampilkan marker
            if ("{{ $user->latitude }}" && "{{ $user->longitude }}") {
                marker = new maplibregl.Marker()
                    .setLngLat([{{ $user->longitude }}, {{ $user->latitude }}])
                    .addTo(map);
            }

            map.on("click", async (e) => {
                const lon = e.lngLat.lng;
                const lat = e.lngLat.lat;

                document.getElementById("latitude").value = lat;
                document.getElementById("longitude").value = lon;

                // Geser marker
                if (marker) marker.remove();
                marker = new maplibregl.Marker().setLngLat([lon, lat]).addTo(map);

                // Ambil alamat dari koordinat (reverse geocoding)
                const url = `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json`;

                const res = await fetch(url);
                const data = await res.json();

                document.getElementById("address").value = data.display_name || "";
            });
        }
    </script>
</body>
<div class="offcanvas offcanvas-end profile-offcanvas" tabindex="-1" id="profileSidebar">

    <div class="offcanvas-header">
        <h5 class="offcanvas-title">My Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">

        {{-- Foto Logo Usaha --}}
        <div class="text-center mb-3">
            <img src="{{ $user->photos ? asset('storage/' . $user->photos) : asset('assets/logo/default-logo.png') }}"
                class="rounded-circle shadow" width="120" height="120" style="object-fit:cover;">
        </div>

        {{-- Informasi Profil --}}
        <div class="list-group mb-4">

            <div class="list-group-item">
                <strong>Nama Usaha:</strong><br>
                {{ $user->business_name ?? '-' }}
            </div>

            <div class="list-group-item">
                <strong>Nama Pemilik:</strong><br>
                {{ $user->name }}
            </div>

            <div class="list-group-item">
                <strong>Email:</strong><br>
                {{ $user->email }}
            </div>

            <div class="list-group-item">
                <strong>No HP:</strong><br>
                {{ $user->phone ?? '-' }}
            </div>

            <div class="list-group-item">
                <strong>Alamat:</strong><br>
                {{ $user->address ?? '-' }}
            </div>

        </div>

        {{-- Tombol Edit --}}
        <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#modalEditProfile">
            Edit Profile
        </button>

    </div>
</div>

<div class="modal fade" id="modalEditProfile" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('mitra.profile.update') }}" method="POST" enctype="multipart/form-data"
            class="modal-content">
            @csrf
            @method('PUT')

            <div class="modal-header">
                <h5 class="modal-title">Edit Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <div class="mb-3">
                    <label>Nama Usaha</label>
                    <input type="text" name="business_name" class="form-control" value="{{ $user->business_name }}">
                </div>

                <div class="mb-3">
                    <label>Nama Pemilik</label>
                    <input type="text" name="name" class="form-control" value="{{ $user->name }}">
                </div>

                <div class="mb-3">
                    <label>No HP</label>
                    <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
                </div>

                <div class="mb-3">
                    <label>Alamat</label>
                    <textarea name="address" id="address" class="form-control" rows="2">{{ $user->address }}</textarea>
                </div>

                <!-- Hidden latitude & longitude -->
                <input type="hidden" name="latitude" id="latitude" value="{{ $user->latitude }}">
                <input type="hidden" name="longitude" id="longitude" value="{{ $user->longitude }}">

                <button type="button" class="btn btn-outline-primary mb-3" onclick="toggleMap()">
                    Pilih Lokasi dari Map
                </button>

                <!-- Map Container -->
                <div id="mapContainer" style="display:none;">
                    <div id="map" style="height:350px; border-radius:8px; margin-bottom:10px;"></div>
                    <small class="text-muted">Klik pada peta untuk memilih lokasi.</small>
                </div>

                <div class="mb-3 mt-3">
                    <label>Logo Usaha</label>
                    <input type="file" name="photos" class="form-control">
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>

        </form>
    </div>
</div>

</html>
