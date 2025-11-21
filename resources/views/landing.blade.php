<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>PT Albantany | Profil Perusahaan</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/images/logo/logo.png') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    html {
    scroll-behavior: auto;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #0b1f3a;
      color: #fff;
      padding-top: 60px;
    }

    .navbar {
      background-color: #fff;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .navbar-nav .nav-link {
      color: #000 !important;
      margin-right: 20px;
    }

    .navbar-nav .nav-link.active,
    .navbar-nav .nav-link:hover {
      color: red !important;
    }

    /*
      Offset setiap section sebesar tinggi navbar (≈80px)
      sehingga konten tidak tertutup navbar saat klik anchor
    */
    section {
      height: 100vh;
      display: flex;
      align-items: center;
      overflow: hidden;
      scroll-margin-top: 80px; /* <- tambahkan ini */
    }

    .hero-section {
      background: linear-gradient(to right, #f8f9fa 50%, #0b1f3a 50%);
      color: #0b1f3a;
    }

    .tagline {
      letter-spacing: 2px;
      font-weight: bold;
      color: red;
    }

    .btn-custom {
      background-color: red;
      color: #fff;
      border: none;
      padding: 10px 25px;
      font-weight: bold;
      margin-top: 20px;
    }

    .courier-img {
      width: 100%;
      max-width: 400px;
    }

    /* WhatsApp */
    .wa-float {
      position: fixed;
      width: 60px;
      height: 60px;
      bottom: 30px;
      right: 30px;
      background-color: #25d366;
      color: #fff;
      border-radius: 50px;
      text-align: center;
      box-shadow: 2px 2px 5px #999;
      z-index: 9999;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease-in-out;
      animation: floatUpDown 2s infinite;
    }

    .wa-float:hover {
      transform: scale(1.1);
    }

    .wa-float img {
      width: 35px;
      height: 35px;
    }

    .blink {
        animation: blinker 1s linear infinite;
    }

    .kurir-anim {
    animation: float 3s ease-in-out infinite;
  }
  .btn-anim {
    animation: buttonFloat 2s ease-in-out infinite, pulse 2s infinite;
  }
  @keyframes float {
    0% { transform: translateY(0); }
    50% { transform: translateY(-15px); }
    100% { transform: translateY(0); }
  }
   @keyframes buttonFloat {
    0% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
    100% { transform: translateY(0); }
  }
  @keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
    70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
    100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
  }

    @keyframes blinker {
    50% {
      opacity: 0;
    }
  }
    @keyframes floatUpDown {
      0%   { transform: translateY(0); }
      50%  { transform: translateY(-10px); }
      100% { transform: translateY(0); }
    }

     @keyframes floatImage {
    0% { transform: translateY(0); }
    50% { transform: translateY(-15px); }
    100% { transform: translateY(0); }
  }
   .kurir-anim {
    animation: floatImage 3s ease-in-out infinite;
  }

  /* Animasi icon proses berdenyut */
  @keyframes pulseIcon {
    0% { transform: scale(1); }
    50% { transform: scale(1.2); }
    100% { transform: scale(1); }
  }

  .icon-anim {
    animation: pulseIcon 1.5s infinite;
  }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light py-3 fixed-top">
  <div class="container-fluid px-2">
    <a class="navbar-brand fw-bold d-flex align-items-center me-auto" href="#" style="gap: 5px; padding-left: 0;">
      <img src="{{ asset('assets/images/logo/logo.png') }}" alt="Logo" style="height: 30px; margin-right: 5px;">
      <span>
        <span style="color: #0d6efd;">PT Albantany Trans</span>
        <span style="color: red;">Logistik</span>
      </span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-center">
        <li class="nav-item"><a class="nav-link fw-bold fst-italic blink" href="#home" style="color: #0d6efd;">Home</a></li>
        <li class="nav-item"><a class="nav-link fw-bold fst-italic blink" href="#proses" style="color: #0d6efd;">Our Process</a></li>
        <li class="nav-item"><a class="nav-link fw-bold fst-italic blink" href="#about" style="color: #0d6efd;">About Us</a></li>
        <li class="nav-item"><a class="nav-link fw-bold fst-italic blink" href="#layanan" style="color: #0d6efd;">Our Service</a></li>
        <li class="nav-item"><a class="nav-link fw-bold fst-italic blink" href="#kontak" style="color: #0d6efd;">Contact Us</a></li>
        <li class="nav-item"><a class="nav-link fw-bold fst-italic blink" href="#blog" style="color: #0d6efd;">Blog & News</a></li>
        <!-- Tombol Masuk -->
        <li class="nav-item ms-3">
          <a href="{{ route('login') }}" class="btn fw-bold fst-italic blink" style="color: #0d6efd; border: 1px solid #0d6efd;">Masuk</a>
        </li>
        <!-- Tombol Daftar -->
        <li class="nav-item ms-3">
          <a href="{{ route('register') }}" class="btn fw-bold fst-italic blink" style="color: #0d6efd; border: 1px solid #0d6efd;">Daftar Sekarang</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<section id="home" class="hero-section" style="background-color: #ffffff; padding: 100px 0;">
  <div class="container-fluid">
    <div class="row g-0">

      <!-- Kolom Kiri: Teks -->
      <div class="col-md-6 d-flex align-items-center px-5">
        <div>
          <p class="text-uppercase text-danger fw-bold mb-3" style="letter-spacing: 1px;">
            Selamat Datang di
          </p>
          <h1 class="fw-bold display-5 mb-4" style="line-height: 1.3;">
            <span style="color:#0d6efd;">PT Albantany Trans</span> <span style="color:red;">Logistik</span><br>
            Siap Mengirimkan Barang Anda
          </h1>
          <p class="mb-4" style="text-align: justify; line-height: 1.8; color: #0b1f3a;">
            Kami menyediakan solusi pengiriman barang yang aman dan terpercaya ke seluruh Provinsi Indonesia.
          </p>
         <a href="#proses" class="btn btn-danger btn-lg px-4 py-2 btn-anim">
            🚀 OUR PROCESS
            </a>
        </div>
      </div>

      <!-- Kolom Gambar -->
      <div class="col-md-5 d-flex align-items-end justify-content-center">
        <img
          src="{{ asset('assets/images/kurir/kurir1.png') }}"
          class="img-fluid kurir-anim"
          alt="Kurir"
          style="max-height: 95vh; object-fit: contain;"
        >
      </div>

    </div>
  </div>
