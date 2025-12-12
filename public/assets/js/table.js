 $(document).ready(function() {
            // Inisialisasi DataTable
            const table = $('#mitraTable').DataTable({
                ordering: false,
                pageLength: 5,
                language: {
                    search: "🔍 Cari:",
                    lengthMenu: "Tampilkan _MENU_ data per halaman",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    paginate: {
                        next: "Berikutnya",
                        previous: "Sebelumnya"
                    },
                    zeroRecords: "Tidak ada data yang cocok"
                }
            }); 
        });