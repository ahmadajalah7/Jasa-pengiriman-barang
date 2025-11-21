@extends('layout.app')

@section('title', 'Tugas | Driver')

@section('content')
@php $no = 1; @endphp

<div class="page-title mb-4">
    <h3>Data Barang Diproses</h3>
    <p class="text-muted">Daftar barang yang sedang Anda antar atau belum selesai.</p>
</div>

<section class="section">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <strong>Barang yang Sedang Diproses</strong>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @elseif(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($barangsDiproses->count() > 0)
                <table class="table table-striped" id="table1">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Pemilik</th>
                            <th>Status</th>
                            <th>Pembayaran</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($barangsDiproses as $trx)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $trx->barang->code_barang ?? '-' }}</td>
                                <td>{{ $trx->barang->title ?? '-' }}</td>
                                <td>{{ $trx->barang->user->name ?? '-' }}</td>
                                <td>
                                    @php
                                        $statusTitle = $trx->status->title ?? 'Tidak Dikenal';
                                        $statusColor = match($statusTitle) {
                                            'Draft' => 'warning',
                                            'Dipesan' => 'secondary',
                                            'Diproses' => 'info',
                                            'Dalam Pengiriman' => 'primary',
                                            'Selesai' => 'success',
                                            'Dibatalkan' => 'danger',
                                            default => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $statusColor }}">{{ $statusTitle }}</span>
                                </td>
                                <td>
                                    @if($trx->status_pembayaran === 'Sudah Dibayar')
                                        <span class="badge bg-success">Sudah Dibayar</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum Dibayar</span>
                                    @endif
                                </td>
                                <td><small>{{ \Str::limit($trx->notes ?? '-', 50) }}</small></td>
                                <td>
                                    @if($trx->status_ref == 2)
                                        {{-- ✅ Form antar barang dengan lokasi --}}
                                        <form action="{{ route('driver.approve', $trx->barang->id) }}" method="POST" onsubmit="return handleSubmitWithLocation(event, this)">
                                            @csrf
                                            <input type="hidden" name="latitude">
                                            <input type="hidden" name="longitude">
                                            <button class="btn btn-sm btn-warning w-100 mb-1">
                                                <i class="bi bi-truck"></i> Antar Barang
                                            </button>
                                        </form>
                                    @elseif($trx->status_ref == 3)
                                        <a href="{{ route('driver.selesai.form', $trx->barang->id) }}" class="btn btn-sm btn-success w-100 mb-1">
                                            <i class="bi bi-check-circle"></i> Selesaikan
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-primary w-100 mb-1" onclick="updateManualLocation()">
                                            <i class="bi bi-geo-alt"></i> Update Lokasi Sekarang
                                        </button>
                                    @else
                                        <span class="badge bg-secondary">Tidak Ada Aksi</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-info text-center">
                    Tidak ada barang yang sedang diproses saat ini.
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

@push('scripts')
<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
    // Fungsi ketika driver klik "Antar Barang"
    function handleSubmitWithLocation(event, form) {
        event.preventDefault();

        if (!navigator.geolocation) {
            alert('Browser tidak mendukung geolokasi.');
            return false;
        }

        navigator.geolocation.getCurrentPosition(function (position) {
            form.querySelector('input[name="latitude"]').value = position.coords.latitude;
            form.querySelector('input[name="longitude"]').value = position.coords.longitude;
            form.submit();
        }, function (error) {
            alert('Gagal mendapatkan lokasi: ' + error.message);
        });

        return false;
    }

    // Update lokasi manual
    function updateManualLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (position) {
                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;

                fetch("{{ route('driver.update.location.manual') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name=\"csrf-token\"]').getAttribute('content')
                    },
                    body: JSON.stringify({ latitude, longitude })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === "success") {
                        alert("✅ Lokasi berhasil diperbarui.");
                    } else {
                        alert("❌ Gagal memperbarui lokasi.");
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                    alert("❌ Terjadi kesalahan saat memperbarui lokasi.");
                });

            }, function (error) {
                alert('❌ Gagal mengambil lokasi: ' + error.message);
            });
        } else {
            alert('❌ Browser tidak mendukung geolokasi.');
        }
    }

    // Auto update lokasi driver setiap 10 detik
    document.addEventListener("DOMContentLoaded", function () {
        startAutoTracking();
    });

    function startAutoTracking() {
        if (navigator.geolocation) {
            setInterval(() => {
                navigator.geolocation.getCurrentPosition(function (position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    fetch("{{ route('driver.update.location.manual') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document.querySelector('meta[name=\"csrf-token\"]').getAttribute('content')
                        },
                        body: JSON.stringify({ latitude: lat, longitude: lng })
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log("Lokasi otomatis diperbarui:", data);
                    })
                    .catch(error => {
                        console.error("Gagal update otomatis:", error);
                    });
                });
            }, 10000);
        } else {
            console.warn('Browser tidak mendukung Geolocation API');
        }
    }
</script>
@endpush
