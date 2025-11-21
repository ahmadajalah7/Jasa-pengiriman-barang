@extends('layout.app')

@section('content')
<div class="page-title">
    <h3>Edit Data Barang</h3>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('barang.update', $tbarang->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kode Barang</label>
                <input type="text" name="code_barang" class="form-control" value="{{ old('code_barang', $tbarang->code_barang) }}" required>
            </div>

            <div class="mb-3">
                <label>Nama Barang</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $tbarang->title) }}" required>
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <select name="m_category_tab_id" class="form-control" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('m_category_tab_id', $tbarang->m_category_tab_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>User</label>
                <select name="users_tab_id" class="form-control" required>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('users_tab_id', $tbarang->users_tab_id) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Jumlah</label>
                <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah', $tbarang->jumlah) }}" required>
            </div>

            <div class="mb-3">
                <label>Catatan</label>
                <textarea name="notes" class="form-control" rows="3">{{ old('notes', $tbarang->notes) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('barang') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
