@extends('layouts.pelanggan')

@section('title', 'Dashboard Pelanggan')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold">Selamat Datang, {{ Auth::user()->name }}!</h1>
        <p class="lead text-muted">Temukan kamar impian Anda di Augusta Hotels</p>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <i class="fas fa-bed fa-3x text-primary"></i>
                    </div>
                    <h5 class="card-title">Cari Kamar</h5>
                    <p class="card-text text-muted">Temukan kamar yang sesuai dengan kebutuhan Anda</p>
                    <a href="{{ route('pelanggan.kamar') }}" class="btn btn-primary">Lihat Kamar</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <i class="fas fa-calendar-check fa-3x text-success"></i>
                    </div>
                    <h5 class="card-title">Reservasi Saya</h5>
                    <p class="card-text text-muted">Kelola dan lihat reservasi Anda</p>
                    <a href="{{ route('pelanggan.reservasi.index') }}" class="btn btn-success">Lihat Reservasi</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center">
                <div class="card-body p-4">
                    <div class="mb-3">
                        <i class="fas fa-history fa-3x text-info"></i>
                    </div>
                    <h5 class="card-title">Riwayat</h5>
                    <p class="card-text text-muted">Lihat riwayat booking Anda</p>
                    <a href="{{ route('pelanggan.riwayat') }}" class="btn btn-info">Lihat Riwayat</a>
                </div>
            </div>
        </div>
    </div>

    @if(isset($reservasis) && $reservasis->count() > 0)
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Reservasi Aktif</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kamar</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reservasis as $i => $r)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $r->kamar->no_kamar ?? 'N/A' }}</td>
                            <td>{{ \Carbon\Carbon::parse($r->tgl_checkin)->format('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($r->tgl_checkout)->format('d M Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $r->status == 'confirmed' ? 'success' : ($r->status == 'pending' ? 'warning' : 'secondary') }}">
                                    {{ ucfirst($r->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('pelanggan.reservasi.show', $r->id) }}" class="btn btn-sm btn-primary">Detail</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @else
    <div class="card border-0 shadow-sm text-center py-5">
        <div class="card-body">
            <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">Belum ada reservasi aktif</h5>
            <p class="text-muted">Mulai booking kamar sekarang!</p>
            <a href="{{ route('pelanggan.kamar') }}" class="btn btn-primary mt-3">Cari Kamar</a>
        </div>
    </div>
    @endif
</div>
@endsection
