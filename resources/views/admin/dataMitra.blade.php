@extends('admin.layout.template')

@section('content')
    <div class="container-fluid py-3">

        {{-- Judul dan Penjelasan --}}
        <div class="mb-4 text-center">
            <h3 class="fw-bold mb-2 text-primary">Daftar Mitra Cleanify</h3>
            <p class="text-muted">
                Halaman ini menampilkan seluruh data mitra yang terdaftar dalam sistem Cleanify.
            </p>
        </div>

        {{-- Tabel Mitra --}}
        <div class="card shadow-sm">
            <div class="card-body">
                <table id="mitraTable" class="table table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Alamat</th>
                            <th>Nama Usaha</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mitras as $mitra)
                            {{-- <tr data-id="{{ $mitra->id }}" class="mitra-row" style="cursor:pointer;"> --}}
                            <tr data-id="{{ $mitra->id }}" data-status="{{ $mitra->status }}" class="mitra-row">

                                <td>{{ $mitra->name }}</td>
                                <td>{{ $mitra->email }}</td>
                                <td>{{ $mitra->phone ?? '-' }}</td>
                                <td>{{ $mitra->address ?? '-' }}</td>
                                <td>{{ $mitra->business_name ?? '-' }}</td>
                                <td>
                                    <span
                                        class="badge 
                                    @if ($mitra->status === 'active') bg-success 
                                    @elseif($mitra->status === 'pending') bg-warning 
                                    @elseif($mitra->status === 'tolak') bg-danger 
                                    @else bg-secondary @endif">
                                        {{ ucfirst($mitra->status ?? 'pending') }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- SCRIPT --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/table.js') }}"></script>
    <script>
        // Klik baris mitra
        $(document).on('click', '.mitra-row', function() {
            const id = $(this).data('id');
            const nama = $(this).find('td:first').text();
            const status = $(this).data('status'); // ambil status

            let confirmText = '';
            let denyText = '';

            if (status === 'pending') {
                confirmText = 'Terima';
                denyText = 'Tolak';
            } else if (status === 'active') {
                confirmText = 'Tetap Aktif';
                denyText = 'Nonaktifkan';
            } else if (status === 'tolak') {
                confirmText = 'Aktifkan';
                denyText = 'Tetap Ditolak';
            }

            Swal.fire({
                title: `Verifikasi Mitra`,
                html: `<b>${nama}</b><br>Status sekarang: <b>${status}</b>`,
                icon: 'question',
                showCancelButton: true,
                showDenyButton: true,
                confirmButtonText: confirmText,
                denyButtonText: denyText,
                cancelButtonText: 'Batal',
                confirmButtonColor: '#16a34a',
                denyButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                reverseButtons: true,
            }).then((result) => {

                // === LOGIKA UPDATE ===
                if (status === 'pending') {
                    if (result.isConfirmed) updateStatus(id, 'active');
                    else if (result.isDenied) updateStatus(id, 'tolak');
                } else if (status === 'active') {
                    if (result.isDenied) updateStatus(id, 'tolak'); // Nonaktifkan
                } else if (status === 'tolak') {
                    if (result.isConfirmed) updateStatus(id, 'active'); // Aktifkan lagi
                }
            });
        });


        // Fungsi update status via AJAX
        function updateStatus(id, status) {
            $.ajax({
                url: `/admin/mitra/${id}/status`,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    status: status
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    setTimeout(() => location.reload(), 1800);
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan saat memperbarui status.',
                    });
                }
            });
        }
    </script>
@endsection
