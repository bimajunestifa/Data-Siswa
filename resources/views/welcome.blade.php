<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Data Siswa - Sistem Informasi Sekolah</title>
  <meta name="description" content="Sistem Informasi Data Siswa untuk sekolah: kelola siswa, jurusan, dan mata pelajaran.">
  <meta name="keywords" content="data siswa, jurusan, mata pelajaran, sekolah, sistem informasi">

  <!-- Favicons -->
  <link href="{{ asset('enno/assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('enno/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('enno/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('enno/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('enno/assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('enno/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('enno/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('enno/assets/css/main.css') }}" rel="stylesheet">
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="/" class="logo d-flex align-items-center me-auto">
        <h1 class="sitename">Data Siswa</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Beranda</a></li>
          <li><a href="#about">Tentang</a></li>
          <li><a href="#features">Fitur</a></li>
          <li><a href="#workflow">Alur</a></li>
          <li><a href="#contact">Kontak</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      @auth
        <a class="btn-getstarted" href="{{ route('dashboard') }}">Dashboard</a>
      @else
        @if (Route::has('login'))
          <a class="btn-getstarted" href="{{ route('login') }}">Masuk</a>
        @endif
      @endauth

    </div>
  </header>

  <main class="main">

    <section id="hero" class="hero section">
      <div class="container">
        <div class="row gy-4 align-items-center">
          <div class="col-lg-6 order-2 order-lg-1" data-aos="fade-up">
            <h1>Sistem Pengelolaan Data Siswa Sekolah</h1>
            <p>Kelola siswa, jurusan, mata pelajaran, dan akses admin sekolah dalam satu dashboard yang rapi, cepat, dan mudah dipakai.</p>
            <div class="d-flex">
              @auth
                <a href="{{ route('dashboard') }}" class="btn-get-started">Dashboard</a>
              @else
                @if (Route::has('login'))
                  <a href="{{ route('login') }}" class="btn-get-started">Masuk</a>
                  <a href="{{ route('register') }}" class="btn-get-started ms-3" style="background:#fff; color:#10bc69; border:1px solid #10bc69;">Daftar Akun</a>
                @else
                  <a href="#about" class="btn-get-started">Mulai</a>
                @endif
              @endauth
            </div>
          </div>
          <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="100">
            <img src="{{ asset('enno/assets/img/hero-img.png') }}" class="img-fluid animated" alt="Ilustrasi Data Siswa">
          </div>
        </div>
      </div>
    </section>

    <section id="about" class="about section">
      <div class="container section-title" data-aos="fade-up">
        <span>Tentang Aplikasi</span>
        <h2>Platform Administrasi Sekolah</h2>
        <p>Aplikasi ini dibuat untuk membantu admin sekolah mengelola data akademik inti dengan proses yang lebih efisien.</p>
      </div>

      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-6 position-relative align-self-start" data-aos="fade-up" data-aos-delay="100">
            <img src="{{ asset('enno/assets/img/about.png') }}" class="img-fluid" alt="Tentang Data Siswa">
          </div>
          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="200">
            <h3>Semua data penting sekolah tersusun dalam satu sistem.</h3>
            <p class="fst-italic">Mulai dari input siswa, pengelolaan jurusan, penyusunan mata pelajaran, sampai akses akun admin dengan verifikasi OTP.</p>
            <ul>
              <li><i class="bi bi-check2-all"></i> Pengelolaan siswa lengkap dengan NIS, jurusan, jenis kelamin, nomor telepon, dan mapel.</li>
              <li><i class="bi bi-check2-all"></i> Dashboard admin dengan ringkasan data, pencarian cepat, dan tampilan responsif.</li>
              <li><i class="bi bi-check2-all"></i> Registrasi admin dengan OTP email dan dukungan login Google.</li>
            </ul>
            <p>Sistem ini cocok dipakai untuk mempercepat pekerjaan administratif sekaligus menjaga data sekolah tetap konsisten dan mudah dipantau.</p>
          </div>
        </div>
      </div>
    </section>

    <section id="features" class="featured-services section">
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-people"></i></div>
              <h4>Manajemen Siswa</h4>
              <p>Input, edit, hapus, dan lihat data siswa dengan struktur yang jelas dan mudah dicari.</p>
            </div>
          </div>
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-building"></i></div>
              <h4>Manajemen Jurusan</h4>
              <p>Atur jurusan aktif, deskripsi jurusan, dan keterkaitan data dengan siswa maupun mata pelajaran.</p>
            </div>
          </div>
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-file-earmark-arrow-down"></i></div>
              <h4>Export Data</h4>
              <p>Unduh data siswa ke format Excel dan PDF untuk arsip, laporan, atau kebutuhan administrasi sekolah.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="workflow" class="about section light-background">
      <div class="container section-title" data-aos="fade-up">
        <span>Alur Penggunaan</span>
        <h2>Cara Kerja Sistem</h2>
        <p>Alur sederhana untuk admin sekolah agar bisa langsung mulai menggunakan aplikasi.</p>
      </div>

      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="service-item position-relative h-100">
              <div class="icon"><i class="bi bi-person-plus"></i></div>
              <h4>1. Daftar Akun</h4>
              <p>Admin membuat akun melalui form pendaftaran dan memverifikasi OTP yang dikirim ke email.</p>
            </div>
          </div>
          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="service-item position-relative h-100">
              <div class="icon"><i class="bi bi-box-arrow-in-right"></i></div>
              <h4>2. Masuk Dashboard</h4>
              <p>Setelah akun aktif, admin bisa login dan masuk ke panel utama sistem.</p>
            </div>
          </div>
          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-item position-relative h-100">
              <div class="icon"><i class="bi bi-folder2-open"></i></div>
              <h4>3. Kelola Data</h4>
              <p>Masukkan data siswa, jurusan, dan mata pelajaran sesuai kebutuhan sekolah.</p>
            </div>
          </div>
          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="service-item position-relative h-100">
              <div class="icon"><i class="bi bi-graph-up-arrow"></i></div>
              <h4>4. Pantau & Export</h4>
              <p>Lihat ringkasan data terbaru lalu export informasi penting ke Excel atau PDF.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="contact" class="contact section light-background">
  <div class="container section-title" data-aos="fade-up">
    <span>Hubungi</span>
    <h2>Kontak Sekolah</h2>
    <p>Hubungi pengelola sistem jika membutuhkan bantuan penggunaan aplikasi data siswa.</p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4">

      <!-- INFO KONTAK -->
      <div class="col-lg-6">
        <div class="info-item d-flex align-items-center">
          <i class="bi bi-geo-alt"></i>
          <div>
            <h4>Alamat</h4>
            <p>SMK Wikrama 1 Garut, Jl. Otto Iskandardinata, Garut, Jawa Barat, Indonesia</p>
          </div>
        </div>

        <div class="info-item d-flex align-items-center mt-4">
          <i class="bi bi-envelope"></i>
          <div>
            <h4>Email</h4>
            <p>bimajunestifa85@gmail.com</p>
          </div>
        </div>

        <div class="info-item d-flex align-items-center mt-4">
          <i class="bi bi-phone"></i>
          <div>
            <h4>Telepon</h4>
            <p>+62 82169667918</p>
          </div>
        </div>
      </div>

      <!-- MAP -->
      <div class="col-lg-6">
        <iframe 
          style="border:0; width: 100%; height: 250px;" 
          src="https://www.google.com/maps?q=SMK+Wikrama+1+Garut&output=embed" 
          frameborder="0" 
          allowfullscreen>
        </iframe>

        <div class="php-email-form mt-4">
          <div class="row gy-3">
            <div class="col-12">
              <div class="form-control d-flex align-items-center" style="min-height: 58px;">
                <i class="bi bi-shield-lock me-2"></i>
                Sistem mendukung login admin, verifikasi OTP email, dan pengelolaan data sekolah dalam satu dashboard.
              </div>
            </div>
            <div class="col-12">
              <div class="form-control d-flex align-items-center" style="min-height: 58px;">
                <i class="bi bi-phone me-2"></i>
                Untuk bantuan penggunaan, silakan hubungi admin sekolah melalui email atau nomor kontak yang tersedia.
              </div>
            </div>
            <div class="col-12 text-center">
              @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary">Buka Dashboard</a>
              @else
                <a href="{{ route('login') }}" class="btn btn-primary">Masuk ke Sistem</a>
              @endauth
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

  </main>

  <footer id="footer" class="footer">
    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">Data Siswa</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        Sistem informasi pengelolaan siswa, jurusan, dan mata pelajaran sekolah.
      </div>
    </div>
  </footer>

  <a
    href="https://wa.me/6282169667918?text=Halo,%20saya%20ingin%20bertanya%20tentang%20aplikasi%20Data%20Siswa."
    target="_blank"
    rel="noopener noreferrer"
    class="d-flex align-items-center justify-content-center"
    style="position: fixed; right: 20px; bottom: 90px; width: 58px; height: 58px; border-radius: 999px; background: #25d366; color: #fff; box-shadow: 0 12px 24px rgba(37, 211, 102, 0.35); z-index: 9999;"
    aria-label="Tanya lewat WhatsApp"
    title="Tanya lewat WhatsApp"
  >
    <i class="bi bi-whatsapp" style="font-size: 1.6rem;"></i>
  </a>

  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="{{ asset('enno/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/php-email-form/validate.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('enno/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>

  <!-- Main JS File -->
  <script src="{{ asset('enno/assets/js/main.js') }}"></script>
</body>

</html>
