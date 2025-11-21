@extends('layout.app')

@section('title', 'Peta Pengiriman')

@section('content')
<div class="page-heading mb-3">
    <h3>Tracking pengiriman – {{ $trx->barang->title }}</h3>
</div>

<div class="card position-relative">
    <div class="card-body">
        <div id="map" style="height: 500px;"></div>

        <!-- Jarak tersisa -->
        <div id="distance-info"
             style="position: absolute; bottom: 20px; right: 20px; background: white;
                    padding: 10px 15px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);
                    font-weight: bold; z-index: 1000;">
            Jarak ke tujuan: <span id="distance-value">--</span> km
        </div>
    </div>
</div>

{{-- Tombol Kembali di bawah --}}
<div class="mt-4 text-end">
    <a href="{{ route('pelanggan.tracking') }}" class="btn btn-sm btn-outline-primary">← Kembali</a>
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    const asal = [{{ $asal_lat }}, {{ $asal_lng }}];
    const tujuan = [{{ $tujuan_lat }}, {{ $tujuan_lng }}];
    const transaksiId = {{ $trx->id }};

    const map = L.map('map').setView(asal, 6);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
    }).addTo(map);

    // Marker Asal
    const markerAsal = L.marker(asal).addTo(map).bindPopup('<b>Asal</b>');

    // Marker Tujuan
    const markerTujuan = L.marker(tujuan).addTo(map).bindPopup('<b>Tujuan</b>');

    // Garis dari Asal ke Tujuan
    L.polyline([asal, tujuan], {color: 'blue', weight: 3, dashArray: '5, 5'}).addTo(map);

    // Ikon truk
    const truckIcon = L.icon({
        iconUrl: '/icons/Truck.png', // ganti sesuai path ikon kamu
        iconSize: [40, 40],
        iconAnchor: [20, 40],
        popupAnchor: [0, -40]
    });

    let driverMarker = null;
    let routeToTujuan = null;

    // Fungsi untuk hitung jarak (km)
    function hitungJarakKm(coord1, coord2) {
        const R = 6371;
        const toRad = deg => deg * Math.PI / 180;
        const dLat = toRad(coord2[0] - coord1[0]);
        const dLon = toRad(coord2[1] - coord1[1]);
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(toRad(coord1[0])) * Math.cos(toRad(coord2[0])) *
                  Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return (R * c).toFixed(2);
    }

    // Update lokasi driver
    function updateDriverLocation() {
        fetch(`/pelanggan/tracking/${transaksiId}/lokasi`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const driverLoc = [data.latitude, data.longitude];

                    if (driverMarker) {
                        driverMarker.setLatLng(driverLoc);
                    } else {
                        driverMarker = L.marker(driverLoc, { icon: truckIcon }).addTo(map)
                            .bindPopup('<b>Driver</b>').openPopup();
                    }

                    if (routeToTujuan) {
                        map.removeLayer(routeToTujuan);
                    }

                    routeToTujuan = L.polyline([driverLoc, tujuan], {
                        color: 'red',
                        weight: 4,
                        opacity: 0.8
                    }).addTo(map);

                    const jarak = hitungJarakKm(driverLoc, tujuan);
                    document.getElementById('distance-value').textContent = jarak;
                } else {
                    console.log('Lokasi driver belum tersedia.');
                }
            });
    }

    updateDriverLocation();
    setInterval(updateDriverLocation, 5000);
</script>
@endpush
