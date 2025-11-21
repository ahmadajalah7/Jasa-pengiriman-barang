@extends('layout.app')

@section('title', 'Transaction Admin | PT Albantany')

@section('content')
@php $no = 1; @endphp

<div class="page-title mb-4">
    <h3>Data Transaksi Pengiriman Barang</h3>
    <p class="text-muted">Untuk {{ Auth::user()->name }} melihat transaksi pengiriman</p>
</div>

<section class="section">
    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <strong>Daftar Transaksi Pengiriman Barang</strong>

            {{-- Form Filter Status --}}
            <form action="{{ route('admin.transaction') }}" method="GET" class="d-flex gap-2">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">-- Semua Status --</option>
                    <option value="Dipesan" {{ request('status') == 'Dipesan' ? 'selected' : '' }}>Dipesan</option>
                    <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="Dalam Pengiriman" {{ request('status') == 'Dalam Pengiriman' ? 'selected' : '' }}>Dalam Pengiriman</option>
                    <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Dibatalkan" {{ request('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
                <noscript><button type="submit" class="btn btn-sm btn-light">Filter</button></noscript>
            </form>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($transactions->isEmpty())
                <div class="alert alert-info text-center">Tidak ada data transaksi.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle text-center" id="table1">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Pemilik</th>
                                <th>Barang</th>
                                <th>Harga</th>
                                <th>Driver</th>
                                <th>No Polisi</th>
                                <th>Status</th>
                                <th>Catatan</th>
                                <th>Metode</th>
                                <th>Pembayaran</th>
                                <th>Verifikasi</th>
                                <th>Bukti Pengiriman</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $trx)
                                @php
                                    $status = $trx->status->title ?? 'Draft';
                                    $badgeColor = match($status) {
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
                                    <td>{{ $trx->barang->pelanggan->name ?? '-' }}</td>
                                    <td>{{ $trx->barang->title ?? '-' }}</td>
                                    <td>
                                        @if(isset($trx->barang->estimasi_tarif))
                                            Rp {{ number_format($trx->barang->estimasi_tarif, 0, ',', '.') }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $trx->driver->name ?? '-' }}</td>
                                    <td>{{ $trx->no_polisi ?? '-' }}</td>
                                    <td><span class="badge bg-{{ $badgeColor }}">{{ $status }}</span></td>
                                    <td>{{ $trx->notes ?? '-' }}</td>
                                    <td>{{ $trx->metode_pembayaran ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $trx->status_pembayaran === 'Sudah Dibayar' ? 'success' : 'danger' }}">
                                            {{ $trx->status_pembayaran ?? 'Belum Dibayar' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $trx->status_verifikasi === 'Terverifikasi' ? 'success' : 'warning text-dark' }}">
                                            {{ $trx->status_verifikasi ?? 'Belum Diverifikasi' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($trx->bukti_pengiriman)
                                            <a href="{{ asset('storage/bukti/' . $trx->bukti_pengiriman) }}"
                                               target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-file-earmark-image"></i> Lihat
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $trx->created_at ? $trx->created_at->format('d-m-Y') : '-' }}</td>
                                    <td>
                                        <a href="{{ route('admin.transaction.show', $trx->id) }}" class="btn btn-sm btn-info mb-1">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>

                                        {{-- Tombol Verifikasi jika dibayar tapi belum diverifikasi --}}
                                        @if($trx->status_pembayaran === 'Sudah Dibayar' && $trx->status_verifikasi !== 'Terverifikasi')
                                            <form action="{{ route('admin.transaction.verifikasi', $trx->id) }}"
                                                  method="POST" style="display:inline-block;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    <i class="bi bi-patch-check-fill"></i> Verifikasi
                                                </button>
                                            </form>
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
</section>
@endsection
