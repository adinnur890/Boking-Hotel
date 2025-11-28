@extends('layouts.app')

@section('title', 'Dashboard Resepsionis')

@section('content')
<div class="container-fluid">
    {{-- ==== Header ==== --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Dashboard Resepsionis</h2>
            <p class="text-muted mb-0">Selamat datang, <strong>{{ Auth::user()->name }}</strong> 👋</p>
        </div>
        <div class="text-end">
            <small class="text-muted">Hari ini: {{ \Carbon\Carbon::now()->format('d M Y') }}</small>
        </div>
    </div>

    {{-- ==== Statistik Singkat ==== --}}
    <div class="row mt-4 g-3">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-card-primary">
                <div class="stat-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-content">
                    <h6 class="stat-label">Total Reservasi</h6>
                    <h2 class="stat-value">{{ \App\Models\Reservasi::count() }}</h2>
                    <small class="stat-desc">Semua Reservasi</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-card-success">
                <div class="stat-icon">
                    <i class="fas fa-sign-in-alt"></i>
                </div>
                <div class="stat-content">
                    <h6 class="stat-label">Check-in Hari Ini</h6>
                    <h2 class="stat-value">{{ $summary['completed_checkins'] ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-card-info">
                <div class="stat-icon">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <div class="stat-content">
                    <h6 class="stat-label">Check-out Hari Ini</h6>
                    <h2 class="stat-value">{{ $summary['completed_checkouts'] ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-card-warning">
                <div class="stat-icon">
                    <i class="fas fa-bed"></i>
                </div>
                <div class="stat-content">
                    <h6 class="stat-label">Kamar Terisi</h6>
                    <h2 class="stat-value">{{ $summary['occupied_rooms'] ?? 0 }}/{{ $summary['total_rooms'] ?? 0 }}</h2>
                    <small class="stat-desc">Tersisa: {{ $summary['available_rooms'] ?? 0 }} kamar</small>
                </div>
            </div>
        </div>
    </div>

    {{-- ==== Quick Actions ==== --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="quick-actions">
                <a href="{{ route('resepsionis.reservasi.create') }}" class="action-btn action-btn-success">
                    <i class="fas fa-plus"></i>
                    <span>Check-in Manual</span>
                </a>
                <a href="{{ route('resepsionis.reservasi.index') }}" class="action-btn action-btn-info">
                    <i class="fas fa-list"></i>
                    <span>Lihat Reservasi</span>
                </a>
            </div>
        </div>
    </div>

    {{-- ==== Daftar Reservasi untuk Konfirmasi ==== --}}
    @if(isset($todayCheckins) && $todayCheckins->count() > 0)
    <div class="card mt-4 modern-card">
        <div class="card-header-modern">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-calendar-day me-2"></i>Check-in Hari Ini</h5>
                <span class="badge-modern">{{ $todayCheckins->count() }} reservasi</span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="50">#</th>
                            <th>Nama Pelanggan</th>
                            <th width="80">Kamar</th>
                            <th width="100">Check-in</th>
                            <th width="100">Check-out</th>
                            <th width="120" class="text-center">Status</th>
                            <th width="80" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($todayCheckins as $i => $r)
                            <tr>
                                <td class="text-center fw-bold">{{ $i + 1 }}</td>
                                <td>
                                    <div class="customer-info">
                                        <strong class="d-block">{{ $r->nama_pemesan ?? 'Pelanggan #' . $r->id_pelanggan }}</strong>
                                        <small class="text-muted"><i class="fas fa-phone fa-xs me-1"></i>{{ $r->no_telepon_pemesan ?? '-' }}</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="room-badge">{{ $r->kamar->no_kamar ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <small class="text-muted"><i class="far fa-calendar me-1"></i>{{ $r->tgl_checkin ? \Carbon\Carbon::parse($r->tgl_checkin)->format('d M Y') : '-' }}</small>
                                </td>
                                <td>
                                    <small class="text-muted"><i class="far fa-calendar me-1"></i>{{ $r->tgl_checkout ? \Carbon\Carbon::parse($r->tgl_checkout)->format('d M Y') : '-' }}</small>
                                </td>
                                <td class="text-center">
                                    <span class="status-badge status-{{ $r->status == 'paid' ? 'paid' : 'unpaid' }}">
                                        {{ $r->status == 'paid' ? 'LUNAS' : 'BELUM BAYAR' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('resepsionis.reservasi.show', $r->id) }}" class="btn-action" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- ==== Recent Check-ins ==== --}}
    @if(false)
    <div class="card mt-4 shadow-sm border-0">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <strong>Check-in Terbaru</strong>
            <span class="badge bg-light text-dark">{{ $recent_checkins->count() }} check-in</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Pelanggan</th>
                            <th>Kamar</th>
                            <th>Tanggal Check-in</th>
                            <th>Jam Check-in</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recent_checkins as $i => $checkin)
                            <tr>
                                <td class="text-center">{{ $i + 1 }}</td>
                                <td>
                                    <strong>{{ $checkin->nama_pelanggan ?? 'N/A' }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $checkin->no_kamar ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $checkin->tgl_checkin ? \Carbon\Carbon::parse($checkin->tgl_checkin)->format('d M Y') : '-' }}</small>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $checkin->jam_checkin ?? '-' }}</small>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- ==== Empty State jika tidak ada data ==== --}}
    @if(!isset($todayCheckins) || $todayCheckins->count() == 0)
    <div class="card mt-4 shadow-sm border-0">
        <div class="card-body text-center py-5">
            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">Belum ada aktivitas hari ini</h5>
            <p class="text-muted mb-4">Mulai dengan membuat reservasi atau check-in tamu</p>

            <div class="d-flex gap-2 justify-content-center">
                <a href="{{ route('resepsionis.reservasi.create') }}" class="btn btn-success">
                    <i class="fas fa-sign-in-alt me-2"></i>Check-in Manual
                </a>
            </div>
        </div>
    </div>
    @endif

</div>

<style>
/* Stat Cards */
.stat-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 16px;
    padding: 24px;
    color: white;
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}
.stat-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    transition: all 0.5s ease;
}
.stat-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 32px rgba(0,0,0,0.18);
}
.stat-card:hover::before {
    top: -30%;
    right: -30%;
}
.stat-card-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.stat-card-success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}
.stat-card-info {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}
.stat-card-warning {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
}
.stat-icon {
    font-size: 48px;
    opacity: 0.3;
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
}
.stat-content {
    position: relative;
    z-index: 1;
}
.stat-label {
    font-size: 13px;
    font-weight: 500;
    opacity: 0.9;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.stat-value {
    font-size: 36px;
    font-weight: 700;
    margin: 0;
    line-height: 1;
}
.stat-desc {
    font-size: 12px;
    opacity: 0.8;
    margin-top: 4px;
}

/* Quick Actions */
.quick-actions {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
}
.action-btn {
    flex: 1;
    min-width: 200px;
    padding: 20px 24px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 600;
    text-decoration: none;
    color: white;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.action-btn i {
    font-size: 24px;
}
.action-btn:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    color: white;
}
.action-btn-success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}
.action-btn-info {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

/* Modern Card */
.modern-card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    overflow: hidden;
}
.card-header-modern {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px 24px;
    border: none;
}
.badge-modern {
    background: rgba(255,255,255,0.25);
    color: white;
    padding: 6px 16px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 13px;
}

