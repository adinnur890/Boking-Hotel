@extends('layouts.pelanggan')

@section('title', 'Info Hotel - Augusta Hotels')
@section('page-title', 'Info Hotel')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="/" class="text-primary text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Info Hotel</li>
        </ol>
    </nav>
    <!-- Hero Section -->
    <div class="card border-0 shadow-sm mb-4 overflow-hidden bg-dark position-relative" style="min-height:340px;">
        <div class="position-relative w-100" style="height:240px;">
            @if($hotels->first()->foto)
                <img src="{{ asset('uploads/hotels/' . $hotels->first()->foto) }}"
                     alt="{{ $hotels->first()->nama_hotel ?? 'Hotel' }}"
                     class="w-100 h-100 hero-hotel-img"
                     style="object-fit:cover; border-radius:0 0 32px 32px; box-shadow:0 6px 32px rgba(0,0,0,0.18); transition:transform 0.4s cubic-bezier(.4,2,.6,1);">
            @else
                <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1200&h=400&fit=crop"
                     alt="Augusta Hotel"
                     class="w-100 h-100 hero-hotel-img"
                     style="object-fit:cover; border-radius:0 0 32px 32px; box-shadow:0 6px 32px rgba(0,0,0,0.18); transition:transform 0.4s cubic-bezier(.4,2,.6,1);">
            @endif
            <div class="position-absolute bottom-0 start-0 w-100" style="height:80px; background:linear-gradient(0deg,rgba(24,24,24,0.85) 70%,rgba(24,24,24,0.0) 100%); border-radius:0 0 32px 32px;"></div>
        </div>
        <div class="position-absolute bottom-0 start-0 w-100 px-4 pb-4 pt-2" style="z-index:2;">
            <h1 class="display-6 fw-bold mb-1 text-white text-shadow" style="text-shadow:0 2px 12px rgba(0,0,0,0.25);">{{ $hotels->first()->nama_hotel ?? 'Hotel' }}</h1>
            <p class="mb-0 fs-5 text-white text-shadow" style="text-shadow:0 2px 12px rgba(0,0,0,0.25);">
                <i class="bi bi-geo-alt-fill me-2"></i>
                {{ $hotels->first()->alamat ?? 'Alamat hotel' }}
            </p>
        </div>
        <style>
            .hero-hotel-img:hover {
                transform: scale(1.025);
                box-shadow:0 12px 48px rgba(0,0,0,0.22);
            }
        </style>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- About Hotel -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-info-circle me-2 text-primary"></i>
                        Tentang {{ $hotels->first()->nama_hotel ?? 'Hotel' }}
                    </h5>
                </div>
                <div class="card-body">
                    <p class="lead">Selamat datang di {{ $hotels->first()->nama_hotel ?? 'Hotel' }}, destinasi mewah Anda.</p>
                    <p>{{ $hotels->first()->deskripsi ?? 'Hotel dengan fasilitas lengkap dan pelayanan terbaik.' }}</p>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Check-in: 14:00 WIB
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Check-out: 12:00 WIB
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Free WiFi di seluruh area
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Parking area yang luas
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    24/7 Customer Service
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Breakfast included
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Facilities -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-star me-2 text-primary"></i>
                        Fasilitas Hotel
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-4 text-center">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-2">
                                <i class="bi bi-wifi text-primary fs-2"></i>
                            </div>
                            <h6>Free WiFi</h6>
                            <p class="text-muted small">High-speed internet di seluruh area hotel</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-2">
                                <i class="bi bi-water text-primary fs-2"></i>
                            </div>
                            <h6>Swimming Pool</h6>
                            <p class="text-muted small">Kolam renang outdoor dengan view kota</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-2">
                                <i class="bi bi-cup-hot text-primary fs-2"></i>
                            </div>
                            <h6>Restaurant</h6>
                            <p class="text-muted small">All-day dining dengan berbagai menu</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-2">
                                <i class="bi bi-heart-pulse text-primary fs-2"></i>
                            </div>
                            <h6>Fitness Center</h6>
                            <p class="text-muted small">Gym lengkap 24 jam</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-2">
                                <i class="bi bi-car-front text-primary fs-2"></i>
                            </div>
                            <h6>Parking Area</h6>
                            <p class="text-muted small">Parkir luas dengan security 24/7</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-2">
                                <i class="bi bi-shield-check text-primary fs-2"></i>
                            </div>
                            <h6>24/7 Security</h6>
                            <p class="text-muted small">Keamanan terjamin selama 24 jam</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gallery -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-images me-2 text-primary"></i>
                        Galeri Hotel
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=400&h=250&fit=crop"
                                 alt="Lobby" class="img-fluid rounded shadow-sm">
                        </div>
                        <div class="col-md-4">
                            <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=400&h=250&fit=crop"
                                 alt="Room" class="img-fluid rounded shadow-sm">
                        </div>
                        <div class="col-md-4">
                            <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=400&h=250&fit=crop"
                                 alt="Pool" class="img-fluid rounded shadow-sm">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Contact Info -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">Kontak Hotel</h6>
                </div>
                <div class="card-body">
                    <div class="contact-info">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                <i class="bi bi-telephone text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Telepon</small>
                                <strong>(021) 1234-5678</strong>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                <i class="bi bi-whatsapp text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">WhatsApp</small>
                                <strong>+62 811-1234-567</strong>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                <i class="bi bi-envelope text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Email</small>
                                <strong>info@augustahotels.com</strong>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                <i class="bi bi-geo-alt text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Alamat</small>
                                <strong>Jl. Sudirman No. 123<br>Jakarta Selatan</strong>
                            </div>
                        </div>
                    </div>
                    </div>
            </div>

            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('pelanggan.kamar') }}" class="btn btn-primary btn-lg">
                            <i class="bi bi-search me-2"></i>
                            Pesan Kamar
                        </a>
                        <!-- Google Maps Embed -->
                        <div class="mb-2">
                            <div class="btn btn-outline-info mb-2" style="cursor:default;">
                                <i class="bi bi-map me-2"></i>
                                Lihat di Maps
                            </div>
                            <iframe src="https://www.google.com/maps?q=Hotel+Grand+Plaza+Jakarta&output=embed" width="100%" height="250" style="border:0; border-radius:8px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rating & Reviews -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">Rating & Ulasan</h6>
                </div>
                <div class="card-body text-center">
                    <div class="bg-light rounded p-4">
                        <h1 class="text-warning fw-bold mb-1">4.8</h1>
                        <div class="mb-2">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-half text-warning"></i>
                        </div>
                        <p class="text-muted mb-3">Berdasarkan 1.248 ulasan</p>
                        <button class="btn btn-outline-warning w-100">
                            <i class="bi bi-chat-left-text me-2"></i>
                            Lihat Semua Ulasan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border: 1px solid rgba(0, 0, 0, 0.05) !important;
}
.contact-info .bg-primary {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
@endsection
