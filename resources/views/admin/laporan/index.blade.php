@extends('layout.app')

@section('title', 'Laporan Admin | PT Albantany')
@section('content')
<div class="page-title mb-4">
    <h3>Filter Laporan Pengiriman</h3>
    <p class="text-muted">Gunakan form berikut untuk memfilter laporan berdasarkan periode waktu tertentu.</p>
</div>

<section class="section">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <strong>Form Filter Laporan</strong>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.laporan.filter') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="filter"><strong>Jenis Laporan</strong></label>
                        <select name="filter" id="filter" class="form-control" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="harian">Harian</option>
                            <option value="mingguan">Mingguan</option>
                            <option value="bulanan">Bulanan</option>
                            <option value="tahunan">Tahunan</option>
                        </select>
                    </div>

                    {{-- Input tanggal --}}
                    <div class="col-md-6" id="tanggal-wrapper" style="display:none;">
                        <label for="tanggal"><strong>Pilih Tanggal</strong></label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control">
                    </div>

                    {{-- Input bulan --}}
                    <div class="col-md-6" id="bulan-wrapper" style="display:none;">
                        <label for="bulan"><strong>Pilih Bulan</strong></label>
                        <input type="month" name="bulan" id="bulan" class="form-control">
                    </div>

                    {{-- Input tahun --}}
                    <div class="col-md-6" id="tahun-wrapper" style="display:none;">
                        <label for="tahun"><strong>Pilih Tahun</strong></label>
                        <input type="number" name="tahun" id="tahun" class="form-control" min="2000" max="{{ date('Y') }}">
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Lihat Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

{{-- Script dinamis --}}
<script>
document.getElementById('filter').addEventListener('change', function() {
    let value = this.value;

    // sembunyikan semua input dulu
    document.getElementById('tanggal-wrapper').style.display = 'none';
    document.getElementById('bulan-wrapper').style.display = 'none';
    document.getElementById('tahun-wrapper').style.display = 'none';

    if(value === 'harian' || value === 'mingguan') {
        document.getElementById('tanggal-wrapper').style.display = 'block';
    } else if(value === 'bulanan') {
        document.getElementById('bulan-wrapper').style.display = 'block';
    } else if(value === 'tahunan') {
        document.getElementById('tahun-wrapper').style.display = 'block';
    }
});
</script>
@endsection
