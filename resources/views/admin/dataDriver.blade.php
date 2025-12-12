@extends('admin.layout.template')

@section('content')
<div class="container-fluid py-3">

    {{-- Judul dan Penjelasan --}}
    <div class="mb-4 text-center">
        <h3 class="fw-bold mb-2 text-primary">Daftar Pengemudi Cleanify</h3>
        <p class="text-muted">
            Halaman ini menampilkan seluruh data pengemudi yang terdaftar dalam sistem Cleanify.
            Klik baris untuk melihat detail dan melakukan verifikasi.
        </p>
    </div>

    {{-- Tabel Pengemudi --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <table id="driverTable" class="table table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Alamat</th>
                        <th>No. Plat</th>
                        <th>File</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($drivers as $driver)
                    <tr data-id="{{ $driver->id }}">
                        <td>{{ $driver->name }}</td>
                        <td>{{ $driver->email }}</td>
                        <td>{{ $driver->phone }}</td>
                        <td>{{ $driver->address }}</td>
                        <td>{{ $driver->plate }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-1">
                                <a href="{{ asset('storage/' . $driver->sim) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $driver->sim) }}"
                                        class="rounded-circle border border-2" width="35" height="35">
                                </a>
                                <a href="{{ asset('storage/' . $driver->stnk) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $driver->stnk) }}"
                                        class="rounded-circle border border-2" width="35" height="35">
                                </a>
                                <a href="{{ asset('storage/' . $driver->ktp) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $driver->ktp) }}"
                                        class="rounded-circle border border-2" width="35" height="35">
                                </a>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $driver->status == 'approved' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $driver->status ?? 'pending' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detail Driver -->
<div class="modal fade" id="driverDetailModal" tabindex="-1" aria-labelledby="driverDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content shadow-lg border-0 rounded-4">
      <div class="modal-header bg-primary text-white rounded-top-4">
        <h5 class="modal-title fw-bold" id="driverDetailLabel">Detail Pengemudi</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-3 align-items-center">
          <div class="col-md-4 text-center">
            <img id="detail-photo" src="" class="img-fluid rounded-circle border border-3 mb-3" width="120">
            <h6 id="detail-name" class="fw-bold"></h6>
            <span id="detail-status" class="badge bg-warning text-dark"></span>
          </div>
          <div class="col-md-8">
            <ul class="list-group list-group-flush">
              <li class="list-group-item"><strong>Email:</strong> <span id="detail-email"></span></li>
              <li class="list-group-item"><strong>No. HP:</strong> <span id="detail-phone"></span></li>
              <li class="list-group-item"><strong>Alamat:</strong> <span id="detail-address"></span></li>
              <li class="list-group-item"><strong>No. Plat:</strong> <span id="detail-plate"></span></li>
              <li class="list-group-item">
                <strong>Dokumen:</strong><br>
                <a id="detail-sim" href="#" target="_blank" class="badge bg-secondary-subtle text-secondary me-2">Lihat SIM</a>
                <a id="detail-stnk" href="#" target="_blank" class="badge bg-secondary-subtle text-secondary me-2">Lihat STNK</a>
                <a id="detail-ktp" href="#" target="_blank" class="badge bg-secondary-subtle text-secondary">Lihat KTP</a>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
        <button type="button" id="verifyBtn" class="btn btn-success">Verifikasi Pengemudi</button>
      </div>
    </div>
  </div>
</div>

{{-- SCRIPT --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
  const table = $('#driverTable').DataTable({
    ordering: false,
    pageLength: 5,
    language: {
      search: "🔍 Cari Pengemudi:",
      lengthMenu: "Tampilkan _MENU_ data per halaman",
      info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
      paginate: { next: "Berikutnya", previous: "Sebelumnya" },
      zeroRecords: "Tidak ada data yang cocok"
    }
  });

  let selectedDriverId = null;
  let selectedRow = null;

  // Klik baris → tampil modal detail
  $('#driverTable tbody').on('click', 'tr', function() {
    const row = $(this);
    selectedRow = row;
    selectedDriverId = row.data('id');

    $('#detail-name').text(row.find('td:eq(0)').text());
    $('#detail-email').text(row.find('td:eq(1)').text());
    $('#detail-phone').text(row.find('td:eq(2)').text());
    $('#detail-address').text(row.find('td:eq(3)').text());
    $('#detail-plate').text(row.find('td:eq(4)').text());
    $('#detail-status').text(row.find('td:eq(6)').text());

    const sim = row.find('td:eq(5) a:nth-child(1)').attr('href');
    const stnk = row.find('td:eq(5) a:nth-child(2)').attr('href');
    const ktp = row.find('td:eq(5) a:nth-child(3)').attr('href');
    const photo = row.find('td:eq(5) img:first').attr('src');

    $('#detail-photo').attr('src', photo);
    $('#detail-sim').attr('href', sim);
    $('#detail-stnk').attr('href', stnk);
    $('#detail-ktp').attr('href', ktp);

    const modal = new bootstrap.Modal(document.getElementById('driverDetailModal'));
    modal.show();
  });

  // Tombol verifikasi
  $('#verifyBtn').on('click', function() {
    if (!selectedDriverId) return;

    $.ajax({
      url: `/admin/drivers/${selectedDriverId}/verify`,
      method: 'POST',
      data: { _token: '{{ csrf_token() }}' },
      success: function(res) {
        // Update tampilan status di tabel tanpa reload
        selectedRow.find('td:eq(6) span')
          .removeClass('bg-warning text-dark')
          .addClass('bg-success text-white')
          .text('approved');

        $('#detail-status')
          .removeClass('bg-warning text-dark')
          .addClass('bg-success text-white')
          .text('approved');

        alert('✅ Pengemudi berhasil diverifikasi!');
      },
      error: function() {
        alert('❌ Terjadi kesalahan saat memverifikasi.');
      }
    });
  });
});
</script>
@endsection
