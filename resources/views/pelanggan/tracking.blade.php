@extends('layout.app')

@section('title', 'Tracking Pengiriman')

@section('content')
<div class="page-title mb-4">
    <h3>Tracking Pengiriman</h3>
    <p class="text-muted">Lacak status dan posisi barang yang sedang dikirim.</p>
</div>

<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <strong>Daftar Pengiriman Dalam Perjalanan</strong>

        <form action="{{ route('pelanggan.tracking') }}" method="GET" class="input-group input-group-sm" style="max-width: 300px;">
            <input type="text" name="search" class="form-control rounded-start" placeholder="Cari No Resi / Barang" value="{{ request('search') }}">
            <button type="submit" class="btn btn-light border rounded-end" title="Cari">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if($pengirimanAktif->isEmpty())
            <div class="alert alert-info text-center">Tidak ada pengiriman aktif saat ini.</div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>No Resi</th>
                            <th>Nama Barang</th>
                            <th>Tujuan</th>
                            <th>Driver</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach($pengirimanAktif as $trx)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $trx->barang->code_barang }}</td>
                            <td>{{ $trx->barang->title }}</td>
                            <td>{{ $trx->barang->tujuan }}</td>
                           <td>{{ $trx->user->name ?? '-' }}</td>
                            <td>
                                <a href="{{ route('pelanggan.tracking.map', $trx->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-geo-alt"></i> Lihat Peta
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
@endsection
