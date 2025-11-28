<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Hotel - Augusta Hotels</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-color: #2563eb;
      --primary-dark: #1d4ed8;
      --dark-bg: #0f172a;
      --dark-card: #1e293b;
      --light-text: #f8fafc;
      --gray-text: #94a3b8;
      --light-gray: #cbd5e1;
    }

    body {
      background: var(--dark-bg);
      color: var(--light-text);
      font-family: 'Poppins', sans-serif;
      line-height: 1.6;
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

    .hotel-header {
      padding: 120px 0 40px;
      background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.9)),
                  url('https://pix8.agoda.net/hotelImages/254012/873075389/ce02c7b32a31419e2f0f64035440339b.jpg?ce=0&s=1024x');
      background-size: cover;
      background-position: center;
    }

    .hotel-title {
      font-weight: 700;
      font-size: 2.5rem;
      margin-bottom: 1rem;
    }

    .hotel-location {
      color: var(--gray-text);
      font-size: 1.1rem;
      margin-bottom: 1.5rem;
    }

    .rating {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 1.5rem;
    }

    .rating i {
      color: #fbbf24;
    }

    .rating-badge {
      background: var(--primary-color);
      color: white;
      padding: 5px 10px;
      border-radius: 8px;
      font-weight: 600;
    }

    .price-section {
      background: var(--dark-card);
      border-radius: 16px;
      padding: 25px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .price-tag {
      font-size: 2rem;
      font-weight: 700;
      color: var(--primary-color);
      margin-bottom: 10px;
    }

    .price-note {
      color: var(--gray-text);
      font-size: 0.9rem;
      margin-bottom: 20px;
    }

    .section-title {
      font-weight: 700;
      margin-bottom: 1.5rem;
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

    .amenities-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 15px;
      margin-top: 20px;
    }

    .amenity-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px;
      background: rgba(255, 255, 255, 0.05);
      border-radius: 8px;
    }

    .amenity-item i {
      color: var(--primary-color);
    }

    .room-card {
      background: var(--dark-card);
      border-radius: 16px;
      overflow: hidden;
      transition: all 0.3s ease;
      border: 1px solid rgba(255, 255, 255, 0.05);
      margin-bottom: 25px;
    }

    .room-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    }

    .room-card img {
      height: 200px;
      object-fit: cover;
      width: 100%;
    }

    .room-card-body {
      padding: 20px;
    }

    .room-title {
      font-weight: 600;
      margin-bottom: 10px;
      font-size: 1.2rem;
    }

    .room-features {
      color: var(--gray-text);
      margin-bottom: 15px;
      font-size: 0.9rem;
    }

    .room-price {
      font-weight: 700;
      color: var(--primary-color);
      font-size: 1.3rem;
      margin-bottom: 15px;
    }

    .gallery-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 15px;
      margin-top: 20px;
    }

    .gallery-item {
      border-radius: 12px;
      overflow: hidden;
      height: 200px;
    }

    .gallery-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s;
    }

    .gallery-item:hover img {
      transform: scale(1.05);
    }

    .review-card {
      background: var(--dark-card);
      border-radius: 12px;
      padding: 20px;
      margin-bottom: 20px;
    }

    .review-header {
      display: flex;
      justify-content: between;
      align-items: center;
      margin-bottom: 15px;
    }

    .reviewer {
      font-weight: 600;
    }

    .review-date {
      color: var(--gray-text);
      font-size: 0.9rem;
    }

    .footer {
      background: linear-gradient(to bottom, #1e293b, #0f172a);
      color: var(--light-text);
      padding: 60px 0 0;
      margin-top: 80px;
    }

    .footer-logo {
      font-weight: 700;
      color: var(--primary-color);
      font-size: 1.8rem;
      margin-bottom: 15px;
    }

    .copyright {
      background-color: var(--primary-color);
      color: #fff;
      text-align: center;
      padding: 15px 0;
      margin-top: 50px;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="https://augustahotels-id.com/wp-content/uploads/2023/10/logo-augusta-100x54.png" alt="Logo" height="40" class="me-2">
      AugustaHotels
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Beranda</a></li>
        <li class="nav-item"><a class="nav-link active" href="{{ url('/hotel-detail') }}">Hotel</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Kamar</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Kontak</a></li>
      </ul>
      <a href="{{ url('/login') }}" class="btn btn-primary ms-lg-3 mt-3 mt-lg-0">Masuk</a>
    </div>
  </div>
</nav>

<!-- Hotel Header -->
<section class="hotel-header">
  <div class="container">
    <div class="row align-items-end">
      <div class="col-lg-8">
        <h1 class="hotel-title">HARRIS Suites fX Sudirman</h1>
        <p class="hotel-location">
          <i class="bi bi-geo-alt"></i>
          Jl. Jend. Sudirman, Pintu Satu Senayan, Jakarta Pusat, Senayan, Jakarta, Indonesia, 10270
        </p>
        <div class="rating">
          <div>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-half"></i>
            <span class="ms-2">(4.5) • 1,248 reviews</span>
          </div>
          <span class="rating-badge">Sangat Baik</span>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="price-section">
          <div class="price-tag">IDR 1,196,000</div>
          <div class="price-note">per malam (termasuk pajak)</div>
          <a href="#rooms" class="btn btn-primary w-100">Pesan Sekarang</a>
          <div class="text-center mt-3">
            <small class="text-muted">Pembatalan gratis sebelum 48 jam</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Hotel Details -->
<section class="container my-5">
  <div class="row">
    <div class="col-lg-8">
      <!-- Overview -->
      <div class="mb-5">
        <h3 class="section-title">Tentang Hotel</h3>
        <p>HARRIS Suites fX Sudirman terletak di jantung kawasan bisnis Jakarta, menawarkan akses mudah ke pusat perbelanjaan, hiburan, dan gedung perkantoran. Hotel ini menawarkan pengalaman menginap yang nyaman dengan fasilitas lengkap untuk bisnis dan liburan.</p>
        <p>Dengan desain modern dan pelayanan terbaik, HARRIS Suites fX Sudirman menjadi pilihan tepat bagi traveler bisnis dan keluarga yang mengunjungi Jakarta.</p>
      </div>

      <!-- Amenities -->
      <div class="mb-5">
        <h3 class="section-title">Fasilitas</h3>
        <div class="amenities-grid">
          <div class="amenity-item">
            <i class="bi bi-wifi"></i>
            <span>WiFi Gratis</span>
          </div>
          <div class="amenity-item">
            <i class="bi bi-car-front"></i>
            <span>Parkir Gratis</span>
          </div>
          <div class="amenity-item">
            <i class="bi bi-water"></i>
            <span>Kolam Renang</span>
          </div>
          <div class="amenity-item">
            <i class="bi bi-egg-fried"></i>
            <span>Sarapan Gratis</span>
          </div>
          <div class="amenity-item">
            <i class="bi bi-person-wheelchair"></i>
            <span>Akses Difabel</span>
          </div>
          <div class="amenity-item">
            <i class="bi bi-activity"></i>
            <span>Fitness Center</span>
          </div>
          <div class="amenity-item">
            <i class="bi bi-cup-straw"></i>
            <span>Restoran</span>
          </div>
          <div class="amenity-item">
            <i class="bi bi-shield-check"></i>
            <span>Keamanan 24/7</span>
          </div>
        </div>
      </div>

      <!-- Rooms -->
      <div class="mb-5" id="rooms">
        <h3 class="section-title">Kamar Tersedia</h3>

        <div class="room-card">
          <div class="row g-0">
            <div class="col-md-4">
              <img src="https://pix8.agoda.net/hotelImages/254012/0/90e4e9d7b5b866d902c9d370f6b8b5c8.jpg?ce=0&s=1024x" alt="Executive Suite">
            </div>
            <div class="col-md-8">
              <div class="room-card-body">
                <h4 class="room-title">Executive Suite</h4>
                <p class="room-features">
                  <i class="bi bi-person"></i> 2 Dewasa •
                  <i class="bi bi-rulers"></i> 45 m² •
                  <i class="bi bi-tv"></i> TV LED •
                  <i class="bi bi-snow"></i> AC
                </p>
                <p>Suite mewah dengan ruang tamu terpisah, kitchenette, dan pemandangan kota. Cocok untuk perjalanan bisnis atau keluarga.</p>
                <div class="d-flex justify-content-between align-items-center">
                  <div class="room-price">IDR 1,196,000/malam</div>
                  <a href="#" class="btn btn-primary">Pilih Kamar</a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="room-card">
          <div class="row g-0">
            <div class="col-md-4">
              <img src="https://pix8.agoda.net/hotelImages/254012/0/9c3d4a8b8c9b8e8b8c9d8e8f9a0b1c2d.jpg?ce=0&s=1024x" alt="Deluxe Room">
            </div>
            <div class="col-md-8">
              <div class="room-card-body">
                <h4 class="room-title">Deluxe Room</h4>
                <p class="room-features">
                  <i class="bi bi-person"></i> 2 Dewasa •
                  <i class="bi bi-rulers"></i> 32 m² •
                  <i class="bi bi-tv"></i> TV LED •
                  <i class="bi bi-snow"></i> AC
                </p>
                <p>Kamar nyaman dengan tempat tidur king size, meja kerja, dan kamar mandi pribadi. Pilihan tepat untuk perjalanan bisnis.</p>
                <div class="d-flex justify-content-between align-items-center">
                  <div class="room-price">IDR 899,000/malam</div>
                  <a href="#" class="btn btn-primary">Pilih Kamar</a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="room-card">
          <div class="row g-0">
            <div class="col-md-4">
              <img src="https://pix8.agoda.net/hotelImages/254012/0/a1b2c3d4e5f6a7b8c9d0e1f2a3b4c5d6.jpg?ce=0&s=1024x" alt="Family Suite">
            </div>
            <div class="col-md-8">
              <div class="room-card-body">
                <h4 class="room-title">Family Suite</h4>
                <p class="room-features">
                  <i class="bi bi-person"></i> 4 Dewasa •
                  <i class="bi bi-rulers"></i> 60 m² •
                  <i class="bi bi-tv"></i> 2 TV LED •
                  <i class="bi bi-snow"></i> AC
                </p>
                <p>Suite luas dengan dua kamar tidur terpisah, ruang keluarga, dan kitchenette. Ideal untuk keluarga atau grup.</p>
                <div class="d-flex justify-content-between align-items-center">
                  <div class="room-price">IDR 1,550,000/malam</div>
                  <a href="#" class="btn btn-primary">Pilih Kamar</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Gallery -->
      <div class="mb-5">
        <h3 class="section-title">Galeri</h3>
        <div class="gallery-grid">
          <div class="gallery-item">
            <img src="https://pix8.agoda.net/hotelImages/254012/0/90e4e9d7b5b866d902c9d370f6b8b5c8.jpg?ce=0&s=1024x" alt="Lobby">
          </div>
          <div class="gallery-item">
            <img src="https://pix8.agoda.net/hotelImages/254012/0/9c3d4a8b8c9b8e8b8c9d8e8f9a0b1c2d.jpg?ce=0&s=1024x" alt="Kolam Renang">
          </div>
          <div class="gallery-item">
            <img src="https://pix8.agoda.net/hotelImages/254012/0/a1b2c3d4e5f6a7b8c9d0e1f2a3b4c5d6.jpg?ce=0&s=1024x" alt="Restoran">
          </div>
          <div class="gallery-item">
            <img src="https://pix8.agoda.net/hotelImages/254012/0/b2c3d4e5f6a7b8c9d0e1f2a3b4c5d6e7.jpg?ce=0&s=1024x" alt="Fitness Center">
          </div>
        </div>
      </div>

      <!-- Reviews -->
      <div class="mb-5">
        <h3 class="section-title">Ulasan Tamu</h3>

        <div class="review-card">
          <div class="review-header">
            <div class="reviewer">Ahmad R.</div>
            <div class="rating">
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
            </div>
          </div>
          <p>"Pelayanan sangat memuaskan! Kamar bersih dan nyaman. Lokasi strategis dekat dengan pusat perbelanjaan. Sarapan bervariasi dan enak."</p>
          <div class="review-date">20 Oktober 2025</div>
        </div>

        <div class="review-card">
          <div class="review-header">
            <div class="reviewer">Sari P.</div>
            <div class="rating">
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-half"></i>
            </div>
          </div>
          <p>"Hotel bagus untuk staycation keluarga. Kolam renangnya bersih dan anak-anak senang. Hanya saja parkir agak terbatas di weekend."</p>
          <div class="review-date">15 Oktober 2025</div>
        </div>

        <div class="review-card">
          <div class="review-header">
            <div class="reviewer">Budi S.</div>
            <div class="rating">
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star-fill"></i>
              <i class="bi bi-star"></i>
            </div>
          </div>
          <p>"Bagus untuk business trip. WiFi kencang, ada meja kerja di kamar. Harga sesuai dengan kualitas yang diberikan."</p>
          <div class="review-date">10 Oktober 2025</div>
        </div>
      </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
      <!-- Location -->
      <div class="mb-4">
        <div class="card border-0 shadow-sm" style="background: var(--dark-card);">
          <div class="card-body">
            <h5 class="card-title"><i class="bi bi-geo-alt"></i> Lokasi</h5>
            <p class="card-text">Jl. Jend. Sudirman, Pintu Satu Senayan, Jakarta Pusat</p>
            <div class="mt-3">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.79956131529423!3d-6.194962395493371!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f6f5d3a75f9f%3A0x3b1e5b5b5b5b5b5b!2sFX%20Sudirman!5e0!3m2!1sen!2sid!4v1620000000000!5m2!1sen!2sid"
                width="100%"
                height="200"
                style="border:0; border-radius: 8px;"
                allowfullscreen=""
                loading="lazy">
              </iframe>
            </div>
          </div>
        </div>
      </div>

      <!-- Contact -->
      <div class="mb-4">
        <div class="card border-0 shadow-sm" style="background: var(--dark-card);">
          <div class="card-body">
            <h5 class="card-title"><i class="bi bi-telephone"></i> Kontak</h5>
            <p class="card-text"><strong>Telepon:</strong> +62 21 1234 5678</p>
            <p class="card-text"><strong>Email:</strong> info@harrissuitesfx.com</p>
            <a href="#" class="btn btn-outline-primary w-100 mt-2">
              <i class="bi bi-chat"></i> Hubungi Hotel
            </a>
          </div>
        </div>
      </div>

      <!-- Policies -->
      <div class="mb-4">
        <div class="card border-0 shadow-sm" style="background: var(--dark-card);">
          <div class="card-body">
            <h5 class="card-title"><i class="bi bi-info-circle"></i> Kebijakan</h5>
            <ul class="list-unstyled">
              <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Check-in: 14:00</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Check-out: 12:00</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Pembatalan gratis 48 jam</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Sarapan termasuk</li>
              <li class="mb-2"><i class="bi bi-check-circle text-success"></i> WiFi gratis</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="container pb-4">
    <div class="row align-items-center justify-content-between">
      <div class="col-md-6 text-md-start text-center mb-4 mb-md-0">
        <h4 class="footer-logo">Augusta Hotels</h4>
        <p class="text-muted mb-0">Kami hadir untuk menjadikan liburanmu lebih indah dan berkesan.</p>
      </div>
      <div class="col-md-6 text-md-end text-center">
        <h6 class="fw-semibold mb-2">Menjadi Pemilik Hotel</h6>
        <a href="{{ url('/register') }}" class="btn btn-primary">Daftarkan Hotel Anda</a>
      </div>
    </div>
  </div>
  <div class="copyright">
    © 2025 Augusta Hotels • <strong>Semua Hak Dilindungi</strong>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
