@extends('driver.template')

@section('content')
    <style>
        .profile-container {
            max-width: 500px;
            margin: auto;
        }

        .profile-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
            border: 1px solid #eee;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .profile-photo {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #f2f2f2;
        }

        .profile-name {
            font-size: 22px;
            font-weight: 700;
            margin-top: 12px;
            color: #222;
        }

        .profile-status-box {
            text-align: center;
            margin-top: 15px;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .status-online {
            background: #d9fdd3;
            color: #2f8f2f;
        }

        .status-offline {
            background: #ffe1e1;
            color: #c54444;
        }

        .info-list {
            margin-top: 20px;
        }

        .info-item {
            padding: 12px 0;
            border-bottom: 1px solid #efefef;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .label {
            font-size: 13px;
            color: #777;
        }

        .value {
            font-size: 15px;
            font-weight: 600;
            color: #333;
        }

        .toggle-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 25px;
            padding: 14px 18px;
            background: #f9f9f9;
            border-radius: 14px;
            border: 1px solid #e8e8e8;
        }

        .logout-btn {
            margin-top: 25px;
            width: 100%;
            padding: 12px;
            font-size: 15px;
        }
    </style>


    <div class="profile-container">

        <h4 class="fw-bold mb-3">Profil Driver</h4>

        <div class="profile-card">

            {{-- Foto & nama --}}
            <div class="profile-header">
                <img src="{{ asset('storage/' . ($driver->photo ?? 'default.png')) }}" class="profile-photo">
                <div class="profile-name">{{ $driver->name }}</div>

                <div class="profile-status-box">
                    @if ($driver->is_online)
                        <span class="status-badge status-online">Online</span>
                    @else
                        <span class="status-badge status-offline">Offline</span>
                    @endif
                </div>
            </div>

            {{-- Info --}}
            <div class="info-list">
                <div class="info-item">
                    <div class="label">Email</div>
                    <div class="value">{{ $driver->email }}</div>
                </div>

                <div class="info-item">
                    <div class="label">Telepon</div>
                    <div class="value">{{ $driver->phone }}</div>
                </div>

                <div class="info-item">
                    <div class="label">Alamat</div>
                    <div class="value">{{ $driver->address ?? '-' }}</div>
                </div>

                <div class="info-item">
                    <div class="label">Plat Kendaraan</div>
                    <div class="value">{{ $driver->plate }}</div>
                </div>

                <div class="info-item">
                    <div class="label">Status Verifikasi</div>
                    <div class="value">{{ ucfirst($driver->status) }}</div>
                </div>
            </div>

            {{-- Toggle Online --}}
            <div class="toggle-wrapper">
                <span style="font-weight:600;">Status Aktif</span>

                <label class="switch">
                    <input type="checkbox" id="toggleOnline" {{ $driver->is_online ? 'checked' : '' }}>
                    <span class="slider round"></span>
                </label>
            </div>

            {{-- Logout --}}
            <form action="{{ route('driver.logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger logout-btn">Logout</button>
            </form>

        </div>
    </div>


    {{-- Toggle CSS --}}
    <style>
        .switch {
            position: relative;
            display: inline-block;
            width: 52px;
            height: 28px;
        }

        .switch input {
            display: none;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: 0.4s;
            border-radius: 28px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 3px;
            bottom: 3px;
            background: white;
            transition: 0.4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: #2ecc71;
        }

        input:checked+.slider:before {
            transform: translateX(24px);
        }
    </style>


    {{-- Ajax Toggle --}}
    <script>
        document.getElementById("toggleOnline").addEventListener("change", function() {
            fetch("{{ route('driver.toggleOnline') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    is_online: this.checked ? 1 : 0
                })
            });
        });
    </script>
@endsection
