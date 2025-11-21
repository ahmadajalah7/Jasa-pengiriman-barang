@extends('layout.app')

@section('title', 'Dashboard Admin | PT Albantany')
@section('page-title', 'Dashboard')

@section('content')
<div class="page-heading mb-4">
    <h3 class="fw-bold">Dashboard {{ Auth::user()->name }}</h3>
    <p class="text-muted mb-1">Selamat datang admin 👋</p>
    <hr style="border-top: 2px solid #1A4AA8; width: 100%; margin-top: 0.25rem;">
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

                <!-- Card Total User -->
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card shadow-sm border-0 text-white" style="background-color: #3b82f6;">
                        <div class="card-body text-center py-4">
                            <i data-feather="users" class="mb-2" style="width: 28px; height: 28px;"></i>
                            <h6 class="fw-semibold text-white">Total User</h6>
                            <h4 class="fw-bold text-white">{{ $totalUsers }}</h4>
                        </div>
                    </div>
                </div>

                <!-- Card Total Barang -->
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card shadow-sm border-0 text-white" style="background-color: #3b82f6;">
                        <div class="card-body text-center py-4">
                            <i data-feather="box" class="mb-2" style="width: 28px; height: 28px;"></i>
                           <h6 class="fw-semibold text-white">Total Barang</h6>
                            <h4 class="fw-bold text-white">{{ $totalBarang }}</h4>
                        </div>
                    </div>
                </div>

                <!-- Card Pengiriman Aktif -->
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card shadow-sm border-0 text-white" style="background-color: #3b82f6;">
                        <div class="card-body text-center py-4">
                            <i data-feather="send" class="mb-2" style="width: 28px; height: 28px;"></i>
                            <h6 class="fw-semibold text-white">Pengiriman Diproses</h6>
                            <h4 class="fw-bold text-white">{{ $pengirimanDiproses }}</h4>
                        </div>
                    </div>
                </div>

                <!-- Card Pengiriman Selesai -->
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card shadow-sm border-0 text-white" style="background-color: #3b82f6;">
                        <div class="card-body text-center py-4">
                            <i data-feather="check-circle" class="mb-2" style="width: 28px; height: 28px;"></i>
                            <h6 class="fw-semibold text-white">Pengiriman Selesai</h6>
                            <h4 class="fw-bold text-white">{{ $pengirimanSelesai }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik Pengiriman -->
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

<!-- Chart Script -->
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
                    {{ $pengirimanDiproses }},
                    {{ $pengirimanDitolak }}
                ]
            }],
            xaxis: {
                categories: ['Selesai', 'Diproses', 'Dibatalkan'],
                labels: { style: { colors: '#6b7280' } }
            },
            colors: ['#16a34a', '#3b82f6', '#ef4444'],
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

        var chart = new ApexCharts(document.querySelector("#chart-status-pengiriman"), options);
        chart.render();
    });
</script>

{{-- Fix CSS untuk hilangkan scroll --}}
<style>
    html, body {
        height: 100%;
        overflow: hidden; /* Ini cegah scroll */
    }

    .wrapper {
        height: 100vh;
        overflow: hidden;
    }

    .main-content, .page-content {
        height: calc(100vh - 100px); /* Sesuaikan jika ada header */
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
