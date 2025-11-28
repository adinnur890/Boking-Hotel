@extends('layouts.app')

@section('title', 'Form Check-in')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Form Check-in</h2>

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
        <div class="card-header bg-success text-white">
            <h5 class="card-title mb-0">
                <i class="fas fa-sign-in-alt me-2"></i>Detail Reservasi
            </h5>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="text-success">Informasi Pelanggan</h6>
                    <p><strong>Nama Pelanggan:</strong> {{ $reservasi->nama_pelanggan ?? 'N/A' }}</p>
                    <p><strong>Email:</strong> {{ $reservasi->email ?? 'N/A' }}</p>
                    <p><strong>Telepon:</strong> {{ $reservasi->telepon ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <h6 class="text-success">Detail Kamar</h6>
                    <p><strong>No Kamar:</strong> {{ $reservasi->no_kamar ?? 'N/A' }}</p>
                    <p><strong>Tipe Kamar:</strong> {{ $reservasi->tipe_kamar ?? 'N/A' }}</p>
                    <p><strong>Harga:</strong> Rp {{ number_format($reservasi->harga ?? 0, 0, ',', '.') }}/malam</p>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="text-success">Jadwal Reservasi</h6>
                    <p><strong>Tanggal Check-in:</strong> {{ \Carbon\Carbon::parse($reservasi->tgl_checkin)->format('d F Y') }}</p>
                    <p><strong>Tanggal Check-out:</strong> {{ \Carbon\Carbon::parse($reservasi->tgl_checkout)->format('d F Y') }}</p>
                    <p><strong>Durasi:</strong>
                        {{ \Carbon\Carbon::parse($reservasi->tgl_checkin)->diffInDays($reservasi->tgl_checkout) }} malam
                    </p>
                </div>
                <div class="col-md-6">
                    <h6 class="text-success">Status & Pembayaran</h6>
                    <p><strong>Status Reservasi:</strong>
                        @if($reservasi->status == 'paid')
                            <span class="badge bg-warning fs-6">Menunggu Check-in</span>
                        @elseif($reservasi->status == 'checked_in')
                            <span class="badge bg-success fs-6">Sudah Check-in</span>
                        @else
                            <span class="badge bg-secondary fs-6">{{ $reservasi->status }}</span>
                        @endif
                    </p>
                    <p><strong>Total Harga:</strong> Rp {{ number_format($reservasi->total_harga ?? 0, 0, ',', '.') }}</p>
                    <p><strong>DP Dibayar:</strong> Rp {{ number_format($reservasi->dp_dibayar ?? 0, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Hanya tampilkan form jika status belum check-in -->
            @if(in_array($reservasi->status, ['paid', 'confirmed']))
            <hr>

            <!-- PERBAIKAN: Gunakan route yang sesuai -->
            <form action="{{ route('reservasi.process-checkin', $reservasi->id) }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="jam_checkin" class="form-label"><strong>Jam Check-in *</strong></label>
                            <input type="time" name="jam_checkin" id="jam_checkin" class="form-control form-control-lg"
                                   value="{{ old('jam_checkin', date('H:i')) }}" required>
                            @error('jam_checkin')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Jam check-in aktual tamu</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="catatan_tambahan" class="form-label"><strong>Catatan (Opsional)</strong></label>
                            <textarea name="catatan_tambahan" id="catatan_tambahan" class="form-control" rows="3"
                                      placeholder="Tambahkan catatan jika diperlukan...">{{ old('catatan_tambahan') }}</textarea>
                            @error('catatan_tambahan')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="alert alert-info mt-4">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Informasi:</strong> Pastikan kamar sudah siap dan dalam kondisi baik sebelum melakukan check-in.
                </div>

                <div class="d-flex gap-2 justify-content-end mt-4">
                    <a href="{{ route('resepsionis.dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
                    </a>
                    <button type="submit" class="btn btn-success" onclick="return confirm('Proses check-in untuk {{ $reservasi->nama_pelanggan }}?')">
                        <i class="fas fa-check me-2"></i> Proses Check-in
                    </button>
                </div>
            </form>
            @else
            <div class="alert alert-warning mt-4">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Reservasi ini sudah check-in atau tidak dapat diproses.</strong>
                Status saat ini: <span class="badge bg-secondary">{{ $reservasi->status }}</span>
            </div>
            <div class="d-flex gap-2 justify-content-end mt-4">
                <a href="{{ route('resepsionis.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
                </a>
            </div>
            @endif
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
    border-color: #198754;
    box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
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
    const jamCheckin = document.getElementById('jam_checkin');
    if (jamCheckin && !jamCheckin.value) {
        const now = new Date();
        const hours = now.getHours().toString().padStart(2, '0');
        const minutes = now.getMinutes().toString().padStart(2, '0');
        jamCheckin.value = `${hours}:${minutes}`;
    }
});
</script>
@endsection
