@extends('layout.app')

@section('title', 'Status Admin | PT Albantany')
@section('content')
@php $no = 1; @endphp

<div class="page-title">
    <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>Data Status Transaksi</h3>
            <p class="text-subtitle text-muted">Daftar status pengiriman & transaksi di sistem</p>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Master</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Status</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<section class="section">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <strong>Tabel Status</strong>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($statuses->isEmpty())
                <div class="alert alert-info text-center">Belum ada data status.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="table1">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Judul Status</th>
                                <th>Total Transaksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($statuses as $status)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $status->title }}</td>
                                    <td>{{ $status->transactions->count() }}</td>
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
