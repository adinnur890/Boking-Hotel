<div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
    <div class="card-header bg-primary text-white py-3">
        <h5 class="mb-0 fw-bold">
            <i class="fas fa-receipt me-2"></i> Summary Reservasi
        </h5>
    </div>

    <div class="card-body">
        {{-- Kamar Info --}}
        @if(isset($reservasi) && $reservasi)
            @php
                $kamarGambar = $reservasi->kamar->gambar ?? null;
                $defaultImage = 'https://via.placeholder.com/150';
                $imgSrc = $defaultImage;
                if ($kamarGambar && \Illuminate\Support\Facades\Storage::disk('public')->exists($kamarGambar)) {
                    $imgSrc = \Illuminate\Support\Facades\Storage::url($kamarGambar);
                }
            @endphp
            <div class="mb-4">
                <div class="d-flex align-items-center mb-2">
                    <img src="{{ $imgSrc }}" alt="Room Image" class="rounded me-3" style="width: 80px; height: 80px; object-fit: cover;">
                    <div>
                        <h6 class="mb-1 fw-bold">{{ $reservasi->kamar->nama_kamar ?? $reservasi->kamar->tipe_kamar }}</h6>
                        <span class="badge bg-success">
                            <i class="fas fa-check me-1"></i>Dipesan
                        </span>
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
                    <span class="fw-semibold">{{ $durasi }} Malam</span>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted">Check-in:</span>
                    <span class="fw-semibold">{{ $reservasi->tgl_checkin->format('d M Y') }}</span>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted">Check-out:</span>
                    <span class="fw-semibold">{{ $reservasi->tgl_checkout->format('d M Y') }}</span>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted">Dewasa:</span>
                    <span class="fw-semibold">{{ $reservasi->jumlah_dewasa }} orang</span>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-muted">Anak:</span>
                    <span class="fw-semibold">{{ $reservasi->jumlah_anak }} orang</span>
                </div>
            </div>
        </div>

        {{-- Harga Breakdown --}}
        <div class="price-breakdown mt-4 pt-4 border-top">
            <h6 class="fw-semibold mb-3 text-muted border-bottom pb-2">RINCIAN HARGA</h6>

            <div class="space-y-2">
                <div class="d-flex justify-content-between">
                    <span class="text-muted">
                        {{ $reservasi->kamar->nama_kamar ?? $reservasi->kamar->tipe_kamar }} × {{ $durasi }} malam
                    </span>
                    <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>

                <div class="d-flex justify-content-between">
                    <span class="text-muted">Pajak (10%)</span>
                    <span>Rp {{ number_format($pajak, 0, ',', '.') }}</span>
                </div>

                <div class="d-flex justify-content-between">
                    <span class="text-muted">Biaya Admin</span>
                    <span>Rp {{ number_format($biaya_admin, 0, ',', '.') }}</span>
                </div>

                {{-- Total --}}
                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                    <span class="fw-bold text-dark">Total Pembayaran:</span>
                    <span class="fw-bold text-primary fs-5">
                        Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Info Tambahan --}}
        <div class="mt-4 p-3 bg-light rounded">
            <div class="d-flex align-items-start">
                <i class="fas fa-info-circle text-primary mt-1 me-2"></i>
                <small class="text-muted">
                    Pastikan transfer sesuai nominal total di atas
                </small>
            </div>
        </div>
    </div>
</div>
