@extends('layouts.pelanggan')

@section('title', 'Edit Reservasi - Augusta Hotels')
@section('page-title', 'Edit Reservasi')

@section('content')
<div class="container-fluid py-4 d-flex justify-content-center">
    <div class="content-wrapper w-100" style="max-width: 1000px;">
        {{-- === BREADCRUMB === --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <!-- Dashboard breadcrumb removed for customer -->
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('pelanggan.reservasi.index') }}" class="text-decoration-none">
                        Reservasi Saya
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Edit Reservasi RSV{{ $reservation->id }}
                </li>
            </ol>
        </nav>

        {{-- === HEADER SECTION === --}}
        <div class="row mb-5">
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('pelanggan.reservasi.index') }}" class="btn btn-light btn-icon me-3 rounded-circle">
                            <i class="bi bi-arrow-left"></i>
                        </a>
                        <div>
                            <h1 class="h2 fw-bold text-gray-800 mb-1">Edit Reservasi</h1>
                            <p class="text-gray-600 mb-0">
                                Kode Reservasi:
                                <span class="fw-semibold text-primary badge bg-primary bg-opacity-10 text-primary fs-6">
                                    RSV{{ $reservation->id }}
                                </span>
                            </p>
                        </div>
                    </div>
                    <div class="text-end">
                        @php
                            $statusConfig = [
                                '0' => ['text' => 'Menunggu', 'color' => 'warning', 'icon' => 'clock'],
                                '1' => ['text' => 'Dikonfirmasi', 'color' => 'success', 'icon' => 'check-circle'],
                                '2' => ['text' => 'Dibatalkan', 'color' => 'danger', 'icon' => 'x-circle']
                            ];
                            $status = $statusConfig[$reservation->status] ?? $statusConfig['0'];
                        @endphp
                        <div class="badge bg-{{ $status['color'] }} bg-opacity-10 text-{{ $status['color'] }} border border-{{ $status['color'] }} border-opacity-25 fs-6 px-3 py-2 d-flex align-items-center">
                            <i class="bi bi-{{ $status['icon'] }} me-2"></i>
                            {{ $status['text'] }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- === ALERT MESSAGES === --}}
        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                <strong>Terjadi Kesalahan:</strong>
            </div>
            <ul class="mb-0 mt-2 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <strong>Berhasil!</strong> {{ session('success') }}
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="row">
            {{-- === MAIN FORM SECTION === --}}
            <div class="col-lg-8">
                {{-- === FORM EDIT RESERVASI === --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-gradient-primary text-white py-4 border-0">
                        <div class="d-flex align-items-center">
                            <div class="shrink-0">
                                <div class="bg-white bg-opacity-20 p-3 rounded-circle me-3">
                                    <i class="bi bi-pencil-square fs-4 text-white"></i>
                                </div>
                            </div>
                            <div class="grow">
                                <h4 class="fw-bold mb-1">Ubah Detail Reservasi</h4>
                                <p class="mb-0 opacity-75">Periksa dan ubah informasi reservasi Anda</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        {{-- === INFO KAMAR === --}}
                        @php
                            $kamar = \DB::table('kamars')->find($reservation->id_kamar);
                            $checkin = \Carbon\Carbon::parse($reservation->tgl_checkin);
                            $checkout = \Carbon\Carbon::parse($reservation->tgl_checkout);
                            $durasi = $checkout->diffInDays($checkin);
                            $hargaPerMalam = $kamar->harga_per_malam ?? 0;
                        @endphp

                        <div class="info-card alert border-0 bg-light-info mb-4">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center">
                                        <div class="shrink-0">
                                            <div class="bg-primary bg-opacity-10 p-3 rounded me-3">
                                                <i class="bi bi-door-closed text-primary fs-4"></i>
                                            </div>
                                        </div>
                                        <div class="grow">
                                            <h6 class="fw-bold text-dark mb-1">{{ $kamar->tipe_kamar ?? 'Kamar' }}</h6>
                                            <p class="text-muted mb-0">
                                                <i class="bi bi-hash me-1"></i>No. {{ $kamar->no_kamar ?? '-' }}
                                                •
                                                <i class="bi bi-people me-1 ms-2"></i>Maks. {{ $kamar->kapasitas ?? '-' }} Orang
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <div class="text-nowrap">
                                        <small class="text-muted d-block">Harga per Malam</small>
                                        <strong class="text-primary fs-5">Rp {{ number_format($hargaPerMalam, 0, ',', '.') }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('pelanggan.reservasi.update', $reservation->id) }}" method="POST" id="reservationForm">
                            @csrf
                            @method('PUT')

                            {{-- === TANGGAL CHECK-IN === --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-gray-700 mb-3">
                                    <i class="bi bi-calendar-check text-success me-2"></i> Tanggal Check-in
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-calendar3 text-muted"></i>
                                    </span>
                                    <input type="date"
                                        class="form-control @error('checkin') is-invalid @enderror"
                                        name="checkin"
                                        id="checkin"
                                        value="{{ old('checkin', \Carbon\Carbon::parse($reservation->tgl_checkin)->format('Y-m-d')) }}"
                                        min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}"
                                        required>
                                </div>
                                @error('checkin')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <small class="text-muted mt-1 d-block">
                                    <i class="bi bi-info-circle me-1"></i>Check-in time: 14:00 WIB
                                </small>
                            </div>

                            {{-- === TANGGAL CHECK-OUT === --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-gray-700 mb-3">
                                    <i class="bi bi-calendar-x text-warning me-2"></i> Tanggal Check-out
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-calendar3 text-muted"></i>
                                    </span>
                                    <input type="date"
                                        class="form-control @error('checkout') is-invalid @enderror"
                                        name="checkout"
                                        id="checkout"
                                        value="{{ old('checkout', \Carbon\Carbon::parse($reservation->tgl_checkout)->format('Y-m-d')) }}"
                                        min="{{ \Carbon\Carbon::tomorrow()->format('Y-m-d') }}"
                                        required>
                                </div>
                                @error('checkout')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <small class="text-muted mt-1 d-block">
                                    <i class="bi bi-info-circle me-1"></i>Check-out time: 12:00 WIB
                                </small>
                            </div>

                            {{-- === DURASI & HARGA PREVIEW === --}}
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="card bg-light border-0 h-100">
                                        <div class="card-body text-center py-3">
                                            <small class="text-muted d-block">Durasi Menginap</small>
                                            <strong class="text-primary fs-4" id="durationDisplay">{{ $durasi }} Malam</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card bg-light border-0 h-100">
                                        <div class="card-body text-center py-3">
                                            <small class="text-muted d-block">Total Perkiraan</small>
                                            <strong class="text-success fs-4" id="priceDisplay">Rp {{ number_format($reservation->total_harga, 0, ',', '.') }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- === CATATAN TAMBAHAN === --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-gray-700 mb-3">
                                    <i class="bi bi-chat-dots text-info me-2"></i> Catatan Tambahan
                                    <span class="text-muted fw-normal">(Opsional)</span>
                                </label>
                                <textarea class="form-control @error('catatan_tambahan') is-invalid @enderror"
                                    name="catatan_tambahan"
                                    rows="4"
                                    placeholder="Tuliskan permintaan khusus, kebutuhan aksesibilitas, atau informasi tambahan lainnya...">{{ old('catatan_tambahan', $reservation->catatan_tambahan) }}</textarea>
                                @error('catatan_tambahan')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- === BUTTONS === --}}
                            <div class="d-flex gap-3 justify-content-end mt-4 pt-4 border-top">
                                <a href="{{ route('pelanggan.reservasi.index') }}" class="btn btn-outline-secondary btn-lg px-4 py-2">
                                    <i class="bi bi-x-circle me-2"></i> Batalkan
                                </a>
                                <button type="submit" class="btn btn-primary btn-lg px-4 py-2">
                                    <i class="bi bi-check-circle me-2"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>

                        {{-- === FORM PEMBATALAN RESERVASI === --}}
                        <div class="btn-group">
                            <a href="{{ route('pelanggan.reservasi.show', $reservation->id) }}" class="btn btn-primary" title="Lihat Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                        </div>
                        <div class="btn-group">
                            <form action="{{ route('pelanggan.reservasi.cancel', $reservation->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-danger" title="Batalkan Reservasi">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- === ALERT PENTING === --}}
                <div class="alert alert-warning border-0">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill me-3 fs-4 text-warning"></i>
                        <div>
                            <h6 class="fw-bold mb-2 text-warning">Perhatian Penting</h6>
                            <ul class="mb-0 ps-3">
                                <li>Perubahan tanggal reservasi dapat mempengaruhi total harga secara otomatis</li>
                                <li>Pastikan tanggal check-out selalu setelah tanggal check-in</li>
                                <li>Reservasi yang sudah dikonfirmasi mungkin memerlukan persetujuan ulang dari admin</li>
                                <li>Pembatalan atau perubahan mendadak mungkin dikenakan biaya sesuai kebijakan hotel</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            {{-- === SIDEBAR INFO === --}}
            <div class="col-lg-4">
                {{-- === SUMMARY CARD === --}}
                <div class="card border-0 shadow-sm mb-4 sticky-top" style="top: 20px;">
                    <div class="card-header bg-gradient-primary text-white py-3 border-0">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-receipt me-2"></i> Ringkasan Reservasi
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted">Kode Reservasi</span>
                                <strong class="text-primary">RSV{{ $reservation->id }}</strong>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted">Tipe Kamar</span>
                                <strong>{{ $kamar->tipe_kamar ?? 'Kamar' }}</strong>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted">No. Kamar</span>
                                <strong>{{ $kamar->no_kamar ?? '-' }}</strong>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted">Check-in</span>
                                <strong>{{ \Carbon\Carbon::parse($reservation->tgl_checkin)->format('d M Y') }}</strong>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted">Check-out</span>
                                <strong>{{ \Carbon\Carbon::parse($reservation->tgl_checkout)->format('d M Y') }}</strong>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="text-muted">Durasi</span>
                                <strong>{{ $durasi }} Malam</strong>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center py-3 bg-light">
                                <span class="text-dark fw-bold">Total Harga</span>
                                <strong class="text-success fs-5">Rp {{ number_format($reservation->total_harga, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- === HELP CARD === --}}
                <div class="card border-0 bg-light">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-headset text-primary fs-1"></i>
                        </div>
                        <h6 class="fw-bold mb-2">Butuh Bantuan?</h6>
                        <p class="text-muted small mb-3">
                            Hubungi customer service kami untuk pertanyaan tentang reservasi
                        </p>
                        <a href="tel:+62215501234" class="btn btn-outline-primary btn-sm w-100">
                            <i class="bi bi-telephone me-2"></i> +62 21 550 1234
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 12px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%) !important;
}

