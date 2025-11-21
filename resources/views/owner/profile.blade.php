@extends('layout.app')

@section('title', 'Profil Owner | PT Albantany')
@section('content')
<div class="page-title mb-4">
    <h3>Profil Owner</h3>
    <p class="text-muted">Perbarui informasi akun Anda sebagai Owner.</p>
    <hr style="border-top: 2px solid #1A4AA8; width: 100%; margin-top: 0.25rem;">
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <i class="bi bi-person-circle me-2"></i> <strong>Data Owner</strong>
    </div>

    <div class="card-body">
        {{-- Icon profil --}}
        <div class="text-center mb-4">
            <i class="bi bi-person-circle" style="font-size: 5rem; color: #0d6efd;"></i>
            <p class="mt-2"><strong>{{ Auth::user()->name }}</strong></p>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- Form Update --}}
        <form action="{{ route('owner.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <!-- Kolom Kiri -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name', Auth::user()->name) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control"
                                   value="{{ Auth::user()->email }}" readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Telepon</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                            <input type="text" name="phone" class="form-control"
                                   value="{{ old('phone', Auth::user()->phone) }}">
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                            <textarea name="address" class="form-control" rows="1">{{ old('address', Auth::user()->address) }}</textarea>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-end mt-3">
                <a href="{{ route('owner.dashboard') }}" class="btn btn-secondary">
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
