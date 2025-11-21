@extends('layout.app')

@section('title', 'Dashboard Driver| PT Albantany')
@section('page-title', 'Dashboard Driver')

@section('content')
<div class="page-heading mb-3">
    <h3 class="fw-bold">Dashboard {{ Auth::user()->name }}</h3>
    <p class="text-muted mb-2">Selamat datang Driver 👋</p>
    <hr>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Sukses!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="page-content" style="overflow: hidden;">
    <section class="row">
        <div class="col-12 col-lg-12">
            <div class="row g-3">

                <!-- Total Barang Ditugaskan -->
                <div class="col-6 col-lg-4 col-md-6">
                    <div class="card shadow-sm border-0 text-white" style="background-color: #3b82f6;">
                        <div class="card-body text-center py-4">
                            <i data-feather="package" class="mb-2" style="width: 28px; height: 28px;"></i>
                            <h6 class="fw-semibold text-white">Barang Ditugaskan</h6>
                            <h4 class="fw-bold text-white">{{ $totalBarangDitugaskan ?? 0 }}</h4>
                        </div>
                    </div>
                </div>

                <!-- Pengiriman Aktif -->
                <div class="col-6 col-lg-4 col-md-6">
                    <div class="card shadow-sm border-0 text-white" style="background-color: #3b82f6;">
                        <div class="card-body text-center py-4">
                            <i data-feather="truck" class="mb-2" style="width: 28px; height: 28px;"></i>
                            <h6 class="fw-semibold text-white">Pengiriman Aktif</h6>
                            <h4 class="fw-bold text-white">{{ $pengirimanAktif ?? 0 }}</h4>
                        </div>
                    </div>
                </div>

                <!-- Pengiriman Selesai -->
                <div class="col-6 col-lg-4 col-md-6">
                    <div class="card shadow-sm border-0 text-white" style="background-color: #3b82f6;">
                        <div class="card-body text-center py-4">
                            <i data-feather="check-circle" class="mb-2" style="width: 28px; height: 28px;"></i>
                            <h6 class="fw-semibold text-white">Pengiriman Selesai</h6>
                            <h4 class="fw-bold text-white">{{ $pengirimanSelesai ?? 0 }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Grafik Statistik --}}
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white">
                            <h5 class="fw-bold">Statistik Pengiriman</h5>
                        </div>
                        <div class="card-body">
                            <div id="chart-status-pengiriman" style="min-height: 350px;"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var options = {
            chart: {
                type: 'bar',
                height: 350,
                toolbar: { show: false }
            },
            series: [{
                name: 'Jumlah',
                data: [
                    {{ $pengirimanSelesai }},
                    {{ $pengirimanAktif }},
                    {{ $totalBarangDitugaskan }}
                ]
            }],
            xaxis: {
                categories: ['Selesai', 'Aktif', 'Ditugaskan'],
                labels: { style: { colors: '#6b7280' } }
            },
            colors: ['#22c55e', '#3b82f6', '#8b5cf6'],
            dataLabels: {
                enabled: true,
                style: { fontSize: '14px', fontWeight: 'bold' }
            },
            plotOptions: {
                bar: {
                    borderRadius: 6,
                    columnWidth: '40%'
                }
            },
        };

        new ApexCharts(document.querySelector("#chart-status-pengiriman"), options).render();
    });
</script>

@push('scripts')
<script>
    function updateDriverLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (position) {
                fetch("{{ route('driver.update.location') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude,
                    }),
                })
                .then(response => response.json())
                .then(data => {
                    console.log("Lokasi berhasil diperbarui:", data);
                })
                .catch(error => {
                    console.error("Gagal mengirim lokasi:", error);
                });
            });
        } else {
            console.warn("Browser tidak mendukung geolocation.");
        }
    }

    updateDriverLocation();
    setInterval(updateDriverLocation, 30000);
</script>
@endpush

{{-- CSS agar tidak scroll --}}
<style>
    html, body {
        height: 100%;
        overflow: hidden;
    }

    .wrapper {
        height: 100vh;
        overflow: hidden;
    }

    .main-content, .page-content {
        height: calc(100vh - 100px);
        overflow-y: hidden !important;
    }

    .card-body, .row, .col-12, section {
        overflow: hidden !important;
    }

    #chart-status-pengiriman {
        max-height: 300px;
        overflow: hidden;
    }
</style>
@endsection
