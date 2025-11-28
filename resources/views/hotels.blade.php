<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Augusta Hotels</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-color: #2563eb;
      --primary-dark: #1d4ed8;
      --primary-light: #60a5fa;
      --dark-bg: #0f172a;
      --dark-card: #1e293b;
      --light-text: #f8fafc;
      --gray-text: #94a3b8;
      --light-gray: #cbd5e1;
      --success: #10b981;
    }

    body {
      background: var(--dark-bg);
      color: var(--light-text);
      font-family: 'Poppins', sans-serif;
      line-height: 1.6;
      overflow-x: hidden;
    }

    .navbar {
      background: rgba(30, 41, 59, 0.95);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      padding: 12px 0;
      transition: all 0.3s ease;
    }

    .navbar-brand {
      font-weight: 700;
      color: var(--primary-color) !important;
      font-size: 1.5rem;
    }

    .nav-link {
      color: var(--light-gray) !important;
      margin-right: 20px;
      font-weight: 500;
      transition: color 0.3s;
      position: relative;
    }

    .nav-link:hover, .nav-link.active {
      color: var(--primary-color) !important;
    }

    .nav-link.active::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 100%;
      height: 2px;
      background-color: var(--primary-color);
    }

    .btn-primary {
      background-color: var(--primary-color);
      border: none;
      border-radius: 10px;
      padding: 10px 24px;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background-color: var(--primary-dark);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }

    .hero-section {
      padding: 120px 0 80px;
      position: relative;
      overflow: hidden;
      background: linear-gradient(135deg, rgba(15, 23, 42, 0.9) 0%, rgba(30, 41, 59, 0.7) 100%),
                  url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1600&q=80');
      background-size: cover;
      background-position: center;
    }

    .hero-section h1 {
      font-weight: 700;
      font-size: 3rem;
      margin-bottom: 1.5rem;
      line-height: 1.2;
      background: linear-gradient(135deg, #f8fafc 0%, var(--primary-light) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .hero-section p {
      color: var(--gray-text);
      font-size: 1.1rem;
      margin-bottom: 2rem;
    }

    .hero-section .btn {
      padding: 12px 30px;
      font-size: 1.1rem;
    }

    .search-section {
      margin-top: -40px;
      position: relative;
      z-index: 10;
    }

    .search-box {
      background: rgba(30, 41, 59, 0.95);
      border: 1px solid rgba(255, 255, 255, 0.15);
      padding: 25px;
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
      backdrop-filter: blur(10px);
      flex-wrap: wrap;
      gap: 15px;
    }

    .search-item {
      background: rgba(255, 255, 255, 0.08);
      color: var(--light-gray);
      padding: 12px 20px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      transition: all 0.3s;
      position: relative;
      flex: 1;
      min-width: 200px;
      border: 1px solid transparent;
    }

    .search-item:hover {
      background: rgba(255, 255, 255, 0.15);
      border-color: var(--primary-light);
    }

    .search-item input, .search-item select {
      background: transparent;
      border: none;
      color: var(--light-text);
      width: 100%;
      outline: none;
    }

    .search-item input::placeholder, .search-item select option {
      color: var(--gray-text);
    }

    .dropdown-room {
      display: none;
      position: absolute;
      top: 65px;
      left: 0;
      background: white;
      color: #1e293b;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      padding: 20px;
      width: 280px;
      z-index: 100;
    }

    .dropdown-room.active {
      display: block;
      animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .dropdown-room .item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 15px;
    }

    .dropdown-room .item:last-child {
      margin-bottom: 0;
    }

    .dropdown-room .counter {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .dropdown-room button {
      border: none;
      background: #e2e8f0;
      border-radius: 50%;
      width: 32px;
      height: 32px;
      font-weight: bold;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.2s;
    }

    .dropdown-room button:hover {
      background: var(--primary-color);
      color: white;
    }

    .dropdown-room button:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }

    .dropdown-room button:disabled:hover {
      background: #e2e8f0;
      color: inherit;
    }

    .section-title {
      font-weight: 700;
      margin-bottom: 2rem;
      position: relative;
      padding-bottom: 10px;
    }

    .section-title::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 60px;
      height: 3px;
      background-color: var(--primary-color);
    }

    .hotel-card {
      background: rgba(255,255,255,0.05);
      backdrop-filter: blur(10px);
      border-radius: 16px;
      overflow: hidden;
      transition: all 0.3s ease;
      border: 1px solid rgba(255, 255, 255, 0.1);
      height: 100%;
      position: relative;
    }

    .hotel-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
      border-color: var(--primary-light);
    }

    .hotel-card img {
      height: 250px;
      object-fit: cover;
      width: 100%;
      transition: transform 0.3s ease;
    }

    .hotel-card:hover img {
      transform: scale(1.05);
    }

    .hotel-card-body {
      padding: 20px;
      color: var(--light-text);
    }

    .hotel-card-title {
      font-weight: 600;
      margin-bottom: 8px;
      font-size: 1.1rem;
    }

    .hotel-card-location {
      color: var(--gray-text);
      font-size: 0.9rem;
      margin-bottom: 15px;
      color: var(--light-text);
    }

    .price-tag {
      background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
      color: white;
      position: absolute;
      top: 15px;
      left: 15px;
      padding: 6px 15px;
      border-radius: 8px;
      font-size: 0.85rem;
      font-weight: 500;
      box-shadow: 0 4px 12px rgba(37, 99, 246, 0.3);
      border: 3px solid rgba(59, 130, 246, 0.2);
    }

    .rating {
      display: flex;
      align-items: center;
      gap: 5px;
      margin-bottom: 10px;
    }

    .rating i {
      color: #fbbf24;
    }

    .rating span {
      color: var(--light-gray);
      font-size: 0.9rem;
      color: var(--light-text);
    }

    .badge-popular {
      position: absolute;
      top: 15px;
      right: 15px;
      background: var(--success);
      color: white;
      padding: 4px 10px;
      border-radius: 6px;
      font-size: 0.7rem;
      font-weight: 600;
      border: 3px solid rgba(34, 197, 94, 0.2);
    }

    /* Filter Section */
    .filter-section {
      margin: 40px 0;
    }

    .filter-container {
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
      align-items: center;
    }

    .filter-btn {
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.15);
      color: var(--light-gray);
      padding: 8px 20px;
      border-radius: 20px;
      transition: all 0.3s;
      cursor: pointer;
    }

    .filter-btn:hover, .filter-btn.active {
      background: var(--primary-color);
      color: white;
      border-color: var(--primary-color);
    }

    /* Footer Styles */
    footer {
      background: linear-gradient(to bottom, #1e293b, #0f172a);
      color: var(--light-text);
      padding: 60px 0 0;
      margin-top: 80px;
    }

    .footer-content {
      padding-bottom: 40px;
    }

    .footer-logo {
      font-weight: 700;
      color: var(--primary-color);
      font-size: 1.8rem;
      margin-bottom: 15px;
    }

    .footer-description {
      color: var(--gray-text);
      margin-bottom: 20px;
      max-width: 300px;
    }

    .social-icons {
      display: flex;
      gap: 15px;
      margin-top: 20px;
    }

    .social-icons a {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      color: var(--light-text);
      transition: all 0.3s ease;
    }

    .social-icons a:hover {
      background: var(--primary-color);
      transform: translateY(-3px);
    }

    .footer-heading {
      font-weight: 600;
      margin-bottom: 20px;
      font-size: 1.2rem;
      position: relative;
      padding-bottom: 10px;
    }

    .footer-heading::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 40px;
      height: 2px;
      background-color: var(--primary-color);
    }

    .footer-links {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .footer-links li {
      margin-bottom: 12px;
    }

    .footer-links a {
      color: var(--gray-text);
      text-decoration: none;
      transition: all 0.3s;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .footer-links a:hover {
      color: var(--primary-color);
      transform: translateX(5px);
    }

    .footer-contact {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .footer-contact li {
      margin-bottom: 15px;
      display: flex;
      align-items: flex-start;
      gap: 10px;
    }

    .footer-contact i {
      color: var(--primary-color);
      margin-top: 3px;
    }

    .footer-newsletter {
      margin-top: 20px;
    }

    .footer-newsletter p {
      color: var(--gray-text);
      margin-bottom: 15px;
    }

    .newsletter-form {
      display: flex;
      gap: 10px;
    }

    .newsletter-form input {
      flex: 1;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 8px;
      padding: 10px 15px;
      color: var(--light-text);
      outline: none;
      transition: all 0.3s;
    }

    .newsletter-form input:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
    }

    .newsletter-form input::placeholder {
      color: var(--gray-text);
    }

    .newsletter-form button {
      background: var(--primary-color);
      color: white;
      border: none;
      border-radius: 8px;
      padding: 10px 20px;
      cursor: pointer;
      transition: all 0.3s;
    }

    .newsletter-form button:hover {
      background: var(--primary-dark);
    }

    .footer-bottom {
      background: rgba(15, 23, 42, 0.8);
      padding: 20px 0;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .footer-bottom-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 15px;
    }

    .copyright {
      color: var(--gray-text);
      font-size: 0.9rem;
    }

    .footer-bottom-links {
      display: flex;
      gap: 20px;
    }

    .footer-bottom-links a {
      color: var(--gray-text);
      text-decoration: none;
      font-size: 0.9rem;
      transition: color 0.3s;
    }

    .footer-bottom-links a:hover {
      color: var(--primary-color);
    }

    /* New Features */
    .feature-highlights {
      background: var(--dark-card);
      border-radius: 16px;
      padding: 40px;
      margin: 40px 0;
    }

    .feature-item {
      text-align: center;
      padding: 20px;
    }

    .feature-icon {
      width: 70px;
      height: 70px;
      background: rgba(37, 99, 235, 0.1);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 15px;
      font-size: 1.5rem;
      color: var(--primary-color);
    }

    .testimonial-card {
      background: var(--dark-card);
      border-radius: 12px;
      padding: 25px;
      margin: 15px 0;
      border-left: 4px solid var(--primary-color);
    }

    .testimonial-text {
      font-style: italic;
      margin-bottom: 15px;
    }

    .testimonial-author {
      font-weight: 600;
      color: var(--primary-light);
    }

    /* Animations */
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
    }

    .floating {
      animation: float 3s ease-in-out infinite;
    }

    /* Responsive adjustments */
    @media (max-width: 992px) {
      .hero-section h1 {
        font-size: 2.5rem;
      }

      .search-box {
        flex-direction: column;
        align-items: stretch;
      }

      .search-item {
        min-width: 100%;
      }

      .footer-bottom-content {
        justify-content: center;
        text-align: center;
      }

      .filter-container {
        justify-content: center;
      }
    }

    @media (max-width: 768px) {
      .hero-section h1 {
        font-size: 2rem;
      }

      .hero-section {
        padding: 100px 0 60px;
      }

      .search-section {
        margin-top: 0;
      }

      .newsletter-form {
        flex-direction: column;
      }

      .hotel-card {
        margin-bottom: 20px;
      }
    }

    @media (max-width: 576px) {
      .hero-section h1 {
        font-size: 1.8rem;
      }

      .hero-section p {
        font-size: 1rem;
      }

      .hotel-card-title {
        font-size: 1rem;
      }

      .hotel-card-location {
        font-size: 0.8rem;
      }
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
        <img src="https://augustahotels-id.com/wp-content/uploads/2023/10/logo-augusta-100x54.png" alt="Logo" height="40" class="me-2">
        AugustaHotels
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Beranda</a></li>
          <li class="nav-item"><a class="nav-link active" href="{{ route('pelanggan.hotel') }}">Hotel</a></li>
          <li class="nav-item"><a class="nav-link{{ request()->routeIs('pelanggan.kamar') ? ' active' : '' }}" href="{{ route('pelanggan.kamar') }}">Kamar</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Tentang</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Kontak</a></li>
        </ul>
        @auth
        <div class="dropdown ms-lg-3">
          <button class="btn btn-dark dropdown-toggle d-flex align-items-center" type="button" id="dropdownProfile" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="{{ Auth::user()->foto ? asset(Auth::user()->foto) : 'https://via.placeholder.com/40' }}" alt="Foto Profil" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
            <span class="text-light">{{ Auth::user()->name }}</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownProfile">
            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-pencil-square me-2"></i>Edit Profil</a></li>
            <li><a class="dropdown-item" href="{{ route('pelanggan.riwayat') }}"><i class="bi bi-clock-history me-2"></i>Cek Reservasi</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
              </form>
            </li>
          </ul>
        </div>
        @else
        <a href="{{ url('/login') }}" class="btn btn-primary ms-lg-3 mt-3 mt-lg-0">Masuk</a>
        @endauth
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <div class="hero-section">
    <div class="container text-center">
      <h1 class="floating"><i class="bi bi-building me-3"></i>Temukan Hotel Impian Anda</h1>
      <p class="lead">Jelajahi koleksi hotel terbaik kami di berbagai destinasi menarik</p>
    </div>
  </div>

  <!-- Search Section -->
  <div class="container search-section">
    <form method="GET" action="#">
      <div class="search-box">
        <div class="search-item" style="flex: 2;">
          <i class="bi bi-search"></i>
          <input type="text" name="search" placeholder="Cari hotel berdasarkan nama atau lokasi..." value="{{ request('search') }}">
        </div>
        <button type="submit" class="btn btn-primary" style="min-width: 150px;">
          <i class="bi bi-search me-2"></i>Cari Hotel
        </button>
      </div>
    </form>
  </div>

  <!-- Hotels List -->
  <div class="container" style="margin-top: 60px; margin-bottom: 80px;">
    <div class="text-center mb-5">
      <h2 class="section-title d-inline-block">Pilihan Hotel Terbaik</h2>
      <p class="text-white-50 mt-3">Nikmati pengalaman menginap yang tak terlupakan di hotel-hotel pilihan kami</p>
    </div>

    <div class="row g-4">
      @forelse($hotels as $hotel)
        <div class="col-lg-4 col-md-6">
          <div class="hotel-card">
            @if($loop->first)
              <span class="badge-popular"><i class="bi bi-star-fill me-1"></i>Populer</span>
            @endif
            <img src="{{ $loop->index == 1 ? 'https://i.pinimg.com/1200x/36/25/97/362597199a8c3d841eb65be733c47566.jpg' : ($loop->index == 2 ? 'https://i.pinimg.com/1200x/3d/04/22/3d04228364905d9b3e762b47768fa8cf.jpg' : 'https://pix8.agoda.net/hotelImages/254012/873075389/ce02c7b32a31419e2f0f64035440339b.jpg?ce=0&s=1024x') }}" alt="{{ $hotel->nama }}">
            <div class="hotel-card-body">
              <div class="rating">
                @for($i = 0; $i < 5; $i++)
                  <i class="bi bi-star-fill"></i>
                @endfor
                <span>({{ $hotel->rating ?? '4.8' }})</span>
              </div>
              <h5 class="hotel-card-title">{{ $hotel->nama }}</h5>
              <div class="hotel-card-location d-flex align-items-start">
                <i class="bi bi-geo-alt-fill me-2 mt-1"></i>
                <span>{{ $hotel->lokasi }}</span>
              </div>
              <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                  <small class="text-white-50">Mulai dari</small>
                  <div class="text-primary fw-bold fs-5">Rp 500.000</div>
                  <small class="text-white-50">per malam</small>
                </div>
                <a href="{{ route('hotel.detail', $hotel->id) }}" class="btn btn-primary">
                  <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12">
          <div class="text-center py-5">
            <i class="bi bi-building" style="font-size: 5rem; color: var(--gray-text);"></i>
            <h3 class="mt-4 text-white">Tidak Ada Hotel Ditemukan</h3>
            <p class="text-white-50 mb-4">Maaf, tidak ada hotel yang sesuai dengan pencarian Anda</p>
            <a href="{{ route('pelanggan.hotel') }}" class="btn btn-primary">
              <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Hotel
            </a>
          </div>
        </div>
      @endforelse
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <div class="container footer-content">
      <div class="row">
        <!-- Company Info -->
        <div class="col-lg-4 col-md-6 mb-5">
          <div class="footer-logo">AugustaHotels</div>
          <p class="footer-description">
            Kami hadir untuk menjadikan liburanmu lebih indah dan berkesan. Dengan berbagai pilihan hotel terbaik di seluruh Indonesia.
          </p>
          <div class="social-icons">
            <a href="#"><i class="bi bi-facebook"></i></a>
            <a href="#"><i class="bi bi-instagram"></i></a>
            <a href="#"><i class="bi bi-twitter"></i></a>
            <a href="#"><i class="bi bi-youtube"></i></a>
            <a href="#"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <!-- Quick Links -->
        <div class="col-lg-2 col-md-6 mb-5">
          <h5 class="footer-heading">Tautan Cepat</h5>
          <ul class="footer-links">
            <li><a href="{{ url('/') }}"><i class="bi bi-house"></i> Beranda</a></li>
            <li><a href="{{ url('/hotel-detail') }}"><i class="bi bi-building"></i> Hotel</a></li>
            <li><a href="#"><i class="bi bi-door-closed"></i> Kamar</a></li>
            <li><a href="#"><i class="bi bi-info-circle"></i> Tentang Kami</a></li>
            <li><a href="#"><i class="bi bi-telephone"></i> Kontak</a></li>
          </ul>
        </div>

        <!-- Destinasi Populer -->
        <div class="col-lg-2 col-md-6 mb-5">
          <h5 class="footer-heading">Destinasi</h5>
          <ul class="footer-links">
            <li><a href="#"><i class="bi bi-geo-alt"></i> Jakarta</a></li>
            <li><a href="#"><i class="bi bi-geo-alt"></i> Bali</a></li>
            <li><a href="#"><i class="bi bi-geo-alt"></i> Bandung</a></li>
            <li><a href="#"><i class="bi bi-geo-alt"></i> Surabaya</a></li>
            <li><a href="#"><i class="bi bi-geo-alt"></i> Yogyakarta</a></li>
          </ul>
        </div>

        <!-- Contact & Newsletter -->
        <div class="col-lg-4 col-md-6 mb-5">
          <h5 class="footer-heading">Kontak Kami</h5>
          <ul class="footer-contact">
            <li>
              <i class="bi bi-geo-alt-fill"></i>
              <div>
                <strong>Kantor Pusat</strong><br>
                <span>Jl. Sudirman No. 123, Jakarta Pusat, Indonesia</span>
              </div>
            </li>
            <li>
              <i class="bi bi-telephone-fill"></i>
              <div>
                <strong>Telepon</strong><br>
                <span>+62 89790 45222</span>
              </div>
            </li>
            <li>
              <i class="bi bi-envelope-fill"></i>
              <div>
                <strong>Email</strong><br>
                <span>info@augustahotels.com</span>
              </div>
            </li>
          </ul>

          <div class="footer-newsletter">
            <p>Berlangganan newsletter untuk penawaran spesial</p>
            <div class="newsletter-form">
              <input type="email" placeholder="Alamat email Anda">
              <button type="submit"><i class="bi bi-send"></i></button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
      <div class="container">
        <div class="footer-bottom-content">
          <div class="copyright">
            © 2025 Augusta Hotels • <strong>Semua Hak Dilindungi</strong>
          </div>
          <div class="footer-bottom-links">
            <a href="#">Kebijakan Privasi</a>
            <a href="#">Syarat & Ketentuan</a>
            <a href="#">Peta Situs</a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <script>
    const guestToggle = document.getElementById('guest-toggle');
    const guestDropdown = document.getElementById('guest-dropdown');
    const guestSummary = document.getElementById('guest-summary');

    const counts = { room: 1, adult: 1, child: 0 };

    guestToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      guestDropdown.classList.toggle('active');
    });

    function changeCount(type, value) {
      counts[type] = Math.max(0, counts[type] + value);

      // Update UI
      document.getElementById(`${type}-count`).textContent = counts[type];
      guestSummary.textContent = `${counts.adult} dewasa · ${counts.room} kamar`;

      // Update button states
      updateButtonStates();
    }

    function updateButtonStates() {
      // Room buttons
      document.getElementById('room-minus').disabled = counts.room <= 1;
      document.getElementById('room-plus').disabled = counts.room >= 10;

      // Adult buttons
      document.getElementById('adult-minus').disabled = counts.adult <= 1;
      document.getElementById('adult-plus').disabled = counts.adult >= 10;

      // Child buttons
      document.getElementById('child-minus').disabled = counts.child <= 0;
      document.getElementById('child-plus').disabled = counts.child >= 10;
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
      if (!guestToggle.contains(e.target) && !guestDropdown.contains(e.target)) {
        guestDropdown.classList.remove('active');
      }
    });

    // Initialize button states
    updateButtonStates();

    // Add smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });

    // Filter functionality
    document.querySelectorAll('.filter-btn').forEach(button => {
      button.addEventListener('click', function() {
        // Remove active class from all buttons
        document.querySelectorAll('.filter-btn').forEach(btn => {
          btn.classList.remove('active');
        });

        // Add active class to clicked button
        this.classList.add('active');

        const filterValue = this.getAttribute('data-filter');
        const hotelCards = document.querySelectorAll('.hotel-card');

        hotelCards.forEach(card => {
          if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
            card.style.display = 'block';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
