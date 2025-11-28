@extends('layouts.app')

@section('title', 'Form Check-in Manual')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Form Check-in Manual</h2>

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
                <i class="fas fa-sign-in-alt me-2"></i>Check-in Manual
            </h5>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Informasi:</strong> Form ini digunakan untuk check-in manual tanpa reservasi yang sudah ada.
                Pastikan data pelanggan dan kamar sudah benar sebelum proses check-in.
            </div>

            <!-- ✅ FIX: GANTI ROUTE NAME YANG BENAR -->
            <form action="{{ route('resepsionis.checkin.manual.process') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-success mb-3">Informasi Pelanggan</h6>

                        <div class="form-group mb-3">
                            <label for="nama_pelanggan" class="form-label"><strong>Nama Pelanggan *</strong></label>
                            <input type="text" name="nama_pelanggan" id="nama_pelanggan" class="form-control"
                                   value="{{ old('nama_pelanggan') }}" required>
                            @error('nama_pelanggan')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="email" class="form-label"><strong>Email</strong></label>
                            <input type="email" name="email" id="email" class="form-control"
                                   value="{{ old('email') }}">
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="telepon" class="form-label"><strong>Telepon</strong></label>
                            <input type="text" name="telepon" id="telepon" class="form-control"
                                   value="{{ old('telepon') }}">
                            @error('telepon')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h6 class="text-success mb-3">Detail Kamar</h6>

                        <div class="form-group mb-3">
                            <label for="id_kamar" class="form-label"><strong>Pilih Kamar *</strong></label>
                            <select name="id_kamar" id="id_kamar" class="form-control" required>
                                <option value="">-- Pilih Kamar --</option>
                                @foreach($kamars as $kamar)
                                    <option value="{{ $kamar->id }}" {{ old('id_kamar') == $kamar->id ? 'selected' : '' }}>
                                        {{ $kamar->no_kamar }} - {{ $kamar->tipe_kamar }} (Rp {{ number_format($kamar->harga, 0, ',', '.') }}/malam)
                                    </option>
                                @endforeach
                            </select>
                            @error('id_kamar')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="tgl_checkin" class="form-label"><strong>Tanggal Check-in *</strong></label>
                            <input type="date" name="tgl_checkin" id="tgl_checkin" class="form-control"
                                   value="{{ old('tgl_checkin', date('Y-m-d')) }}" required>
                            @error('tgl_checkin')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="jam_checkin" class="form-label"><strong>Jam Check-in *</strong></label>
                            <input type="time" name="jam_checkin" id="jam_checkin" class="form-control"
                                   value="{{ old('jam_checkin', date('H:i')) }}" required>
                            @error('jam_checkin')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="jumlah_tamu" class="form-label"><strong>Jumlah Tamu *</strong></label>
                            <input type="number" name="jumlah_tamu" id="jumlah_tamu" class="form-control" min="1"
                                   value="{{ old('jumlah_tamu', 1) }}" required>
                            @error('jumlah_tamu')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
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

                <div class="alert alert-warning mt-4">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Perhatian:</strong> Check-in manual akan membuat reservasi baru dengan status "checked_in" secara otomatis.
                </div>

                <div class="d-flex gap-2 justify-content-end mt-4">
                    <a href="{{ route('resepsionis.dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
                    </a>
                    <button type="submit" class="btn btn-success" onclick="return confirm('Proses check-in manual?')">
                        <i class="fas fa-check me-2"></i> Proses Check-in Manual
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
    border-color: #198754;
    box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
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
    if (!jamCheckin.value) {
        const now = new Date();
        const hours = now.getHours().toString().padStart(2, '0');
        const minutes = now.getMinutes().toString().padStart(2, '0');
        jamCheckin.value = `${hours}:${minutes}`;
    }
});
</script>
@endsection
