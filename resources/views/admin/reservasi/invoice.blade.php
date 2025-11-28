@extends('layouts.admin')

@section('title', 'Invoice - ' . $reservasi->kode_booking)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Invoice Booking: {{ $reservasi->kode_booking }}</h3>
                    <div class="card-tools">
                        <button onclick="window.print()" class="btn btn-primary btn-sm">
                            <i class="fas fa-print"></i> Print Invoice
                        </button>
                        <a href="{{ route('admin.reservasi.show', $reservasi->id) }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Invoice Header -->
                    <div class="row mb-4">
                        <div class="col-6">
                            <h4>HOTEL MANAGEMENT SYSTEM</h4>
                            <p class="mb-0">Jl. Sudirman No. 123, Jakarta</p>
                            <p class="mb-0">Telp: (021) 12345678</p>
                            <p class="mb-0">Email: info@hotel.com</p>
                        </div>
                        <div class="col-6 text-right">
                            <h4>INVOICE</h4>
                            <p class="mb-0"><strong>No. Invoice:</strong> {{ $reservasi->kode_booking }}</p>
                            <p class="mb-0"><strong>Tanggal:</strong> {{ now()->format('d M Y') }}</p>
                            <p class="mb-0"><strong>Status:</strong> {{ $reservasi->status_text }}</p>
                        </div>
                    </div>

                    <!-- Customer Information -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card border">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">Informasi Tamu</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>Nama:</strong> {{ $reservasi->nama_pemesan }}</p>
                                            <p><strong>Email:</strong> {{ $reservasi->email_pemesan }}</p>
                                            <p><strong>Telepon:</strong> {{ $reservasi->no_telepon_pemesan }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            @if($reservasi->no_ktp)
                                            <p><strong>No. KTP:</strong> {{ $reservasi->no_ktp }}</p>
                                            @endif
                                            <p><strong>Jumlah Tamu:</strong> {{ ($reservasi->jumlah_dewasa ?? 0) + ($reservasi->jumlah_anak ?? 0) }} orang</p>
                                            <p><strong>Dewasa:</strong> {{ $reservasi->jumlah_dewasa ?? 0 }}, <strong>Anak:</strong> {{ $reservasi->jumlah_anak ?? 0 }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Booking Details -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card border">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">Detail Booking</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>Kamar:</strong> {{ $reservasi->kamar->no_kamar ?? 'N/A' }} - {{ $reservasi->kamar->tipeKamar->nama ?? 'N/A' }}</p>
                                            <p><strong>Check-in:</strong> {{ $reservasi->tgl_checkin_formatted }}</p>
                                            <p><strong>Check-out:</strong> {{ $reservasi->tgl_checkout_formatted }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Jumlah Malam:</strong> {{ $reservasi->jumlah_malam }} malam</p>
                                            <p><strong>Harga per Malam:</strong> Rp {{ number_format($reservasi->kamar->harga ?? 0, 0, ',', '.') }}</p>
                                            <p><strong>Tanggal Reservasi:</strong> {{ $reservasi->tgl_reservasi ? $reservasi->tgl_reservasi->format('d M Y H:i') : $reservasi->created_at->format('d M Y H:i') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Billing Details -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card border">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">Detail Pembayaran</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td>Harga Kamar ({{ $reservasi->jumlah_malam }} malam)</td>
                                            <td class="text-right">Rp {{ number_format($reservasi->subtotal ?? ($reservasi->kamar->harga * $reservasi->jumlah_malam), 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <td>Pajak (10%)</td>
                                            <td class="text-right">Rp {{ number_format($reservasi->pajak ?? (($reservasi->subtotal ?? ($reservasi->kamar->harga * $reservasi->jumlah_malam)) * 0.1), 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <td>Biaya Admin (2%)</td>
                                            <td class="text-right">Rp {{ number_format($reservasi->biaya_admin ?? (($reservasi->subtotal ?? ($reservasi->kamar->harga * $reservasi->jumlah_malam)) * 0.02), 0, ',', '.') }}</td>
                                        </tr>
                                        <tr class="border-top font-weight-bold">
                                            <td><strong>Total Tagihan</strong></td>
                                            <td class="text-right"><strong>Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</strong></td>
                                        </tr>
                                        <tr>
                                            <td>DP Dibayar</td>
                                            <td class="text-right">Rp {{ number_format($reservasi->dp_dibayar ?? 0, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr class="border-top font-weight-bold">
                                            <td><strong>Sisa Pembayaran</strong></td>
                                            <td class="text-right"><strong>Rp {{ number_format(($reservasi->total_harga - ($reservasi->dp_dibayar ?? 0)), 0, ',', '.') }}</strong></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Special Requests -->
                    @if($reservasi->permintaan_khusus || $reservasi->catatan_tambahan)
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card border">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">Permintaan Khusus & Catatan</h5>
                                </div>
                                <div class="card-body">
                                    @if($reservasi->permintaan_khusus)
                                    <p><strong>Permintaan Khusus:</strong> {{ $reservasi->permintaan_khusus }}</p>
                                    @endif
                                    @if($reservasi->catatan_tambahan)
                                    <p><strong>Catatan Tambahan:</strong> {{ $reservasi->catatan_tambahan }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Terms and Conditions -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card border">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">Syarat & Ketentuan</h5>
                                </div>
                                <div class="card-body">
                                    <ol>
                                        <li>Check-in dimulai pukul 14:00 WIB, check-out sebelum pukul 12:00 WIB</li>
                                        <li>Pembayaran DP minimal 50% dari total tagihan</li>
                                        <li>Pembatalan 24 jam sebelum check-in akan dikenakan biaya 10%</li>
                                        <li>Pembatalan kurang dari 24 jam atau no-show akan dikenakan biaya 100%</li>
                                        <li>Harga sudah termasuk pajak dan biaya admin</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Signature -->
                    <div class="row">
                        <div class="col-6">
                            <p><strong>Tamu</strong></p>
                            <br><br><br>
                            <p>___________________________</p>
                            <p>{{ $reservasi->nama_pemesan }}</p>
                        </div>
                        <div class="col-6 text-right">
                            <p><strong>Hotel Management</strong></p>
                            <br><br><br>
                            <p>___________________________</p>
                            <p>Admin</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .card-header .card-tools,
    .btn {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    .card-header {
        background: #f8f9fa !important;
        border-bottom: 1px solid #dee2e6 !important;
    }
}
</style>
@endsection
