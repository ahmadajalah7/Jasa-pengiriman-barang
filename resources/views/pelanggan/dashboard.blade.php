@extends('layout.app')

@section('title', 'Dashboard Pelanggan')
@section('page-title', 'Dashboard')

@section('content')
<div class="page-heading mb-4">
    <h3 class="fw-bold">Dashboard {{ Auth::user()->name }}</h3>
    <p class="text-muted mb-1">Selamat datang pelanggan 👋</p>
    <hr style="border-top: 2px solid #1A4AA8; width: 100%; margin-top: 0.25rem;">
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Sukses!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="page-content">
    <section class="row">
        <div class="col-12 col-lg-12">
            <div class="row g-3">

                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card shadow-sm border-0 text-white"
                         style="background-color: #3b82f6;">
                        <div class="card-body text-center py-4">
                            <i data-feather="package" class="mb-2"
                               style="width: 28px; height: 28px;"></i>
                            <h6 class="fw-semibold text-white">Total Barang</h6>
                            <h4 class="fw-bold text-white">
                                {{ $totalBarang ?? 0 }}
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card shadow-sm border-0 text-white"
                         style="background-color: #3b82f6;">
                        <div class="card-body text-center py-4">
                            <i data-feather="truck" class="mb-2"
                               style="width: 28px; height: 28px;"></i>
                            <h6 class="fw-semibold text-white">
                                Pengiriman Diproses
                            </h6>
                            <h4 class="fw-bold text-white">
                                {{ $pengirimanDiproses ?? 0 }}
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card shadow-sm border-0 text-white"
                         style="background-color: #3b82f6;">
                        <div class="card-body text-center py-4">
                            <i data-feather="check-circle" class="mb-2"
                               style="width: 28px; height: 28px;"></i>
                            <h6 class="fw-semibold text-white">
                                Pengiriman Selesai
                            </h6>
                            <h4 class="fw-bold text-white">
                                {{ $pengirimanSelesai ?? 0 }}
                            </h4>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card shadow-sm border-0 text-white"
                         style="background-color: #ef4444;">
                        <div class="card-body text-center py-4">
                            <i data-feather="x-circle" class="mb-2"
                               style="width: 28px; height: 28px;"></i>
                            <h6 class="fw-semibold text-white">
                                Pengiriman Ditolak
                            </h6>
                            <h4 class="fw-bold text-white">
                                {{ $pengirimanDitolak ?? 0 }}
                            </h4>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white">
                            <h5 class="fw-bold mb-0">
                                Statistik Pengiriman
                            </h5>
                        </div>

                        <div class="card-body">
                            <div id="chart-status-pengiriman"
                                 style="width: 100%; min-height: 350px;">
                            </div>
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
    var chartElement = document.getElementById("chart-status-pengiriman");

    if (!chartElement) {
        return;
    }

    var options = {
        chart: {
            type: "bar",
            height: 350,
            toolbar: {
                show: false
            }
        },

        series: [{
            name: "Jumlah",
            data: [
                Number("{{ $pengirimanSelesai ?? 0 }}"),
                Number("{{ $pengirimanDiproses ?? 0 }}"),
                Number("{{ $pengirimanDitolak ?? 0 }}")
            ]
        }],

        xaxis: {
            categories: ["Selesai", "Diproses", "Ditolak"],
            labels: {
                style: {
                    colors: "#6b7280"
                }
            }
        },

        colors: ["#22c55e", "#3b82f6", "#ef4444"],

        dataLabels: {
            enabled: true,
            style: {
                fontSize: "14px",
                fontWeight: "bold"
            }
        },

        plotOptions: {
            bar: {
                borderRadius: 6,
                columnWidth: "40%"
            }
        },

        responsive: [{
            breakpoint: 768,
            options: {
                chart: {
                    height: 300
                },
                plotOptions: {
                    bar: {
                        columnWidth: "50%"
                    }
                }
            }
        }]
    };

    var chart = new ApexCharts(chartElement, options);
    chart.render();
});
</script>

{{-- CSS Perbaikan Scroll Dashboard --}}
<style>
    html,
    body {
        min-height: 100%;
        height: auto;
        overflow-x: hidden;
        overflow-y: auto;
    }

    .wrapper {
        min-height: 100vh;
        height: auto;
        overflow: visible;
    }

    .main-content,
    .page-content {
        height: auto;
        min-height: 0;
        overflow: visible;
    }

    .page-content .card,
    .page-content .card-body,
    .page-content .row,
    .page-content section,
    .page-content [class*="col-"] {
        overflow: visible;
    }

    #chart-status-pengiriman {
        width: 100%;
        max-width: 100%;
        overflow: visible;
    }

    @media (max-width: 768px) {
        .page-heading {
            margin-bottom: 1rem !important;
        }

        .page-content .card-body {
            padding: 1rem;
        }

        #chart-status-pengiriman {
            min-height: 300px;
        }
    }
</style>
@endsection