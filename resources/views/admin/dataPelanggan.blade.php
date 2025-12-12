@extends('admin.layout.template')

@section('content')
    <div class="container-fluid py-3">

        {{-- Judul dan Penjelasan --}}
        <div class="mb-4 text-center">
            <h3 class="fw-bold mb-2 text-primary">Daftar Pelanggan Cleanify</h3>
            <p class="text-muted">
                Halaman ini menampilkan seluruh data pelanggan yang terdaftar dalam sistem Cleanify.
            </p>
        </div>

        {{-- Tabel Mitra --}}
        <div class="card shadow-sm">
            <div class="card-body">
                <table id="mitraTable" class="table table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Alamat</th>
                            <th>Status</th>
                            <th>Total Order</th>
                            <th>Total Pesanan</th>
                            <th>Waktu bergabung</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pelanggans as $pelanggan)
                            <td>{{ $pelanggan->id }}</td>
                            <td>{{ $pelanggan->name }}</td>
                            <td>{{ $pelanggan->email }}</td>
                            <td>{{ $pelanggan->phone ?? '-' }}</td>
                            <td>{{ $pelanggan->address ?? '-' }}</td>
                            <td>{{ $pelanggan->status ?? '-' }}</td>
                            <td>{{ $pelanggan->total_order }}</td>
                            <td>Rp {{ number_format($pelanggan->total_belanja, 0, ',', '.') }}</td>
                            <td>{{ $pelanggan->created_at->format('d M Y') }}</td>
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
@endsection
