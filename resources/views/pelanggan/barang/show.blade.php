@extends('layout.app')

@section('title', 'Show Barang')
@section('content')
<div class="page-title mb-4">
    <h3>Detail Barang</h3>
    <p class="text-muted">Informasi lengkap tentang barang yang Anda kirimkan.</p>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <strong>Informasi Barang</strong>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 180px;">Kode Barang</th>
                        <td>{{ $barang->code_barang }}</td>
                    </tr>
                    <tr>
                        <th>Nama Barang</th>
                        <td>{{ $barang->title }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>{{ $barang->category->title ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah</th>
                        <td>{{ $barang->jumlah }}</td>
                    </tr>
                    <tr>
                        <th>Berat Total (kg)</th>
                        <td>{{ $barang->berat }}</td>
                    </tr>
                </table>
            </div>

            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 180px;">Asal Pengiriman</th>
                        <td>{{ $barang->asal }}</td>
                    </tr>
                    <tr>
                        <th>Tujuan Pengiriman</th>
                        <td>{{ $barang->tujuan }}</td>
                    </tr>
                    <tr>
                        <th>Estimasi Tarif</th>
                        <td>
                            @if($barang->estimasi_tarif)
                                Rp {{ number_format($barang->estimasi_tarif, 0, ',', '.') }}
                            @else
                                <span class="text-muted">Belum dihitung</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Catatan</th>
                        <td>{{ $barang->notes ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th>Foto Barang</th>
                        <td>
                            @if ($barang->file_barang)
                                <a href="{{ asset('storage/barang/' . $barang->file_barang) }}" target="_blank">
                                    <img src="{{ asset('storage/barang/' . $barang->file_barang) }}" width="60" class="img-thumbnail">
                                </a>
                            @else
                                <span class="text-muted">Tidak ada file</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="text-end mt-3">
            <a href="{{ route('pelanggan.barang.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Barang
            </a>
        </div>
    </div>
</div>
@endsection
