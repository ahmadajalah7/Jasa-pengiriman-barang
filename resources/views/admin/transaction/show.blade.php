@extends('layout.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="page-title mb-4">
    <h3>Detail Transaksi</h3>
</div>

<div class="card">
    <div class="card-header bg-primary text-white py-3">
        <strong>Informasi Transaksi</strong>
    </div>

    <div class="card-body mt-3">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-sm table-bordered">
                    <tr>
                        <th>Kode Barang</th>
                        <td>{{ $transaction->barang->code_barang ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Nama Barang</th>
                        <td>{{ $transaction->barang->title ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Estimasi Tarif</th>
                        <td>Rp {{ number_format($transaction->barang->estimasi_tarif ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah</th>
                        <td>{{ $transaction->barang->jumlah ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Berat</th>
                        <td>{{ $transaction->barang->berat ?? '-' }} kg</td>
                    </tr>
                    <tr>
                        <th>Asal</th>
                        <td>{{ $transaction->barang->asal ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tujuan</th>
                        <td>{{ $transaction->barang->tujuan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Catatan</th>
                        <td>{{ $transaction->barang->notes ?? '-' }}</td>
                    </tr>
                </table>
            </div>

            <div class="col-md-6">
                <table class="table table-sm table-bordered">
                    <tr>
                        <th>Pemilik Barang</th>
                        <td>{{ $transaction->barang->user->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Pengirim</th>
                        <td>{{ $transaction->user->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Driver</th>
                        <td>{{ $transaction->driver->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>No Polisi</th>
                        <td>{{ $transaction->no_polisi ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @php
                                $status = $transaction->status->title ?? 'Draft';
                                $badgeColor = match($status) {
                                    'Dipesan' => 'secondary',
                                    'Diproses' => 'info',
                                    'Dikirim' => 'primary',
                                    'Selesai' => 'success',
                                    'Dibatalkan' => 'danger',
                                    default => 'warning',
                                };
                            @endphp
                            <span class="badge bg-{{ $badgeColor }}">{{ $status }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Status Pembayaran</th>
                        <td>
                            <span class="badge bg-{{ $transaction->status_pembayaran === 'Sudah Dibayar' ? 'success' : 'danger' }}">
                                {{ $transaction->status_pembayaran ?? '-' }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Status Verifikasi</th>
                        <td>
                            @php
                                $verif = $transaction->status_verifikasi ?? 'Belum Diverifikasi';
                                $verifColor = $verif === 'Terverifikasi' ? 'success' : 'warning';
                            @endphp
                            <span class="badge bg-{{ $verifColor }} text-dark">{{ $verif }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Metode Pembayaran</th>
                        <td>{{ $transaction->metode_pembayaran ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Bukti Pembayaran</th>
                        <td>
                            @if ($transaction->bukti_pembayaran)
                                <a href="{{ asset('storage/bukti_pembayaran/' . $transaction->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-1">Lihat Bukti</a>
                            @else
                                <span class="text-muted">Belum ada</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Bukti Pengiriman</th>
                        <td>
                            @if ($transaction->bukti_pengiriman)
                                <a href="{{ asset('storage/bukti/' . $transaction->bukti_pengiriman) }}" target="_blank" class="btn btn-sm btn-outline-success mt-1">Lihat Bukti Pengiriman</a>
                            @else
                                <span class="text-muted">Belum ada</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="mt-4 d-flex flex-wrap gap-2 justify-content-end align-items-start">
            {{-- Verifikasi Pembayaran --}}
            @if ($transaction->status_pembayaran !== 'Sudah Dibayar' && $transaction->bukti_pembayaran && $transaction->status_verifikasi !== 'Terverifikasi')
                <form action="{{ route('admin.transaction.verifikasi', $transaction->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-warning">Verifikasi Pembayaran</button>
                </form>
            @endif

            {{-- Approve Driver --}}
            @if ($transaction->status_verifikasi === 'Terverifikasi')
                <form action="{{ route('admin.transaction.approve', $transaction->id) }}" method="POST" class="d-flex align-items-start gap-2">
                    @csrf
                    <select name="driver_id" class="form-select form-select-sm" required style="max-width: 200px;">
                        <option value="">-- Pilih Driver --</option>
                        @foreach ($drivers as $driver)
                            <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="no_polisi" class="form-control form-control-sm" placeholder="Masukkan No Polisi" required style="max-width: 180px;">
                    <button type="submit" class="btn btn-success">Approve</button>
                </form>
            @endif

            @if ($transaction->status_ref == 3)
    <form action="{{ route('admin.transaction.finish', $transaction->id) }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">
            Tandai Selesai
        </button>
    </form>
@endif

            {{-- Batalkan --}}
            @if (in_array($transaction->status_ref, [1, 2]))
                <form action="{{ route('admin.transaction.cancel', $transaction->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan transaksi ini?')">
                    @csrf
                    <button type="submit" class="btn btn-danger">Batalkan</button>
                </form>
            @endif

            {{-- Kembali --}}
            <a href="{{ route('admin.transaction') }}" class="btn btn-outline-secondary">← Kembali</a>
        </div>
    </div>
</div>
@endsection
