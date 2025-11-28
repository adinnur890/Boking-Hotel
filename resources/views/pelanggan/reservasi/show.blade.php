@extends('layouts.pelanggan')

@section('title', 'Detail Reservasi - Augusta Hotels')
@section('page-title', 'Detail Reservasi')

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb bg-transparent p-0">
        <li class="breadcrumb-item"><a href="/" class="text-primary text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('pelanggan.reservasi.index') }}" class="text-primary text-decoration-none">Riwayat Reservasi</a></li>
        <li class="breadcrumb-item active" aria-current="page">Detail Reservasi</li>
    </ol>
</nav>
@php
use Carbon\Carbon;

// ✅ Mapping status untuk label & warna
$statusMap = [
    'pending' => 'Menunggu Pembayaran',
    'waiting_payment' => 'Menunggu Verifikasi',
    'paid' => 'Lunas',
    'confirmed' => 'Dikonfirmasi',
    'checked_in' => 'Checked In',
    'checked_out' => 'Checked Out',
    'cancelled' => 'Dibatalkan',
    'completed' => 'Selesai',
];

$statusClass = [
    'pending' => 'bg-warning text-dark',
    'waiting_payment' => 'bg-info text-dark',
    'paid' => 'bg-success',
    'confirmed' => 'bg-primary',
    'checked_in' => 'bg-primary',
    'checked_out' => 'bg-secondary',
    'cancelled' => 'bg-danger',
    'completed' => 'bg-success',
];

// ✅ Aman hitung durasi
try {
    $checkin = Carbon::parse($reservasi->tgl_checkin);
    $checkout = Carbon::parse($reservasi->tgl_checkout);
    $durasi = max(1, $checkout->diffInDays($checkin));
} catch (Exception $e) {
    $checkin = now();
    $checkout = now()->addDay();
    $durasi = 1;
}

// ✅ Ambil data kamar & tipe
$kamar = $reservasi->kamar;
$tipe = $kamar->tipeKamar->nama_tipe ?? 'Standard';
$namaKamar = $kamar->nama_kamar ?? 'Kamar Tidak Ditemukan';
$noKamar = $kamar->no_kamar ?? 'N/A';
$harga = $kamar->harga ?? 0;

// ✅ Data pemesan (prioritaskan data dari reservasi, fallback ke pelanggan/user login)
$currentUser = optional(Auth::user());
$pelanggan = $reservasi->pelanggan;
$nama = $reservasi->nama_pemesan ?? $pelanggan->nama ?? $currentUser->name ?? $currentUser->nama_lengkap ?? '-';
$email = $reservasi->email_pemesan ?? $pelanggan->email ?? $currentUser->email ?? '-';
$telepon = $reservasi->no_telepon_pemesan ?? $pelanggan->no_telp ?? $currentUser->no_telp ?? $currentUser->no_telepon ?? $currentUser->telepon ?? '-';

// ✅ Hitung harga — prioritaskan nilai yang tersimpan di DB jika ada
$subtotal = isset($reservasi->subtotal) ? (float)$reservasi->subtotal : ($harga * $durasi);
$pajak = isset($reservasi->pajak) ? (float)$reservasi->pajak : ($subtotal * 0.1);
$biaya_admin = isset($reservasi->biaya_admin) ? (float)$reservasi->biaya_admin : ($subtotal * 0.02);
$total = isset($reservasi->total_harga) ? (float)$reservasi->total_harga : ($subtotal + $pajak + $biaya_admin);
@endphp

