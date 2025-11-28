@extends('layouts.app')

@section('title', 'Daftar Reservasi')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Daftar Reservasi</h2>
            <p class="text-muted mb-0">Manajemen semua reservasi</p>
        </div>
        <a href="{{ route('resepsionis.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            @if($reservasis->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="50">#</th>
                                <th>Kode Booking</th>
                                <th>Nama Tamu</th>
                                <th width="80">Kamar</th>
                                <th width="100">Check-in</th>
                                <th width="100">Check-out</th>
                                <th width="120" class="text-center">Status</th>
                                <th width="80" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reservasis as $reservasi)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $reservasi->kode_booking }}</strong></td>
                                    <td>{{ $reservasi->nama_pemesan }}</td>
                                    <td>{{ $reservasi->kamar->no_kamar ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($reservasi->tgl_checkin)->format('d/m/Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($reservasi->tgl_checkout)->format('d/m/Y') }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-{{ $reservasi->status == 'paid' ? 'success' : ($reservasi->status == 'unpaid' ? 'warning' : 'secondary') }}">
                                            {{ $reservasi->status == 'paid' ? 'LUNAS' : ($reservasi->status == 'unpaid' ? 'BELUM BAYAR' : 'BATAL') }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('resepsionis.reservasi.show', $reservasi->id) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $reservasis->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada reservasi</h5>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
}

/* Card */
.card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    animation: slideUp 0.6s ease;
}
.card-body {
    padding: 2rem;
}

/* Table */
.table-responsive {
    border-radius: 12px;
    overflow: hidden;
}
.table {
    margin: 0;
}
.table thead th {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: 700;
    text-transform: uppercase;
    font-size: 0.8rem;
    letter-spacing: 1px;
    border: none;
    padding: 1rem;
    position: sticky;
    top: 0;
    z-index: 10;
}
.table tbody tr {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border-bottom: 1px solid #e2e8f0;
}
.table tbody tr:hover {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
    transform: translateX(5px) scale(1.01);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
}
.table tbody td {
    padding: 1rem;
    vertical-align: middle;
    font-size: 0.9rem;
}
.table tbody td:first-child {
    font-weight: 700;
    color: #667eea;
    font-size: 1rem;
}
.table tbody td strong {
    color: #2d3748;
    font-weight: 700;
}

/* Badge */
.badge {
    padding: 0.5rem 1rem;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    border-radius: 20px;
    text-transform: uppercase;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}
.badge.bg-success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%) !important;
}
.badge.bg-warning {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%) !important;
    color: white !important;
}
.badge.bg-secondary {
    background: linear-gradient(135deg, #6c757d 0%, #495057 100%) !important;
}

/* Buttons */
.btn {
    border-radius: 10px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    font-weight: 600;
    border: none;
}
.btn:hover {
    transform: translateY(-3px) scale(1.05);
}
.btn-secondary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}
.btn-secondary:hover {
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.5);
}
.btn-sm {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
    border-radius: 8px;
}
.btn-info {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    box-shadow: 0 2px 8px rgba(79, 172, 254, 0.4);
}
.btn-info:hover {
    background: linear-gradient(135deg, #3d9ae8 0%, #00d9e6 100%);
    box-shadow: 0 4px 12px rgba(79, 172, 254, 0.6);
}

/* Empty State */
.text-center.py-5 {
    padding: 4rem 2rem !important;
}
.text-center.py-5 i {
    color: #cbd5e0;
    animation: float 3s ease-in-out infinite;
}

/* Pagination */
.pagination {
    gap: 0.5rem;
}
.page-link {
    border-radius: 8px;
    border: none;
    color: #667eea;
    font-weight: 600;
    padding: 0.5rem 1rem;
    transition: all 0.3s ease;
}
.page-link:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    transform: translateY(-2px);
}
.page-item.active .page-link {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

/* Animations */
@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}
.table tbody tr {
    animation: slideUp 0.5s ease backwards;
}
.table tbody tr:nth-child(1) { animation-delay: 0.05s; }
.table tbody tr:nth-child(2) { animation-delay: 0.1s; }
.table tbody tr:nth-child(3) { animation-delay: 0.15s; }
.table tbody tr:nth-child(4) { animation-delay: 0.2s; }
.table tbody tr:nth-child(5) { animation-delay: 0.25s; }
.table tbody tr:nth-child(6) { animation-delay: 0.3s; }
.table tbody tr:nth-child(7) { animation-delay: 0.35s; }
.table tbody tr:nth-child(8) { animation-delay: 0.4s; }
.table tbody tr:nth-child(9) { animation-delay: 0.45s; }
.table tbody tr:nth-child(10) { animation-delay: 0.5s; }
</style>
@endsection
