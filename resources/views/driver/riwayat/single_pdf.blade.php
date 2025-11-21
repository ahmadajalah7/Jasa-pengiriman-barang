<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pengiriman Selesai</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            margin: 25px;
            color: #000;
        }

        .header, .footer {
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

        .info-table, .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .info-table td {
            padding: 3px;
            vertical-align: top;
        }

        .detail-table th,
        .detail-table td {
            border: 1px solid #000;
            padding: 4px;
            font-size: 10px;
            vertical-align: top;
        }

        .detail-table th {
            background-color: #ffcc00;
            text-align: center;
        }

        .foto {
            text-align: center;
            margin-top: 15px;
        }

        .foto img {
            border: 1px solid #000;
            width: 220px;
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
        <tr><td style="width: 100px;">No Resi</td><td>: {{ $trx->no_resi ?? 'N/A' }}</td></tr>
        <tr><td>Tanggal</td><td>: {{ \Carbon\Carbon::parse($trx->updated_at)->translatedFormat('d F Y, H:i') }}</td></tr>
        <tr><td>Status</td><td>: Pengiriman Telah Selesai</td></tr>
    </table>

    <p>Kami menyatakan bahwa pengiriman barang telah diselesaikan oleh driver berikut:</p>

    <table class="detail-table">
        <thead>
            <tr>
                <th style="width:5%;">No</th>
                <th style="width:25%;">Informasi</th>
                <th style="width:70%;">Detail</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align:center;">1</td>
                <td>Nama Driver</td>
                <td>{{ $trx->user->name ?? '-' }}</td>
            </tr>
            <tr>
                <td style="text-align:center;">2</td>
                <td>Nama Pelanggan</td>
                <td>{{ $trx->barang->user->name ?? '-' }}</td>
            </tr>
            <tr>
                <td style="text-align:center;">3</td>
                <td>Barang</td>
                <td>
                    {{ $trx->barang->title }}<br>
                    Kategori: {{ $trx->barang->category->title ?? '-' }}<br>
                    Berat: {{ $trx->barang->berat }} kg, Qty: {{ $trx->barang->jumlah }}
                </td>
            </tr>
            <tr>
                <td style="text-align:center;">4</td>
                <td>Tujuan</td>
                <td>{{ $trx->barang->tujuan }}<br>{{ $trx->barang->provinsi ?? '' }}</td>
            </tr>
            <tr>
                <td style="text-align:center;">5</td>
                <td>Metode Pembayaran</td>
                <td>{{ $trx->metode_pembayaran ?? '-' }}</td>
            </tr>
            <tr>
                <td style="text-align:center;">6</td>
                <td>Status Pembayaran</td>
                <td>{{ $trx->status_pembayaran === 'Sudah Dibayar' ? 'Sudah Dibayar' : 'Belum Dibayar' }}</td>
            </tr>
            <tr>
                <td style="text-align:center;">7</td>
                <td>Catatan</td>
                <td>{{ $trx->notes ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

    @if($trx->bukti_pengiriman)
    <div class="foto">
        <p><strong>Bukti Pengiriman:</strong></p>
        <img src="{{ public_path('storage/bukti/' . $trx->bukti_pengiriman) }}" alt="Bukti Pengiriman">
    </div>
    @endif

    <div class="ttd">
        Jakarta, {{ \Carbon\Carbon::parse($trx->updated_at)->translatedFormat('d F Y') }}<br><br>
        <img src="{{ public_path('uploads/tanda_tangan/tanda_tangan_admin.png') }}" alt="Tanda Tangan"><br>
        <div class="nama">Admin</div>
        PT Albantany Trans Logistik
    </div>

    <div class="footer">
        Dokumen ini dicetak otomatis oleh sistem dan tidak memerlukan tanda tangan basah.
    </div>

</body>
</html>
