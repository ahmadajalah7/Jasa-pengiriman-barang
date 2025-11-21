@extends('layout.app')

@section('title', 'Profil Pelanggan')
@section('content')
<div class="page-title mb-4">
    <h3>Profil Pelanggan</h3>
    <p class="text-muted">Perbarui informasi akun Anda.</p>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <i class="bi bi-person-circle me-2"></i> <strong>Data Pelanggan</strong>
    </div>

    <div class="card-body">
        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- Foto / Icon Profil --}}
        <div class="text-center mb-4">
            <i class="bi bi-person-circle" style="font-size: 5rem; color: #0d6efd;"></i>
            <p class="mt-2"><strong>{{ Auth::user()->name }}</strong></p>
        </div>

        {{-- Form --}}
        <form action="{{ route('pelanggan.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th style="width: 180px;">
                                <i class="bi bi-person text-primary"></i> Nama Lengkap
                            </th>
                            <td>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', Auth::user()->name) }}" required>
                            </td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-envelope text-primary"></i> Email</th>
                            <td>
                                <input type="email" class="form-control"
                                    value="{{ Auth::user()->email }}" readonly>
                            </td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-telephone text-primary"></i> Telepon</th>
                            <td>
                                <input type="text" name="phone" class="form-control"
                                    value="{{ old('phone', Auth::user()->phone) }}">
                            </td>
                        </tr>
                    </table>
                </div>

                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th><i class="bi bi-geo-alt text-primary"></i> Alamat</th>
                            <td>
                                <textarea name="address" class="form-control" rows="3">{{ old('address', Auth::user()->address) }}</textarea>
                            </td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-lock text-primary"></i> Password Baru</th>
                            <td>
                                <input type="password" name="password" class="form-control"
                                    placeholder="Kosongkan jika tidak diubah">
                            </td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-shield-lock text-primary"></i> Konfirmasi Password</th>
                            <td>
                                <input type="password" name="password_confirmation" class="form-control">
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="text-end mt-3">
                <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-secondary">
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
