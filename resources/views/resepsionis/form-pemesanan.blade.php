<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Pemesanan - AugustaHotels</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body {
      background: #0f172a;
      color: #f8fafc;
      font-family: 'Poppins', sans-serif;
    }
    .navbar {
      background: rgba(30,41,59,0.8);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .navbar-brand {
      font-weight: 600;
      color: #60a5fa !important;
    }
    .btn-primary {
      background-color: #2563eb;
      border: none;
      border-radius: 10px;
      padding: 8px 20px;
    }
    .btn-primary:hover {
      background-color: #1d4ed8;
    }
    .form-section {
      margin-top: 130px;
      padding: 60px 0;
    }
    .form-container {
      background: rgba(30,41,59,0.7);
      border-radius: 20px;
      padding: 0;
      border: 1px solid rgba(255,255,255,0.1);
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
      overflow: hidden;
    }
    label {
      color: #cbd5e1;
      margin-bottom: 5px;
      font-weight: 500;
    }
    input, select {
      background-color: #0e1628;
      border: 1px solid #334155;
      color: #f8fafc;
      border-radius: 8px;
      padding: 10px;
      width: 100%;
    }
    input:focus, select:focus {
      outline: none;
      border-color: #60a5fa;
      box-shadow: 0 0 5px #2563eb;
    }
    .left-image {
      height: 100%;
      object-fit: cover;
    }
    footer {
      background-color: #ffffff;
      color: #1e293b;
      padding: 50px 0 0 0;
      margin-top: 80px;
    }
    footer .copyright {
      background-color: #2563eb;
      color: #fff;
      text-align: center;
      padding: 10px 0;
      margin-top: 40px;
      font-size: 14px;
    }
  </style>
</head>
<body>

<!-- Navbar Sederhana -->
<nav class="navbar navbar-dark fixed-top">
  <div class="container d-flex justify-content-between align-items-center">
    <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
      <img src="https://augustahotels-id.com/wp-content/uploads/2023/10/logo-augusta-100x54.png" alt="Logo" height="40" class="me-2">
      AugustaHotels
    </a>
    <a href="{{ url('/login') }}" class="btn btn-primary">Masuk</a>
  </div>
</nav>

<!-- Form Pemesanan -->
<section class="form-section">
  <div class="container">
    <div class="form-container mx-auto" style="max-width: 900px;">
      <div class="row g-0">
        <!-- KIRI: GAMBAR HOTEL -->
        <div class="col-md-6 position-relative">
          <img src="https://pix8.agoda.net/hotelImages/254012/873075389/ce02c7b32a31419e2f0f64035440339b.jpg?ce=0&s=1024x"
               alt="HARRIS Suites fX Sudirman" class="img-fluid left-image w-100 h-100">
          <div class="position-absolute bottom-0 start-0 bg-dark bg-opacity-75 p-3 w-100">
            <h5 class="fw-bold text-primary mb-1">HARRIS Suites fX Sudirman</h5>
            <p class="text-light small mb-0">Jl. Jend. Sudirman, Senayan, Jakarta</p>
          </div>
        </div>

        <!-- KANAN: FORM -->
        <div class="col-md-6 p-4">
          <h3 class="text-primary text-center mb-4">Form Pemesanan</h3>
          <form method="POST" action="{{ route('pemesanan.store') }}">
            @csrf
            <div class="mb-3">
              <label>Nama Lengkap</label>
              <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="mb-3">
              <label>Email</label>
              <input type="email" name="email" placeholder="Masukkan email anda" required>
            </div>

            <div class="mb-3">
              <label>Nomor Telepon</label>
              <input type="text" name="telepon" placeholder="Masukkan nomor telepon" required>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label>Tanggal Check-in</label>
                <input type="date" name="checkin" required>
              </div>
              <div class="col-md-6 mb-3">
                <label>Tanggal Check-out</label>
                <input type="date" name="checkout" required>
              </div>
            </div>

            <div class="mb-4">
              <label>Jumlah Tamu</label>
              <select name="jumlah_tamu" required>
                <option value="">Pilih jumlah tamu</option>
                <option>1 Tamu</option>
                <option>2 Tamu</option>
                <option>3 Tamu</option>
                <option>4 Tamu</option>
              </select>
            </div>

            <div class="d-flex justify-content-between">
              <a href="{{ url('/hotel-detail') }}" class="btn btn-outline-light px-4">Batal</a>
              <button type="submit" class="btn btn-primary px-5 py-2">Pesan Sekarang</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer>
  <div class="container pb-4">
    <div class="row align-items-center justify-content-between">
      <div class="col-md-6 text-md-start text-center mb-4 mb-md-0">
        <h4 class="fw-bold text-primary mb-2">Augusta Hotels</h4>
        <p class="text-muted mb-0">Kami hadir untuk menjadikan pengalaman menginap Anda lebih nyaman dan berkesan.</p>
      </div>
      <div class="col-md-6 text-md-end text-center">
        <h6 class="fw-semibold text-dark mb-2">Menjadi Pemilik Hotel</h6>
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
