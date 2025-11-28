@extends('layouts.app')

@section('title', 'Laporan Keuangan')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-chart-line me-2"></i>Laporan Keuangan</h2>
        <a href="{{ route('owner.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>

    {{-- Filter Form --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('owner.laporan-keuangan') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label"><i class="fas fa-calendar-alt me-1"></i>Tanggal Mulai</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="fas fa-calendar-alt me-1"></i>Tanggal Akhir</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('owner.export-report', ['start_date' => $startDate, 'end_date' => $endDate, 'format' => 'excel']) }}" class="btn btn-success">
                            <i class="fas fa-file-excel me-1"></i>Export Excel
                        </a>
                        <a href="{{ route('owner.export-report', ['start_date' => $startDate, 'end_date' => $endDate, 'format' => 'pdf']) }}" class="btn btn-danger">
                            <i class="fas fa-file-pdf me-1"></i>Export PDF
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="card stat-card bg-primary text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-money-bill-wave me-2"></i>Total Pendapatan</h6>
                        <h2 class="mb-0 fw-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-success text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-plus-circle me-2"></i>Biaya Tambahan</h6>
                        <h2 class="mb-0 fw-bold">Rp {{ number_format($totalAdditional, 0, ',', '.') }}</h2>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-coins"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-info text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-bed me-2"></i>Pendapatan Kamar</h6>
                        <h2 class="mb-0 fw-bold">Rp {{ number_format($totalRevenue - $totalAdditional, 0, ',', '.') }}</h2>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-hotel"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Daily Revenue Table --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5>Rincian Pendapatan Harian</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th class="text-end">Pendapatan Kamar</th>
                            <th class="text-end">Biaya Tambahan</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($revenue as $day)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($day->date)->format('d M Y') }}</td>
                            <td class="text-end">Rp {{ number_format($day->total - $day->additional, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($day->additional, 0, ',', '.') }}</td>
                            <td class="text-end"><strong>Rp {{ number_format($day->total, 0, ',', '.') }}</strong></td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-primary">
                        <tr>
                            <th>TOTAL</th>
                            <th class="text-end">Rp {{ number_format($totalRevenue - $totalAdditional, 0, ',', '.') }}</th>
                            <th class="text-end">Rp {{ number_format($totalAdditional, 0, ',', '.') }}</th>
                            <th class="text-end">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- Room Type Performance --}}
    <div class="card">
        <div class="card-header">
            <h5>Kinerja Tipe Kamar</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tipe Kamar</th>
                            <th class="text-center">Pemesanan</th>
                            <th class="text-end">Pendapatan</th>
                            <th class="text-end">Rata-rata per Pemesanan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roomTypeRevenue as $type)
                        <tr>
                            <td>{{ $type->tipe }}</td>
                            <td class="text-center">{{ $type->bookings }}</td>
                            <td class="text-end">Rp {{ number_format($type->revenue, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($type->revenue / $type->bookings, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<style>
.card {
    border-radius: 15px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.07);
    transition: all 0.3s;
    border: none;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}
.card-header {
    border-radius: 15px 15px 0 0 !important;
    font-weight: 600;
    padding: 1rem 1.5rem;
}

/* Stat Cards */
.stat-card {
    border-left: 5px solid rgba(255,255,255,0.3);
    transition: all 0.3s ease;
}
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.2) !important;
}
.stat-card h6 {
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    opacity: 0.95;
}
.stat-card h2 {
    font-size: 1.5rem;
    font-weight: 800;
}
.stat-icon {
    font-size: 3rem;
    opacity: 0.2;
}

.bg-primary {
    background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%) !important;
}
.bg-success {
    background: linear-gradient(135deg, #065f46 0%, #10b981 100%) !important;
}
.bg-info {
    background: linear-gradient(135deg, #0c4a6e 0%, #0ea5e9 100%) !important;
}
.table {
    border-radius: 10px;
    overflow: hidden;
}
.table thead th {
    background-color: #f8f9fa;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #dee2e6;
    padding: 1rem;
}
.table tbody tr {
    transition: all 0.2s;
}
.table tbody tr:hover {
    background-color: #f8f9fa;
    transform: scale(1.005);
}
.table tfoot {
    background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
    font-weight: 700;
}
.btn {
    border-radius: 10px;
    padding: 0.7rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s;
    border: none;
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
.btn-danger {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
}
.btn-secondary {
    background: linear-gradient(135deg, #64748b 0%, #475569 100%);
}
.form-control, .form-select {
    border-radius: 8px;
    border: 2px solid #e9ecef;
    padding: 0.6rem 1rem;
    transition: all 0.3s;
}
.form-control:focus, .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,.15);
    transform: translateY(-2px);
}
.form-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}
h2, h3, h5 {
    font-weight: 700;
    color: #2c3e50;
}
.text-end {
    font-weight: 600;
}
.table-responsive {
    border-radius: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}
</style>
@endsection
