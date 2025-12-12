@extends('customer.template')

@section('content')
    <div class="container py-4">
        <h3 class="mb-3">Review Pesanan</h3>

        <h5>Data Pemesan</h5>
        <p><strong>Nama:</strong> {{ Auth::user()->name }}</p>
        <p><strong>No.Telp:</strong> {{ Auth::user()->phone }}</p>

        <button class="btn btn-outline-primary mb-3" onclick="toggleMap()">
            Pilih Lokasi dari Peta
        </button>

        <div class="mb-3 position-relative">
            <label class="form-label">Alamat Pengiriman</label>
            <input type="text" id="delivery_address" class="form-control"
                placeholder="Masukkan alamat atau pilih dari peta..." required>

            <div id="autocomplete-list" class="list-group position-absolute w-100 shadow"
                style="z-index:9999; max-height:250px; overflow-y:auto; display:none;">
            </div>
        </div>

        <div class="mb-3">
            <label for="note" class="form-label">Catatan (Wajib)</label>
            <textarea name="note" id="note" class="form-control" required placeholder="Contoh: nama gang, no rumah, dll.."></textarea>
        </div>

        <!-- MAP WRAPPER -->
        <div id="mapContainer"
            style="width:100%; max-width:500px; height:320px; border:1px solid #ccc; border-radius:8px; display:none; margin-bottom:20px; position:relative;">
            <div id="map" style="width:100%; height:100%; border-radius:8px;"></div>
            <button onclick="toggleMap()"
                style="position:absolute; top:8px; right:8px; background:red; color:white; border:none; padding:4px 8px; font-size:12px; border-radius:4px; z-index:999;">
                Tutup ✖
            </button>
        </div>

        <input type="hidden" id="latitude" name="latitude">
        <input type="hidden" id="longitude" name="longitude">

        <!-- Voucher -->
        <div class="mb-3">
            <label for="voucher" class="form-label">Kode Voucher</label>
            <div class="input-group flex-wrap">
                <input type="text" id="voucher" class="form-control mb-1 mb-md-0"
                    placeholder="Masukkan kode voucher...">
                <button class="btn btn-outline-primary ms-md-2" id="btn-check-voucher">Cek</button>
            </div>
            <div id="voucher-message" class="mt-2"></div>
            <input type="hidden" id="voucher_hidden" name="voucher">
        </div>

        <hr>

        <!-- Pesanan -->
        <h5>Pesanan Anda</h5>
        <div id="review-items">
            @foreach ($cartItems as $item)
                <div class="border rounded p-2 mb-2">
                    <strong>{{ $item->service->name }}</strong>
                    <p>Qty: {{ $item->quantity }}</p>
                    <p>Harga: Rp{{ number_format($item->service->price) }}</p>
                </div>
            @endforeach
        </div>

        <hr>

        <!-- Ringkasan Harga -->
        <div class="mt-3">
            <div class="d-flex justify-content-between">
                <span>Subtotal</span>
                <span id="subtotal-display">Rp{{ number_format($total) }}</span>
            </div>

            <div class="d-flex justify-content-between mt-1" id="discount-row" style="display:none;">
                <span>Potongan Voucher</span>
                <span style="color:red" id="discount-display">- Rp0</span>
            </div>


            <hr>

            <div class="d-flex justify-content-between fw-bold">
                <span>Total</span>
                <span id="total-display">Rp{{ number_format($total) }}</span>
            </div>
            <div class="d-flex justify-content-between fw-bold mt-1">
                <span>Ongkir (COD)</span>
                <span id="ongkir-display">Rp0</span>
            </div>

            <div class="alert alert-warning mt-3" style="font-size:12px;">
                <strong>Catatan Pembayaran:</strong><br>
                • <b>Biaya laundry</b> dibayarkan melalui <b>transfer</b> saat pemesanan.<br>
                • <b>Biaya ongkir</b> dibayarkan secara <b>tunai (COD)</b> langsung kepada driver.
            </div>
        </div>

        <!-- Tombol Bayar -->
        <button id="btn-pay-now" class="btn btn-primary w-100 mt-3">Bayar Sekarang</button>
    </div>

    {{-- OpenLayers --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol@v9.2.4/ol.css">
    <script src="https://cdn.jsdelivr.net/npm/ol@v9.2.4/dist/ol.js"></script>
@endsection

@push('scripts')
    <script>
        function formatRp(n) {
            return "Rp " + new Intl.NumberFormat("id-ID").format(Math.round(n));
        }
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const calcShippingUrl = "{{ route('calc.shipping') }}";
            const checkoutUrl = "{{ route('checkout') }}";
            const csrfToken = "{{ csrf_token() }}";

            const subtotalDisplay = document.getElementById('subtotal-display');
            const discountRow = document.getElementById('discount-row');
            const discountDisplay = document.getElementById('discount-display');
            const ongkirDisplay = document.getElementById('ongkir-display');
            const totalDisplay = document.getElementById('total-display');
            const voucherHidden = document.getElementById('voucher_hidden');

            const subtotal = {{ $total }};
            let currentDiscount = 0;
            let currentOngkir = 0;

            function calculateShipping() {
                const lat = parseFloat(document.getElementById("latitude").value);
                const lon = parseFloat(document.getElementById("longitude").value);
                const voucher = document.getElementById("voucher")?.value || null;

                if (!lat || !lon) {
                    updateDisplays();
                    return;
                }

                fetch(calcShippingUrl, {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": csrfToken,
                            "Content-Type": "application/json",
                        },
                        body: JSON.stringify({
                            latitude: lat,
                            longitude: lon,
                            voucher: voucher
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status !== 'success') return;
                        currentDiscount = parseFloat(data.discount || 0);
                        currentOngkir = parseFloat(data.ongkir || 0);

                        discountRow.style.display = currentDiscount > 0 ? 'flex' : 'none';
                        discountDisplay.innerText = currentDiscount > 0 ? "- " + new Intl.NumberFormat('id-ID')
                            .format(currentDiscount) : "- Rp0";

                        ongkirDisplay.innerText = formatRp(currentOngkir);
                        updateDisplays();
                    })
                    .catch(err => console.error(err));
            }

            function updateDisplays() {
                const laundryAfterDiscount = Math.max(subtotal - currentDiscount, 0);
                // Total hanya harga laundry, tanpa ongkir
                const finalTotal = laundryAfterDiscount;

                subtotalDisplay.innerText = formatRp(subtotal);
                totalDisplay.innerText = formatRp(finalTotal);
            }


            document.getElementById('btn-check-voucher').addEventListener('click', function() {
                const code = document.getElementById('voucher').value.trim();
                if (!code) {
                    const msg = document.getElementById('voucher-message');
                    msg.innerText = "Masukkan kode voucher.";
                    msg.className = "text-danger";
                    return;
                }
                voucherHidden.value = code;
                calculateShipping();
                const msg = document.getElementById('voucher-message');
                msg.innerText = "Memeriksa voucher...";
                msg.className = "text-muted";
            });

            document.getElementById('btn-pay-now').addEventListener('click', function() {
                const address = document.getElementById("delivery_address").value || '';
                const voucher = document.getElementById('voucher_hidden').value || null;
                const note = document.getElementById('note').value || '';
                const lat = document.getElementById("latitude").value;
                const lon = document.getElementById("longitude").value;

                if (!address) return Swal.fire("Perhatian", "Alamat pengiriman harus diisi!", "warning");
                if (!note || note.length < 5) return Swal.fire("Perhatian", "Catatan minimal 5 karakter!",
                    "warning");
                if (!lat || !lon) return Swal.fire("Perhatian", "Silakan pilih lokasi di peta!", "warning");

                fetch(checkoutUrl, {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": csrfToken,
                            "Content-Type": "application/json",
                        },
                        body: JSON.stringify({
                            address,
                            voucher,
                            note,
                            latitude: parseFloat(lat),
                            longitude: parseFloat(lon)
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'error') return Swal.fire("Gagal", data.message ||
                            "Checkout gagal", "error");

                        snap.pay(data.snap_token, {
                            onSuccess: function() {
                                Swal.fire("Pembayaran Berhasil!", "", "success").then(() =>
                                    window.location.href = "/customer/dashboard");
                            },
                            onPending: function() {
                                Swal.fire("Menunggu Pembayaran...", "", "info").then(() =>
                                    window.location.href = "/customer/dashboard");
                            },
                            onError: function(err) {
                                console.error(err);
                                Swal.fire("Pembayaran Gagal!", "", "error");
                            }
                        });
                    })
                    .catch(err => {
                        console.error(err);
                        Swal.fire("Error", "Terjadi kesalahan saat checkout", "error");
                    });

            });

            window.calculateShipping = calculateShipping;
        });
    </script>
@endpush