.form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
}

.btn-primary {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    border: none;
    border-radius: 8px;
    transition: all 0.3s;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
}

.btn-outline-secondary:hover {
    transform: translateY(-1px);
}

.breadcrumb {
    background: transparent;
    padding: 0;
}

.breadcrumb-item a {
    color: #6c757d;
    transition: color 0.2s;
}

.breadcrumb-item a:hover {
    color: #3b82f6;
}

.info-card {
    border-left: 4px solid #3b82f6;
}

.sticky-top {
    position: sticky;
    z-index: 10;
}

.list-group-item {
    border-color: rgba(0,0,0,0.05);
}

.bg-light-info {
    background-color: rgba(13, 110, 253, 0.05) !important;
    border: 1px solid rgba(13, 110, 253, 0.1) !important;
}

.input-group-text {
    background-color: #f8f9fa;
    border-color: #dee2e6;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .content-wrapper {
        max-width: 100% !important;
    }

    .btn-lg {
        padding: 0.75rem 1.5rem;
        font-size: 0.9rem;
    }

    .sticky-top {
        position: static;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkinInput = document.getElementById('checkin');
    const checkoutInput = document.getElementById('checkout');
    const durationDisplay = document.getElementById('durationDisplay');
    const priceDisplay = document.getElementById('priceDisplay');
    const hargaPerMalam = {{ $hargaPerMalam }};

    // Function to calculate duration and price
    function calculatePrice() {
        if (checkinInput.value && checkoutInput.value) {
            const checkin = new Date(checkinInput.value);
            const checkout = new Date(checkoutInput.value);

            // Calculate duration in days
            const timeDiff = checkout.getTime() - checkin.getTime();
            const duration = Math.ceil(timeDiff / (1000 * 3600 * 24));

            if (duration > 0) {
                durationDisplay.textContent = duration + ' Malam';
                const totalPrice = duration * hargaPerMalam;
                priceDisplay.textContent = 'Rp ' + formatCurrency(totalPrice);
            } else {
                durationDisplay.textContent = '0 Malam';
                priceDisplay.textContent = 'Rp 0';
            }
        }
    }

    // Format currency helper
    function formatCurrency(amount) {
        return amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Set min date for checkout based on checkin
    checkinInput.addEventListener('change', function() {
        if (this.value) {
            const nextDay = new Date(this.value);
            nextDay.setDate(nextDay.getDate() + 1);
            checkoutInput.min = nextDay.toISOString().split('T')[0];

            // If current checkout date is before new min date, reset it
            if (checkoutInput.value && new Date(checkoutInput.value) <= new Date(this.value)) {
                checkoutInput.value = '';
            }

            calculatePrice();
        }
    });

    // Recalculate price when checkout changes
    checkoutInput.addEventListener('change', calculatePrice);

    // Set min date for checkin to today
    const today = new Date().toISOString().split('T')[0];
    checkinInput.min = today;

    // Form validation
    document.getElementById('reservationForm').addEventListener('submit', function(e) {
        if (!checkinInput.value || !checkoutInput.value) {
            e.preventDefault();
            alert('Mohon lengkapi tanggal check-in dan check-out');
            return;
        }

        const checkin = new Date(checkinInput.value);
        const checkout = new Date(checkoutInput.value);

        if (checkout <= checkin) {
            e.preventDefault();
            alert('Tanggal check-out harus setelah tanggal check-in');
            checkoutInput.focus();
            return;
        }
    });

    // Initial calculation
    calculatePrice();
});
</script>
@endsection
