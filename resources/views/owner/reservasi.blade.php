@extends('layouts.app')

@section('title', 'Daftar Reservasi')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-clipboard-list me-2"></i>Daftar Reservasi</h2>
        <a href="{{ route('owner.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>

    {{-- Filter --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="GET" class="row g-3" id="filterForm">
                <div class="col-md-3">
                    <label class="form-label"><i class="fas fa-filter me-1"></i>Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Belum Bayar</option>
                        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Sudah Bayar</option>
                        <option value="batal" {{ request('status') == 'batal' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="fas fa-calendar-alt me-1"></i>Tanggal Mulai</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="fas fa-calendar-alt me-1"></i>Tanggal Akhir</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('owner.reservasi') }}" class="btn btn-outline-secondary" title="Reset Filter">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row mb-4 g-3">
        @php
            $totalReservasi = \App\Models\Reservasi::count();
            $paidReservasi = \App\Models\Reservasi::where('status', 'paid')->count();
            $unpaidReservasi = \App\Models\Reservasi::where('status', 'unpaid')->count();
            $cancelledReservasi = \App\Models\Reservasi::whereIn('status', ['batal', 'cancelled'])->count();
        @endphp

        <div class="col-md-3">
            <div class="card stat-card bg-primary text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-clipboard-list me-2"></i>Total Reservasi</h6>
                        <h2 class="mb-0 fw-bold">{{ $totalReservasi }}</h2>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-hotel"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-success text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-check-circle me-2"></i>Lunas</h6>
                        <h2 class="mb-0 fw-bold">{{ $paidReservasi }}</h2>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-warning text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-clock me-2"></i>Belum Bayar</h6>
                        <h2 class="mb-0 fw-bold">{{ $unpaidReservasi }}</h2>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-danger text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-times-circle me-2"></i>Dibatalkan</h6>
                        <h2 class="mb-0 fw-bold">{{ $cancelledReservasi }}</h2>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-ban"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Reservasi</h5>
            <button class="btn btn-sm btn-primary" onclick="exportToExcel()"><i class="fas fa-file-excel me-1"></i>Export</button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                @php
                    $query = \App\Models\Reservasi::with(['kamar', 'pelanggan']);

                    if (request('status')) {
                        $query->where('status', request('status'));
                    }

                    if (request('start_date')) {
                        $query->whereDate('tgl_checkin', '>=', request('start_date'));
                    }

                    if (request('end_date')) {
                        $query->whereDate('tgl_checkin', '<=', request('end_date'));
                    }

                    $reservasis = $query->orderBy('created_at', 'desc')->paginate(20);
                @endphp

                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="50" class="text-center">#</th>
                            <th width="130"><i class="fas fa-barcode me-1"></i>Kode Booking</th>
                            <th><i class="fas fa-user me-1"></i>Nama Tamu</th>
                            <th width="80" class="text-center"><i class="fas fa-door-open me-1"></i>Kamar</th>
                            <th width="110"><i class="fas fa-sign-in-alt me-1"></i>Check-in</th>
                            <th width="110"><i class="fas fa-sign-out-alt me-1"></i>Check-out</th>
                            <th width="140" class="text-end"><i class="fas fa-money-bill me-1"></i>Total Harga</th>
                            <th width="120" class="text-center"><i class="fas fa-info-circle me-1"></i>Status</th>
                            <th width="100" class="text-center"><i class="fas fa-cog me-1"></i>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservasis as $reservasi)
                        <tr class="align-middle">
                            <td class="text-center fw-semibold">{{ ($reservasis->currentPage() - 1) * $reservasis->perPage() + $loop->iteration }}</td>
                            <td><span class="badge bg-dark fs-6">{{ $reservasi->kode_booking }}</span></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-2">{{ strtoupper(substr($reservasi->nama_pemesan, 0, 1)) }}</div>
                                    <div>
                                        <div class="fw-semibold">{{ $reservasi->nama_pemesan }}</div>
                                        <small class="text-muted">{{ $reservasi->email_pemesan ?? '-' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info text-dark">{{ $reservasi->kamar->no_kamar ?? '-' }}</span>
                            </td>
                            <td><i class="fas fa-calendar-alt text-primary me-1"></i>{{ \Carbon\Carbon::parse($reservasi->tgl_checkin)->format('d M Y') }}</td>
                            <td><i class="fas fa-calendar-alt text-danger me-1"></i>{{ \Carbon\Carbon::parse($reservasi->tgl_checkout)->format('d M Y') }}</td>
                            <td class="text-end fw-bold text-success">Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if($reservasi->status == 'paid')
                                    <span class="badge bg-success px-3 py-2"><i class="fas fa-check-circle me-1"></i>LUNAS</span>
                                @elseif($reservasi->status == 'unpaid')
                                    <span class="badge bg-warning text-dark px-3 py-2"><i class="fas fa-clock me-1"></i>BELUM BAYAR</span>
                                @else
                                    <span class="badge bg-secondary px-3 py-2"><i class="fas fa-times-circle me-1"></i>BATAL</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-primary" onclick="showDetailModal({{ $reservasi->id }}, '{{ $reservasi->kode_booking }}', '{{ $reservasi->nama_pemesan }}', '{{ $reservasi->email_pemesan }}', '{{ $reservasi->no_telepon_pemesan }}', '{{ $reservasi->kamar->no_kamar ?? '-' }}', '{{ $reservasi->tgl_checkin }}', '{{ $reservasi->tgl_checkout }}', {{ $reservasi->jumlah_tamu ?? 0 }}, '{{ $reservasi->status }}', {{ $reservasi->total_harga }})" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <h5 class="text-muted">Tidak ada data reservasi</h5>
                                    <p class="text-muted">Belum ada reservasi yang sesuai dengan filter Anda</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($reservasis->hasPages())
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Menampilkan {{ $reservasis->firstItem() }} - {{ $reservasis->lastItem() }} dari {{ $reservasis->total() }} reservasi
                    </div>
                    <div>
                        {{ $reservasis->links() }}
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Modal Detail --}}
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Reservasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailContent">
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script>
function exportToExcel() {
    const table = document.querySelector('.table');
    let html = '<table>';
    
    // Header
    html += '<thead><tr>';
    table.querySelectorAll('thead th').forEach((th, index) => {
        if (index < 8) { // Exclude Aksi column
            html += '<th>' + th.innerText.replace(/[^\w\s]/gi, '').trim() + '</th>';
        }
    });
    html += '</tr></thead>';
    
    // Body
    html += '<tbody>';
    table.querySelectorAll('tbody tr').forEach(tr => {
        if (!tr.querySelector('.empty-state')) {
            html += '<tr>';
            tr.querySelectorAll('td').forEach((td, index) => {
                if (index < 8) { // Exclude Aksi column
                    html += '<td>' + td.innerText.trim() + '</td>';
                }
            });
            html += '</tr>';
        }
    });
    html += '</tbody></table>';
    
    // Create downloadable file
    const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'Daftar_Reservasi_' + new Date().toISOString().slice(0,10) + '.xls';
    a.click();
    window.URL.revokeObjectURL(url);
}

function showDetailModal(id, kode, nama, email, telepon, kamar, checkin, checkout, jumlah, status, total) {
    const modal = new bootstrap.Modal(document.getElementById('detailModal'));
    const statusBadge = status === 'paid' ? 'success' : (status === 'unpaid' ? 'warning' : 'secondary');
    
    document.getElementById('detailContent').innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <h6 class="text-primary"><i class="fas fa-user me-2"></i>Informasi Tamu</h6>
                <table class="table table-sm table-borderless">
                    <tr><td width="120"><strong>Nama</strong></td><td>: ${nama}</td></tr>
                    <tr><td><strong>Email</strong></td><td>: ${email}</td></tr>
                    <tr><td><strong>Telepon</strong></td><td>: ${telepon}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="text-success"><i class="fas fa-calendar-check me-2"></i>Informasi Reservasi</h6>
                <table class="table table-sm table-borderless">
                    <tr><td width="120"><strong>Kode Booking</strong></td><td>: ${kode}</td></tr>
                    <tr><td><strong>Kamar</strong></td><td>: ${kamar}</td></tr>
                    <tr><td><strong>Check-in</strong></td><td>: ${new Date(checkin).toLocaleDateString('id-ID')}</td></tr>
                    <tr><td><strong>Check-out</strong></td><td>: ${new Date(checkout).toLocaleDateString('id-ID')}</td></tr>
                    <tr><td><strong>Jumlah Tamu</strong></td><td>: ${jumlah} orang</td></tr>
                    <tr><td><strong>Status</strong></td><td>: <span class="badge bg-${statusBadge}">${status.toUpperCase()}</span></td></tr>
                </table>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-12">
                <h6 class="text-warning"><i class="fas fa-money-bill me-2"></i>Total Pembayaran</h6>
                <table class="table table-sm">
                    <tr class="table-primary"><td><strong>Total Harga</strong></td><td class="text-end"><strong>Rp ${new Intl.NumberFormat('id-ID').format(total)}</strong></td></tr>
                </table>
            </div>
        </div>
    `;
    
    modal.show();
}
</script>

<style>
/* Modern Professional Hotel Booking System */
body {
    background: linear-gradient(135deg, #f5f7fa 0%, #e8ecef 100%);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Card Styling */
.card {
    border-radius: 16px;
    border: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    background: white;
    transition: all 0.3s ease;
    overflow: hidden;
}
.card:hover {
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

/* Stat Cards */
.stat-card {
    border-left: 5px solid rgba(255,255,255,0.3);
    transition: all 0.3s ease;
}
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.2);
}
.stat-card h6 {
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    opacity: 0.95;
}
.stat-card h2 {
    font-size: 2.5rem;
    font-weight: 800;
}
.stat-icon {
    font-size: 3rem;
    opacity: 0.2;
}

/* Card Header */
.card-header {
    border-radius: 16px 16px 0 0 !important;
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
    border-bottom: 3px solid #e2e8f0;
    padding: 1.25rem 1.5rem;
}
.card-header h5 {
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}

/* Table Styling */
.table {
    margin-bottom: 0;
}
.table thead th {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    font-weight: 700;
    font-size: 0.75rem;
    color: #475569;
    border-bottom: 3px solid #cbd5e1;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 1rem;
    white-space: nowrap;
}
.table tbody tr {
    transition: all 0.2s ease;
    border-bottom: 1px solid #f1f5f9;
}
.table tbody tr:hover {
    background: linear-gradient(135deg, #f8fafc 0%, #f0f9ff 100%);
    transform: scale(1.01);
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.table tbody td {
    padding: 1rem;
    color: #334155;
    font-weight: 500;
    vertical-align: middle;
}

/* Avatar Circle */
.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1rem;
    box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
}

/* Buttons */
.btn {
    border-radius: 10px;
    padding: 0.625rem 1.5rem;
    font-weight: 600;
    border: none;
    transition: all 0.3s ease;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.2);
}
.btn-primary {
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
}
.btn-success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}
.btn-info {
    background: linear-gradient(135deg, #0ea5e9 0%, #0369a1 100%);
}
.btn-secondary {
    background: linear-gradient(135deg, #64748b 0%, #475569 100%);
}
.btn-outline-secondary {
    border: 2px solid #cbd5e1;
    color: #64748b;
    background: white;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.btn-outline-secondary:hover {
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    border-color: #94a3b8;
    color: #475569;
}

/* Form Controls */
.form-control, .form-select {
    border-radius: 10px;
    border: 2px solid #e2e8f0;
    padding: 0.7rem 1rem;
    transition: all 0.3s ease;
    font-size: 0.875rem;
}
.form-control:focus, .form-select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.15);
    transform: translateY(-1px);
}
.form-label {
    font-weight: 600;
    color: #475569;
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
}

/* Badges */
.badge {
    padding: 0.5em 1em;
    font-weight: 600;
    letter-spacing: 0.5px;
    border-radius: 8px;
    font-size: 0.75rem;
}

/* Empty State */
.empty-state {
    padding: 3rem 1rem;
}
.empty-state i {
    display: block;
    margin: 0 auto;
}

/* Card Footer */
.card-footer {
    background: #f8fafc;
    border-top: 2px solid #e2e8f0;
    padding: 1rem 1.5rem;
}

/* Typography */
h2 {
    font-weight: 800;
    color: #1e293b;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.05);
}

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.card {
    animation: fadeIn 0.5s ease-out;
}

/* Print Styles */
@media print {
    body { background: white; }
    .btn, .card-header .d-flex { display: none !important; }
    .card { box-shadow: none; border: 1px solid #ddd; }
}

/* Responsive */
@media (max-width: 768px) {
    .stat-card h2 { font-size: 1.75rem; }
    .table { font-size: 0.875rem; }
    .avatar-circle { width: 32px; height: 32px; font-size: 0.875rem; }
}
</style>
@endsection
