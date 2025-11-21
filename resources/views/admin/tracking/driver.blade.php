@extends('layout.app')

@section('title', 'Tracking Pengiriman Driver')
@section('page-title', 'Tracking Driver')

@section('content')
<div class="page-heading mb-3">
    <h3>Tracking Pengiriman Driver</h3>
</div>

<div class="card mb-4">
    <div class="card-body position-relative">
        <div id="map" style="height: 500px;"></div>
        <div id="jarakInfo" style="position: absolute; top: 15px; right: 20px; background-color: rgba(255,255,255,0.9); padding: 8px 15px; border-radius: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.2); font-weight: 500;">
            Jarak ke tujuan: <span id="jarakSisa">--</span> km
        </div>
    </div>
</div>

{{-- Daftar Ringkas --}}
<div class="card">
    <div class="card-header bg-primary text-white">
        <strong>Daftar Pengiriman Aktif</strong>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped mb-0">
                <thead class="table-light text-center">
                    <tr>
                        <th>No</th>
                        <th>Driver</th>
                        <th>Barang</th>
                        <th>Asal</th>
                        <th>Tujuan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="trackingTableBody">
                    <tr>
                        <td colspan="6" class="text-center text-muted">Memuat data...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Tombol Kembali di bawah --}}
<div class="mt-4 text-end">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-primary">← Kembali</a>
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    const map = L.map('map').setView([-2.5489, 118.0149], 5);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 18,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    const truckIcon = L.icon({
        iconUrl: '/icons/Truck.png',
        iconSize: [40, 40],
        iconAnchor: [20, 40],
        popupAnchor: [0, -40]
    });

    let driverMarker = null;
    let tujuanMarker = null;
    let routeLine = null;

    function hitungJarakKm(lat1, lon1, lat2, lon2) {
        const R = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a =
            Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
            Math.sin(dLon / 2) * Math.sin(dLon / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return (R * c).toFixed(2);
    }

    function updateTracking() {
        fetch('{{ route('admin.tracking.data') }}')
            .then(res => res.json())
            .then(data => {
                if (!data.length) {
                    document.getElementById('trackingTableBody').innerHTML = `
                        <tr><td colspan="6" class="text-center text-muted">Tidak ada data pengiriman aktif.</td></tr>`;
                    return;
                }

                const first = data[0];

                const driverLoc = [first.latitude, first.longitude];
                const tujuanLoc = [first.tujuan_latitude, first.tujuan_longitude];

                map.setView(driverLoc, 7);

                if (!driverMarker) {
                    driverMarker = L.marker(driverLoc, { icon: truckIcon })
                        .addTo(map)
                        .bindPopup(`<b>${first.name}</b>`)
                        .openPopup();
                } else {
                    driverMarker.setLatLng(driverLoc);
                }

                if (!tujuanMarker) {
                    tujuanMarker = L.marker(tujuanLoc).addTo(map).bindPopup("Tujuan");
                } else {
                    tujuanMarker.setLatLng(tujuanLoc);
                }

                if (routeLine) map.removeLayer(routeLine);

                routeLine = L.polyline([driverLoc, tujuanLoc], {
                    color: 'red',
                    weight: 4,
                    opacity: 0.8
                }).addTo(map);

                const jarak = hitungJarakKm(driverLoc[0], driverLoc[1], tujuanLoc[0], tujuanLoc[1]);
                document.getElementById('jarakSisa').textContent = jarak;

                const tbody = data.map((item, index) => `
                    <tr>
                        <td class="text-center">${index + 1}</td>
                        <td>${item.name}</td>
                        <td>${item.barang_title ?? '-'}</td>
                        <td>${item.asal ?? '-'}</td>
                        <td>${item.tujuan ?? '-'}</td>
                        <td class="text-center"><span class="badge bg-info">${item.status ?? '-'}</span></td>
                    </tr>
                `).join('');

                document.getElementById('trackingTableBody').innerHTML = tbody;
            })
            .catch(error => {
                console.error("Gagal memuat data tracking:", error);
            });
    }

    updateTracking();
    setInterval(updateTracking, 8000);
</script>
@endpush
