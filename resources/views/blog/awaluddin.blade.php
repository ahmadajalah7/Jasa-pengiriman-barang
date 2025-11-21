@extends('layout.app')

@section('title', 'Pengiriman Proyek Sulton Awaluddin')

@section('content')
<div class="container py-5" style="background-color: #ffffff;">
    <div class="text-center mb-4">
        <h1 class="fw-bold mb-2 text-primary">Pengiriman Proyek Sulton Awaluddin</h1>
        <small class="text-muted">Dipublikasikan pada <strong>Juni 2024</strong></small>
    </div>

    <!-- Logo Perusahaan -->
    <div class="text-center mb-4">
        <img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo PT Albantany" style="width: 120px; border: 2px solid #f1f1f1; padding: 6px; border-radius: 12px;">
    </div>

    <!-- Gambar Utama -->
    <div class="text-center mb-5">
        <img src="{{ asset('assets/images/blog/awaludin.jpg') }}" class="img-fluid rounded shadow"
             alt="Awaluddin" style="max-height: 500px; object-fit: cover;">
        <hr class="mt-3" style="border-top: 2px solid #0d6efd; width: 60%;">
    </div>

    <!-- Isi Artikel -->
    <div class="mb-5 px-md-4" style="line-height: 1.9; text-align: justify; font-size: 1.1rem;">
        <p>
            Dalam rangka mendukung pembangunan infrastruktur nasional, <strong>PT Albantany Trans Logistik</strong> mendapatkan kepercayaan
            sebagai mitra logistik utama dalam proyek pembangunan terowongan <strong>Sulton Awaluddin</strong>.
            Proyek ini tidak hanya berskala besar, tetapi juga memiliki tantangan medan dan waktu yang signifikan.
        </p>
        <p>
            Pengiriman dimulai dari pusat logistik kami di Jakarta menuju lokasi proyek di wilayah pegunungan timur Indonesia.
            Peralatan berat seperti mesin bor, generator industri, dan kontainer bahan bangunan dikirim menggunakan moda transportasi
            darat dan laut secara terintegrasi. Setiap pengiriman diawasi oleh tim lapangan berpengalaman dan dilengkapi
            sistem pelacakan real-time.
        </p>
        <p>
            Kami melakukan pengiriman secara bertahap berdasarkan timeline pembangunan. Untuk menjaga kelancaran operasional,
            dilakukan koordinasi rutin antara tim Albantany, manajemen proyek, dan pengawas lokal. Selain itu, proses dokumentasi, perizinan,
            dan pengamanan kargo menjadi prioritas utama demi keselamatan dan akurasi distribusi.
        </p>
        <p>
            Keberhasilan pengiriman ini menjadi bukti bahwa <strong>Albantany</strong> adalah mitra yang tepat untuk logistik konstruksi nasional.
            Dengan filosofi kerja <em>"Cepat, Aman, dan Tepat Waktu"</em>, kami memastikan bahwa seluruh barang tiba dalam kondisi utuh, sesuai jadwal,
            dan langsung siap digunakan oleh tim proyek di lapangan.
        </p>
        <p>
            Komitmen kami tidak berhenti pada satu pengiriman saja. Albantany siap untuk terus mendukung proyek-proyek pembangunan strategis lainnya
            demi Indonesia yang lebih maju dan terhubung. Inilah kontribusi nyata kami dalam membangun negeri.
        </p>
    </div>

    <!-- Galeri Foto -->
    <div class="row row-cols-1 row-cols-md-2 g-4 justify-content-center mb-5" style="background-color: #f1f5fb; padding: 20px; border-radius: 12px;">
        <div class="col text-center">
            <img src="{{ asset('assets/images/blog/awaludin1.jpg') }}" class="img-fluid rounded shadow-sm mb-2"
                 alt="Foto 1" style="height: 280px; object-fit: cover; width: 100%; max-width: 500px;">
            <hr style="border-top: 1.5px solid #ccc; width: 60%; margin: auto;">
        </div>
        <div class="col text-center">
            <img src="{{ asset('assets/images/blog/awaludin2.jpg') }}" class="img-fluid rounded shadow-sm mb-2"
                 alt="Foto 2" style="height: 280px; object-fit: cover; width: 100%; max-width: 500px;">
            <hr style="border-top: 1.5px solid #ccc; width: 60%; margin: auto;">
        </div>
    </div>

    <!-- Tombol Kembali -->
    <div class="text-center mt-4">
        <a href="{{ url('/') }}#blog" class="btn btn-outline-primary px-4">
            ← Kembali ke Blog
        </a>
    </div>
</div>
@endsection
