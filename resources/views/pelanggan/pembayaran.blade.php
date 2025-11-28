@extends('layouts.pelanggan')

@section('title', 'Pembayaran - Augusta Hotels')

@section('content')
<div class="container py-5">
    <div class="content-wrapper mx-auto" style="max-width: 900px;">

        {{-- Step Progress --}}
        <div class="mb-4">
            <h4 class="fw-bold text-dark mb-3">Pembayaran Reservasi</h4>
            <div class="d-flex justify-content-around align-items-center">
                <div class="step text-center completed">
                    <i class="fas fa-search fa-lg text-success mb-2"></i>
                    <div>Pilih Kamar</div>
                </div>
                <div class="step text-center completed">
                    <i class="fas fa-user fa-lg text-success mb-2"></i>
                    <div>Data Tamu</div>
                </div>
                <div class="step text-center completed">
                    <i class="fas fa-check-circle fa-lg text-success mb-2"></i>
                    <div>Konfirmasi</div>
                </div>
                <div class="step text-center active">
                    <i class="fas fa-credit-card fa-lg text-primary mb-2"></i>
                    <div>Pembayaran</div>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- Metode Pembayaran --}}
            <div class="col-md-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-primary text-white fw-semibold">
                        <i class="fas fa-wallet me-2"></i> Pilih Metode Pembayaran
                    </div>
                    <div class="card-body">
                        <form action="{{ route('pelanggan.pembayaran.store', $reservasi->id) }}" method="POST" id="paymentForm" enctype="multipart/form-data">
                            @csrf

                            {{-- Transfer Bank --}}
                            <div class="payment-method mb-4">
                                <h6 class="fw-bold mb-3">Transfer Bank</h6>
                                <div class="row g-3">
                                    @foreach (['bca' => 'BCA', 'bni' => 'BNI', 'bri' => 'BRI', 'mandiri' => 'Mandiri'] as $key => $bank)
                                        <div class="col-md-6">
                                            <div class="form-check card-option">
                                                <input class="form-check-input" type="radio" name="metode_pembayaran" id="{{ $key }}" value="{{ $key }}" {{ $loop->first ? 'checked' : '' }}>
                                                <label class="form-check-label w-100" for="{{ $key }}">
                                                    <div class="card border p-3">
                                                        <div class="d-flex align-items-center">
                                                            <div class="bank-logo me-3" style="width: 30px; height: 30px; background: #0d6efd; color: white; display: flex; align-items: center; justify-content: center; border-radius: 4px; font-weight: bold; font-size: 12px;">
                                                                {{ strtoupper($key) }}
                                                            </div>
                                                            <div>
                                                                <strong>{{ $bank }}</strong>
                                                                <p class="small mb-0">Transfer ke Bank {{ $bank }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- E-Wallet --}}
                            <div class="payment-method mb-4">
                                <h6 class="fw-bold mb-3">E-Wallet</h6>
                                <div class="row g-3">
                                    @foreach ([
                                        'gopay' => ['name' => 'Gopay', 'color' => '#00aa13'],
                                        'ovo' => ['name' => 'OVO', 'color' => '#4c03ab']
                                    ] as $key => $wallet)
                                        <div class="col-md-6">
                                            <div class="form-check card-option">
                                                <input class="form-check-input" type="radio" name="metode_pembayaran" id="{{ $key }}" value="{{ $key }}">
                                                <label class="form-check-label w-100" for="{{ $key }}">
                                                    <div class="card border p-3">
                                                        <div class="d-flex align-items-center">
                                                            <div class="bank-logo me-3" style="width: 30px; height: 30px; background: {{ $wallet['color'] }}; color: white; display: flex; align-items: center; justify-content: center; border-radius: 4px; font-weight: bold; font-size: 10px;">
                                                                {{ strtoupper($key) }}
                                                            </div>
                                                            <div>
                                                                <strong>{{ $wallet['name'] }}</strong>
                                                                <p class="small mb-0">Bayar dengan {{ $wallet['name'] }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- QRIS --}}
                            <div class="payment-method mb-4">
                                <h6 class="fw-bold mb-3">QRIS</h6>
                                <div class="form-check card-option">
                                    <input class="form-check-input" type="radio" name="metode_pembayaran" id="qris" value="qris">
                                    <label class="form-check-label w-100" for="qris">
                                        <div class="card border p-3">
                                            <div class="d-flex align-items-center">
                                                <div class="bank-logo me-3" style="width: 30px; height: 30px; background: #000; color: white; display: flex; align-items: center; justify-content: center; border-radius: 4px; font-weight: bold; font-size: 10px;">
                                                    QRIS
                                                </div>
                                                <div>
                                                    <strong>QRIS</strong>
                                                    <p class="small mb-0">Scan QR Code untuk pembayaran</p>
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            {{-- Info Transfer --}}
                            <div class="mb-4" id="transferInfo" style="display: none;">
                                <div class="alert alert-info">
                                    <h6 class="fw-bold mb-2">Informasi Transfer:</h6>
                                    <ul class="mb-0 ps-3 small">
                                        <li>BCA - 1234567890 (PT Augusta Hotels)</li>
                                        <li>BNI - 0987654321 (PT Augusta Hotels)</li>
                                        <li>BRI - 5678901234 (PT Augusta Hotels)</li>
                                        <li>Mandiri - 1112223333 (PT Augusta Hotels)</li>
                                    </ul>
                                </div>
                            </div>

                            {{-- Upload Bukti Pembayaran --}}
                            <div class="mb-4">
                                <h6 class="fw-bold mb-3">Upload Bukti Pembayaran</h6>
                                <input type="file" name="bukti_pembayaran" class="form-control @error('bukti_pembayaran') is-invalid @enderror" accept="image/*">
                                <small class="text-muted">Format: JPG/PNG, maks 2MB</small>
                                @error('bukti_pembayaran')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <div id="transferFields" style="display: none;" class="mt-3">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Pengirim</label>
                                        <input type="text" class="form-control" name="nama_pengirim" placeholder="Nama sesuai rekening pengirim">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Bank Pengirim</label>
                                        <input type="text" class="form-control" name="bank_pengirim" placeholder="Nama bank pengirim">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nomor Rekening</label>
                                        <input type="text" class="form-control" name="nomor_rekening" placeholder="Nomor rekening pengirim">
                                    </div>
                                </div>
                            </div>

                            {{-- Submit --}}
                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg fw-semibold py-3" id="submitBtn">
                                    <i class="fas fa-lock me-2"></i> Bayar Sekarang - Rp {{ number_format($totalVal, 0, ',', '.') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Ringkasan --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                    <div class="card-header bg-white fw-semibold">
                        <i class="fas fa-receipt me-2 text-primary"></i> Ringkasan Pembayaran
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><strong>Kode Booking:</strong> <span class="badge bg-info">{{ $reservasi->kode_booking ?? '-' }}</span></p>
                        <p class="mb-2"><strong>Kamar:</strong> {{ $reservasi->kamar->nama_kamar ?? 'N/A' }}</p>

                        @php
                            $checkin = \Carbon\Carbon::parse($reservasi->tgl_checkin);
                            $checkout = \Carbon\Carbon::parse($reservasi->tgl_checkout);
                            $days = $checkout->diffInDays($checkin);
                            if ($days < 1) $days = 1;

                            // Normalisasi harga: gunakan nilai yang tersimpan bila ada, fallback ke perhitungan
                            $calculatedSubtotal = ($reservasi->kamar->harga ?? 0) * $days;
                            $subtotalVal = isset($reservasi->subtotal) ? (float)$reservasi->subtotal : $calculatedSubtotal;
                            $pajakVal = isset($reservasi->pajak) ? (float)$reservasi->pajak : ($subtotalVal * 0.10);
                            $biayaAdminVal = isset($reservasi->biaya_admin) ? (float)$reservasi->biaya_admin : ($subtotalVal * 0.02);
                            $totalVal = isset($reservasi->total_harga) ? (float)$reservasi->total_harga : ($subtotalVal + $pajakVal + $biayaAdminVal);
                        @endphp

                        <p class="mb-2"><strong>Periode:</strong> {{ $days }} Malam</p>
                        <p class="mb-2"><strong>Check-in:</strong> {{ $checkin->format('d M Y') }}</p>
                        <p class="mb-2"><strong>Check-out:</strong> {{ $checkout->format('d M Y') }}</p>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>Rp {{ number_format($subtotalVal, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>Pajak (10%):</span>
                            <span>+ Rp {{ number_format($pajakVal, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 text-warning">
                            <span>Biaya Admin (2%):</span>
                            <span>+ Rp {{ number_format($biayaAdminVal, 0, ',', '.') }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong class="text-primary">Rp {{ number_format($totalVal, 0, ',', '.') }}</strong>
                        </div>

                        <div class="alert alert-info small mb-0">
                            <i class="fas fa-info-circle me-1"></i>
                            Pembayaran akan diverifikasi dalam 1x24 jam.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- === STYLE === --}}
<style>
.step {
    flex: 1;
    padding: 10px;
    position: relative;
}
.step.active div { color: #007bff; font-weight: 600; }
.step.completed div { color: #198754; font-weight: 600; }
.step:not(.active):not(.completed) div { color: #6c757d; }
.step:not(:last-child)::after {
    content: '';
    position: absolute;
    top: 25px;
    right: -50%;
    width: 100%;
    height: 2px;
    background: #dee2e6;
    z-index: -1;
}
.step.completed:not(:last-child)::after { background: #198754; }
.card-option .card { transition: all 0.3s ease; cursor: pointer; }
.card-option:hover .card { border-color: #007bff; }
.bank-logo { font-size: 10px !important; }
.sticky-top { position: sticky; z-index: 10; }
</style>

{{-- === SCRIPT === --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('paymentForm');
    const submitBtn = document.getElementById('submitBtn');
    const transferInfo = document.getElementById('transferInfo');
    const transferFields = document.getElementById('transferFields');
    const buktiBayar = document.querySelector('input[name="bukti_pembayaran"]');

    const bankMethods = ['bca', 'bni', 'bri', 'mandiri'];

    document.querySelectorAll('input[name="metode_pembayaran"]').forEach(radio => {
        radio.addEventListener('change', function() {
            if (bankMethods.includes(this.value)) {
                transferInfo.style.display = 'block';
                transferFields.style.display = 'block';
            } else {
                transferInfo.style.display = 'none';
                transferFields.style.display = 'none';
            }
        });
    });

    document.querySelector('input[name="metode_pembayaran"]:checked').dispatchEvent(new Event('change'));

    form.addEventListener('submit', function(e) {
        const metode = document.querySelector('input[name="metode_pembayaran"]:checked')?.value;
        if (!metode) {
            e.preventDefault();
            alert('Pilih metode pembayaran terlebih dahulu!');
            return false;
        }

        if (bankMethods.includes(metode)) {
            const nama = document.querySelector('input[name="nama_pengirim"]').value;
            const bank = document.querySelector('input[name="bank_pengirim"]').value;
            if (!buktiBayar.value || !nama || !bank) {
                e.preventDefault();
                alert('Lengkapi data transfer dan upload bukti pembayaran!');
                return false;
            }
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Memproses Pembayaran...';
    });
});
</script>
@endsection
