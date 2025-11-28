@extends('layouts.pelanggan')

@section('title', 'Status Reservasi - Augusta Hotels')

@section('content')
<div class="container py-5">
    <div class="content-wrapper mx-auto" style="max-width: 800px;">

        {{-- Header --}}
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary mb-3">Status Reservasi</h2>
            <p class="text-muted">Pantau status reservasi dan pembayaran Anda</p>
        </div>

        {{-- Card Status --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="fw-bold mb-1">Kode Booking: <span class="text-primary">{{ $reservasi->kode_booking }}</span></h4>
                        <p class="text-muted mb-0">
                            <i class="fas fa-hotel me-2"></i>{{ $reservasi->kamar->nama_kamar }}
                        </p>
                    </div>
                    <div class="col-md-4 text-end">
                        <span class="badge fs-6 py-2 px-3 {{ $this->getStatusBadgeClass($reservasi->status) }}">
                            {{ $this->getStatusText($reservasi->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="card-body p-4">
                {{-- Progress Status --}}
                <div class="mb-5">
                    <h6 class="fw-bold mb-4">Progress Reservasi</h6>
                    <div class="progress-steps">
                        @php
                            $steps = [
                                'unpaid' => ['icon' => 'fa-receipt', 'label' => 'Menunggu Pembayaran', 'active' => in_array($reservasi->status, ['unpaid', 'pending', 'confirmed', 'checked_in', 'checked_out'])],
                                'pending' => ['icon' => 'fa-clock', 'label' => 'Menunggu Konfirmasi', 'active' => in_array($reservasi->status, ['pending', 'confirmed', 'checked_in', 'checked_out'])],
                                'confirmed' => ['icon' => 'fa-check-circle', 'label' => 'Terkonfirmasi', 'active' => in_array($reservasi->status, ['confirmed', 'checked_in', 'checked_out'])],
                                'checked_in' => ['icon' => 'fa-door-open', 'label' => 'Check-in', 'active' => in_array($reservasi->status, ['checked_in', 'checked_out'])],
                                'checked_out' => ['icon' => 'fa-flag-checkered', 'label' => 'Check-out', 'active' => $reservasi->status === 'checked_out']
                            ];

                            $currentStep = array_search(true, array_column($steps, 'active'));
                        @endphp

                        @foreach($steps as $key => $step)
                            <div class="step-item {{ $step['active'] ? 'active' : '' }} {{ $key === $currentStep ? 'current' : '' }}">
                                <div class="step-icon">
                                    <i class="fas {{ $step['icon'] }}"></i>
                                </div>
                                <div class="step-label">{{ $step['label'] }}</div>
                            </div>
                            @if(!$loop->last)
                                <div class="step-connector {{ $steps[array_keys($steps)[$loop->index + 1]]['active'] ? 'active' : '' }}"></div>
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- Informasi Reservasi --}}
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-bold text-dark mb-3">Detail Reservasi</h6>
                        <div class="info-list">
                            <div class="info-item">
                                <span class="label">Check-in:</span>
                                <span class="value">{{ \Carbon\Carbon::parse($reservasi->tgl_checkin)->translatedFormat('d F Y') }}</span>
                            </div>
                            <div class="info-item">
                                <span class="label">Check-out:</span>
                                <span class="value">{{ \Carbon\Carbon::parse($reservasi->tgl_checkout)->translatedFormat('d F Y') }}</span>
                            </div>
                            <div class="info-item">
                                <span class="label">Durasi:</span>
                                <span class="value">
                                    @php
                                        $checkin = \Carbon\Carbon::parse($reservasi->tgl_checkin);
                                        $checkout = \Carbon\Carbon::parse($reservasi->tgl_checkout);
                                        echo $checkout->diffInDays($checkin) . ' Malam';
                                    @endphp
                                </span>
                            </div>
                            <div class="info-item">
                                <span class="label">Tamu:</span>
                                <span class="value">{{ $reservasi->jumlah_dewasa }} Dewasa, {{ $reservasi->jumlah_anak }} Anak</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h6 class="fw-bold text-dark mb-3">Informasi Pembayaran</h6>
                        <div class="info-list">
                            <div class="info-item">
                                <span class="label">Total:</span>
                                <span class="value fw-bold text-primary">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</span>
                            </div>
                            <div class="info-item">
                                <span class="label">Metode:</span>
                                <span class="value text-capitalize">{{ $reservasi->metode_pembayaran ?? 'Belum dipilih' }}</span>
                            </div>
                            <div class="info-item">
                                <span class="label">DP Dibayar:</span>
                                <span class="value">Rp {{ number_format($reservasi->dp_dibayar, 0, ',', '.') }}</span>
                            </div>
                            @if($reservasi->tgl_pembayaran)
                            <div class="info-item">
                                <span class="label">Tanggal Bayar:</span>
                                <span class="value">{{ \Carbon\Carbon::parse($reservasi->tgl_pembayaran)->translatedFormat('d/m/Y H:i') }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Permintaan Khusus --}}
                @if($reservasi->permintaan_khusus)
                <div class="mt-4 p-3 bg-light rounded">
                    <h6 class="fw-bold mb-2"><i class="fas fa-comment-dots me-2"></i>Permintaan Khusus</h6>
                    <p class="mb-0">{{ $reservasi->permintaan_khusus }}</p>
                </div>
                @endif

                {{-- Actions --}}
                <div class="mt-5 pt-4 border-top">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="{{ route('pelanggan.reservasi.print', $reservasi->id) }}"
                               class="btn btn-outline-primary w-100" target="_blank">
                                <i class="fas fa-print me-2"></i>Cetak Invoice
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('pelanggan.reservasi.show', $reservasi->id) }}"
                               class="btn btn-outline-secondary w-100">
                                <i class="fas fa-eye me-2"></i>Detail Reservasi
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('pelanggan.dashboard') }}"
                               class="btn btn-primary w-100">
                                <i class="fas fa-home me-2"></i>Ke Dashboard
                            </a>
                        </div>
                    </div>

                    {{-- Tombol Cancel untuk status tertentu --}}
                    @if(in_array($reservasi->status, ['unpaid', 'pending']))
                    <div class="mt-3 text-center">
                        <form action="{{ route('pelanggan.reservasi.cancel', $reservasi->id) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin membatalkan reservasi?')">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-times me-1"></i>Batalkan Reservasi
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Info Box --}}
        @if($reservasi->status === 'unpaid')
        <div class="alert alert-warning">
            <div class="d-flex">
                <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                <div>
                    <h6 class="fw-bold mb-2">Pembayaran Belum Dilakukan</h6>
                    <p class="mb-0">Silakan selesaikan pembayaran dalam 2x24 jam untuk menghindari pembatalan otomatis.</p>
                </div>
            </div>
        </div>
        @elseif($reservasi->status === 'pending')
        <div class="alert alert-info">
            <div class="d-flex">
                <i class="fas fa-clock fa-2x me-3"></i>
                <div>
                    <h6 class="fw-bold mb-2">Menunggu Konfirmasi</h6>
                    <p class="mb-0">Pembayaran Anda sedang diverifikasi oleh tim kami. Proses ini membutuhkan waktu 1x24 jam.</p>
                </div>
            </div>
        </div>
        @elseif($reservasi->status === 'confirmed')
        <div class="alert alert-success">
            <div class="d-flex">
                <i class="fas fa-check-circle fa-2x me-3"></i>
                <div>
                    <h6 class="fw-bold mb-2">Reservasi Terkonfirmasi</h6>
                    <p class="mb-0">Reservasi Anda telah dikonfirmasi. Silakan check-in pada tanggal yang telah ditentukan.</p>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
