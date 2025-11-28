@extends('layouts.pelanggan')

@section('title', 'Form Reservasi - Augusta Hotels')

@section('content')
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="/" class="text-primary text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pelanggan.kamar') }}" class="text-primary text-decoration-none">Kamar</a></li>
            <li class="breadcrumb-item active" aria-current="page">Form Reservasi</li>
        </ol>
    </nav>
    <div class="container-fluid py-4"
        style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); min-height: 100vh;">
        <div class="container">

            {{-- ================= HEADER SECTION ================= --}}
            <div class="row mb-5">
                <div class="col-12">
                    <div class="card border-0 shadow-lg"
                        style="background: rgba(255,255,255,0.05); backdrop-filter: blur(10px);">
                        <div class="card-body p-4">
                            <div class="row align-items-center g-4">
                                {{-- KIRI: Info Reservasi --}}
                                <div class="col-md-8">
                                    <h1 class="display-6 fw-bold text-white mb-2">
                                        <i class="bi bi-calendar-check me-2"></i>Form Reservasi
                                    </h1>
                                    <p class="text-light mb-3 fs-5">
                                        <i class="bi bi-building me-2 text-primary"></i>
                                        Kamar {{ $kamar->no_kamar ?? '-' }} - Augusta Hotels
                                    </p>

                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <span class="badge bg-primary px-3 py-2">
                                            <i class="bi bi-door-open me-1"></i>
                                            {{ $kamar->tipeKamar->nama_tipe ?? 'Standard' }}
                                        </span>
                                        <span class="badge bg-success px-3 py-2">
                                            <i class="bi bi-moon-stars me-1"></i>{{ $malam }} Malam
                                        </span>
                                        <span class="badge bg-info px-3 py-2">
                                            <i class="bi bi-people me-1"></i>{{ $dewasa }} Dewasa
                                            @if ($anak > 0)
                                                & {{ $anak }} Anak
                                            @endif
                                        </span>
                                    </div>

                                    <div class="text-light">
                                        <h5 class="text-primary mb-3">
                                            <i class="bi bi-clock-history me-2"></i>Detail Menginap
                                        </h5>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <small class="text-white-50 d-block">Check-in</small>
                                                <strong class="fs-6">{{ \Carbon\Carbon::parse($checkin)->isoFormat('DD MMM YYYY') }}</strong>
                                            </div>
                                            <div class="col-md-6">
                                                <small class="text-white-50 d-block">Check-out</small>
                                                <strong class="fs-6">{{ \Carbon\Carbon::parse($checkout)->isoFormat('DD MMM YYYY') }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- KANAN: Gambar Kamar --}}
                                <div class="col-md-4 text-md-end">
                                    @php
                                        $defaultImages = [
                                            'standard' =>
                                                'https://i.pinimg.com/736x/f4/7d/e2/f47de2bd5d0c29ddb930c07704b551c7.jpg',
                                            'deluxe' =>
                                                'https://i.pinimg.com/1200x/4c/7a/68/4c7a68d94a811cc5251cae3388a50185.jpg',
                                            'premium' =>
                                                'https://i.pinimg.com/736x/d6/ce/7f/d6ce7f5256d7e8fd188ee367737cfa45.jpg',
                                        ];

                                        $roomType = strtolower($kamar->tipeKamar->nama_tipe ?? 'standard');
                                        $defaultImage = $defaultImages[$roomType] ?? $defaultImages['standard'];
                                    @endphp

                                    <div class="position-relative overflow-hidden rounded shadow-sm">
                                        @php
                                            $kamarGambar = $kamar->gambar ?? null;
                                            $imgSrc = $defaultImage;
                                            if ($kamarGambar) {
                                                if (\Illuminate\Support\Str::startsWith($kamarGambar, ['http://', 'https://'])) {
                                                    $imgSrc = $kamarGambar;
                                                } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($kamarGambar)) {
                                                    $imgSrc = \Illuminate\Support\Facades\Storage::disk('public')->url($kamarGambar);
                                                }
                                            }
                                        @endphp
                                        <img src="{{ $imgSrc }}"
                                            alt="Kamar {{ $kamar->no_kamar ?? '-' }}" class="img-fluid rounded room-image"
                                            style="height: 200px; width: 100%; object-fit: cover;"
                                            onerror="this.src='{{ $defaultImage }}'">
                                        <div class="position-absolute top-0 end-0 m-2">
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i> Tersedia
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= FORM SECTION ================= --}}
            <form action="{{ route('pelanggan.reservasi.store') }}" method="POST" id="reservationForm" novalidate>
                @csrf
                <input type="hidden" name="kamar_id" value="{{ $kamar->id ?? '' }}">

                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="card border-0 shadow-lg"
                            style="background: rgba(255,255,255,0.05); backdrop-filter: blur(10px);">
                            <div class="card-header border-0 bg-transparent py-4">
                                <h4 class="text-white mb-0">
                                    <i class="bi bi-person-circle me-2 text-primary"></i>Data Pemesan & Tamu
                                </h4>
                                <p class="text-white-50 mb-0 mt-2">Lengkapi data diri untuk melanjutkan reservasi</p>
                            </div>

                            <div class="card-body p-4">
                                {{-- Alert error --}}
                                @if ($errors->any())
                                    <div class="alert alert-danger border-0" style="background: rgba(220,53,69,0.1);">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            <strong class="text-danger">Terjadi kesalahan:</strong>
                                        </div>
                                        <ul class="mb-0 mt-2 ps-3 text-danger">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                {{-- Include form fields --}}
                                @include('pelanggan.partials.form-fields', [
                                    'nama_lengkap' => $nama_lengkap ?? '',
                                    'email' => $email ?? '',
                                    'no_telp' => $no_telp ?? '',
                                ])
                            </div>
                        </div>
                    </div>

                    {{-- SUMMARY --}}
                    <div class="col-lg-4 mb-4">
                        @include('pelanggan.partials.reservasi-summary')
                    </div>
                </div>
            </form>
        </div>
    </div>

    <style>
        .room-image {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .room-image:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }
    </style>
@endsection
