@extends('layout.app')

@section('title', 'Edit Barang')
@section('content')
<div class="page-title mb-4">
    <h3>Edit Barang</h3>
    <p class="text-muted">Perbarui data barang yang Anda kirimkan.</p>
</div>

<div class="card">
    {{-- Tambahkan judul biru --}}
    <div class="card-header bg-primary text-white">
        <strong>Form Edit Barang</strong>
    </div>

    <div class="card-body">
        <form action="{{ route('pelanggan.barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th style="width: 180px;">Kode Barang</th>
                            <td>
                                <input type="text" class="form-control" value="{{ $barang->code_barang }}" readonly>
                            </td>
                        </tr>
                        <tr>
                            <th>Nama Barang</th>
                            <td>
                                <input type="text" name="title" class="form-control" value="{{ old('title', $barang->title) }}" required>
                            </td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td>
                                <select name="m_category_tab_id" class="form-control" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($categories as $kategori)
                                        <option value="{{ $kategori->id }}" {{ $kategori->id == $barang->m_category_tab_id ? 'selected' : '' }}>
                                            {{ $kategori->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th>Jumlah</th>
                            <td>
                                <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah', $barang->jumlah) }}" required>
                            </td>
                        </tr>
                        <tr>
                            <th>Berat Total (kg)</th>
                            <td>
                                <input type="number" step="0.01" name="berat" class="form-control" value="{{ old('berat', $barang->berat) }}" required>
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th style="width: 180px;">Asal Pengiriman</th>
                            <td>
                                <input type="text" name="asal" class="form-control" value="{{ old('asal', $barang->asal) }}" required>
                            </td>
                        </tr>
                        <tr>
                            <th>Tujuan Pengiriman</th>
                            <td>
                                <input type="text" name="tujuan" class="form-control" value="{{ old('tujuan', $barang->tujuan) }}" required>
                            </td>
                        </tr>
                        <tr>
                            <th>Estimasi Tarif</th>
                            <td>
                                <input type="number" name="estimasi_tarif" class="form-control" value="{{ $barang->estimasi_tarif }}" readonly>
                            </td>
                        </tr>
                        <tr>
                            <th>Catatan</th>
                            <td>
                                <textarea name="notes" class="form-control" rows="3">{{ old('notes', $barang->notes) }}</textarea>
                            </td>
                        </tr>
                        <tr>
                            <th>Foto Barang</th>
                            <td>
                                <input type="file" name="file_barang" class="form-control" accept="image/*,application/pdf">
                                @if ($barang->file_barang)
                                    <div class="mt-2">
                                        <span class="text-muted">File saat ini:</span><br>
                                        <a href="{{ asset('storage/barang/' . $barang->file_barang) }}" target="_blank">
                                            <img src="{{ asset('storage/barang/' . $barang->file_barang) }}" width="60" class="img-thumbnail">
                                        </a>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="text-end mt-3">
                <a href="{{ route('pelanggan.barang.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
