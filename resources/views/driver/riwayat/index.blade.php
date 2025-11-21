@extends('layout.app')

@section('title', 'Riwayat Driver')
@section('content')
@php $no = 1; @endphp

<div class="page-title mb-4">
    <h3>Riwayat Pengiriman</h3>
    <p class="text-muted">Daftar barang yang telah selesai dikirim oleh Anda.</p>
</div>

<section class="section">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <strong>Data Pengiriman yang Telah Selesai</strong>
        </div>

        <div class="card-body">
            @if($riwayat->isEmpty())
                <div class="alert alert-info text-center">Belum ada transaksi selesai.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle" id="table1">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Pemilik</th>
                                <th>Status Pengiriman</th>
                                <th>Status Pembayaran</th>
                                <th>Bukti Kirim</th>
                                <th>Update Terakhir</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($riwayat as $trx)
                                @php
                                    $statusTitle = $trx->status->title ?? 'Draft';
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
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $trx->barang->code_barang ?? '-' }}</td>
                                    <td>{{ \Str::limit($trx->barang->title ?? '-', 30) }}</td>
                                    <td>{{ $trx->barang->user->name ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $statusColor }}">
                                            {{ $statusTitle }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $trx->status_pembayaran === 'Sudah Dibayar' ? 'success' : 'warning text-dark' }}">
                                            {{ $trx->status_pembayaran }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($trx->bukti_pengiriman)
                                            <a href="{{ asset('storage/bukti/' . $trx->bukti_pengiriman) }}" target="_blank">
                                                <img src="{{ asset('storage/bukti/' . $trx->bukti_pengiriman) }}" width="60" class="img-thumbnail">
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $trx->updated_at ? $trx->updated_at->format('d-m-Y H:i') : '-' }}</td>
                                    <td>
                                        <a href="{{ route('driver.riwayat.pdf.single', $trx->id) }}" class="btn btn-sm btn-danger w-100" target="_blank">
                                            <i class="bi bi-file-earmark-pdf"></i> PDF
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
