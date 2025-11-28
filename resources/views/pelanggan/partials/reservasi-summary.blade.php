<div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
    <div class="card-header bg-primary text-white py-3">
        <h5 class="mb-0 fw-bold">
            <i class="fas fa-receipt me-2"></i> Summary Reservasi
        </h5>
    </div>

    <div class="card-body">
        {{-- Kamar Info --}}
        @if(isset($kamar) && $kamar)
            <div class="mb-4">
                <div class="d-flex align-items-center mb-2">
                    <div class="bg-primary rounded p-2 me-3">
                        <i class="fas fa-door-open text-white" style="font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 fw-bold" id="summary-kamar-nama">
                            {{ $kamar->nama_kamar ?? $kamar->nama ?? 'Nama Kamar' }}
                        </h6>
                        <span class="badge bg-success">
                            <i class="fas fa-check me-1"></i>Tersedia
                        </span>
                        <p class="text-muted small mb-0 mt-1">
                            {{ $kamar->tipeKamar->nama_tipe ?? 'Standard Room' }}
                        </p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Detail Reservasi --}}
        <div class="reservation-details">
            <h6 class="fw-semibold mb-3 text-muted border-bottom pb-2">DETAIL PESANAN</h6>

            <div class="space-y-3">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted">Durasi Menginap:</span>
                    <span class="fw-semibold" id="summary-durasi">
                        {{ isset($days) && $days > 0 ? $days . ' Malam' : '1 Malam' }}
                    </span>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted">Check-in:</span>
                    <span class="fw-semibold" id="summary-checkin">
                        {{ isset($checkin) ? \Carbon\Carbon::parse($checkin)->format('d M Y') : date('d M Y') }}
                    </span>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted">Check-out:</span>
                    <span class="fw-semibold" id="summary-checkout">
                        {{ isset($checkout) ? \Carbon\Carbon::parse($checkout)->format('d M Y') : date('d M Y', strtotime('+1 day')) }}
                    </span>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted">Dewasa:</span>
                    <span class="fw-semibold" id="summary-dewasa">{{ $dewasa ?? 2 }} orang</span>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted">Anak:</span>
                    <span class="fw-semibold" id="summary-anak">{{ $anak ?? 0 }} orang</span>
                </div>
            </div>
        </div>

        {{-- Harga Breakdown --}}
        <div class="price-breakdown mt-4 pt-4 border-top">
            <h6 class="fw-semibold mb-3 text-muted border-bottom pb-2">RINCIAN HARGA</h6>
            <div class="space-y-2">
                @if(isset($kamar))
                    <div class="d-flex justify-content-between">
                        <span class="text-muted" id="summary-detail-kamar">
                            {{ $kamar->nama_kamar ?? $kamar->nama ?? 'Kamar' }} ×
                            <span id="summary-nights">{{ isset($days) && $days > 0 ? $days : 1 }}</span> malam
                        </span>
                        <span id="summary-harga-kamar">
                            Rp {{ number_format($kamar->harga * ($days ?? 1), 0, ',', '.') }}
                        </span>
                    </div>
                @endif

                <div class="d-flex justify-content-between">
                    <span class="text-muted">Subtotal</span>
                    <span>Rp {{ number_format($kamar->harga * ($days ?? 1), 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Pajak (10%)</span>
                    <span class="text-danger">Rp {{ number_format($pajak ?? (($kamar->harga * ($days ?? 1)) * 0.10), 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Biaya Admin (2%)</span>
                    <span class="text-warning">Rp {{ number_format($biaya_admin ?? (($kamar->harga * ($days ?? 1)) * 0.02), 0, ',', '.') }}</span>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                    <span class="fw-bold text-dark">Total Pembayaran:</span>
                    <span class="fw-bold text-primary fs-5" id="summary-total">
                        Rp {{ number_format(($total ?? (($kamar->harga * ($days ?? 1)) + ($pajak ?? 0))), 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Info Tambahan --}}
        <div class="mt-4 p-3 bg-light rounded">
            <div class="d-flex align-items-start">
                <i class="fas fa-info-circle text-primary mt-1 me-2"></i>
                <small class="text-muted">
                    Summary akan update otomatis ketika mengubah data tamu atau tanggal.
                </small>
            </div>
        </div>
    </div>
</div>
