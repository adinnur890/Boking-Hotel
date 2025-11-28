@extends('layouts.pelanggan')

@section('title', 'Pembayaran Berhasil - Augusta Hotels')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
    }
    .success-icon {
        animation: scaleIn 0.5s ease-out;
    }
    @keyframes scaleIn {
        from { transform: scale(0); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    .detail-card {
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        overflow: hidden;
    }
    .detail-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        padding: 25px;
        border-radius: 20px 20px 0 0;
    }
    .detail-body {
        background: white;
        padding: 30px;
    }
    .detail-item {
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .detail-item:last-child {
        border-bottom: none;
    }
    .btn-custom {
        border-radius: 12px;
        padding: 15px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }
</style>
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh; padding: 40px 20px;">
    <div class="w-100" style="max-width: 600px; margin:0 auto;">
        <div class="text-center mb-5">
            <div class="mb-4 success-icon">
                <div class="d-inline-block p-4 rounded-circle" style="background: rgba(255,255,255,0.2); backdrop-filter: blur(10px);">
                    <i class="fas fa-check-circle" style="font-size: 80px; color: #10b981;"></i>
                </div>
            </div>
            <h1 class="fw-bold mb-3 text-white" style="font-size: 2.5rem; text-shadow: 0 4px 10px rgba(0,0,0,0.2);">Pembayaran Berhasil!</h1>
            <p class="mb-0 text-white" style="font-size:1.15rem; text-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                Terima kasih! Pembayaran Anda telah berhasil dikirim.<br>
                <span class="badge bg-white text-dark mt-2 px-3 py-2" style="font-size: 0.95rem;">Verifikasi dalam 1x24 jam</span>
            </p>
        </div>
        <div class="detail-card border-0 mb-4">
            <div class="detail-header text-white">
                <h4 class="mb-0 fw-bold">
                    <i class="fas fa-receipt me-2"></i> Detail Pembayaran
                </h4>
            </div>
            <div class="detail-body">
                <div class="detail-item d-flex justify-content-between">
                    <strong style="color: #64748b;">Kode Booking:</strong>
                    <span class="badge bg-primary">{{ $pembayaran->reservasi->kode_booking ?? '-' }}</span>
                </div>
                <div class="detail-item d-flex justify-content-between">
                    <strong style="color: #64748b;">Kamar:</strong>
                    <span style="color:#1e293b; font-weight: 600;">{{ $pembayaran->reservasi->kamar->nama_kamar ?? '-' }}</span>
                </div>
                <div class="detail-item d-flex justify-content-between">
                    <strong style="color: #64748b;">Tipe Kamar:</strong>
                    <span style="color:#1e293b; font-weight: 600;">{{ $pembayaran->reservasi->kamar->tipeKamar->nama_tipe ?? '-' }}</span>
                </div>
                <div class="detail-item d-flex justify-content-between">
                    <strong style="color: #64748b;">No. KTP:</strong>
                    <span style="color:#1e293b; font-weight: 600;">{{ $pembayaran->reservasi->no_ktp ?? '-' }}</span>
                </div>
                <div class="detail-item d-flex justify-content-between">
                    <strong style="color: #64748b;">Tanggal:</strong>
                    <span style="color:#1e293b; font-weight: 600;">{{ $pembayaran->created_at->format('d M Y, H:i') }}</span>
                </div>
                <div class="detail-item d-flex justify-content-between">
                    <strong style="color: #64748b;">Metode:</strong>
                    <span style="color:#1e293b; font-weight: 600;">{{ strtoupper($pembayaran->metode_pembayaran ?? '-') }}</span>
                </div>
                <div class="detail-item d-flex justify-content-between">
                    <strong style="color: #64748b;">Status:</strong>
                    <span class="badge bg-warning text-dark px-3 py-2">Menunggu Verifikasi</span>
                </div>
                <div class="detail-item d-flex justify-content-between align-items-center" style="background: #f0fdf4; margin: 0 -30px; padding: 20px 30px; border-radius: 0 0 20px 20px;">
                    <strong style="color: #166534; font-size: 1.1rem;">Total Dibayar:</strong>
                    <span style="color: #10b981; font-size: 1.5rem; font-weight: 800;">Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}</span>
                </div>
                @if($pembayaran->bukti_pembayaran)
                    <div class="mt-3">
                        <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-download me-2"></i> Lihat / Download Bukti
                        </a>
                    </div>
                @else
                    <p class="text-muted mb-0">
                        Bukti pembayaran telah berhasil diupload dan akan diverifikasi oleh admin.
                        Anda akan menerima notifikasi setelah verifikasi selesai.
                    </p>
                @endif
            </div>
        </div>
        <div class="d-grid gap-3">
            <a href="{{ route('pelanggan.reservasi.show', $pembayaran->reservasi->id) }}" class="btn btn-primary btn-lg btn-custom" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                <i class="fas fa-bed me-2"></i> Lihat Detail Reservasi
            </a>
            <a href="{{ route('pelanggan.reservasi.invoice', $pembayaran->reservasi->id) }}" class="btn btn-light btn-lg btn-custom" target="_blank" style="background: white; color: #667eea; border: 2px solid white;">
                <i class="fas fa-print me-2"></i> Cetak Invoice
            </a>
            <a href="{{ route('home') }}" class="btn btn-outline-light btn-lg btn-custom" style="border: 2px solid rgba(255,255,255,0.5); color: white;">
                <i class="fas fa-home me-2"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection
