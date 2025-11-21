@extends('layout.app')

@section('title', 'Pengiriman Peralatan Poton')

@section('content')
<div class="container py-5" style="background-color: #f5faff; border-radius: 12px;">
    <div class="text-center mb-3">
        <h1 class="fw-bold mb-2">Pengiriman Peralatan Poton</h1>
        <small class="text-muted">Dipublikasikan pada <strong>Juli 2024</strong></small>
    </div>

    <div class="text-center mb-4">
        <img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo PT Albantany" style="width: 130px; border: 2px solid #f1f1f1; padding: 6px; border-radius: 12px;">
    </div>

    <div class="text-center mb-4">
        <img src="{{ asset('assets/images/blog/poton.jpg') }}" class="img-fluid rounded shadow" alt="Peralatan Poton" style="max-height: 500px; object-fit: cover;">
        <hr class="mt-3" style="border-top: 2px solid #e0e0e0; width: 60%;">
    </div>

    <div class="mb-5 px-md-4" style="line-height: 1.9; text-align: justify; font-size: 1.1rem;">
        <p>
            Pengiriman peralatan Poton merupakan proyek strategis yang ditangani langsung oleh <strong>PT Albantany Trans Logistik</strong>.
            Peralatan tersebut merupakan komponen vital untuk mendukung kegiatan pertambangan dan konstruksi di wilayah terpencil di Papua.
        </p>
        <p>
            Proses pengiriman dilakukan melalui dua jalur utama, yakni laut dan darat, yang saling terintegrasi. Kami menggunakan kapal kargo besar dan armada truk khusus yang telah disesuaikan untuk mengangkut alat berat.
        </p>
        <p>
            Tim teknis kami juga mengawal langsung setiap pengangkutan untuk memastikan tidak terjadi kerusakan maupun keterlambatan.
            Proyek ini menunjukkan komitmen kami dalam menghadirkan layanan logistik kelas atas bagi proyek berskala besar.
        </p>
        <p>
            Tidak hanya itu, sistem pelacakan (tracking) kami memastikan bahwa seluruh pengiriman dapat dimonitor secara real-time oleh klien.
            Kepuasan pelanggan adalah prioritas kami dalam setiap pengiriman.
        </p>
        <p>
            Dengan pengalaman menangani proyek berskala nasional, PT Albantany Trans Logistik terus membuktikan diri sebagai mitra logistik terpercaya untuk sektor pertambangan, konstruksi, dan energi.
        </p>
    </div>

    <div class="row row-cols-1 row-cols-md-2 g-4 justify-content-center mb-5">
        <div class="col text-center">
            <img src="{{ asset('assets/images/blog/porotan1.jpg') }}" class="img-fluid rounded shadow-sm mb-2" alt="Foto 1" style="height: 280px; object-fit: cover; width: 100%; max-width: 500px;">
            <hr style="border-top: 1.5px solid #ccc; width: 60%; margin: auto;">
        </div>
        <div class="col text-center">
            <img src="{{ asset('assets/images/blog/porotan 2.jpg') }}" class="img-fluid rounded shadow-sm mb-2" alt="Foto 2" style="height: 280px; object-fit: cover; width: 100%; max-width: 500px;">
            <hr style="border-top: 1.5px solid #ccc; width: 60%; margin: auto;">
        </div>
    </div>

    <div class="text-center">
        <a href="{{ url('/') }}#blog" class="btn btn-outline-primary px-4">← Kembali ke Blog</a>
    </div>
</div>
@endsection
