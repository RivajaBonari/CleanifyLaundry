<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cleanify - Admin</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logos/logoutama.png') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}" />
    <!-- Tambahkan di dalam <head> -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.3/css/dataTables.bootstrap5.min.css">

</head>

<body>
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        <!-- Sidebar Start -->
        @include('admin.layout.sidebar')
        <!--  Sidebar End -->
        <!--  Main wrapper -->
        <div class="body-wrapper">
            <!--  Header Start -->
            @include('admin.layout.navbar')
            <!--  Header End -->
            <div class="container-fluid">

                {{-- isi konten --}}
                @yield('content')

                @include('admin.layout.footer')
            </div>
        </div>
    </div>
    <!-- Library utama -->
    <script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

    <!-- DataTables -->
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables untuk Bootstrap 5 (versi 1.13.6 yang stabil) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <!-- Script tambahan -->
    <script src="{{ asset('assets/js/sidebarmenu.js') }}"></script>
    <script src="{{ asset('assets/js/app.min.js') }}"></script>
    <script src="{{ asset('assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/dist/simplebar.js') }}"></script>
    <script src="{{ asset('assets/js/dashboard.js') }}"></script>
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
    {{-- <script>
        $(function() {
            $('#driverTable').DataTable({
                responsive: true,
                ordering: false,
                language: {
                    search: "🔍 Apa carik:",
                    lengthMenu: "Tampilkan _MENU_ data per halaman",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    paginate: {
                        next: "Berikutnya",
                        previous: "Sebelumnya"
                    },
                    zeroRecords: "Tidak ada data yang cocok"
                },
                pageLength: 5,
                order: [
                    [0, 'asc']
                ]
            });
        });
    </script> --}}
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
    <div class="modal-dialog">
        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data"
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
                    <textarea name="address" class="form-control">{{ $user->address }}</textarea>
                </div>

                <div class="mb-3">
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
