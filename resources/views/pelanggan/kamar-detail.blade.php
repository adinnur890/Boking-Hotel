@extends('layouts.pelanggan')

@section('content')
<style>
    .room-hero {
        height: 450px;
        object-fit: cover;
        border-radius: 20px;
    }
    .info-box {
        background: rgba(255,255,255,0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 15px;
        padding: 25px;
    }
    .price-tag {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border-radius: 15px;
        padding: 25px;
        text-align: center;
    }
    .feature-badge {
        background: rgba(37, 99, 235, 0.1);
        border: 1px solid rgba(37, 99, 235, 0.3);
        border-radius: 10px;
        padding: 15px;
        text-align: center;
    }
    .status-available {
        background: #10b981;
        color: white;
        padding: 8px 20px;
        border-radius: 20px;
        font-weight: 600;
    }
    .status-booked {
        background: #ef4444;
        color: white;
        padding: 8px 20px;
        border-radius: 20px;
        font-weight: 600;
    }
</style>

<div class="container py-5 mt-5">
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <a href="{{ route('pelanggan.kamar') }}" class="btn btn-outline-light mb-4">
        <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Kamar
    </a>

    <!-- Hero Image -->
    <div class="mb-4">
        @php
            $customImages = [
                'https://i.pinimg.com/1200x/d4/6d/e9/d46de93591d41238d0daec0a880292e5.jpg',
                'https://i.pinimg.com/1200x/9d/49/f3/9d49f3a994bf46fd0959414e2da9650a.jpg',
                'https://i.pinimg.com/1200x/c1/5c/ba/c15cbac448f79e9ce64cf8d16ee6c9c7.jpg',
            ];
            $imgSrc = $customImages[($kamar->id - 1) % count($customImages)];
        @endphp
        <img src="{{ $imgSrc }}" alt="Kamar {{ $kamar->no_kamar }}" class="w-100 room-hero shadow-lg">
    </div>

    <div class="row g-4">
        <!-- Main Info -->
        <div class="col-lg-8">
            <div class="info-box mb-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h1 class="text-white mb-2">
                            <i class="bi bi-door-open me-2"></i>Kamar {{ $kamar->no_kamar ?? '-' }}
                        </h1>
                        <h4 class="text-primary mb-0">{{ $kamar->tipeKamar->nama_tipe ?? 'Tipe Standar' }}</h4>
                    </div>
                    <span class="status-{{ strtolower($kamar->status) == 'tersedia' ? 'available' : 'booked' }}">
                        <i class="bi bi-{{ strtolower($kamar->status) == 'tersedia' ? 'check-circle' : 'x-circle' }} me-1"></i>
                        {{ ucfirst($kamar->status) }}
                    </span>
                </div>

                <hr class="border-secondary">

                <h5 class="text-white mb-3"><i class="bi bi-info-circle me-2"></i>Deskripsi Kamar</h5>
                <p class="text-white-50 fs-5 mb-4">{{ $kamar->deskripsi ?? 'Kamar nyaman dengan fasilitas lengkap untuk kenyamanan Anda' }}</p>

                <h5 class="text-white mb-3"><i class="bi bi-stars me-2"></i>Fasilitas Kamar</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="feature-badge">
                            <i class="bi bi-wifi text-primary fs-3 mb-2"></i>
                            <h6 class="text-white mb-0">Free WiFi</h6>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-badge">
                            <i class="bi bi-tv text-primary fs-3 mb-2"></i>
                            <h6 class="text-white mb-0">Smart TV</h6>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-badge">
                            <i class="bi bi-snow text-primary fs-3 mb-2"></i>
                            <h6 class="text-white mb-0">AC</h6>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-badge">
                            <i class="bi bi-cup-hot text-primary fs-3 mb-2"></i>
                            <h6 class="text-white mb-0">Breakfast</h6>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-badge">
                            <i class="bi bi-droplet text-primary fs-3 mb-2"></i>
                            <h6 class="text-white mb-0">Shower</h6>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-badge">
                            <i class="bi bi-safe text-primary fs-3 mb-2"></i>
                            <h6 class="text-white mb-0">Safety Box</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking Card -->
        <div class="col-lg-4">
            <div class="info-box sticky-top" style="top: 100px;">
                <div class="price-tag mb-4">
                    <small class="text-white-50 d-block mb-2">Harga per malam</small>
                    <h2 class="text-white mb-0">Rp {{ $kamar->harga ? number_format($kamar->harga, 0, ',', '.') : '300.000' }}</h2>
                </div>

                <div class="mb-3">
                    <div class="d-flex align-items-center text-white-50 mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <span>Sudah Termasuk Sarapan</span>
                    </div>
                    <div class="d-flex align-items-center text-white-50 mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <span>Free WiFi & Parkir</span>
                    </div>
                    <div class="d-flex align-items-center text-white-50 mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                        <span>Pembayaran di Hotel</span>
                    </div>
                </div>

                <hr class="border-secondary">

                @if(strtolower($kamar->status) == 'tersedia')
                <div class="d-grid">
                    <a href="{{ route('pelanggan.reservasi.create', ['kamar_id' => $kamar->id]) }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-calendar-check me-2"></i>Pesan Sekarang
                    </a>
                </div>
                @else
                <div class="alert alert-warning mb-0">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Kamar ini sedang tidak tersedia
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
