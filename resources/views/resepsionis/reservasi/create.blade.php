@extends('layouts.app')

@section('title', 'Check-in Manual / Buat Reservasi')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Check-in Manual / Buat Reservasi</h2>
            <p class="text-muted mb-0">Form untuk tamu walk-in atau reservasi baru</p>
        </div>
        <a href="{{ route('resepsionis.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('resepsionis.reservasi.store') }}" method="POST" id="reservasiForm">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Tamu <span class="text-danger">*</span></label>
                        <input type="text" name="nama_pemesan" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email_pemesan" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="no_telepon_pemesan" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. KTP</label>
                        <input type="text" name="no_ktp" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pilih Kamar <span class="text-danger">*</span></label>
                        <select name="id_kamar" class="form-select" required>
                            <option value="">-- Pilih Kamar --</option>
                            @foreach($kamars ?? [] as $kamar)
                                <option value="{{ $kamar->id }}">
                                    {{ $kamar->no_kamar }} - {{ $kamar->tipeKamar->nama ?? 'Standard' }} (Rp {{ number_format($kamar->harga, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah Tamu <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_tamu" class="form-control" min="1" value="1" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Check-in <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_checkin" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Check-out <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_checkout" class="form-control" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah Dewasa</label>
                        <input type="number" name="jumlah_dewasa" class="form-control" min="1" value="1">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah Anak</label>
                        <input type="number" name="jumlah_anak" class="form-control" min="0" value="0">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">DP Dibayar</label>
                        <input type="number" name="dp_dibayar" class="form-control" min="0" value="0">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-select">
                            <option value="cash">Cash</option>
                            <option value="transfer">Transfer</option>
                            <option value="debit">Debit Card</option>
                            <option value="credit">Credit Card</option>
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Permintaan Khusus</label>
                        <textarea name="permintaan_khusus" class="form-control" rows="2" placeholder="Contoh: Extra bed, late check-out"></textarea>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Catatan Tambahan</label>
                        <textarea name="catatan_tambahan" class="form-control" rows="2" placeholder="Catatan internal untuk resepsionis"></textarea>
                    </div>

                    <div class="col-12 mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="langsung_checkin" class="form-check-input" id="langsung_checkin" value="1">
                            <label class="form-check-label" for="langsung_checkin">
                                Langsung Check-in (Walk-in Guest)
                            </label>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Simpan Reservasi
                    </button>
                    <a href="{{ route('resepsionis.dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
}

/* Card Glassmorphism */
.card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 24px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}
.card-body {
    padding: 2.5rem;
}

/* Form Elements */
.form-label {
    font-weight: 700;
    color: #1a202c;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
}
.form-control, .form-select {
    border-radius: 12px;
    border: 2px solid #e2e8f0;
    padding: 0.875rem 1.25rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    font-size: 0.95rem;
    background: white;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}
.form-control:focus, .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15), 0 4px 12px rgba(102, 126, 234, 0.2);
    transform: translateY(-2px) scale(1.01);
    background: #fff;
}
.form-control::placeholder {
    color: #a0aec0;
    font-style: italic;
}
textarea.form-control {
    resize: vertical;
    min-height: 90px;
}

/* Buttons */
.btn {
    border-radius: 12px;
    padding: 0.875rem 2rem;
    font-weight: 700;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: none;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 0.9rem;
    position: relative;
    overflow: hidden;
}
.btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}
.btn:hover::before {
    width: 300px;
    height: 300px;
}
.btn:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
}
.btn-success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    box-shadow: 0 4px 15px rgba(17, 153, 142, 0.4);
}
.btn-success:hover {
    box-shadow: 0 12px 24px rgba(17, 153, 142, 0.5);
}
.btn-secondary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}
.btn-secondary:hover {
    box-shadow: 0 12px 24px rgba(102, 126, 234, 0.5);
}

/* Checkbox */
.form-check {
    padding: 1.25rem;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    border-radius: 12px;
    border: 2px dashed rgba(102, 126, 234, 0.3);
    transition: all 0.3s ease;
}
.form-check:hover {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.15) 0%, rgba(118, 75, 162, 0.15) 100%);
    border-color: rgba(102, 126, 234, 0.5);
    transform: scale(1.01);
}
.form-check-input {
    width: 1.5em;
    height: 1.5em;
    margin-top: 0;
    cursor: pointer;
    border: 2px solid #667eea;
    transition: all 0.3s ease;
}
.form-check-input:checked {
    background-color: #667eea;
    border-color: #667eea;
    box-shadow: 0 0 10px rgba(102, 126, 234, 0.5);
}
.form-check-label {
    font-weight: 600;
    cursor: pointer;
    user-select: none;
    color: #1a202c;
    font-size: 1rem;
}

/* Required Star */
.text-danger {
    color: #f56565 !important;
    font-weight: 700;
    animation: pulse 2s infinite;
}

/* Alert */
.alert {
    border-radius: 16px;
    border: none;
    padding: 1.25rem 1.5rem;
    backdrop-filter: blur(10px);
}
.alert-danger {
    background: rgba(245, 101, 101, 0.15);
    color: #c53030;
    border: 1px solid rgba(245, 101, 101, 0.3);
}
.alert-success {
    background: rgba(56, 239, 125, 0.15);
    color: #22543d;
    border: 1px solid rgba(56, 239, 125, 0.3);
}

/* Row Animation */
.row > div {
    animation: slideUp 0.6s ease-out backwards;
}
.row > div:nth-child(1) { animation-delay: 0.05s; }
.row > div:nth-child(2) { animation-delay: 0.1s; }
.row > div:nth-child(3) { animation-delay: 0.15s; }
.row > div:nth-child(4) { animation-delay: 0.2s; }
.row > div:nth-child(5) { animation-delay: 0.25s; }
.row > div:nth-child(6) { animation-delay: 0.3s; }
.row > div:nth-child(7) { animation-delay: 0.35s; }
.row > div:nth-child(8) { animation-delay: 0.4s; }
.row > div:nth-child(9) { animation-delay: 0.45s; }
.row > div:nth-child(10) { animation-delay: 0.5s; }

/* Animations */
@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}
.card {
    animation: slideUp 0.8s ease;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('reservasiForm');
    
    form.addEventListener('submit', function(e) {
        console.log('Form submitted!');
        console.log('Action:', this.action);
        console.log('Method:', this.method);
        
        const nama = document.querySelector('[name="nama_pemesan"]').value;
        const email = document.querySelector('[name="email_pemesan"]').value;
        const telepon = document.querySelector('[name="no_telepon_pemesan"]').value;
        const kamar = document.querySelector('[name="id_kamar"]').value;
        
        console.log('Data:', {nama, email, telepon, kamar});
        
        if (!nama || !email || !telepon || !kamar) {
            e.preventDefault();
            alert('Mohon lengkapi semua field yang wajib diisi!');
            return false;
        }
    });
});
</script>
@endsection
