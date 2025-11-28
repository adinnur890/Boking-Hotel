<!-- Flash messages -->
@if(session('success'))
    <div class="alert alert-success border-0" style="background: rgba(13,110,253,0.08);">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger border-0" style="background: rgba(220,53,69,0.08);">
        {{ session('error') }}
    </div>
@endif

<!-- Date Selection -->
<div class="mb-5">
    <h6 class="text-primary mb-4 border-bottom border-secondary pb-3">
        <i class="bi bi-calendar-range me-2"></i>Pilih Tanggal Menginap
    </h6>

    <div class="row g-4">
        <div class="col-md-6">
            <label class="form-label fw-medium text-white">Check-in <span class="text-danger">*</span></label>
            <input type="date" name="checkin" class="form-control"
                style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white;"
                value="{{ old('checkin', $checkin) }}" min="{{ date('Y-m-d') }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-medium text-white">Check-out <span class="text-danger">*</span></label>
            <input type="date" name="checkout" class="form-control"
                style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white;"
                value="{{ old('checkout', $checkout) }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-md-6">
            <label class="form-label fw-medium text-white">Dewasa <span class="text-danger">*</span></label>
            <select name="dewasa" class="form-control"
                style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white;" required>
                @for ($i = 1; $i <= 6; $i++)
                    <option value="{{ $i }}" {{ old('dewasa', $dewasa) == $i ? 'selected' : '' }}>
                        {{ $i }} Orang</option>
                @endfor
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-medium text-white">Anak-anak</label>
            <select name="anak" class="form-control"
                style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white;">
                <option value="0" {{ old('anak', $anak) == 0 ? 'selected' : '' }}>0 Anak</option>
                @for ($i = 1; $i <= 4; $i++)
                    <option value="{{ $i }}" {{ old('anak', $anak) == $i ? 'selected' : '' }}>
                        {{ $i }} Anak</option>
                @endfor
            </select>
        </div>
    </div>
</div>

<!-- Informasi Pribadi -->
<div class="mb-5">
    <h6 class="text-primary mb-4 border-bottom border-secondary pb-3">
        <i class="bi bi-person-badge me-2"></i>Informasi Pribadi
    </h6>
    <div class="row g-4">
        <div class="col-md-6">
            <label class="form-label fw-medium text-white">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" name="nama_lengkap" class="form-control"
                style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white;"
                value="{{ old('nama_lengkap', $nama_lengkap ?? Auth::user()->name ?? '') }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-medium text-white">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control"
                style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white;"
                value="{{ old('email', $email ?? Auth::user()->email ?? '') }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-medium text-white">No. Telepon <span class="text-danger">*</span></label>
            <input type="text" name="no_telp" class="form-control"
                style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white;"
                placeholder="081234567890" value="{{ old('no_telp', $no_telp ?? '') }}" required>
            <small class="form-text text-light opacity-75">Contoh: 081234567890</small>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-medium text-white">No. Identitas (KTP)</label>
            <input type="text" name="no_ktp" class="form-control"
                style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white;"
                placeholder="Masukkan nomor KTP" value="{{ old('no_ktp') }}">
        </div>
    </div>
</div>

<!-- Permintaan Khusus -->
<div class="mb-5">
    <h6 class="text-primary mb-4 border-bottom border-secondary pb-3">
        <i class="bi bi-chat-left-text me-2"></i>Permintaan Khusus
    </h6>
    <div>
        <label class="form-label fw-medium text-white">Permintaan Khusus (Opsional)</label>
        <textarea name="permintaan_khusus" class="form-control"
            style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white;"
            placeholder="Contoh: Minta kamar lantai atas, dekat lift, tempat tidur king size, dll." rows="3">{{ old('permintaan_khusus') }}</textarea>
        <small class="form-text text-light opacity-75">
            Permintaan akan kami penuhi sesuai ketersediaan
        </small>
    </div>
</div>

<!-- Terms -->
<div class="mb-4">
    <div class="d-flex align-items-start">
        <input type="checkbox" name="agree" id="agree" value="1" class="mt-1 me-3 flex-shrink-0"
            style="width: 18px; height: 18px;" @if(old('agree')) checked @endif>
        <label for="agree" class="text-light mb-0">
            Saya menyetujui Syarat & Ketentuan serta Kebijakan Privasi Augusta Hotels.
        </label>
    </div>
</div>

<!-- ✅ SOLUSI BARU: Tombol TANPA form attribute, langsung submit -->
<div class="d-grid gap-3 d-md-flex mt-4">
    <button type="submit" class="btn btn-primary btn-lg flex-fill py-3 fw-bold"
        style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); border: none; border-radius: 10px;">
        <i class="bi bi-check-circle me-2"></i>Lanjutkan Pembayaran
    </button>
    <a href="{{ route('pelanggan.kamar') }}" class="btn btn-outline-light btn-lg py-3"
        style="border-radius: 10px;">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<script>
function validateForm() {
    const checkbox = document.getElementById('agree');
    if (!checkbox.checked) {
        alert('Anda harus menyetujui Syarat & Ketentuan terlebih dahulu!');
        return false;
    }
    return true;
}
</script>
