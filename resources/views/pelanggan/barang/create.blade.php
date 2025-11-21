@extends('layout.app')

@section('title', 'Create Barang')
@section('content')
<div class="page-title mb-4">
    <h3>Tambah Barang & Request Pengiriman</h3>
    <p class="text-muted">Silakan isi formulir di bawah untuk mengirimkan barang baru.</p>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <strong>Form Tambah Barang & Request Pengiriman</strong>
    </div>

    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

       <form action="{{ route('pelanggan.barang.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th style="width: 180px;">Kode Barang</th>
                            <td><input type="text" name="code_barang" class="form-control" value="{{ $newCode }}" readonly></td>
                        </tr>
                        <tr>
                            <th>Nama Barang</th>
                            <td><input type="text" name="title" class="form-control" required></td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>
                                <select name="m_category_tab_id" class="form-control" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->title }}</option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th>Jumlah Barang</th>
                            <td><input type="number" name="jumlah" id="jumlah" class="form-control" min="1" required></td>
                        </tr>
                        <tr>
                            <th>Berat Total (kg)</th>
                            <td><input type="number" name="berat" id="berat" class="form-control" min="0.01" step="0.01" required></td>
                        </tr>
                        <tr>
                            <th>Upload File</th>
                            <td>
                                <input type="file" name="file_barang" class="form-control">
                                <small class="text-muted">Format: JPG, PNG, PDF</small>
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th style="width: 180px;">Asal Pengiriman</th>
                            <td>
                                <select name="asal" id="asal" class="form-control" required>
                                    <option value="">-- Pilih Asal --</option>
                                    @foreach ($asalList as $asal)
                                        <option value="{{ $asal }}">{{ ucfirst($asal) }}</option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th>Tujuan Pengiriman</th>
                            <td>
                                <select name="tujuan" id="tujuan" class="form-control" required>
                                    <option value="">-- Pilih Tujuan --</option>
                                    @foreach ($tujuanList as $tujuan)
                                        <option value="{{ $tujuan }}">{{ ucfirst($tujuan) }}</option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th>Catatan (Opsional)</th>
                            <td><textarea name="notes" class="form-control" rows="2"></textarea></td>
                        </tr>
                        <tr>
                            <th>Estimasi Tarif</th>
                            <td>
                                <input type="text" id="estimasi_harga" class="form-control mb-1" readonly placeholder="Menunggu input...">
                                <input type="hidden" name="estimasi_tarif" id="estimasi_tarif">
                                <small id="harga_loading" class="text-muted" style="display: none;">Menghitung...</small>
                                <small id="harga_error" class="text-danger" style="display: none;">Gagal menghitung harga.</small>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Koordinat -->
            <input type="hidden" name="asal_latitude" id="asal_latitude">
            <input type="hidden" name="asal_longitude" id="asal_longitude">
            <input type="hidden" name="tujuan_latitude" id="tujuan_latitude">
            <input type="hidden" name="tujuan_longitude" id="tujuan_longitude">

            <div class="text-end mt-3">
                <a href="{{ route('pelanggan.barang.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-send"></i> Kirim Permintaan
                </button>
            </div>
        </form>
    </div>
</div>

@include('pelanggan.barang.script_estimasi_tarif')
@endsection
