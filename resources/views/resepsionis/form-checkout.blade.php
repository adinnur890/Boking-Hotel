@extends('layouts.app')

@section('title', 'Form Check-out')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Form Check-out</h2>

    <!-- Tampilkan pesan error/success -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-warning text-dark">
            <h5 class="card-title mb-0">
                <i class="fas fa-sign-out-alt me-2"></i>Detail Reservasi
            </h5>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="text-warning">Informasi Pelanggan</h6>
                    <p><strong>Nama Pelanggan:</strong> {{ $reservasi->pelanggan->name ?? $reservasi->pelanggan->nama ?? 'N/A' }}</p>
                    <p><strong>Email:</strong> {{ $reservasi->pelanggan->email ?? 'N/A' }}</p>
                    <p><strong>Telepon:</strong> {{ $reservasi->pelanggan->telepon ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <h6 class="text-warning">Detail Kamar</h6>
                    <p><strong>No Kamar:</strong> {{ $reservasi->kamar->no_kamar ?? $reservasi->kamar->nama ?? 'N/A' }}</p>
                    <p><strong>Tipe Kamar:</strong> {{ $reservasi->kamar->tipe_kamar ?? $reservasi->kamar->tipe ?? 'N/A' }}</p>
                    <p><strong>Harga:</strong> Rp {{ number_format($reservasi->kamar->harga ?? 0, 0, ',', '.') }}/malam</p>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="text-warning">Jadwal Reservasi</h6>
                    <p><strong>Tanggal Check-in:</strong> {{ \Carbon\Carbon::parse($reservasi->tgl_checkin)->format('d F Y') }}</p>
                    <p><strong>Tanggal Check-out:</strong> {{ \Carbon\Carbon::parse($reservasi->tgl_checkout)->format('d F Y') }}</p>
                    <p><strong>Check-in Aktual:</strong>
                        @if($reservasi->checked_in_at)
                            {{ \Carbon\Carbon::parse($reservasi->checked_in_at)->format('d F Y H:i') }}
                        @else
                            <span class="text-muted">Belum check-in</span>
                        @endif
                    </p>
                </div>
                <div class="col-md-6">
                    <h6 class="text-warning">Status & Pembayaran</h6>
                    <p><strong>Status Reservasi:</strong>
                        <span class="badge bg-primary fs-6">{{ $reservasi->status }}</span>
                    </p>
                    <p><strong>Total Harga:</strong> Rp {{ number_format($reservasi->total_harga ?? 0, 0, ',', '.') }}</p>
                    <p><strong>DP Dibayar:</strong> Rp {{ number_format($reservasi->dp ?? 0, 0, ',', '.') }}</p>
                    <p><strong>Sisa Pembayaran:</strong>
                        <span class="fw-bold text-success">
                            Rp {{ number_format(($reservasi->total_harga ?? 0) - ($reservasi->dp ?? 0), 0, ',', '.') }}
                        </span>
                    </p>
                </div>
            </div>

            <hr>

            <!-- PERBAIKAN: Gunakan route yang sesuai dengan web.php -->
            <form action="{{ route('resepsionis.checkout.input', $reservasi->id) }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="jam_checkout" class="form-label"><strong>Jam Check-out *</strong></label>
                            <input type="time" name="jam_checkout" id="jam_checkout" class="form-control form-control-lg"
                                   value="{{ old('jam_checkout', date('H:i')) }}" required>
                            @error('jam_checkout')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Jam check-out aktual tamu</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="catatan" class="form-label"><strong>Catatan Check-out</strong></label>
                            <textarea name="catatan" id="catatan" class="form-control" rows="3"
                                      placeholder="Catatan kondisi kamar, tagihan tambahan, atau informasi lain...">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Opsional: kondisi kamar, kerusakan, dll.</div>
                        </div>
                    </div>
                </div>

                <!-- Informasi Tambahan -->
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Informasi Check-out:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Pastikan semua tagihan tambahan sudah dilunasi</li>
                                <li>Periksa kondisi kamar sebelum check-out</li>
                                <li>Kembalikan kunci kamar dan akses card</li>
                                <li>Status kamar akan otomatis berubah menjadi 'tersedia'</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 justify-content-end mt-4">
                    <a href="{{ route('resepsionis.dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
                    </a>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-sign-out-alt me-2"></i> Proses Check-out
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 10px;
}
.card-header {
    border-radius: 10px 10px 0 0 !important;
}
.form-control:focus {
    border-color: #ffc107;
    box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
}
.badge {
    font-size: 0.8em;
    padding: 0.5em 0.75em;
}
.alert {
    border: none;
    border-radius: 8px;
}
</style>

<script>
// Auto set waktu sekarang jika field jam kosong
document.addEventListener('DOMContentLoaded', function() {
    const jamCheckout = document.getElementById('jam_checkout');
    if (!jamCheckout.value) {
        const now = new Date();
        const hours = now.getHours().toString().padStart(2, '0');
        const minutes = now.getMinutes().toString().padStart(2, '0');
        jamCheckout.value = `${hours}:${minutes}`;
    }

    // Validasi sebelum submit
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const jamCheckout = document.getElementById('jam_checkout').value;
        if (!jamCheckout) {
            e.preventDefault();
            alert('Harap masukkan jam check-out');
            return false;
        }
    });
});
</script>
@endsection