</section>

<!-- Proses -->
<section id="proses" style="padding: 150px 0; background-color: #0b1f3a;">
  <div class="container-fluid h-100">
    <div class="row g-0 align-items-stretch" style="min-height: 100%;">

      <!-- Kolom Kiri: Teks -->
      <div class="col-md-6 d-flex align-items-center" style="background-color: #0b1f3a; color: white; padding: 60px;">
        <div>
          <p class="text-uppercase text-danger fw-bold mb-3" style="letter-spacing: 1px;">
            Proses Pengiriman Barang
          </p>
          <h2 class="fw-bold mb-4 display-6" style="line-height: 1.4;">
            Barang Anda Aman<br>
            Bersama <span style="color:#0d6efd;">PT Albantany Trans</span> <span style="color:red;">Logistik</span>
          </h2>
          <p class="mb-4" style="text-align: justify; line-height: 1.8;">
            Kami menghadirkan layanan pengiriman yang cepat, transparan, dan efisien. Mulai dari penginputan data barang,
            menentukan alamat tujuan, memilih metode pengiriman, hingga barang tiba dengan aman dan tepat waktu.
          </p>

          <!-- Langkah Proses -->
          <div class="row text-center">
            <div class="col-6 col-md-3 mb-4">
              <div class="bg-white rounded-circle mx-auto mb-2 d-flex justify-content-center align-items-center icon-anim" style="width: 60px; height: 60px;">
                <div style="font-size: 28px;">📦</div>
              </div>
              <h6 class="fw-bold">Input Barang</h6>
              <small>Masukkan detail barang</small>
            </div>
            <div class="col-6 col-md-3 mb-4">
              <div class="bg-white rounded-circle mx-auto mb-2 d-flex justify-content-center align-items-center icon-anim" style="width: 60px; height: 60px;">
                <div style="font-size: 28px;">📍</div>
              </div>
              <h6 class="fw-bold">Tujuan</h6>
              <small>Alamat lengkap penerima</small>
            </div>
            <div class="col-6 col-md-3 mb-4">
              <div class="bg-white rounded-circle mx-auto mb-2 d-flex justify-content-center align-items-center icon-anim" style="width: 60px; height: 60px;">
                <div style="font-size: 28px;">🚚</div>
              </div>
              <h6 class="fw-bold">Pengiriman</h6>
              <small>Darat</small>
            </div>
            <div class="col-6 col-md-3 mb-4">
              <div class="bg-white rounded-circle mx-auto mb-2 d-flex justify-content-center align-items-center icon-anim" style="width: 60px; height: 60px;">
                <div style="font-size: 28px;">🎁</div>
              </div>
              <h6 class="fw-bold">Barang Terkirim</h6>
              <small>Proses selesai</small>
            </div>
          </div>
        </div>
      </div>

      <!-- Kolom Kanan: Gambar Kurir -->
      <div class="col-md-5 d-flex justify-content-center align-items-end" style="position: relative;">
        <img
          src="{{ asset('assets/images/kurir/kurir3.png') }}"
          alt="Kurir"
          class="img-fluid kurir-anim"
          style="max-height: 100vh; object-fit: contain;">
      </div>

    </div>
  </div>
</section>

<section id="about" style="background-color: #ffffff; color: #0b1f3a; padding: 0;">
  <div class="container-fluid">
    <div class="row g-0">

      <!-- Kolom Gambar -->
      <div class="col-md-6 d-flex justify-content-center align-items-center" style="background-color: #ffffff; padding: 60px;">
        <img
          src="{{ asset('assets/images/kurir/PT Albantany.png') }}"
          alt="Logo PT Albantany"
          class="img-fluid kurir-anim"
          style="
            max-height: 420px;
            width: auto;
            filter: brightness(1.1) contrast(1.2);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            border-radius: 12px;
          "
        >
      </div>

      <!-- Kolom Konten -->
      <div class="col-md-6 d-flex align-items-center" style="padding: 60px;">
        <div>
          <p class="text-uppercase fw-bold text-danger mb-2">Tentang Perusahaan</p>
          <h2 class="fw-bold mb-4" style="line-height: 1.4;">
            Apa Itu <span style="color: #0d6efd;">PT Albantany Trans</span> <span style="color: red;">Logistik</span>
          </h2>

          <p class="mb-3" style="text-align: justify; line-height: 1.8;">
            PT Albantany Trans Logistik adalah perusahaan jasa pengiriman domestik & internasional yang fokus pada kecepatan, keamanan, dan ketepatan waktu.
            Dengan pengalaman lebih dari 5 tahun di dunia logistik dan tim profesional di bidang pengiriman, kami hadir untuk memenuhi kebutuhan distribusi modern.
          </p>

          <ul class="mb-4" style="line-height: 1.8;">
            <li>✔ Pengiriman Barang via darat</li>
            <li>✔ Tracking real-time & transparansi</li>
            <li>✔ Armada lengkap & layanan pelanggan responsif</li>
          </ul>

          <div class="row text-center justify-content-start">
            <!-- Vision -->
            <div class="col-md-6 mb-4 d-flex align-items-start">
              <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                🎯
              </div>
              <div class="text-start">
                <h5 class="fw-bold mb-1 text-dark">Our Vision</h5>
                <p class="text-muted small mb-0">Menjadi perusahaan logistik terpercaya yang menghubungkan seluruh Indonesia.</p>
              </div>
            </div>

            <!-- Mission -->
            <div class="col-md-6 mb-4 d-flex align-items-start">
              <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                🚀
              </div>
              <div class="text-start">
                <h5 class="fw-bold mb-1 text-dark">Our Mission</h5>
                <p class="text-muted small mb-0">Memberikan layanan pengiriman yang cepat, aman, dan andal untuk semua pelanggan.</p>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<section id="layanan" style="padding: 80px 0;">
  <div class="container-fluid">
    <div class="row g-0">

      <!-- Kolom Kiri: Teks + Background Biru -->
      <div class="col-md-6 d-flex align-items-center" style="background-color: #0b1f3a; color: #fff; padding: 60px;">
        <div>
          <p class="text-uppercase text-danger fw-bold mb-2" style="letter-spacing: 1px;">Layanan Kami</p>
          <h2 class="fw-bold display-6 mb-4" style="line-height: 1.4;">
            Pengiriman Cepat & Aman <br>
            Bersama <span style="color:#0d6efd;">PT Albantany Trans</span> <span style="color:red;">Logistik</span>
          </h2>

          <p class="mb-3" style="text-align: justify; line-height: 1.8;">
            Dengan berbagai layanan yang kami sediakan untuk Anda, kami akan dengan sepenuh hati mengantarkan barang Anda hingga ke tujuan.
          </p>
          <p class="mb-3" style="text-align: justify; line-height: 1.8;">
            Layanan kami meliputi pengiriman darat, dengan pelacakan real-time dan dukungan pelanggan 24/7.
          </p>
          <p class="mb-3" style="text-align: justify; line-height: 1.8;">
            Di era globalisasi perkembangan usaha ini dituntut untuk dapat mengikuti perkembangan sehingga peralatan yang di gunakan untuk jasa ini tidak kalah pentingnya sebagai sarana pelengkap sekaligus penunjang bagi aktifitas dunia usaha saat ini dan perekonomian yang belum dapat dikatakan sehat secara mikro, namun dengan didasarkan pada modal pengalaman bertahun tahun dibidang jasa pengiriman, PT. ALBANTANY TRANS LOGISTIK mencoba menjawab kebutuhan akan jasa pelayanan jasa tersebut yang mencakup akan kebutuhan distribusi dan logistik.
          </p>
        </div>
      </div>

      <!-- Kolom Kanan: Gambar + Background Putih -->
      <div class="col-md-5 d-flex align-items-end justify-content-center">
        <img
          src="{{ asset('assets/images/kurir/trek.png') }}"
          class="img-fluid kurir-anim"
          alt="Kurir"
          style="max-height: 95vh; object-fit: contain;"
        >
      </div>

    </div>
  </div>
