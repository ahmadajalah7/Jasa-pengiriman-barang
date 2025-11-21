<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengiriman</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            margin: 25px;
            color: #000;
        }

        .header, .contact-info, .footer {
            text-align: center;
        }

        .header img {
            width: 100px;
        }

        .company-name {
            font-size: 14px;
            font-weight: bold;
            color: #0044cc;
        }

        .company-name .red {
            color: red;
        }

        .sub-header {
            font-size: 11px;
        }

        .contact-info {
            font-size: 10px;
            border-bottom: 1px solid #000;
            padding-bottom: 4px;
            margin-bottom: 10px;
        }

        .info-table {
            width: 100%;
            margin-top: 10px;
            font-size: 10px;
        }

        .info-table td {
            padding: 3px;
            vertical-align: top;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 10px;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #000;
            padding: 5px;
        }

        .data-table th {
            background-color: #ffcc00;
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .ttd {
            margin-top: 25px;
            text-align: right;
        }

        .ttd img {
            width: 100px;
        }

        .ttd .nama {
            margin-top: 5px;
            font-weight: bold;
        }

        .footer {
            font-size: 9px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <div class="header">
        <img src="{{ public_path('uploads/logo/logo_perusahaan.png') }}" alt="Logo">
        <div class="company-name">ALBANTANY TRANS <span class="red">LOGISTICS</span></div>
        <div class="sub-header">Domestic Cargo Service</div>
        <div class="contact-info">
            Office: Jl. Mampang Prapatan Raya No.73A Lt.3 RT.010 RW.002, Jakarta Selatan 12790<br>
            Telp: 0877 8393 5870 &nbsp; | &nbsp; Email: albantanytrucking90@gmail.com
        </div>
    </div>

    <table class="info-table">
        <tr><td style="width: 90px;">Perihal</td><td>: <strong>Laporan Pengiriman Barang</strong></td></tr>
        <tr><td>Tanggal</td><td>: {{ now()->translatedFormat('d F Y') }}</td></tr>
        <tr><td>Periode</td><td>: {{ ucfirst($filter) }}</td></tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Pemilik</th>
                <th>Driver</th>
                <th>No Polisi</th>
                <th>Tujuan</th>
                <th>Tarif (Rp)</th>
                <th>Status</th>
                <th>Tanggal Selesai</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @forelse($transaksi as $trx)
                <tr>
                    <td style="text-align: center;">{{ $no++ }}</td>
                    <td>{{ $trx->barang->code_barang ?? '-' }}</td>
                    <td>{{ $trx->barang->title ?? '-' }}</td>
                    <td>{{ $trx->barang->user->name ?? '-' }}</td>   <!-- Pemilik -->
                    <td>{{ $trx->driver->name ?? '-' }}</td>         <!-- Driver -->
                    <td>{{ $trx->no_polisi ?? '-' }}</td>            <!-- No Polisi -->
                    <td>{{ $trx->barang->tujuan ?? '-' }}</td>       <!-- Tujuan -->
                    <td class="text-right">{{ number_format($trx->barang->estimasi_tarif, 0, ',', '.') }}</td>
                    <td>{{ $trx->status->title ?? '-' }}</td>
                    <td>{{ $trx->updated_at ? $trx->updated_at->format('d-m-Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data transaksi.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" class="text-right"><strong>Total Pendapatan</strong></td>
                <td colspan="3" class="text-right"><strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="ttd">
        Jakarta, {{ now()->translatedFormat('d F Y') }}<br><br>
        <img src="{{ public_path('uploads/tanda_tangan/tanda_tangan_admin.png') }}" alt="Tanda Tangan Admin"><br>
        <div class="nama">Admin</div>
        PT Albantany Trans Logistik
    </div>

    <div class="footer">
        Dokumen ini dicetak otomatis oleh sistem dan tidak memerlukan tanda tangan basah.
    </div>

</body>
</html>
