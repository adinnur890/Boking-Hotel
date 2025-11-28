@extends('layouts.pelanggan')

@section('content')
<style>
    .booking-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }
    .booking-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .booking-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
    }
    .status-badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
    }
    .status-paid { background: #10b981; color: white; }
    .status-unpaid { background: #f59e0b; color: white; }
    .status-cancelled { background: #ef4444; color: white; }
    .status-confirmed { background: #3b82f6; color: white; }
    .info-label {
        color: #6b7280;
        font-size: 0.875rem;
        font-weight: 500;
    }
    .info-value {
        color: #1f2937;
        font-weight: 600;
    }
</style>

<div class="container py-5 mt-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold mb-2 text-white">
            <i class="bi bi-clock-history me-2"></i>Riwayat Reservasi
        </h2>
        <p class="text-white fs-5">Lihat semua riwayat pemesanan kamar Anda</p>
    </div>

    @if($reservasis->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-inbox" style="font-size: 4rem; color: #d1d5db;"></i>
            <h4 class="mt-3 text-muted">Belum Ada Riwayat Reservasi</h4>
            <p class="text-muted">Mulai pesan kamar untuk melihat riwayat di sini</p>
            <a href="{{ route('pelanggan.kamar') }}" class="btn btn-primary mt-3">
                <i class="bi bi-search me-2"></i>Cari Kamar
            </a>
        </div>
    @else
        <div class="row g-4">
            @foreach($reservasis as $item)
            <div class="col-md-6 col-lg-4">
                <div class="card booking-card h-100">
                    <div class="booking-header">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <small class="opacity-75">Kode Booking</small>
                                <h6 class="mb-0 mt-1">{{ $item->kode_booking ?? ($item->kode ?? '-') }}</h6>
                            </div>
                            <span class="status-badge status-{{ strtolower($item->status) }}">
                                @if($item->status == 'confirmed' || $item->status == 'paid')
                                    <i class="bi bi-check-circle me-1"></i>Paid
                                @elseif($item->status == 'unpaid')
                                    <i class="bi bi-clock me-1"></i>Unpaid
                                @elseif($item->status == 'batal' || $item->status == 'cancelled')
                                    <i class="bi bi-x-circle me-1"></i>Cancelled
                                @else
                                    {{ ucfirst($item->status) }}
                                @endif
                            </span>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="info-label"><i class="bi bi-building me-1"></i>Hotel</div>
                            <div class="info-value">{{ $item->kamar && $item->kamar->hotel ? ($item->kamar->hotel->nama_hotel ?? 'Hotel Grand Plaza') : 'Hotel Grand Plaza' }}</div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="info-label"><i class="bi bi-door-open me-1"></i>Kamar</div>
                            <div class="info-value">{{ $item->kamar ? ($item->kamar->nama_kamar ?? ($item->kamar->nama ?? '-')) : '-' }}</div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="info-label"><i class="bi bi-calendar-range me-1"></i>Tanggal</div>
                            <div class="info-value">
                                {{ \Carbon\Carbon::parse($item->tgl_checkin)->format('d M Y') }} - 
                                {{ \Carbon\Carbon::parse($item->tgl_checkout)->format('d M Y') }}
                            </div>
                        </div>

                        @if($item->total_harga)
                        <div class="mb-3">
                            <div class="info-label"><i class="bi bi-cash me-1"></i>Total</div>
                            <div class="info-value text-primary">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</div>
                        </div>
                        @endif
                    </div>
                    
                    <div class="card-footer bg-light border-0 p-3">
                        <div class="d-grid gap-2">
                            <a href="{{ route('pelanggan.reservasi.show', $item->id) }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-eye me-1"></i>Lihat Detail
                            </a>
                            @if($item->status === 'unpaid')
                            <form action="{{ route('pelanggan.reservasi.cancel', $item->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100" onclick="return confirm('Yakin ingin membatalkan reservasi ini?')">
                                    <i class="bi bi-x-circle me-1"></i>Batalkan
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
