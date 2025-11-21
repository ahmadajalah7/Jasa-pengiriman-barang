@extends('layout.app')

@section('title', 'Barang Pelanggan')
@section('content')
<div class="page-title mb-4">
    <h3>Data Barang Anda</h3>
    <p class="text-muted">Daftar barang yang telah Anda kirimkan beserta informasi detailnya.</p>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
        <span><strong>Daftar Barang</strong></span>
        <a href="{{ route('pelanggan.barang.create') }}" class="btn btn-sm btn-light">
            <i class="bi bi-plus"></i> Tambah Barang
        </a>
    </div>

    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @php $no = 1; @endphp

        @if ($barangs->isEmpty())
            <div class="alert alert-info text-center">Belum ada barang yang dikirimkan.</div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle" id="table1">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Foto</th>
                            <th>Catatan</th>
                            <th>Estimasi Tarif</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($barangs as $barang)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $barang->code_barang }}</td>
                                <td>{{ $barang->title }}</td>
                                <td>{{ $barang->category->title ?? '-' }}</td>
                                <td>{{ $barang->jumlah }}</td>
                                <td>
                                    @php
                                        $latestTransaction = $barang->transactions()->where('status_active', 1)->latest()->first();
                                        $status = $latestTransaction ? $latestTransaction->status->title : 'Draft';
                                        $badgeColor = match($status) {
                                            'Draft' => 'warning',
                                            'Diproses' => 'primary',
                                            'Dalam Pengiriman' => 'info',
                                            'Selesai' => 'success',
                                            'Dibatalkan' => 'danger',
                                            default => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badgeColor }}">{{ $status }}</span>
                                </td>
                                <td>
                                    @if ($barang->file_barang)
                                        <a href="{{ asset('storage/barang/' . $barang->file_barang) }}" target="_blank">
                                            <img src="{{ asset('storage/barang/' . $barang->file_barang) }}" width="60" class="img-thumbnail">
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $barang->notes ?: '-' }}</td>
                                <td>
                                    @if($barang->estimasi_tarif)
                                        Rp {{ number_format($barang->estimasi_tarif, 0, ',', '.') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('pelanggan.barang.show', $barang->id) }}" class="btn btn-info btn-sm" title="Lihat">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('pelanggan.barang.edit', $barang->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('pelanggan.barang.destroy', $barang->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
