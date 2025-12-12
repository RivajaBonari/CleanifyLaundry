<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Driver Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }

        .mobile-container {
            max-width: 480px;
            margin: auto;
            min-height: 100vh;
            background: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        /* Bottom Nav */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 480px;
            background: #fff;
            border-top: 1px solid #ddd;
            padding: 8px 0;
            display: flex;
            justify-content: space-around;
            z-index: 999;
        }

        .bottom-nav a {
            text-align: center;
            flex-grow: 1;
            color: #777;
            font-size: 13px;
            text-decoration: none;
        }

        .bottom-nav a.active {
            color: #0d6efd;
            font-weight: bold;
        }

        .bottom-nav i {
            font-size: 20px;
            display: block;
        }

        .swipe-container {
            position: relative;
            width: 100%;
            max-width: 350px;
            margin: 20px auto;
            height: 55px;
        }

        .swipe-bg {
            background: #ff7043;
            border-radius: 50px;
            width: 100%;
            height: 100%;
            position: absolute;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-weight: bold;
            font-size: 15px;
        }

        .swipe-button {
            width: 55px;
            height: 55px;
            background: white;
            border-radius: 50%;
            position: absolute;
            left: 0;
            top: 0;
            z-index: 10;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #ff7043;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
            transition: 0.2s;
        }

        .swipe-button.active {
            background: #4caf50;
            color: white;
        }
    </style>

</head>

<body>

    <div class="mobile-container">

        <!-- Main Content -->
        <div class="p-3">
            @yield('content')
        </div>
        @if (Auth::guard('driver')->user()->is_online == 0)
            <div class="swipe-container mt-4">
                <div id="swipeBtn" class="swipe-button">
                    <span class="swipe-arrow">›</span>
                </div>
                <div class="swipe-bg">
                    <span id="swipeText">Geser untuk Online</span>
                </div>
            </div>
        @endif

    </div>

    <!-- Bottom Navbar -->
    <div class="bottom-nav">
        <a href="{{ route('driver.orders') }}" class="{{ request()->routeIs('driver.orders') ? 'active' : '' }}">
            <i class="bi bi-list-check"></i>
            Order
        </a>

        <a href="{{ route('driver.active') }}" class="{{ request()->routeIs('driver.active') ? 'active' : '' }}">
            <i class="bi bi-truck"></i>
            Aktif
        </a>

        <a href="{{ route('driver.profile') }}" class="{{ request()->routeIs('driver.profile') ? 'active' : '' }}">
            <i class="bi bi-person"></i>
            Profil
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script>
        if (navigator.geolocation) {
            function updateDriverLocation() {
                navigator.geolocation.getCurrentPosition(function(position) {
                    const latitude = position.coords.latitude;
                    const longitude = position.coords.longitude;

                    fetch("{{ route('driver.updateLocation') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({
                                latitude: latitude,
                                longitude: longitude
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === "success") {
                                console.log("Location updated:", latitude, longitude);
                            }
                        })
                        .catch(err => console.error("Error updating location:", err));
                }, function(error) {
                    console.error("Geolocation error:", error);
                });
            }

            // Update lokasi tiap 10 detik
            setInterval(updateDriverLocation, 10000);
        } else {
            alert("Geolocation is not supported by your browser");
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* Custom kecil untuk mobile */
        .swal2-popup {
            width: 260px !important;
            /* default 500px */
            padding: 15px !important;
            border-radius: 12px !important;
        }

        .swal2-title {
            font-size: 18px !important;
            /* default 24px */
        }

        .swal2-html-container {
            font-size: 14px !important;
            /* default 16px */
        }

        .swal2-confirm {
            font-size: 14px !important;
            padding: 6px 12px !important;
            border-radius: 8px !important;
        }
    </style>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                confirmButtonColor: '#3085d6'
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '{{ session('error') }}',
                confirmButtonColor: '#d33'
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                confirmButtonColor: '#d33'
            });
        </script>
    @endif

    <script>
        let swipeBtn = document.getElementById("swipeBtn");
        let swipeText = document.getElementById("swipeText");

        let isDragging = false;
        let startX = 0;

        function start(e) {
            isDragging = true;
            startX = e.touches ? e.touches[0].clientX : e.clientX;
        }

        function move(e) {
            if (!isDragging) return;

            let currentX = e.touches ? e.touches[0].clientX : e.clientX;
            let moveX = currentX - startX;

            let maxMove = document.querySelector(".swipe-container").offsetWidth - 60;

            if (moveX < 0) moveX = 0;
            if (moveX > maxMove) moveX = maxMove;

            swipeBtn.style.left = moveX + "px";
        }

        function end() {
            isDragging = false;

            let maxMove = document.querySelector(".swipe-container").offsetWidth - 60;
            let currentX = parseInt(swipeBtn.style.left);

            if (currentX >= maxMove - 10) {
                swipeSuccess();
            } else {
                swipeBtn.style.left = "0px";
            }
        }

        swipeBtn.addEventListener("touchstart", start);
        swipeBtn.addEventListener("touchmove", move);
        swipeBtn.addEventListener("touchend", end);

        swipeBtn.addEventListener("mousedown", start);
        document.addEventListener("mousemove", move);
        document.addEventListener("mouseup", end);

        function swipeSuccess() {
            swipeBtn.classList.add("active");
            swipeText.innerHTML = "Online";

            fetch("{{ route('driver.toggleOnline') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        is_online: 1
                    })
                })
                .then(res => res.json())
                .then(() => {
                    setTimeout(() => window.location.reload(), 300);
                });
        }
    </script>

</body>

</html>