.progress-steps {
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
}

.step-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 1;
    position: relative;
    z-index: 2;
}

.step-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 8px;
    background: #e9ecef;
    color: #6c757d;
    border: 3px solid #e9ecef;
    transition: all 0.3s ease;
}

.step-item.active .step-icon {
    background: #fff;
    border-color: #007bff;
    color: #007bff;
}

.step-item.current .step-icon {
    background: #007bff;
    border-color: #007bff;
    color: #fff;
    transform: scale(1.1);
}

.step-label {
    font-size: 0.85rem;
    text-align: center;
    color: #6c757d;
    font-weight: 500;
}

.step-item.active .step-label {
    color: #007bff;
    font-weight: 600;
}

.step-connector {
    flex: 1;
    height: 3px;
    background: #e9ecef;
    margin: 0 10px;
    position: relative;
    top: -25px;
}

.step-connector.active {
    background: #007bff;
}

.info-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.info-item {
    display: flex;
    justify-content: between;
}

.info-item .label {
    flex: 1;
    color: #6c757d;
    font-weight: 500;
}

.info-item .value {
    flex: 1;
    text-align: right;
    font-weight: 500;
}

.badge {
    font-size: 0.8rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto refresh setiap 30 detik untuk status pending/unpaid
    @if(in_array($reservasi->status, ['unpaid', 'pending']))
    setTimeout(function() {
        window.location.reload();
    }, 30000); // 30 detik
    @endif
});
</script>
@endsection

<?php
// Helper functions untuk blade
function getStatusBadgeClass($status) {
    $classes = [
        'unpaid' => 'bg-warning',
        'pending' => 'bg-info',
        'confirmed' => 'bg-success',
        'checked_in' => 'bg-primary',
        'checked_out' => 'bg-secondary',
        'cancelled' => 'bg-danger'
    ];
    return $classes[$status] ?? 'bg-secondary';
}

function getStatusText($status) {
    $texts = [
        'unpaid' => 'Menunggu Pembayaran',
        'pending' => 'Menunggu Konfirmasi',
        'confirmed' => 'Terkonfirmasi',
        'checked_in' => 'Check-in',
        'checked_out' => 'Check-out',
        'cancelled' => 'Dibatalkan'
    ];
    return $texts[$status] ?? 'Unknown';
}
