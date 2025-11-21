@extends('layout.app')

@section('title', 'Result Admin | PT Albantany')
@section('content')
@php $no = 1; @endphp

<div class="page-title mb-4">
    <div class="row">
        <div class="col-md-6">
            <h3>Hasil Laporan {{ ucfirst($filter) }}</h3>
            <p class="text-muted">Menampilkan data transaksi pengiriman yang telah selesai.</p>
        </div>
        <div class="col-md-6 text-md-end text-start">
            <nav aria-label="breadcrumb" class="breadcrumb-header">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.laporan.index') }}">Laporan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Hasil</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<section class="section">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <strong>Ringkasan & Detail Transaksi</strong>
        </div>

        <div class="card-body">

            {{-- Ringkasan --}}
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="mb-1">Total Transaksi</h6>
                    <p class="fw-bold mb-0">{{ $transaksi->count() }} transaksi</p>
                </div>
                <div class="col-md-6">
                    <h6 class="mb-1">Total Pendapatan</h6>
                    <p class="fw-bold text-success mb-0">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                </div>
            </div>

            {{-- Tabel --}}
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Pemilik</th>
                            <th>Driver</th>
                            <th>No Polisi</th>
                            <th>Estimasi Tarif</th>
                            <th>Tanggal Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi as $trx)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $trx->barang->code_barang ?? '-' }}</td>
                                <td>{{ $trx->barang->title ?? '-' }}</td>
                                <td>{{ $trx->barang->user->name ?? '-' }}</td>
                                <td>{{ $trx->driver->name ?? '-' }}</td>
                                <td>{{ $trx->no_polisi ?? '-' }}</td>
                                <td>Rp {{ number_format($trx->barang->estimasi_tarif, 0, ',', '.') }}</td>
                                <td>{{ $trx->updated_at ? $trx->updated_at->format('d-m-Y') : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">Tidak ada data transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Aksi --}}
            <div class="d-flex justify-content-between align-items-center mt-4">
                <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left-circle"></i> Kembali
                </a>
                <a href="{{ route('admin.laporan.export.pdf', ['filter' => $filter, 'tanggal' => $tanggal]) }}"
                   target="_blank"
                   class="btn btn-danger">
                    <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