<div class="container-fluid py-4">
    {{-- Header --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="mb-1 fw-semibold text-primary">
                        Reservasi #{{ $reservasi->kode_booking ?? 'RSV'.$reservasi->id }}
                    </h3>
                    <p class="text-muted mb-0">
                        <i class="fas fa-calendar me-1"></i>
                        Dibuat pada {{ $reservasi->created_at->format('d M Y H:i') }}
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <span class="badge {{ $statusClass[$reservasi->status] ?? 'bg-secondary' }} fs-6 px-3 py-2 mb-2">
                        {{ $statusMap[$reservasi->status] ?? ucfirst($reservasi->status) }}
                    </span>
                    <p class="text-muted small mb-0">Kode Booking: {{ $reservasi->kode_booking }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        {{-- Kolom Kiri --}}
        <div class="col-lg-8">
            {{-- Informasi Kamar --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light border-0 py-3">
                    <h5 class="card-title text-primary mb-0">
                        <i class="fas fa-bed me-2"></i> Informasi Kamar
                    </h5>
                </div>
                <div class="card-body">
                    <h5 class="fw-bold text-dark mb-2">{{ $namaKamar }}</h5>
                    <p class="text-muted mb-3">
                        <i class="fas fa-map-marker-alt me-1"></i> No. {{ $noKamar }} • {{ $tipe }}
                    </p>
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <small class="text-muted">Total Tamu</small>
                            <p class="fw-semibold mb-0">{{ $reservasi->jumlah_tamu ?? 0 }} Orang</p>
                        </div>
                        <div class="col-sm-4">
                            <small class="text-muted">Dewasa</small>
                            <p class="fw-semibold mb-0">{{ $reservasi->jumlah_dewasa ?? 0 }}</p>
                        </div>
                        <div class="col-sm-4">
                            <small class="text-muted">Anak</small>
                            <p class="fw-semibold mb-0">{{ $reservasi->jumlah_anak ?? 0 }}</p>
                        </div>
                    </div>

                    {{-- Fasilitas --}}
                    @if(isset($kamar->tipeKamar->fasilitas))
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($kamar->tipeKamar->fasilitas as $f)
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">
                                    <i class="fas fa-check me-1"></i>{{ $f->nama_fasilitas }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Jadwal Menginap --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light border-0 py-3">
                    <h5 class="card-title text-primary mb-0">
                        <i class="fas fa-calendar-alt me-2"></i> Jadwal Menginap
                    </h5>
                </div>
                <div class="card-body text-center">
                    <div class="row">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <div class="p-3 border border-primary border-opacity-25 rounded">
                                <i class="fas fa-sign-in-alt text-primary fs-2 mb-2"></i>
                                <h6 class="text-muted mb-0">Check-in</h6>
                                <h5 class="fw-semibold text-dark">{{ $checkin->format('d M Y') }}</h5>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3 mb-md-0">
                            <div class="p-3 border border-primary border-opacity-25 rounded">
                                <i class="fas fa-sign-out-alt text-primary fs-2 mb-2"></i>
                                <h6 class="text-muted mb-0">Check-out</h6>
                                <h5 class="fw-semibold text-dark">{{ $checkout->format('d M Y') }}</h5>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border border-primary border-opacity-25 rounded">
                                <i class="fas fa-moon text-primary fs-2 mb-2"></i>
                                <h6 class="text-muted mb-0">Durasi</h6>
                                <h5 class="fw-semibold text-dark">{{ $durasi }} Malam</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Informasi Tamu --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0 py-3">
                    <h5 class="card-title text-primary mb-0">
                        <i class="fas fa-user-friends me-2"></i> Informasi Tamu
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Nama Pemesan:</strong><br>{{ $nama }}</p>
                            <p><strong>Email:</strong><br>{{ $email }}</p>
                            <p><strong>No. Telepon:</strong><br>{{ $telepon }}</p>
                            <p><strong>No. KTP:</strong><br>{{ $reservasi->no_ktp ?: '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Jumlah Tamu:</strong><br>
@if($reservasi->jumlah_dewasa !== null && $reservasi->jumlah_anak !== null && ($reservasi->jumlah_dewasa > 0 || $reservasi->jumlah_anak > 0))
    {{ $reservasi->jumlah_dewasa }} Dewasa, {{ $reservasi->jumlah_anak }} Anak
@else
    {{ $reservasi->jumlah_tamu ?? 0 }} Tamu
@endif
                            </p>
                            <p><strong>Permintaan Khusus:</strong><br>{{ $reservasi->catatan_tambahan ?: 'Tidak ada' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan (Sidebar) --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light border-0 py-3">
                    <h5 class="card-title text-primary mb-0">
                        <i class="fas fa-credit-card me-2"></i> Ringkasan Pembayaran
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal ({{ $durasi }} malam)</span>
                        <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Pajak (10%)</span>
                        <strong>Rp {{ number_format($pajak, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Biaya Admin (2%)</span>
                        <strong>Rp {{ number_format($biaya_admin, 0, ',', '.') }}</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total</strong>
                        <strong class="text-primary">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>

            {{-- Aksi Cepat --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-0 py-3">
                    <h5 class="card-title text-primary mb-0">
                        <i class="fas fa-bolt me-2"></i> Aksi Cepat
                    </h5>
                </div>
                <div class="card-body d-grid gap-2">
                    <a href="{{ url()->previous() ?? route('pelanggan.reservasi.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Reservasi
                    </a>

                    @if(in_array($reservasi->status, ['pending', 'waiting_payment']))
                        <a href="{{ route('pelanggan.pembayaran.create', $reservasi->id) }}" class="btn btn-primary">
                            <i class="fas fa-credit-card me-2"></i> Lanjut ke Pembayaran
                        </a>
                    @elseif(in_array($reservasi->status, ['paid', 'confirmed']))
                        <button class="btn btn-success" disabled>
                            <i class="fas fa-check-circle me-2"></i> Pembayaran Dikonfirmasi
                        </button>
                    @elseif($reservasi->status === 'cancelled')
                        <button class="btn btn-secondary" disabled>
                            <i class="fas fa-times me-2"></i> Reservasi Dibatalkan
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 10px;
}
.card-header {
    background: linear-gradient(135deg, rgba(13,110,253,0.05) 0%, rgba(13,110,253,0.02) 100%);
}
.badge {
    font-size: 0.9rem;
}
</style>
@endsection
