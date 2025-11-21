@extends('layout.app')

@section('title', 'Pengiriman Sparepart ke IKN')

@section('content')
<div class="container py-5" style="background-color:#f5faff; border-radius:12px;">
    <!-- Judul & tanggal -->
    <div class="text-center mb-3">
        <h1 class="fw-bold mb-2">Pengiriman Sparepart ke IKN</h1>
        <small class="text-muted">Dipublikasikan pada <strong>Agustus 2024</strong></small>
    </div>

    <!-- Logo perusahaan -->
    <div class="text-center mb-4">
        <img src="{{ asset('assets/images/logo/logo.png') }}"
             alt="Logo PT Albantany"
             style="width:130px; border:2px solid #f1f1f1; padding:6px; border-radius:12px;">
    </div>

    <!-- Gambar utama -->
    <div class="text-center mb-4">
        <img src="{{ asset('assets/images/blog/ikn.jpg') }}"
             class="img-fluid rounded shadow"
             alt="IKN"
             style="max-height:500px; object-fit:cover;">
        <hr class="mt-3" style="border-top:2px solid #e0e0e0; width:60%;">
    </div>

    <!-- Isi artikel -->
    <div class="mb-5 px-md-4" style="line-height:1.9; text-align:justify; font-size:1.1rem;">
        <p>
            Ibu Kota Negara (IKN) adalah simbol kemajuan Indonesia. Dalam proyek raksasa ini,
            <strong>PT Albantany Trans Logistik</strong> dipercaya mengirim berbagai spare‑part penting guna menunjang proses pembangunan.
        </p>
        <p>
            Barang dikirim dari Jakarta menuju Kalimantan Timur menggunakan kontainer keamanan tinggi. Proses
            pengemasan dan pemuatan dilakukan seefisien mungkin untuk mencegah kerusakan maupun penundaan.
        </p>
        <p>
            Sistem pelacakan GPS real‑time memastikan pelanggan dapat memantau status kargo secara transparan,
            sekaligus memungkinkan tim kami merespons cepat jika terjadi perubahan rute atau cuaca.
        </p>
        <p>
            Berbekal pengalaman panjang dan sumber daya mumpuni, proyek IKN menjadi portofolio kebanggaan yang
            menegaskan keunggulan layanan logistik Albantany: <em>aman, cepat, dan terpercaya</em>.
        </p>
        <p>
            Kami terus berinovasi agar dapat turut serta dalam setiap tahapan pembangunan nasional—membawa logistik
            Indonesia menuju standar kelas dunia.
        </p>
    </div>

    <!-- Galeri gambar -->
    <div class="row row-cols-1 row-cols-md-2 g-4 justify-content-center mb-5">
        <div class="col text-center">
            <img src="{{ asset('assets/images/blog/Ikn1.jpg') }}"
                 class="img-fluid rounded shadow-sm mb-2"
                 alt="IKN 1"
                 style="height:280px; object-fit:cover; width:100%; max-width:500px;">
            <hr style="border-top:1.5px solid #ccc; width:60%; margin:auto;">
        </div>
        <div class="col text-center">
            <img src="{{ asset('assets/images/blog/ikn 2.jpg') }}"
                 class="img-fluid rounded shadow-sm mb-2"
                 alt="IKN 2"
                 style="height:280px; object-fit:cover; width:100%; max-width:500px;">
            <hr style="border-top:1.5px solid #ccc; width:60%; margin:auto;">
        </div>
    </div>

    <!-- Tombol kembali -->
    <div class="text-center">
        <a href="{{ url('/') }}#blog" class="btn btn-outline-primary px-4">← Kembali ke Blog</a>
    </div>
</div>
@endsection
