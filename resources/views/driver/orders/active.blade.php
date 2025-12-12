@extends('driver.template')

@section('content')
    <style>
        .order-container {
            padding: 15px;
        }

        .order-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            border: 1px solid #e9e9e9;
        }

        .price-header {
            font-size: 28px;
            font-weight: 700;
            color: #1b1b1b;
            margin-bottom: 20px;
        }

        .point-row {
            margin-bottom: 18px;
        }

        .point-title {
            font-size: 16px;
            font-weight: 700;
            color: #222;
            display: inline-block;
        }

        .point-address {
            font-size: 14px;
            color: #555;
            margin-top: 3px;
            line-height: 1.45;
        }

        .point-address a {
            color: #444;
            text-decoration: none;
        }

        .point-address a:hover {
            color: #0d6efd;
            text-decoration: underline;
        }

        .dot-green,
        .dot-blue {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 10px;
            position: relative;
            top: 1px;
        }

        .dot-green {
            background: #3cb043;
        }

        .dot-blue {
            background: #007bff;
        }

        .divider {
            width: 100%;
            height: 1px;
            background: #ececec;
            margin: 20px 0;
        }

        .distance-box {
            display: flex;
            justify-content: space-between;
            text-align: center;
            margin-bottom: 20px;
        }

        .distance-item .big {
            font-size: 18px;
            font-weight: 700;
            color: #222;
        }

        .distance-item .label {
            font-size: 13px;
            color: #777;
            margin-top: -2px;
        }

        .note-card {
            background: #fafafa;
            padding: 15px;
            border-radius: 10px;
            font-size: 14px;
            margin-top: 10px;
            border: 1px solid #e4e4e4;
        }

        .status-btn {
            width: 100%;
            padding: 14px;
            font-size: 17px;
            font-weight: 700;
            border-radius: 12px;
            border: none;
            background: linear-gradient(90deg, #ff7b47, #ff5722);
            color: white;
            text-align: center;
            box-shadow: 0 4px 12px rgba(255, 87, 34, 0.4);
            margin-top: 15px;
            transition: 0.2s;
        }

        .status-btn:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        .status-btn:active {
            transform: scale(0.98);
        }
    </style>


    <div class="order-container">

        <h4 class="fw-bold mb-3">Order Aktif</h4>

        <div class="order-card">

            {{-- ============================
            PERHITUNGAN JARAK
        ============================= --}}
            @php
                function hDist($lat1, $lon1, $lat2, $lon2)
                {
                    $theta = $lon1 - $lon2;
                    $dist =
                        sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +
                        cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
                    $dist = acos($dist);
                    return round(rad2deg($dist) * 111.18957696, 2);
                }

                $driver = auth()->guard('driver')->user();

                // Distance A → B
                $distanceToCustomer = hDist(
                    $driver->latitude,
                    $driver->longitude,
                    $currentOrder->latitude,
                    $currentOrder->longitude,
                );
                $distanceToLaundry = hDist(
                    $currentOrder->latitude,
                    $currentOrder->longitude,
                    $currentOrder->laundry->latitude,
                    $currentOrder->laundry->longitude,
                );
                $totalTrip = $distanceToCustomer + $distanceToLaundry;

                // ETA
                $eta = max(1, round($distanceToCustomer / 0.4)); // asumsi 24 km/jam

                // ONGKIR = berdasar customer → laundry
                if ($distanceToLaundry < 3) {
                    $ongkir = 9000;
                } elseif ($distanceToLaundry < 5) {
                    $ongkir = 12000;
                } elseif ($distanceToLaundry < 10) {
                    $ongkir = 15000;
                } else {
                    $ongkir = 20000;
                }
            @endphp

            {{-- ============================
            HARGA ONGKIR
        ============================= --}}
            <div class="price-header">Rp {{ number_format($ongkir) }}</div>

            {{-- Alamat Customer --}}
            <div class="point-row">
                <span class="dot-green"></span>
                <span class="point-title">Alamat Customer</span>
                <div class="point-address">
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $currentOrder->latitude }},{{ $currentOrder->longitude }}"
                        target="_blank">
                        {{ $currentOrder->address }}
                    </a>
                </div>
            </div>

            {{-- Alamat Laundry --}}
            <div class="point-row">
                <span class="dot-blue"></span>
                <span class="point-title">{{ $currentOrder->laundry->business_name }}</span>
                <div class="point-address">
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $currentOrder->laundry->latitude }},{{ $currentOrder->laundry->longitude }}"
                        target="_blank">
                        {{ $currentOrder->laundry->address }}
                    </a>
                </div>
            </div>

            <div class="divider"></div>

            {{-- Box Jarak --}}
            <div class="distance-box">

                <div class="distance-item">
                    <div class="big">{{ $distanceToCustomer }} km</div>
                    <div class="label">Sampai alamat</div>
                </div>

                <div class="distance-item">
                    <div class="big">{{ $eta }} menit</div>
                    <div class="label">Saat penjemputan</div>
                </div>

                <div class="distance-item">
                    <div class="big">{{ $totalTrip }} km</div>
                    <div class="label">Jarak perjalanan</div>
                </div>

            </div>

            {{-- Catatan --}}
            @if ($currentOrder->note)
                <div class="note-card">
                    <strong>Catatan</strong><br>
                    {{ $currentOrder->note }}
                </div>
            @endif

            {{-- ============================
    TOMBOL UPDATE STATUS SHOPEE STYLE
============================= --}}
            <div class="mt-3">

                @php
                    $nextStatus = [
                        'driver_assigned' => 'driver_on_the_way',
                        'driver_on_the_way' => 'driver_arrived',
                        'driver_arrived' => 'picked_up',
                        'picked_up' => 'on_the_way_to_laundry',
                        'on_the_way_to_laundry' => 'laundry_received',
                    ];

                    $statusLabel = [
                        'driver_assigned' => 'Berangkat ke Customer',
                        'driver_on_the_way' => 'Saya Sudah Sampai',
                        'driver_arrived' => 'Ambil Pakaian',
                        'picked_up' => 'Berangkat ke Laundry',
                        'on_the_way_to_laundry' => 'Sudah Sampai Laundry',
                    ];
                @endphp

                @if (isset($nextStatus[$currentOrder->status]))
                    <form action="{{ route('driver.order.updateStatus', $currentOrder->id) }}" method="POST">
                        @csrf

                        <input type="hidden" name="status" value="{{ $nextStatus[$currentOrder->status] }}">

                        <button class="status-btn">
                            {{ $statusLabel[$currentOrder->status] }} →
                        </button>
                    </form>
                @else
                    <div class="alert alert-success text-center mt-3">
                        ✔ Proses selesai. Pakaian sudah diterima Laundry.
                    </div>
                @endif

            </div>



        </div>

    </div>
@endsection
