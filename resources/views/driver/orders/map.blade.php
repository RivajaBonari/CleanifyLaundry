@extends('driver.template')

@section('content')
<h4 class="mb-3">Navigasi ke Customer</h4>
<div id="map" style="height: 500px;"></div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<script>
    const driverLat = {{ $driver->latitude ?? '0' }};
    const driverLng = {{ $driver->longitude ?? '0' }};
    const customerLat = {{ $order->customer->latitude ?? '0' }};
    const customerLng = {{ $order->customer->longitude ?? '0' }};

    const map = L.map('map').setView([driverLat, driverLng], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Marker driver
    const driverMarker = L.marker([driverLat, driverLng]).addTo(map)
        .bindPopup('Posisi Anda').openPopup();

    // Marker customer
    const customerMarker = L.marker([customerLat, customerLng]).addTo(map)
        .bindPopup('Alamat Customer').openPopup();

    // Draw route (straight line)
    const route = L.polyline([
        [driverLat, driverLng],
        [customerLat, customerLng]
    ], {color: 'blue'}).addTo(map);

    map.fitBounds(route.getBounds());
</script>
@endsection
