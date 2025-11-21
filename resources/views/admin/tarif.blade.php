@extends('layout.app')

@section('title', 'Tarif Admin | PT Albantany')
@section('content')
@php $no = 1; @endphp

<div class="page-title">
    <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>Data Tarif</h3>
            <p class="text-subtitle text-muted">Daftar tarif pengiriman antar daerah</p>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Master</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tarif</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<section class="section">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <strong>Tabel Tarif</strong>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($tarifs->isEmpty())
                <div class="alert alert-info text-center">Belum ada data tarif pengiriman.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="table1">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Asal</th>
                                <th>Tujuan</th>
                                <th>Harga per Item</th>
                                <th>Harga per Kg</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tarifs as $tarif)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $tarif->asal }}</td>
                                    <td>{{ $tarif->tujuan }}</td>
                                    <td>Rp {{ number_format($tarif->harga_per_item, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($tarif->harga_per_kg, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
