@extends('layouts.pelanggan')

@section('title', 'Konfirmasi Reservasi - Augusta Hotels')

@section('content')
<div class="container py-5">
    <div class="content-wrapper mx-auto" style="max-width: 900px;">

        {{-- Step Progress --}}
        <div class="mb-4">
            <h4 class="fw-bold text-dark mb-3">Konfirmasi Reservasi</h4>
            <div class="d-flex justify-content-around align-items-center">
                <div class="step text-center completed">
                    <i class="fas fa-search fa-lg text-success mb-2"></i>
                    <div>Pilih Kamar</div>
                </div>
                <div class="step text-center completed">
                    <i class="fas fa-user fa-lg text-success mb-2"></i>
                    <div>Data Tamu</div>
                </div>
                <div class="step text-center active">
                    <i class="fas fa-check-circle fa-lg text-primary mb-2"></i>
                    <div>Konfirmasi</div>
                </div>
                <div class="step text-center">
                    <i class="fas fa-credit-card fa-lg text-secondary mb-2"></i>
                    <div>Pembayaran</div>
                </div>
            </div>
        </div>

        {{-- Alert Success --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            {{-- Detail Reservasi --}}
            <div class="col-md-8">
                <div class="card border-0 shadow-lg mb-4" style="border-radius: 18px; box-shadow: 0 8px 32px rgba(0,0,0,0.18);">
                    <div class="card-header bg-primary text-white fw-semibold" style="border-radius: 18px 18px 0 0; font-size:1.2rem;">
                        <i class="fas fa-receipt me-2"></i> Detail Reservasi
                    </div>
                    <div class="card-body" style="border-radius: 0 0 18px 18px;">
                        @php
                            // Hitung jumlah malam dengan fallback aman
                            $days = \Carbon\Carbon::parse($reservasi->tgl_checkin)
                                ->diffInDays(\Carbon\Carbon::parse($reservasi->tgl_checkout));
                            if ($days < 1) $days = 1;
                        @endphp

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="fw-bold text-dark">Informasi Pemesan</h6>
                                <p class="mb-1"><strong>Nama:</strong> {{ $pelanggan->nama ?? '-' }}</p>
                                <p class="mb-1"><strong>Email:</strong> {{ $pelanggan->email ?? '-' }}</p>
                                <p class="mb-1"><strong>Telepon:</strong> {{ $pelanggan->no_telp ?? '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold text-dark">Informasi Reservasi</h6>
                                <p class="mb-1">
                                    <strong>Kode Booking:</strong>
                                    <span class="badge bg-info">{{ $reservasi->kode_booking }}</span>
                                </p>
                                <p class="mb-1">
                                    <strong>Status:</strong>
                                    <span class="badge bg-warning text-dark">{{ $reservasi->status_text }}</span>
                                </p>
                                <p class="mb-1"><strong>Durasi:</strong> {{ $days }} Malam</p>
                            </div>
                        </div>

                        <hr>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="fw-bold text-dark">Detail Kamar</h6>
                                <p class="mb-1"><strong>Kamar:</strong> {{ $reservasi->kamar->nama_kamar ?? '-' }}</p>
                                <p class="mb-1"><strong>Tipe:</strong> {{ $reservasi->kamar->tipeKamar->nama_tipe ?? '-' }}</p>

                                {{-- Cek apakah ada fasilitas --}}
                                @if(isset($reservasi->kamar->tipeKamar->fasilitas) && count($reservasi->kamar->tipeKamar->fasilitas))
                                    <p class="mb-1"><strong>Fasilitas:</strong><br>
                                        @foreach($reservasi->kamar->tipeKamar->fasilitas as $fasilitas)
                                            <span class="badge bg-light text-dark">{{ $fasilitas->nama_fasilitas }}</span>
                                        @endforeach
                                    </p>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <h6 class="fw-bold text-dark">Periode Menginap</h6>
                                <p class="mb-1"><strong>Check-in:</strong> {{ $reservasi->tgl_checkin_formatted }}</p>
                                <p class="mb-1"><strong>Check-out:</strong> {{ $reservasi->tgl_checkout_formatted }}</p>
                                <p class="mb-1"><strong>Dewasa:</strong> {{ $reservasi->jumlah_dewasa ?? 0 }} orang</p>
                                <p class="mb-1"><strong>Anak:</strong> {{ $reservasi->jumlah_anak ?? 0 }} orang</p>
                            </div>
                        </div>

                        @if($reservasi->permintaan_khusus)
                        <div class="alert alert-info">
                            <h6 class="fw-bold"><i class="fas fa-comment-dots me-2"></i> Permintaan Khusus</h6>
                            <p class="mb-0">{{ $reservasi->permintaan_khusus }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Ringkasan Pembayaran --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-lg sticky-top" style="top: 20px; border-radius: 18px; box-shadow: 0 8px 32px rgba(0,0,0,0.18);">
                    <div class="card-header bg-white fw-semibold" style="border-radius: 18px 18px 0 0; font-size:1.2rem;">
                        <i class="fas fa-credit-card me-2 text-primary"></i> Ringkasan Pembayaran
                    </div>
                    <div class="card-body" style="border-radius: 0 0 18px 18px;">
                        @php
                            $pricePerNight = $reservasi->kamar->harga ?? 0;
                            $calculatedSubtotal = $pricePerNight * $days;
                            $subtotalVal = isset($reservasi->subtotal) ? (float)$reservasi->subtotal : $calculatedSubtotal;
                            $pajakVal = isset($reservasi->pajak) ? (float)$reservasi->pajak : ($subtotalVal * 0.10);
                            $biayaAdminVal = isset($reservasi->biaya_admin) ? (float)$reservasi->biaya_admin : ($subtotalVal * 0.02);
                            $combinedCharges = $pajakVal + $biayaAdminVal;
                            $totalVal = isset($reservasi->total_harga) ? (float)$reservasi->total_harga : ($subtotalVal + $combinedCharges);
                        @endphp

                        <div class="d-flex justify-content-between mb-2">
                            <span>Kamar ({{ $days }} malam):</span>
                            <span>Rp {{ number_format($subtotalVal, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>Pajak & Layanan:</span>
                            <span>Rp {{ number_format($combinedCharges, 0, ',', '.') }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong style="font-size:1.2rem;">Total:</strong>
                            <strong class="text-primary" style="font-size:1.3rem;">Rp {{ number_format($totalVal, 0, ',', '.') }}</strong>
                        </div>

                        <div class="alert alert-warning small">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            <strong>Penting!</strong> Selesaikan pembayaran dalam 2x24 jam untuk menghindari pembatalan otomatis.
                        </div>

                        {{-- Tombol Actions --}}
                        <div class="d-grid gap-2">
                            <a href="{{ route('pelanggan.pembayaran.create', $reservasi->id) }}"
                               class="btn btn-primary btn-lg fw-semibold" style="border-radius:12px; font-size:1.1rem; transition:0.2s;">
                                <i class="fas fa-credit-card me-2"></i> Lanjut ke Pembayaran
                            </a>

                            <a href="{{ route('pelanggan.reservasi.invoice', $reservasi->id) }}" class="btn btn-outline-secondary btn-lg fw-semibold" style="border-radius:12px; font-size:1.05rem; transition:0.2s;" target="_blank">
                                <i class="fas fa-print me-2"></i> Cetak Invoice
                            </a>

                            <a href="{{ route('pelanggan.riwayat') }}"
                               class="btn btn-outline-primary btn-lg fw-semibold" style="border-radius:12px; font-size:1.05rem; transition:0.2s;">
                                <i class="fas fa-history me-2"></i> Kembali ke Riwayat Reservasi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .step {
        flex: 1;
        padding: 10px;
        position: relative;
    }
    .step.active div {
        color: #007bff;
        font-weight: 600;
    }
    .step.completed div {
        color: #198754;
        font-weight: 600;
    }
    .step:not(.active):not(.completed) div {
        color: #6c757d;
    }
    .step:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 25px;
        right: -50%;
        width: 100%;
        height: 2px;
        background: #dee2e6;
        z-index: -1;
    }
    .step.completed:not(:last-child)::after {
        background: #198754;
    }
    .sticky-top {
        position: sticky;
        z-index: 10;
    }
    .card {
        transition: box-shadow 0.2s;
    }
    .card:hover {
        box-shadow: 0 12px 40px rgba(0,0,0,0.22);
    }
    .btn-lg {
        transition: background 0.2s, color 0.2s, box-shadow 0.2s;
    }
    .btn-primary:hover {
        background: #0b5ed7;
        box-shadow: 0 4px 16px rgba(13,110,253,0.18);
    }
    .btn-outline-primary:hover {
        background: #0d6efd;
        color: #fff;
        box-shadow: 0 4px 16px rgba(13,110,253,0.18);
    }
    .btn-outline-secondary:hover {
        background: #6c757d;
        color: #fff;
        box-shadow: 0 4px 16px rgba(108,117,125,0.18);
    }
</style>
@endsection

@section('footer')
{{-- Footer khusus halaman konfirmasi, kosongkan jika tidak ingin footer --}}
@endsection
