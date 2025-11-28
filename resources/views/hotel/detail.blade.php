@extends('layouts.pelanggan')
@section('content')
<style>
    .hero-image {
        height: 500px;
        object-fit: cover;
        border-radius: 20px;
    }
    .info-card {
        background: rgba(255,255,255,0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 15px;
        padding: 30px;
    }
    .feature-item {
        background: rgba(37, 99, 235, 0.1);
        border: 1px solid rgba(37, 99, 235, 0.3);
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s;
    }
    .feature-item:hover {
        background: rgba(37, 99, 235, 0.2);
        transform: translateY(-5px);
    }
    .feature-icon {
        font-size: 2rem;
        color: #60a5fa;
        margin-bottom: 10px;
    }
</style>

<div class="container py-5 mt-5">
    <a href="{{ route('pelanggan.hotel') }}" class="btn btn-outline-light mb-4">
        <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Hotel
    </a>
    
    <!-- Hero Image -->
    <div class="mb-4">
        <img src="{{ $hotel['image'] }}" class="w-100 hero-image shadow-lg" alt="{{ $hotel['name'] }}">
    </div>

    <div class="row g-4">
        <!-- Main Info -->
        <div class="col-lg-8">
            <div class="info-card mb-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h1 class="text-white mb-2">{{ $hotel['name'] }}</h1>
                        <p class="text-white-50 mb-0 fs-5">
                            <i class="bi bi-geo-alt-fill me-2"></i>{{ $hotel['location'] }}
                        </p>
                    </div>
                    <div class="text-end">
                        <div class="badge bg-warning text-dark px-3 py-2 fs-6">
                            <i class="bi bi-star-fill me-1"></i>4.8
                        </div>
                    </div>
                </div>
                
                <hr class="border-secondary">
                
                <h4 class="text-white mb-3"><i class="bi bi-info-circle me-2"></i>Tentang Hotel</h4>
                <p class="text-white-50 fs-5 mb-0">{{ $hotel['description'] }}</p>
            </div>

            <!-- Facilities -->
            <div class="info-card">
                <h4 class="text-white mb-4"><i class="bi bi-stars me-2"></i>Fasilitas Hotel</h4>
                <div class="row g-3">
                    @foreach($hotel['features'] as $feature)
                    <div class="col-md-4">
                        <div class="feature-item">
                            <div class="feature-icon">
                                @if($feature == 'Free WiFi')
                                    <i class="bi bi-wifi"></i>
                                @elseif($feature == 'Breakfast')
                                    <i class="bi bi-cup-hot"></i>
                                @elseif($feature == 'Pool')
                                    <i class="bi bi-water"></i>
                                @elseif($feature == 'Beach Front')
                                    <i class="bi bi-umbrella-fill"></i>
                                @elseif($feature == 'Spa')
                                    <i class="bi bi-heart-pulse"></i>
                                @elseif($feature == 'Restaurant')
                                    <i class="bi bi-shop"></i>
                                @elseif($feature == 'Villa')
                                    <i class="bi bi-house-heart"></i>
                                @elseif($feature == 'Private Pool')
                                    <i class="bi bi-droplet-fill"></i>
                                @elseif($feature == 'Butler')
                                    <i class="bi bi-person-check"></i>
                                @else
                                    <i class="bi bi-check-circle"></i>
                                @endif
                            </div>
                            <h6 class="text-white mb-0">{{ $feature }}</h6>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Booking Card -->
        <div class="col-lg-4">
            <div class="info-card sticky-top" style="top: 100px;">
                <h4 class="text-white mb-4"><i class="bi bi-calendar-check me-2"></i>Pesan Sekarang</h4>
                
                <div class="mb-4">
                    <div class="text-white-50 mb-2">Harga mulai dari</div>
                    <h2 class="text-primary mb-0">Rp 500.000</h2>
                    <small class="text-white-50">per malam</small>
                </div>

                <hr class="border-secondary">

                <div class="mb-3">
                    <div class="d-flex align-items-center text-white-50 mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <span>Pembatalan Gratis</span>
                    </div>
                    <div class="d-flex align-items-center text-white-50 mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <span>Tanpa Biaya Tambahan</span>
                    </div>
                    <div class="d-flex align-items-center text-white-50 mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <span>Konfirmasi Instan</span>
                    </div>
                </div>

                <hr class="border-secondary">

                <div class="d-grid">
                    <a href="{{ route('pelanggan.kamar') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-door-open me-2"></i>Lihat Kamar Tersedia
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
