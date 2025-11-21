@extends('layout.app')

@section('title', 'Laporan Pengiriman - Owner')

@section('content')
<div class="page-title mb-4">
    <h3 class="fw-bold">Laporan Pengiriman</h3>
    <hr style="border-top: 2px solid #1A4AA8; width: 100%; margin-top: 0.25rem;">
</div>

<div class="card">
    <div class="card-body">

        {{-- Filter --}}
        <form method="GET" action="{{ route('owner.laporan') }}" class="row g-3 mb-4">
            <div class="col-md-4">
                <label for="tanggal" class="form-label">Filter Tanggal</label>
                <input type="date" id="tanggal" name="tanggal" value="{{ request('tanggal') }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label for="bulan" class="form-label">Filter Bulan</label>
                <input type="month" id="bulan" name="bulan" value="{{ request('bulan') }}" class="form-control">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">Terapkan</button>
                <a href="{{ route('owner.laporan') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        {{-- Ringkasan --}}
        <div class="mb-3">
            <h6>Total Pendapatan:
                <span class="fw-bold text-success">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span>
            </h6>
        </div>

        {{-- Tabel --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead style="background-color:#1A4AA8; color:white;">
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Pelanggan</th>
                        <th>Driver</th>
                        <th>No Polisi</th>
                        <th>Tujuan</th>
                        <th>Harga (Rp)</th>
                        <th>Status</th>
                        <th>Tanggal Selesai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan as $i => $trx)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $trx->barang->code_barang ?? '-' }}</td>
                            <td>{{ $trx->barang->title ?? '-' }}</td>
                            <td>{{ $trx->barang->user->name ?? '-' }}</td>
                            <td>{{ $trx->driver->name ?? 'N/A' }}</td>
                            <td>{{ $trx->no_polisi ?? '-' }}</td>
                            <td>{{ $trx->barang->tujuan ?? '-' }}</td>
                            <td>Rp {{ number_format($trx->barang->estimasi_tarif ?? 0, 0, ',', '.') }}</td>
                            <td><span class="badge bg-success">Selesai</span></td>
                            <td>{{ $trx->updated_at ? $trx->updated_at->format('d-m-Y') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted">Belum ada transaksi selesai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