</section>

<!-- Kontak -->
<section id="kontak" style="background: linear-gradient(to right, #ffffff 50%, #0b1f3a 50%); color: #0b1f3a; padding: 80px 0;">
  <div class="container-fluid">
    <div class="row align-items-stretch" style="min-height: 100vh;">

      <!-- Kolom Kiri: Informasi -->
      <div class="col-md-6 d-flex flex-column justify-content-center px-5 text-dark">
        <h1 class="fw-bold text-danger text-uppercase mb-3" style="font-size: 40px;">
          Hubungi Kami!!!
        </h1>

        <p class="mb-4" style="line-height: 1.7; text-align: justify;">
          Customer Service kami siap membantu Anda kapan saja.
          Silakan hubungi kami jika ada pertanyaan, atau gunakan tombol di bawah untuk langsung terhubung melalui WhatsApp.
        </p>

        <ul class="list-unstyled fs-5 mb-4">
          <li class="mb-2"><strong>🏢 Alamat:</strong> Jl. Mampang Prpt. Raya No.73a, Jakarta Selatan (Lantai 3)</li>
          <li class="mb-2"><strong>📞 Telepon:</strong> 0831-8366-8473</li>
          <li class="mb-2"><strong>✉️ Email:</strong> info@albantanylogistik.co.id</li>
        </ul>

        <a href="https://wa.me/083183668473?text=Halo%20Admin%2C%20saya%20tertarik%20dengan%20jasa%20pengiriman%20barang%20Albantany.%20Mohon%20kirimkan%20form%20pendaftaran."
           target="_blank"
           class="btn btn-success btn-lg px-4 py-2 mb-4">
          💬 HUBUNGI KAMI VIA WHATSAPP
        </a>

        <!-- Google Maps Embed -->
        <div>
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.5427026480946!2d106.82908787575917!3d-6.190489560580169!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3d89326b7ef%3A0x2d19fe9cbe053f20!2sJl.%20Mampang%20Prpt.%20Raya%20No.73a%2C%20RT.1%2FRW.1%2C%20Tegal%20Parang%2C%20Kec.%20Mampang%20Prpt.%2C%20Kota%20Jakarta%20Selatan%2C%20Daerah%20Khusus%20Ibukota%20Jakarta%2012790!5e0!3m2!1sid!2sid!4v1720699900000!5m2!1sid!2sid"
            width="100%"
            height="200"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
      </div>

      <!-- Kolom Kanan: Gambar Kurir -->
      <div class="col-md-5 d-flex align-items-end justify-content-center">
        <img
          src="{{ asset('assets/images/kurir/kontak.png') }}"
          class="img-fluid kurir-anim"
          alt="Kurir"
          style="max-height: 95vh; object-fit: contain;"
        >
      </div>

    </div>
  </div>
