@extends('layouts.pelanggan')

@section('title', 'Daftar Reservasi Saya - Augusta Hotels')
@section('page-title', 'Daftar Reservasi Saya')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb bg-transparent p-0">
            <li class="breadcrumb-item"><a href="/" class="text-primary text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Riwayat Reservasi</li>
        </ol>
    </nav>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Daftar Reservasi Saya</h2>
            <p class="text-muted mb-0">Berikut adalah reservasi aktif dan histori Anda di Augusta Hotels</p>
        </div>
        <a href="{{ route('pelanggan.kamar') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Buat Reservasi Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- FILTER TABS --}}
    <div class="mb-3">
        <div class="btn-group" role="group" aria-label="Filter Status Reservasi">
            <a href="?status=semua" class="btn btn-outline-primary{{ ($status ?? 'semua') === 'semua' ? ' active' : '' }}">Semua</a>
            <a href="?status=terkonfirmasi" class="btn btn-outline-success{{ ($status ?? '') === 'terkonfirmasi' ? ' active' : '' }}">Terkonfirmasi</a>
            <a href="?status=dibatalkan" class="btn btn-outline-danger{{ ($status ?? '') === 'dibatalkan' ? ' active' : '' }}">Dibatalkan</a>
        </div>
    </div>

    @if($reservasis->count() > 0)
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light border-0 py-3">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list me-2"></i>
                    Histori Pemesanan Anda ({{ $reservasis->count() }})
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">#</th>
                                <th>Kode / Booking ID</th>
                                <th>Tipe Kamar</th>
                                <th>Jadwal Menginap</th>
                                <th>Status Booking</th>
                                <th>Total Bayar</th>
                                <th class="text-center">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reservasis as $i => $reservasi)
                                @php
                                    $checkin = \Carbon\Carbon::parse($reservasi->tgl_checkin);
                                    $checkout = \Carbon\Carbon::parse($reservasi->tgl_checkout);
                                    $durasi = max(1, $checkout->diffInDays($checkin));

                                    // Mapping warna status
                                    $statusColors = [
                                        'unpaid' => 'warning',
                                        'paid' => 'success',
                                        'confirmed' => 'primary',
                                        'checked_in' => 'info',
                                        'checked_out' => 'secondary',
                                        'cancelled' => 'danger',
                                        'default' => 'secondary',
                                    ];
                                    $badgeColor = $statusColors[$reservasi->status] ?? $statusColors['default'];

                                    // Status text
                                    $statusTexts = [
                                        'unpaid' => 'Menunggu Pembayaran',
                                        'paid' => 'Terkonfirmasi',
                                        'confirmed' => 'Dikonfirmasi',
                                        'checked_in' => 'Check-in',
                                        'checked_out' => 'Selesai',
                                        'cancelled' => 'Dibatalkan',
                                    ];
                                    $statusText = $statusTexts[$reservasi->status] ?? ucfirst($reservasi->status);

                                    // Bisa cancel hanya jika status unpaid
                                    $canCancel = $reservasi->status === 'unpaid';
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $i + 1 }}</td>
                                    <td>
                                        <strong class="text-primary">{{ $reservasi->kode_booking }}</strong><br>
                                        <small class="text-muted">{{ $reservasi->created_at->format('d M Y') }}</small>
                                    </td>
                                    <td>
                                        <strong>
                                            {{ $reservasi->kamar->nama_kamar ?? 'Kamar Tidak Tersedia' }}
                                        </strong><br>
                                        <small class="text-muted">
                                            {{ $reservasi->kamar->tipeKamar->nama_tipe ?? 'Standard' }}
                                        </small>
                                    </td>
                                    <td>
                                        <small class="text-muted d-block">Check-in:</small>
                                        <strong>{{ $checkin->format('d M Y') }}</strong><br>
                                        <small class="text-muted d-block mt-1">Check-out:</small>
                                        <strong>{{ $checkout->format('d M Y') }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $badgeColor }}">
                                            {{ $statusText }}
                                        </span>
                                    </td>
                                    <td>
                                        <strong class="text-primary">
                                            Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}
                                        </strong><br>
                                        <small class="text-muted">{{ $durasi }} malam</small>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex gap-1 justify-content-center">
                                            <a href="{{ route('pelanggan.reservasi.show', $reservasi->id) }}"
                                                  class="btn btn-sm btn-outline-primary"
                                               title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($canCancel)
                                            <form action="{{ route('pelanggan.reservasi.cancel', $reservasi->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('POST')
                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Yakin batalkan reservasi {{ $reservasi->kode_booking }}?')"
                                                        title="Batalkan Reservasi">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-calendar-times fa-4x text-muted opacity-50"></i>
                </div>
                <h4 class="text-muted mb-3">Belum Ada Reservasi</h4>
                <p class="text-muted mb-4">Mulai petualangan menginap Anda dengan membuat reservasi pertama</p>
                <a href="{{ route('pelanggan.kamar') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>Buat Reservasi Pertama
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
