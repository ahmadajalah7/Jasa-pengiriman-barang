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
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="page-content">
    <section class="row">
        <div class="col-12 col-lg-12">
            <div class="row g-3">

                <!-- Total User -->
                <div class="col-6 col-lg-3">
                    <div class="card text-white" style="background:#3b82f6;">
                        <div class="card-body text-center">
                            <small class="text-white">Total User</small>
<h5 class="text-white fw-bold">{{ $totalUsers }}</h5>
                        </div>
                    </div>
                </div>

                <!-- Total Barang -->
                <div class="col-6 col-lg-3">
                    <div class="card text-white" style="background:#3b82f6;">
                        <div class="card-body text-center">
                            <small class="text-white">Total Barang</small>
<h5 class="text-white fw-bold">{{ $totalBarang }}</h5>
                        </div>
                    </div>
                </div>

                <!-- Diproses -->
                <div class="col-6 col-lg-3">
                    <div class="card text-white" style="background:#3b82f6;">
                        <div class="card-body text-center">
                            <small class="text-white">Diproses</small>
<h5 class="text-white fw-bold">{{ $pengirimanDiproses }}</h5>
                        </div>
                    </div>
                </div>

                <!-- Selesai -->
                <div class="col-6 col-lg-3">
                    <div class="card text-white" style="background:#3b82f6;">
                        <div class="card-body text-center">
                            <small class="text-white">Selesai</small>
<h5 class="text-white fw-bold">{{ $pengirimanSelesai }}</h5>
                        </div>
                    </div>
                </div>

            </div>

            <!-- DATA UNTUK JS -->
            <div id="chart-data"
                data-selesai="{{ $pengirimanSelesai ?? 0 }}"
                data-diproses="{{ $pengirimanDiproses ?? 0 }}"
                data-ditolak="{{ $pengirimanDitolak ?? 0 }}">
            </div>

            <!-- Chart -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Statistik Pengiriman</h5>
                        </div>
                        <div class="card-body">
                            <div id="chart-status-pengiriman"></div>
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

    const el = document.getElementById('chart-data');

    const selesai = parseInt(el.dataset.selesai);
    const diproses = parseInt(el.dataset.diproses);
    const ditolak = parseInt(el.dataset.ditolak);

    var options = {
        chart: {
            type: 'bar',
            height: 350
        },
        series: [{
            name: 'Jumlah',
            data: [selesai, diproses, ditolak]
        }],
        xaxis: {
            categories: ['Selesai', 'Diproses', 'Dibatalkan']
        },
        colors: ['#16a34a', '#3b82f6', '#ef4444']
    };

    var chart = new ApexCharts(document.querySelector("#chart-status-pengiriman"), options);
    chart.render();
});
</script>

@endsection

<style>
/* HILANGKAN SEMUA SCROLL */
html, body {
    height: 100%;
    margin: 0 !important;
    padding: 0 !important;
    overflow: hidden !important;
}

/* WRAPPER LAYOUT (biasanya dari layout.app) */
#wrapper, .wrapper, .main-wrapper {
    height: 100vh !important;
    overflow: hidden !important;
}

/* CONTENT UTAMA */
.main-content, .page-content, .content-wrapper {
    height: 100vh !important;
    overflow: hidden !important;
}

/* CONTAINER */
.container-fluid {
    height: 100vh !important;
    display: flex;
    flex-direction: column;
    overflow: hidden !important;
}

/* CARD BIAR FLEX */
.card {
    flex: 1;
    overflow: hidden;
}

/* CHART BIAR NGGAK KEBESARAN */
#chart-status-pengiriman {
    height: 200px !important;
}

/* HAPUS MARGIN YANG BIKIN TURUN */
.row {
    margin: 0 !important;
}
</style>