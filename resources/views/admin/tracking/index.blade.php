@extends('layout.app')

@section('title', 'Tracking Admin | PT Albantany')

@section('content')
<div class="page-title mb-4">
    <h3>Tracking Pengiriman</h3>
    <p class="text-muted">Lihat status dan perkembangan barang yang sedang dikirim.</p>
</div>

<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <strong>Data Tracking Barang</strong>
        <form action="{{ route('pelanggan.tracking') }}" method="GET" class="input-group input-group-sm" style="max-width: 300px;">
            <input type="text" name="search" class="form-control rounded-start" placeholder="Cari No Resi / Barang" value="{{ request('search') }}">
            <button type="submit" class="btn btn-light border rounded-end" title="Cari">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if($trackings->isEmpty())
            <div class="alert alert-info text-center">Tidak ada data pengiriman aktif.</div>
        @else
            <div class="table-responsive mt-3">
                <table class="table table-bordered table-striped align-middle" id="trackingTable">
                    <thead class="table-light text-center">
                        <tr>
                            <th>No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Asal</th>
                            <th>Tujuan</th>
                            <th>Driver</th>
                            <th>Status</th>
                            <th>Maps</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trackings as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-center">{{ $item->barang->code_barang ?? '-' }}</td>
                                <td>{{ $item->barang->title ?? '-' }}</td>
                                <td>{{ $item->barang->asal ?? '-' }}</td>
                                <td>{{ $item->barang->tujuan ?? '-' }}</td>
                                <td>{{ $item->user->name ?? '-' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-info">{{ $item->status->title ?? '-' }}</span>
                                </td>
                                <td class="text-center">
                                    @if($item->user && $item->user->latitude && $item->user->longitude)
                                        <button class="btn btn-sm btn-outline-primary" onclick="showMap(
                                            {{ $item->user->latitude }},
                                            {{ $item->user->longitude }},
                                            '{{ $item->user->name }}',
                                            {{ $item->barang->asal_latitude ?? 0 }},
                                            {{ $item->barang->asal_longitude ?? 0 }},
                                            {{ $item->barang->tujuan_latitude ?? 0 }},
                                            {{ $item->barang->tujuan_longitude ?? 0 }}
                                        )">
                                            <i class="bi bi-geo-alt"></i> Lihat Maps
                                        </button>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

{{-- Modal Map --}}
<div class="modal fade" id="mapModal" tabindex="-1" aria-labelledby="mapModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="mapModalLabel">Peta Lokasi Pengiriman</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div id="leafletMap" style="height: 500px;"></div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<!-- Leaflet -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    let leafletMap;
    let driverMarker, asalMarker, tujuanMarker, routeLine;

    function showMap(latDriver, lngDriver, driverName, asalLat, asalLng, tujuanLat, tujuanLng) {
        const modal = new bootstrap.Modal(document.getElementById('mapModal'));
        modal.show();

        setTimeout(() => {
            if (!leafletMap) {
                leafletMap = L.map('leafletMap').setView([asalLat, asalLng], 7);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 18,
                    attribution: '© OpenStreetMap'
                }).addTo(leafletMap);
            } else {
                leafletMap.setView([asalLat, asalLng], 7);
            }

            if (driverMarker) leafletMap.removeLayer(driverMarker);
            if (asalMarker) leafletMap.removeLayer(asalMarker);
            if (tujuanMarker) leafletMap.removeLayer(tujuanMarker);
            if (routeLine) leafletMap.removeLayer(routeLine);

            asalMarker = L.marker([asalLat, asalLng]).addTo(leafletMap).bindPopup('<b>Asal</b>');
            tujuanMarker = L.marker([tujuanLat, tujuanLng]).addTo(leafletMap).bindPopup('<b>Tujuan</b>');

            driverMarker = L.marker([latDriver, lngDriver], {
                icon: L.icon({
                    iconUrl: '/icons/driver.png',
                    iconSize: [40, 40],
                    iconAnchor: [20, 40],
                    popupAnchor: [0, -40]
                })
            }).addTo(leafletMap).bindPopup(`<strong>${driverName}</strong>`).openPopup();

            routeLine = L.polyline([[latDriver, lngDriver], [tujuanLat, tujuanLng]], {
                color: 'red',
                weight: 4,
                opacity: 0.8
            }).addTo(leafletMap);

        }, 300);
    }
</script>

<!-- DataTables -->
<script>
    $(document).ready(function () {
        $('#trackingTable').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                zeroRecords: "Data tidak ditemukan",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data tersedia",
                infoFiltered: "(difilter dari total _MAX_ data)",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Berikutnya"
                }
            },
            pageLength: 10
        });
    });
</script>
@endpush
