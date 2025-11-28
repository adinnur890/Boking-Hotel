<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Augusta Hotels')</title>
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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background: rgba(30, 41, 59, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 12px 0;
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

        .nav-link:hover,
        .nav-link.active {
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

        main {
            flex: 1;
            padding-top: 80px;
        }

        /* Footer Styles */
        footer {
            background: linear-gradient(to bottom, #1e293b, #0f172a);
            color: var(--light-text);
            padding: 60px 0 0;
            margin-top: auto;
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

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .footer-bottom-content {
                justify-content: center;
                text-align: center;
            }
        }

        @media (max-width: 768px) {
            .newsletter-form {
                flex-direction: column;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <img src="https://augustahotels-id.com/wp-content/uploads/2023/10/logo-augusta-100x54.png" alt="Logo" height="40" class="me-2">
                <span class="fs-4 fw-bold text-primary">AugustaHotels</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pelanggan.hotel') ? 'active' : '' }}" href="{{ route('pelanggan.hotel') }}">Hotel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pelanggan.kamar') ? 'active' : '' }}" href="{{ route('pelanggan.kamar') }}">Kamar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pelanggan.tentang') ? 'active' : '' }}" href="{{ route('pelanggan.tentang') }}">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pelanggan.kontak') ? 'active' : '' }}" href="{{ route('pelanggan.kontak') }}">Kontak</a>
                    </li>
                    @auth
                        @if(Auth::user()->role === 'pelanggan')
                            <div class="dropdown ms-lg-3">
                                <button class="btn btn-dark dropdown-toggle d-flex align-items-center" type="button"
                                    id="dropdownProfile" data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="{{ Auth::user()->foto ? asset(Auth::user()->foto) : 'https://via.placeholder.com/40' }}"
                                        alt="Foto Profil" class="rounded-circle me-2"
                                        style="width: 40px; height: 40px; object-fit: cover;">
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
                        @endif
                    @else
                        <a href="{{ url('/login') }}" class="btn btn-primary ms-lg-3 mt-3 mt-lg-0">Masuk</a>
                    @endauth
            </div>
        </div>
    </nav>

    <main>
        <div class="container-fluid">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container footer-content">
            <div class="row">
                <!-- Company Info -->
                <div class="col-lg-4 col-md-6 mb-5">
                    <div class="footer-logo">AugustaHotels</div>
                    <p class="footer-description">
                        Kami hadir untuk menjadikan liburanmu lebih indah dan berkesan. Dengan berbagai pilihan hotel
                        terbaik di seluruh Indonesia.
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
                        <li><a href="{{ route('pelanggan.hotel') }}"><i class="bi bi-building"></i> Hotel</a></li>
                        <li><a href="{{ route('pelanggan.kamar') }}"><i class="bi bi-door-closed"></i> Kamar</a></li>
                        <li><a href="{{ route('pelanggan.tentang') }}"><i class="bi bi-info-circle"></i> Tentang Kami</a></li>
                        <li><a href="{{ route('pelanggan.kontak') }}"><i class="bi bi-telephone"></i> Kontak</a></li>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Add smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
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

        // Navbar active state
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link');

            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
