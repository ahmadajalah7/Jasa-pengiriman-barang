@extends('layout.app')

@section('title', 'Selesaikan | Driver')
@section('content')
<div class="page-title mb-4">
    <h3>Selesaikan Pengiriman</h3>
    <p class="text-muted">Unggah bukti bahwa barang telah diterima oleh pelanggan.</p>
</div>

<section class="section">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <strong>Form Konfirmasi Pengiriman</strong>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @elseif(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('driver.selesai', $barangId) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th style="width: 180px;">Catatan Pengiriman</th>
                                <td>
                                    <textarea name="catatan" class="form-control" rows="3" required>{{ old('catatan') }}</textarea>
                                </td>
                            </tr>
                            <tr>
                                <th>Bukti Pengiriman</th>
                                <td>
                                    <input type="file" name="bukti_pengiriman" class="form-control" accept="image/*" required>
                                    <small class="text-muted">Format: JPG, PNG. Maks: 2MB.</small>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="text-end mt-3">
                    <a href="{{ route('driver.dashboard') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left-circle"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Kirim & Tandai Selesai
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