/* Table */
.table {
    margin: 0;
}
.table thead th {
    background: #f8f9fa;
    border: none;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 12px;
    letter-spacing: 0.5px;
    color: #6c757d;
    padding: 16px;
}
.table tbody td {
    padding: 16px;
    vertical-align: middle;
    border-color: #f0f0f0;
}
.table tbody tr {
    transition: all 0.2s ease;
}
.table tbody tr:hover {
    background: #f8f9ff;
    transform: scale(1.01);
}
.customer-info strong {
    color: #2d3748;
    font-size: 14px;
}
.room-badge {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 6px 14px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 13px;
    display: inline-block;
}
.status-badge {
    padding: 6px 16px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.status-paid {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
}
.status-unpaid {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    color: white;
}
.btn-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
}
.btn-action:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(79, 172, 254, 0.4);
    color: white;
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.stat-card, .action-btn, .modern-card {
    animation: fadeInUp 0.6s ease forwards;
}
.stat-card:nth-child(1) { animation-delay: 0.1s; }
.stat-card:nth-child(2) { animation-delay: 0.2s; }
.stat-card:nth-child(3) { animation-delay: 0.3s; }
.stat-card:nth-child(4) { animation-delay: 0.4s; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Dashboard Resepsionis loaded successfully');

    // Auto refresh dashboard setiap 30 detik (opsional)
    setTimeout(() => {
        window.location.reload();
    }, 30000);

    // Debug semua link
    document.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', function(e) {
            console.log('Link clicked:', this.href);
        });
    });

    // Debug semua form
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            console.log('Form submitted:', this.action);
        });
    });
});
</script>
@endsection
