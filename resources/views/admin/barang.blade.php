@extends('layout.app')

@section('title', 'Kelola Barang Admin')
@section('content')
@php $no = 1; @endphp

<div class="page-title mb-4">
    <h3>Data Barang Dipesan</h3>
    <p class="text-muted">Untuk {{ Auth::user()->name }} melihat barang yang dipesan pelanggan</p>
</div>

<section class="section">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <strong>Data Barang yang Dipesan Pelanggan</strong>
        </div>

        <div class="card-body">
            @if ($barangs->isEmpty())
                <div class="alert alert-info text-center">Tidak ada data barang yang dipesan pelanggan.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="table1">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Pemilik</th>
                                <th>Jumlah</th>
                                <th>Berat (kg)</th>
                                <th>Asal</th>
                                <th>Tujuan</th>
                                <th>Tarif (Rp)</th>
                                <th>Status</th>
                                <th>Catatan</th>
                                <th>File</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($barangs as $barang)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $barang->code_barang }}</td>
                                    <td>{{ $barang->title }}</td>
                                    <td>{{ $barang->category->title ?? '-' }}</td>
                                    <td>{{ $barang->user->name ?? '-' }}</td>
                                    <td>{{ $barang->jumlah }}</td>
                                    <td>{{ $barang->berat }}</td>
                                    <td>{{ $barang->asal }}</td>
                                    <td>{{ $barang->tujuan }}</td>
                                    <td>Rp {{ number_format($barang->estimasi_tarif, 0, ',', '.') }}</td>
                                    <td>
                                        @php
                                            $latestTransaction = $barang->transactions()
                                                ->where('status_active', 1)
                                                ->latest()
                                                ->first();

                                            $status = $latestTransaction?->status->title ?? 'Draft';

                                            $color = match($status) {
                                                'Draft' => 'warning',
                                                'Diproses' => 'info',
                                                'Dalam Pengiriman' => 'primary',
                                                'Selesai' => 'success',
                                                'Dibatalkan' => 'danger',
                                                default => 'secondary',
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $color }}">
                                            {{ $status }}
                                        </span>
                                    </td>
                                    <td>{{ $barang->notes ?? '-' }}</td>
                                    <td>
                                        @if ($barang->file_barang)
                                            <a href="{{ asset('storage/barang/' . $barang->file_barang) }}" target="_blank">
                                                <img src="{{ asset('storage/barang/' . $barang->file_barang) }}" width="60" class="img-thumbnail">
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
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
