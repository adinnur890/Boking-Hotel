<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faktur #{{ $reservasi->kode_booking }} - Augusta Hotels</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { font-size: 12pt; }
            .container { max-width: 100% !important; }
        }
        .invoice-header {
            border-bottom: 3px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .hotel-logo {
            max-height: 80px;
        }
        .invoice-table th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
        }
        .total-section {
            background-color: #f8f9fa;
            border-radius: 5px;
            padding: 20px;
        }
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 80px;
            color: rgba(0,0,0,0.1);
            z-index: -1;
            font-weight: bold;
        }
    </style>
</head>
<body>
    {{-- Watermark / Status label (Bahasa Indonesia) --}}
    @php
        $_status = $reservasi->status ?? '';
        $statusLabels = [
            'unpaid' => 'BELUM DIBAYAR',
            'pending' => 'MENUNGGU',
            'confirmed' => 'TERKONFIRMASI',
            'paid' => 'LUNAS',
            'checked_in' => 'CHECK IN',
            'checked_out' => 'CHECK OUT',
            'cancelled' => 'DIBATALKAN',
        ];
        $statusLabel = $statusLabels[$_status] ?? strtoupper($reservasi->status ?? '');
    @endphp

    @if(array_key_exists($status = $reservasi->status ?? '', $statusLabels) && in_array($status, ['unpaid','pending','confirmed','paid','cancelled']))
        <div class="watermark">{{ $statusLabel }}</div>
    @endif

    <div class="container py-4">
        {{-- Header --}}
        <div class="invoice-header">
            <div class="row">
                <div class="col-md-6">
                    <img src="{{ asset('images/logo-augusta.png') }}" alt="Augusta Hotels" class="hotel-logo mb-3">
                    <h2 class="text-primary fw-bold">AUGUSTA HOTELS</h2>
                    <p class="mb-1">Jl. Contoh Alamat No. 123</p>
                    <p class="mb-1">Jakarta Selatan, Indonesia</p>
                    <p class="mb-0">Telp: (021) 1234-5678 | Email: info@augustahotels.com</p>
                </div>
                <div class="col-md-6 text-end">
                    <h1 class="text-primary">FAKTUR</h1>
                    <p class="mb-1"><strong>No. Faktur:</strong> {{ $reservasi->kode_booking }}</p>
                    <p class="mb-1"><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($reservasi->tgl_reservasi)->translatedFormat('d F Y') }}</p>
                        <p class="mb-0">
                            <strong>Status:</strong>
                            <span class="badge
                                @if($reservasi->status === 'unpaid') bg-warning
                                @elseif($reservasi->status === 'pending') bg-info
                                @elseif($reservasi->status === 'confirmed' || $reservasi->status === 'paid') bg-success
                                @elseif($reservasi->status === 'checked_in') bg-primary
                                @elseif($reservasi->status === 'checked_out') bg-secondary
                                @else bg-danger @endif">
                                {{ $statusLabel }}
                            </span>
                        </p>
                </div>
            </div>
        </div>

        {{-- Informasi Pelanggan & Reservasi --}}
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h6 class="fw-bold mb-0"><i class="fas fa-user me-2"></i>Informasi Pelanggan</h6>
                    </div>
                    <div class="card-body">
                        @php
                            $displayName = $reservasi->nama_pemesan ?? $reservasi->pelanggan->nama ?? (auth()->user()->name ?? '');
                            $displayEmail = $reservasi->email_pemesan ?? $reservasi->pelanggan->email ?? (auth()->user()->email ?? '');
                            $displayPhone = $reservasi->no_telepon_pemesan ?? $reservasi->pelanggan->no_telp ?? '';
                        @endphp

                        <p class="mb-1"><strong>Nama:</strong> {{ $displayName }}</p>
                        <p class="mb-1"><strong>Email:</strong> {{ $displayEmail }}</p>
                        <p class="mb-0"><strong>Telepon:</strong> {{ $displayPhone }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light">
                        <h6 class="fw-bold mb-0"><i class="fas fa-calendar me-2"></i>Detail Reservasi</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-1"><strong>Check-in:</strong> {{ \Carbon\Carbon::parse($reservasi->tgl_checkin)->translatedFormat('d F Y') }}</p>
                        <p class="mb-1"><strong>Check-out:</strong> {{ \Carbon\Carbon::parse($reservasi->tgl_checkout)->translatedFormat('d F Y') }}</p>
                        <p class="mb-1"><strong>Durasi:</strong> {{ $malam }} Malam</p>
                        <p class="mb-0"><strong>Tamu:</strong> {{ $reservasi->jumlah_dewasa }} Dewasa, {{ $reservasi->jumlah_anak }} Anak</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Detail Kamar --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-light">
                <h6 class="fw-bold mb-0"><i class="fas fa-bed me-2"></i>Detail Kamar</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h5 class="text-primary">{{ $reservasi->kamar->nama_kamar }}</h5>
                        <p class="mb-2"><strong>Tipe:</strong> {{ $reservasi->kamar->tipeKamar->nama_tipe ?? 'Standard' }}</p>
                        <p class="mb-0"><strong>Fasilitas:</strong>
                            @if($reservasi->kamar->tipeKamar && $reservasi->kamar->tipeKamar->fasilitas)
                                @foreach($reservasi->kamar->tipeKamar->fasilitas as $fasilitas)
                                    <span class="badge bg-secondary me-1">{{ $fasilitas->nama_fasilitas }}</span>
                                @endforeach
                            @else
                                AC, TV, Kamar Mandi Dalam
                            @endif
                        </p>
                    </div>
                    <div class="col-md-4 text-end">
                        <p class="mb-0"><strong>Harga per Malam:</strong></p>
                        <h4 class="text-primary">Rp {{ number_format($reservasi->kamar->harga, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- Rincian Biaya --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-light">
                <h6 class="fw-bold mb-0"><i class="fas fa-receipt me-2"></i>Rincian Biaya</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0 invoice-table">
                    <thead>
                        <tr>
                            <th width="60%">Deskripsi</th>
                            <th width="15%" class="text-center">Qty</th>
                            <th width="25%" class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong>{{ $reservasi->kamar->nama_kamar }}</strong><br>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($reservasi->tgl_checkin)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($reservasi->tgl_checkout)->format('d/m/Y') }} ({{ $malam }} malam)</small>
                            </td>
                            <td class="text-center">{{ $malam }} malam</td>
                            <td class="text-end">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                        </tr>

                        {{-- Pajak --}}
                        <tr>
                            <td>Pajak Hotel (10%)</td>
                            <td class="text-center">-</td>
                            <td class="text-end">Rp {{ number_format($pajak, 0, ',', '.') }}</td>
                        </tr>

                        {{-- Biaya Layanan --}}
                        <tr>
                            <td>Biaya Layanan Administrasi</td>
                            <td class="text-center">-</td>
                            <td class="text-end">Rp {{ number_format($biaya_admin, 0, ',', '.') }}</td>
                        </tr>

                        {{-- Total --}}
                        <tr class="table-active">
                            <td colspan="2" class="text-end"><strong>TOTAL PEMBAYARAN</strong></td>
                            <td class="text-end"><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></td>
                        </tr>

                        {{-- DP yang sudah dibayar --}}
                        @if(isset($reservasi->dp_dibayar) && $reservasi->dp_dibayar > 0)
                        <tr class="table-success">
                            <td colspan="2" class="text-end"><strong>DP TELAH DIBAYAR</strong></td>
                            <td class="text-end"><strong>- Rp {{ number_format($reservasi->dp_dibayar, 0, ',', '.') }}</strong></td>
                        </tr>
                        <tr class="table-warning">
                            <td colspan="2" class="text-end"><strong>SISA PEMBAYARAN</strong></td>
                            <td class="text-end"><strong>Rp {{ number_format($total - $reservasi->dp_dibayar, 0, ',', '.') }}</strong></td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Informasi Pembayaran --}}
        @if(in_array($reservasi->status, ['unpaid', 'pending']))
        <div class="card border-warning mb-4">
            <div class="card-header bg-warning text-dark">
                <h6 class="fw-bold mb-0"><i class="fas fa-credit-card me-2"></i>Informasi Pembayaran</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Transfer Bank</h6>
                        <p class="mb-1"><strong>BCA:</strong> 1234-5678-9012 (PT. Augusta Hotels)</p>
                        <p class="mb-1"><strong>BNI:</strong> 9876-5432-1012 (PT. Augusta Hotels)</p>
                        <p class="mb-1"><strong>BRI:</strong> 5678-1234-9012 (PT. Augusta Hotels)</p>
                        <p class="mb-0"><strong>Mandiri:</strong> 1234-9876-5432 (PT. Augusta Hotels)</p>
                    </div>
                    <div class="col-md-6">
                        <h6>E-Wallet</h6>
                        <p class="mb-1"><strong>Gopay:</strong> 0812-3456-7890</p>
                        <p class="mb-1"><strong>OVO:</strong> 0812-3456-7890</p>
                        <p class="mb-1"><strong>QRIS:</strong> Scan kode di aplikasi</p>
                        <p class="mb-0 text-danger"><strong>Batas Pembayaran:</strong> {{ \Carbon\Carbon::parse($reservasi->tgl_reservasi)->addHours(48)->translatedFormat('d F Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
        @elseif(in_array($reservasi->status, ['paid', 'confirmed', 'checked_in', 'checked_out']))
        {{-- Status Pembayaran --}}
        <div class="card border-success mb-4" style="background: linear-gradient(135deg, #f8fff9 0%, #e8f5e8 100%);">
            <div class="card-header bg-success text-white" style="background: linear-gradient(135deg, #198754 0%, #157347 100%);">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-check-circle me-2"></i>
                    <i class="fas fa-money-bill-wave me-2"></i>
                    Status Pembayaran - LUNAS
                </h6>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="fas fa-check fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 text-success fw-bold">PEMBAYARAN BERHASIL</h6>
                                <small class="text-muted">Status terverifikasi</small>
                            </div>
                        </div>

                        <div class="ps-5">
                            <p class="mb-2">
                                <i class="fas fa-calendar-check text-success me-2"></i>
                                <strong>Tanggal Pembayaran:</strong><br>
                                <span class="text-dark">
                                    @if($reservasi->pembayaran && $reservasi->pembayaran->first())
                                        {{ $reservasi->pembayaran->first()->created_at->translatedFormat('l, d F Y H:i') }} WIB
                                    @else
                                        -
                                    @endif
                                </span>
                            </p>

                            <p class="mb-0">
                                <i class="fas fa-credit-card text-success me-2"></i>
                                <strong>Metode Pembayaran:</strong><br>
                                <span class="badge bg-primary fs-6 px-3 py-2">
                                    @if($reservasi->pembayaran && $reservasi->pembayaran->first())
                                        @php
                                            $metode = $reservasi->pembayaran->first()->metode_pembayaran;
                                            $metodeLabels = [
                                                'transfer' => 'Transfer Bank',
                                                'qris' => 'QRIS',
                                                'gopay' => 'GoPay',
                                                'ovo' => 'OVO',
                                                'dana' => 'DANA'
                                            ];
                                        @endphp
                                        <i class="fas fa-{{ $metode == 'transfer' ? 'university' : ($metode == 'qris' ? 'qrcode' : $metode) }} me-1"></i>
                                        {{ $metodeLabels[$metode] ?? strtoupper($metode) }}
                                    @else
                                        -
                                    @endif
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="bg-light rounded p-4 text-center" style="border: 2px solid #198754;">
                            <div class="mb-3">
                                <i class="fas fa-receipt text-success fa-2x"></i>
                            </div>
                            <h5 class="text-success fw-bold mb-1">TOTAL DIBAYAR</h5>
                            <h3 class="text-primary fw-bold mb-0">
                                Rp {{ number_format($total ?? $reservasi->total_harga, 0, ',', '.') }}
                            </h3>
                            <small class="text-muted">Sudah termasuk pajak & biaya layanan</small>
                        </div>

                        <div class="alert alert-success border-0 mt-3" style="background: rgba(25, 135, 84, 0.1);">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-shield-alt text-success me-2"></i>
                                <div>
                                    <strong class="text-success">Faktur Sah</strong><br>
                                    <small class="text-dark">Dokumen ini dapat digunakan sebagai bukti pembayaran resmi</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Permintaan Khusus --}}
        @if($reservasi->permintaan_khusus)
        <div class="card border-info mb-4">
            <div class="card-header bg-info text-white">
                <h6 class="fw-bold mb-0"><i class="fas fa-comment-dots me-2"></i>Permintaan Khusus</h6>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $reservasi->permintaan_khusus }}</p>
            </div>
        </div>
        @endif

        {{-- Footer --}}
        <div class="row mt-5">
            <div class="col-md-6">
                <div class="border-top pt-3">
                    <h6>Ketentuan:</h6>
                    <ul class="small">
                        <li>Check-in: 14:00 WIB | Check-out: 12:00 WIB</li>
                        <li>Pembatalan dikenakan biaya sesuai ketentuan</li>
                        <li>Invoice ini sah dan dapat digunakan sebagai bukti pembayaran</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6 text-end">
                <div class="border-top pt-3">
                    <p>Hormat kami,</p>
                    <br><br><br>
                    <p><strong>Manajemen Augusta Hotels</strong></p>
                </div>
            </div>
        </div>

        {{-- Tombol Print --}}
        <div class="no-print mt-4 text-center">
            <button onclick="window.print()" class="btn btn-primary me-2">
                <i class="fas fa-print me-2"></i>Cetak Faktur
            </button>
            <a href="{{ route('pelanggan.reservasi.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Riwayat Reservasi
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto print ketika halaman loaded (optional)
        // window.addEventListener('load', function() {
        //     window.print();
        // });
    </script>
</body>
</html>
