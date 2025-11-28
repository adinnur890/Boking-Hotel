@extends('layouts.app')

@section('title', 'Check-in Manual - Resepsionis')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-person-plus me-2"></i>
                        Check-in Manual
                    </h5>
                    <p class="mb-0 opacity-75 small">Check-in tamu tanpa reservasi sebelumnya</p>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('resepsionis.checkin.manual.process') }}" method="POST" id="checkinForm">
                        @csrf

                        <!-- Data Tamu -->
                        <div class="section-card mb-4">
                            <div class="section-header">
                                <i class="bi bi-person-badge text-primary"></i>
                                <h6 class="fw-bold mb-0">Data Tamu</h6>
                            </div>
                            <div class="section-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="bi bi-person text-muted"></i>
                                            </span>
                                            <input type="text" name="nama_pelanggan" class="form-control border-start-0"
                                                   placeholder="Masukkan nama tamu" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="bi bi-envelope text-muted"></i>
                                            </span>
                                            <input type="email" name="email" class="form-control border-start-0"
                                                   placeholder="email@contoh.com">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="bi bi-phone text-muted"></i>
                                            </span>
                                            <input type="text" name="telepon" class="form-control border-start-0"
                                                   placeholder="08123456789" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Jumlah Tamu <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="bi bi-people text-muted"></i>
                                            </span>
                                            <input type="number" name="jumlah_tamu" class="form-control border-start-0"
                                                   min="1" max="4" value="1" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pilih Kamar -->
                        <div class="section-card mb-4">
                            <div class="section-header">
                                <i class="bi bi-door-closed text-primary"></i>
                                <h6 class="fw-bold mb-0">Pilih Kamar</h6>
                            </div>
                            <div class="section-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Kamar <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="bi bi-house text-muted"></i>
                                            </span>
                                            <select name="id_kamar" class="form-select border-start-0" required>
                                                <option value="">Pilih Kamar</option>
                                                @foreach($kamars as $kamar)
                                                    <option value="{{ $kamar->id }}">
                                                        {{ $kamar->no_kamar }} - {{ $kamar->nama_kamar }} (Rp {{ number_format($kamar->harga, 0, ',', '.') }}/malam)
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Tanggal Check-in <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="bi bi-calendar-check text-muted"></i>
                                            </span>
                                            <input type="date" name="tgl_checkin" class="form-control border-start-0"
                                                   value="{{ date('Y-m-d') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Jam Check-in <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="bi bi-clock text-muted"></i>
                                            </span>
                                            <input type="time" name="jam_checkin" class="form-control border-start-0"
                                                   value="{{ date('H:i') }}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Catatan Tambahan -->
                        <div class="section-card mb-4">
                            <div class="section-header">
                                <i class="bi bi-chat-dots text-primary"></i>
                                <h6 class="fw-bold mb-0">Catatan Tambahan</h6>
                            </div>
                            <div class="section-body">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">Permintaan Khusus (Opsional)</label>
                                        <textarea name="catatan_tambahan" class="form-control" rows="3"
                                                  placeholder="Contoh: Tambah bantal, makanan khusus, dll..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <a href="{{ route('resepsionis.dashboard') }}" class="btn btn-outline-secondary btn-lg px-4">
                                <i class="bi bi-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-success btn-lg px-5 py-3 fw-semibold" id="submitBtn">
                                <i class="bi bi-check-circle me-2"></i>Proses Check-in
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.section-card {
    border: 1px solid #e9ecef;
    border-radius: 12px;
    overflow: hidden;
}

.section-header {
    background: #f8f9fa;
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    align-items: center;
    gap: 12px;
}

.section-body {
    padding: 1.5rem;
}

.input-group-text {
    background: #f8fafc !important;
    border-color: #e2e8f0 !important;
}

.form-control:focus, .form-select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
}
</style>

<script>
document.getElementById('checkinForm').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;

    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...';
    submitBtn.disabled = true;
});
</script>
@endsection
