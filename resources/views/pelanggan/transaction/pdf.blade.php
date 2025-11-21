nih
(pelanggan.transaction.pdf.blade.php )
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice Transaksi</title>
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

        .info-table, .offer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .info-table td {
            padding: 3px;
            vertical-align: top;
        }

        .recipient {
            margin-top: 5px;
            margin-bottom: 10px;
        }

        .offer-table th,
        .offer-table td {
            border: 1px solid #000;
            padding: 4px;
            font-size: 10px;
            vertical-align: top;
        }

        .offer-table th {
            background-color: #ffcc00;
            text-align: center;
        }

        .keterangan {
            font-size: 10px;
            margin-top: 10px;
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
        <tr><td style="width: 90px;">No</td><td>: {{ $transaction->no_resi ?? 'N/A' }}</td></tr>
        <tr><td>Lampiran</td><td>: -</td></tr>
        <tr><td>Perihal</td><td>: <strong>Penawaran Harga</strong></td></tr>
        <tr><td>Tanggal</td><td>: {{ \Carbon\Carbon::parse($transaction->created_at)->translatedFormat('d F Y') }}</td></tr>
    </table>

    <div class="recipient">
        <strong>Kepada Yth:</strong><br>
        {{ $transaction->barang->user->name }}<br>
        {{ $transaction->barang->user->alamat ?? '-' }}<br>
        Telp: {{ $transaction->barang->user->telepon ?? '-' }}
    </div>

    <p>Dengan hormat,</p>
    <p>Kami sampaikan penawaran harga pengiriman barang sebagai berikut:</p>

   <table class="offer-table">
    <thead>
        <tr>
            <th style="width: 5%;">No</th>
            <th style="width: 25%;">Tujuan</th>
            <th style="width: 40%;">Keterangan Barang</th>
            <th style="width: 15%;">Harga/Tarif</th>
            <th style="width: 15%;">Total</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="text-align: center;">1</td>
            <td>
                {{ $transaction->barang->tujuan }}<br>
                <small>{{ $transaction->barang->provinsi ?? '' }}</small>
            </td>
            <td>
                <strong>{{ $transaction->barang->title }}</strong><br>
                Kategori: {{ $transaction->barang->category->title ?? '-' }}<br>
                Berat: {{ $transaction->barang->berat }} kg<br>
                Qty: {{ $transaction->barang->jumlah }}<br>
                Catatan: {{ \Str::limit($transaction->barang->notes, 80) ?? '-' }}
            </td>
            <td style="text-align: right;">
                Rp {{ number_format($transaction->barang->estimasi_tarif, 0, ',', '.') }}
            </td>
            <td style="text-align: right;">
                Rp {{ number_format($transaction->barang->estimasi_tarif, 0, ',', '.') }}
            </td>
        </tr>
        <tr>
            <td colspan="4" style="text-align: right;"><strong>Total</strong></td>
            <td style="text-align: right;">
                <strong>Rp {{ number_format($transaction->barang->estimasi_tarif, 0, ',', '.') }}</strong>
            </td>
        </tr>
    </tbody>
</table>


    <div class="keterangan">
        <strong>Keterangan:</strong><br>
        - DTD (Door to Door)<br>
        - Harga tidak termasuk <strong>Asuransi</strong> dan <strong>Pajak</strong><br>
        - Pembayaran: {{ $transaction->metode_pembayaran ?? 'Tunai' }}<br>
        - Status Pembayaran: {{ $transaction->status_pembayaran ?? 'Belum Dibayar' }}
    </div>

    <div class="ttd">
        Jakarta, {{ \Carbon\Carbon::parse($transaction->created_at)->translatedFormat('d F Y') }}<br><br>
        <img src="{{ public_path('uploads/tanda_tangan/tanda_tangan_admin.png') }}" alt="Tanda Tangan Admin"><br>
        <div class="nama">Admin</div>
        PT Albantany Trans Logistik
    </div>

    <div class="footer">
        Dokumen ini dicetak otomatis oleh sistem dan tidak memerlukan tanda tangan basah.
    </div>

</body>
</html>
