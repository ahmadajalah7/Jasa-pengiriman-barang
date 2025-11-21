@extends('layout.app')

@section('title', 'Transaction Pelanggan')
@section('content')
<div class="page-title mb-4">
    <h3>Riwayat Transaksi</h3>
    <p class="text-muted">Daftar transaksi pengiriman barang Anda.</p>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <strong>Data Transaksi Barang</strong>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @php
            $no = 1;
            $rekeningBank = '1234567890 (Bank BRI a.n PT Albantany)';
            $nomorEwallet = '081234567890 (DANA)';
        @endphp

        @if($transactions->isEmpty())
            <div class="alert alert-info text-center">Belum ada transaksi yang tercatat.</div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle" id="table1">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Barang</th>
                            <th>Foto</th>
                            <th>Status</th>
                            <th>Biaya</th>
                            <th>Pembayaran</th>
                            <th>Metode</th>
                            <th>Catatan</th>
                            <th>Dikirim</th>
                            <th>Bukti Kirim</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $transaction)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $transaction->barang->title ?? '-' }}</td>
                                <td>
                                    @if ($transaction->barang->file_barang)
                                        <a href="{{ asset('storage/barang/' . $transaction->barang->file_barang) }}" target="_blank">
                                            <img src="{{ asset('storage/barang/' . $transaction->barang->file_barang) }}" width="60" class="img-thumbnail">
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $transaction->status->color ?? 'secondary' }}">
                                        {{ $transaction->status->title ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    Rp {{ number_format($transaction->barang->estimasi_tarif ?? 0, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if ($transaction->bukti_pembayaran && $transaction->status_verifikasi === 'Belum Diverifikasi')
                                        <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                    @elseif($transaction->status_pembayaran === 'Sudah Dibayar')
                                        <span class="badge bg-success">Sudah Dibayar</span>
                                    @else
                                        <span class="badge bg-danger">Belum Dibayar</span>
                                    @endif
                                </td>
                                <td>{{ $transaction->metode_pembayaran ?? '-' }}</td>
                                <td>{{ $transaction->notes ?? '-' }}</td>
                                <td>
                                    @if($transaction->status->title === 'Selesai')
                                        {{ $transaction->user->name ?? '-' }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($transaction->status->title === 'Selesai' && $transaction->bukti_pengiriman)
                                        <a href="{{ asset('storage/bukti/' . $transaction->bukti_pengiriman) }}" target="_blank">
                                            <img src="{{ asset('storage/bukti/' . $transaction->bukti_pengiriman) }}" width="60" class="img-thumbnail">
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-grid gap-1">
                                        <a href="{{ route('pelanggan.transaksi.pdf', $transaction->id) }}" target="_blank" class="btn btn-sm btn-danger" title="Unduh PDF">
                                            <i class="bi bi-file-earmark-pdf"></i> PDF
                                        </a>

                                        @if($transaction->status_pembayaran !== 'Sudah Dibayar')
                                            <form action="{{ route('pelanggan.transaksi.bayar', $transaction->id) }}" method="POST" enctype="multipart/form-data" class="bayar-form">
                                                @csrf
                                                <select name="metode_pembayaran" class="form-select form-select-sm mb-1 metode-select" data-id="{{ $transaction->id }}" required>
                                                    <option value="">-- Pilih Metode --</option>
                                                    <option value="Transfer Bank">Transfer Bank</option>
                                                    <option value="E-Wallet">E-Wallet</option>
                                                </select>

                                                <div class="info-pembayaran mt-2 mb-2" id="info-pembayaran-{{ $transaction->id }}" style="display: none;">
                                                    <small class="text-muted metode-info"></small>
                                                </div>

                                                <div class="mb-1">
                                                    <input type="file" name="bukti_pembayaran" accept="image/*,application/pdf" class="form-control form-control-sm" required>
                                                </div>

                                                <button type="submit" class="btn btn-sm btn-primary">Bukti Transaksi</button>
                                            </form>
                                        @endif

                                        @if(in_array($transaction->status_ref, [1, 4]))
                                            <form action="{{ route('pelanggan.transaksi.delete', $transaction->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        @endif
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

@push('scripts')
<script>
    document.querySelectorAll('.metode-select').forEach(select => {
        select.addEventListener('change', function () {
            const id = this.dataset.id;
            const value = this.value;
            const infoContainer = document.getElementById('info-pembayaran-' + id);
            const infoText = infoContainer.querySelector('.metode-info');

            if (value === 'Transfer Bank') {
                infoContainer.style.display = 'block';
                infoText.textContent = 'Silakan transfer ke: {{ $rekeningBank }}';
            } else if (value === 'E-Wallet') {
                infoContainer.style.display = 'block';
                infoText.textContent = 'Silakan kirim ke nomor E-Wallet: {{ $nomorEwallet }}';
            } else {
                infoContainer.style.display = 'none';
                infoText.textContent = '';
            }
        });
    });

    document.querySelectorAll('.bayar-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            const select = form.querySelector('select[name="metode_pembayaran"]');
            if (!select.value) {
                e.preventDefault();
                alert("Pilih metode pembayaran terlebih dahulu.");
            }
        });
    });
</script>
@endpush