</section>

<!-- Blog & News -->
<section id="blog" style="height: 100vh; background-color: #ffffff; color: #0b1f3a;">
    <div class="container h-100 d-flex flex-column justify-content-center">
        <!-- Judul & Deskripsi -->
        <div class="text-center mb-5">
            <h2 class="fw-bold display-5">Blog & News</h2>
            <p class="lead text-muted" style="max-width: 700px; margin: 0 auto;">
                Berita tentang pengiriman barang
                <span class="fw-bold" style="color: #0d6efd;">PT Albantany Trans</span>
                <span class="fw-bold" style="color: red;">Logistik</span>
            </p>
        </div>

        <!-- Kotak Artikel -->
        <div class="row g-4">
            <!-- Artikel 1 -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('assets/images/blog/poton.jpg') }}" class="card-img-top" alt="Peralatan Poton">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Pengiriman Peralatan Poton</h5>
                        <p class="card-text text-muted flex-grow-1">
                            Pengiriman peralatan Poton ini merupakan pengiriman alat berat yang...
                        </p>
                        <a href="{{ route('blog.poton') }}" class="btn btn-sm btn-outline-danger mt-auto">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>

            <!-- Artikel 2 -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('assets/images/blog/awaludin.jpg') }}" class="card-img-top" alt="Proyek Awaluddin">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Pengiriman Proyek Sulton Awaluddin</h5>
                        <p class="card-text text-muted flex-grow-1">
                            Pengiriman peralatan proyek terowongan Sulton Awaluddin merupakan...
                        </p>
                        <a href="{{ route('blog.awaluddin') }}" class="btn btn-sm btn-outline-danger mt-auto">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>

            <!-- Artikel 3 -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('assets/images/blog/ikn.jpg') }}" class="card-img-top" alt="Sparepart IKN">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Pengiriman Sparepart ke IKN</h5>
                        <p class="card-text text-muted flex-grow-1">
                            Pada pertengahan bulan Agustus 2024, PT. Albantany Trans Logistik...
                        </p>
                        <a href="{{ route('blog.ikn') }}" class="btn btn-sm btn-outline-danger mt-auto">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<a href="https://wa.me/083183668473?text=Halo%20Admin%2C%20saya%20tertarik%20dengan%20jasa%20pengiriman.%20Mohon%20kirimkan%20form%20pendaftaran.%20Saya%20bisa%20daftar%20di:%20http://127.0.0.1:8000/register"
   class="wa-float" target="_blank">
  <img src="https://img.icons8.com/color/48/000000/whatsapp--v1.png" alt="WhatsApp">
</a>


<!-- Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const navLinks = document.querySelectorAll('.nav-link');
  const navCollapse = document.querySelector('.navbar-collapse');
  navLinks.forEach(link => {
    link.addEventListener('click', () => {
      if (navCollapse.classList.contains('show')) {
        new bootstrap.Collapse(navCollapse).toggle();
      }
    });
  });
</script>

</body>
</html>
