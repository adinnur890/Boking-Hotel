@extends('layouts.app')

@section('title', 'Detail Reservasi')

@section('content')
<div class="container-fluid">
    <div class="detail-header">
        <div>
            <h2 class="mb-2"><i class="fas fa-file-invoice me-2"></i>Detail Reservasi</h2>
            <div class="booking-code">
                <i class="fas fa-barcode me-2"></i>
                <span>{{ $reservasi->kode_booking }}</span>
            </div>
        </div>
        <a href="{{ route('resepsionis.dashboard') }}" class="btn-back">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="info-card">
                <div class="info-card-header header-primary">
                    <i class="fas fa-info-circle me-2"></i>Informasi Reservasi
                </div>
                <div class="info-card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-barcode me-2"></i>Kode Booking</label>
                                <p>{{ $reservasi->kode_booking }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-check-circle me-2"></i>Status</label>
                                <p>
                                    <span class="status-badge-detail status-{{ $reservasi->status == 'paid' ? 'paid' : ($reservasi->status == 'unpaid' ? 'unpaid' : 'cancel') }}">
                                        {{ $reservasi->status == 'paid' ? 'LUNAS' : ($reservasi->status == 'unpaid' ? 'BELUM BAYAR' : 'BATAL') }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-calendar-check me-2"></i>Tanggal Check-in</label>
                                <p>{{ $reservasi->tgl_checkin_formatted }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-calendar-times me-2"></i>Tanggal Check-out</label>
                                <p>{{ $reservasi->tgl_checkout_formatted }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-moon me-2"></i>Jumlah Malam</label>
                                <p>{{ $reservasi->jumlah_malam }} malam</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-users me-2"></i>Jumlah Tamu</label>
                                <p>{{ $reservasi->jumlah_tamu }} orang ({{ $reservasi->jumlah_dewasa }} dewasa, {{ $reservasi->jumlah_anak }} anak)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="info-card">
                <div class="info-card-header header-info">
                    <i class="fas fa-user me-2"></i>Informasi Tamu
                </div>
                <div class="info-card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-user-circle me-2"></i>Nama Lengkap</label>
                                <p>{{ $reservasi->nama_pemesan }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-envelope me-2"></i>Email</label>
                                <p>{{ $reservasi->email_pemesan }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-phone me-2"></i>No. Telepon</label>
                                <p>{{ $reservasi->no_telepon_pemesan }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-id-card me-2"></i>No. KTP</label>
                                <p>{{ $reservasi->no_ktp ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="info-card">
                <div class="info-card-header header-success">
                    <i class="fas fa-bed me-2"></i>Informasi Kamar
                </div>
                <div class="info-card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-door-open me-2"></i>No. Kamar</label>
                                <p>{{ $reservasi->kamar->no_kamar ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-hotel me-2"></i>Tipe Kamar</label>
                                <p>{{ $reservasi->kamar->tipeKamar->nama ?? 'Standard' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-money-bill-wave me-2"></i>Harga per Malam</label>
                                <p>Rp {{ number_format($reservasi->kamar->harga ?? 0, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-info-circle me-2"></i>Status Kamar</label>
                                <p>
                                    @php
                                        $statusKamar = $reservasi->kamar->status ?? 'tersedia';
                                        $statusText = match($statusKamar) {
                                            'tersedia' => 'TERSEDIA',
                                            'terisi' => 'TERISI',
                                            'dipesan' => 'DIPESAN',
                                            'maintenance' => 'MAINTENANCE',
                                            default => strtoupper($statusKamar)
                                        };
                                        $statusClass = match($statusKamar) {
                                            'tersedia' => 'status-available',
                                            'terisi' => 'status-occupied',
                                            'dipesan' => 'status-booked',
                                            'maintenance' => 'status-maintenance',
                                            default => 'status-maintenance'
                                        };
                                    @endphp
                                    <span class="room-status-badge {{ $statusClass }}">
                                        {{ $statusText }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="payment-card">
                <div class="payment-card-header">
                    <i class="fas fa-money-bill-wave me-2"></i>Rincian Pembayaran
                </div>
                <div class="payment-card-body">
                    <div class="payment-item">
                        <span>Subtotal</span>
                        <strong>Rp {{ number_format($reservasi->subtotal, 0, ',', '.') }}</strong>
                    </div>
                    <div class="payment-item">
                        <span>Pajak (10%)</span>
                        <strong>Rp {{ number_format($reservasi->pajak, 0, ',', '.') }}</strong>
                    </div>
                    <div class="payment-item">
                        <span>Biaya Admin (2%)</span>
                        <strong>Rp {{ number_format($reservasi->biaya_admin, 0, ',', '.') }}</strong>
                    </div>
                    <div class="payment-divider"></div>
                    <div class="payment-total">
                        <span>Total</span>
                        <strong>Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</strong>
                    </div>
                    <div class="payment-item payment-paid">
                        <span>DP Dibayar</span>
                        <strong>Rp {{ number_format($reservasi->dp_dibayar, 0, ',', '.') }}</strong>
                    </div>
                    <div class="payment-item payment-remaining">
                        <span>Sisa Pembayaran</span>
                        <strong>Rp {{ number_format($reservasi->sisa_pembayaran, 0, ',', '.') }}</strong>
                    </div>
                    <div class="payment-divider"></div>
                    <div class="payment-method">
                        <label><i class="fas fa-credit-card me-2"></i>Metode Pembayaran</label>
                        <p>{{ strtoupper($reservasi->metode_pembayaran ?? 'CASH') }}</p>
                    </div>
                </div>
            </div>

            @if($reservasi->permintaan_khusus || $reservasi->catatan_tambahan)
            <div class="notes-card">
                <div class="notes-card-header">
                    <i class="fas fa-sticky-note me-2"></i>Catatan
                </div>
                <div class="notes-card-body">
                    @if($reservasi->permintaan_khusus)
                    <div class="note-item">
                        <label><i class="fas fa-star me-2"></i>Permintaan Khusus</label>
                        <p>{{ $reservasi->permintaan_khusus }}</p>
                    </div>
                    @endif
                    @if($reservasi->catatan_tambahan)
                    <div class="note-item">
                        <label><i class="fas fa-comment me-2"></i>Catatan Tambahan</label>
                        <p>{{ $reservasi->catatan_tambahan }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <div class="action-card">
                <div class="action-card-header">
                    <i class="fas fa-cog me-2"></i>Aksi
                </div>
                <div class="action-card-body">
                    <div class="d-grid gap-2">
                        @php
                            $existingCheckout = \DB::table('checkouts')->where('id_reservasi', $reservasi->id)->first();
                            $existingCheckin = \DB::table('checkins')->where('id_reservasi', $reservasi->id)->first();
                        @endphp
                        
                        @if($reservasi->status == 'unpaid')
                        <button class="btn btn-success" onclick="alert('Fitur konfirmasi pembayaran')">
                            <i class="fas fa-check me-2"></i>Konfirmasi Pembayaran
                        </button>
                        @endif
                        
                        @if($existingCheckout)
                        <div class="alert alert-success mb-2">
                            <i class="fas fa-check-circle"></i> <strong>Sudah Check-out</strong><br>
                            <small>Tanggal: {{ $existingCheckout->tgl_checkout }}<br>
                            Total: Rp {{ number_format($existingCheckout->total_bill, 0, ',', '.') }}</small>
                        </div>
                        @elseif($existingCheckin)
                        <a href="{{ route('resepsionis.reservasi.checkout.form', $reservasi->id) }}" class="btn btn-info btn-lg">
                            <i class="fas fa-sign-out-alt me-2"></i>Check-out
                        </a>
                        @elseif($reservasi->status == 'paid' || $reservasi->status == 'unpaid')
                        <a href="{{ route('resepsionis.reservasi.checkin.form', $reservasi->id) }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-sign-in-alt me-2"></i>Check-in
                        </a>
                        @endif

                        <a href="{{ route('resepsionis.reservasi.edit', $reservasi->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit Reservasi
                        </a>

                        <form action="{{ route('resepsionis.reservasi.destroy', $reservasi->id) }}" method="POST" onsubmit="return confirm('Yakin hapus reservasi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-trash me-2"></i>Hapus Reservasi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Header */
.detail-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 16px;
    color: white;
}
.booking-code {
    background: rgba(255,255,255,0.2);
    padding: 8px 16px;
    border-radius: 8px;
    display: inline-block;
    margin-top: 8px;
    font-weight: 600;
}
.btn-back {
    background: rgba(255,255,255,0.2);
    color: white;
    padding: 10px 20px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
}
.btn-back:hover {
    background: rgba(255,255,255,0.3);
    color: white;
    transform: translateY(-2px);
}

/* Info Cards */
.info-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    overflow: hidden;
    margin-bottom: 1.5rem;
}
.info-card-header {
    padding: 1.25rem 1.5rem;
    font-weight: 600;
    font-size: 1.1rem;
    color: white;
}
.header-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.header-info {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}
.header-success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}
.info-card-body {
    padding: 1.5rem;
}
.info-item {
    margin-bottom: 0.5rem;
}
.info-item label {
    display: block;
    font-size: 0.85rem;
    color: #6c757d;
    margin-bottom: 0.25rem;
    font-weight: 500;
}
.info-item p {
    font-size: 1rem;
    font-weight: 600;
    color: #2d3748;
    margin: 0;
}

/* Status Badges */
.status-badge-detail {
    padding: 8px 20px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: inline-block;
}
.status-paid {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
}
.status-unpaid {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    color: white;
}
.status-cancel {
    background: #6c757d;
    color: white;
}
.room-status-badge {
    padding: 6px 16px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.8rem;
    display: inline-block;
}
.status-available {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
}
.status-occupied {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
}
.status-booked {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    color: white;
}
.status-maintenance {
    background: #6c757d;
    color: white;
}

/* Payment Card */
.payment-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    overflow: hidden;
    margin-bottom: 1.5rem;
}
.payment-card-header {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    color: white;
    padding: 1.25rem 1.5rem;
    font-weight: 600;
    font-size: 1.1rem;
}
.payment-card-body {
    padding: 1.5rem;
}
.payment-item {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem 0;
    border-bottom: 1px solid #f0f0f0;
}
.payment-item span {
    color: #6c757d;
}
.payment-item strong {
    color: #2d3748;
}
.payment-divider {
    height: 2px;
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    margin: 1rem 0;
}
.payment-total {
    display: flex;
    justify-content: space-between;
    padding: 1rem 0;
    font-size: 1.25rem;
}
.payment-total span {
    font-weight: 700;
    color: #2d3748;
}
.payment-total strong {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 700;
}
.payment-paid strong {
    color: #11998e;
}
.payment-remaining strong {
    color: #f5576c;
}
.payment-method {
    margin-top: 1rem;
    padding-top: 1rem;
}
.payment-method label {
    display: block;
    font-size: 0.85rem;
    color: #6c757d;
    margin-bottom: 0.5rem;
    font-weight: 500;
}
.payment-method p {
    font-weight: 600;
    color: #2d3748;
    margin: 0;
}

/* Notes Card */
.notes-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    overflow: hidden;
    margin-bottom: 1.5rem;
}
.notes-card-header {
    background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
    color: #2d3748;
    padding: 1.25rem 1.5rem;
    font-weight: 600;
    font-size: 1.1rem;
}
.notes-card-body {
    padding: 1.5rem;
}
.note-item {
    margin-bottom: 1rem;
}
.note-item:last-child {
    margin-bottom: 0;
}
.note-item label {
    display: block;
    font-size: 0.85rem;
    color: #6c757d;
    margin-bottom: 0.5rem;
    font-weight: 500;
}
.note-item p {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
    margin: 0;
    color: #2d3748;
}

/* Action Card */
.action-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    overflow: hidden;
}
.action-card-header {
    background: linear-gradient(135deg, #2d3748 0%, #4a5568 100%);
    color: white;
    padding: 1.25rem 1.5rem;
    font-weight: 600;
    font-size: 1.1rem;
}
.action-card-body {
    padding: 1.5rem;
}
.action-card-body .d-grid {
    gap: 0.75rem;
}
.action-card-body .btn {
    border-radius: 10px;
    padding: 0.75rem 1rem;
    font-weight: 600;
    transition: all 0.3s;
}
.action-card-body .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.action-card-body .alert {
    border-radius: 10px;
    border: none;
}

/* Animations */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.info-card, .payment-card, .notes-card, .action-card {
    animation: slideIn 0.5s ease forwards;
}
</style>
@endsection
