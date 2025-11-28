@extends('layouts.app')

@section('title', 'Manajemen Staf')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-users me-2"></i>Manajemen Staf</h2>
        <a href="{{ route('owner.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="row mb-4 g-3">
        <div class="col-md-6">
            <div class="card stat-card bg-primary text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-user-shield me-2"></i>Total Admin</h6>
                        <h2 class="mb-0 fw-bold">{{ $adminCount }}</h2>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card stat-card bg-success text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-user-check me-2"></i>Total Resepsionis</h6>
                        <h2 class="mb-0 fw-bold">{{ $resepsionisCount }}</h2>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Staff List --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Staf</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="50" class="text-center">#</th>
                            <th><i class="fas fa-user me-1"></i>Nama</th>
                            <th><i class="fas fa-envelope me-1"></i>Email</th>
                            <th width="120" class="text-center"><i class="fas fa-id-badge me-1"></i>Role</th>
                            <th width="130"><i class="fas fa-calendar-plus me-1"></i>Bergabung</th>
                            <th width="130"><i class="fas fa-clock me-1"></i>Update Terakhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($staff as $index => $member)
                        <tr class="align-middle">
                            <td class="text-center fw-semibold">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-2">{{ strtoupper(substr($member->name, 0, 1)) }}</div>
                                    <span class="fw-semibold">{{ $member->name }}</span>
                                </div>
                            </td>
                            <td>{{ $member->email }}</td>
                            <td class="text-center">
                                <span class="badge bg-{{ $member->role === 'admin' ? 'danger' : 'info' }} px-3 py-2">
                                    <i class="fas fa-{{ $member->role === 'admin' ? 'user-shield' : 'user' }} me-1"></i>
                                    {{ strtoupper($member->role) }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($member->created_at)->format('d M Y') }}</td>
                            <td><span class="text-muted">{{ \Carbon\Carbon::parse($member->updated_at)->diffForHumans() }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
body {
    background: linear-gradient(135deg, #f5f7fa 0%, #e8ecef 100%);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.card {
    border-radius: 16px;
    border: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    transition: all 0.3s ease;
}

.card:hover {
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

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
    font-size: 2.5rem;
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

.badge {
    padding: 0.5em 1em;
    font-weight: 600;
    letter-spacing: 0.5px;
    border-radius: 8px;
    font-size: 0.75rem;
}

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

.btn-secondary {
    background: linear-gradient(135deg, #64748b 0%, #475569 100%);
}

h2 {
    font-weight: 800;
    color: #1e293b;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.card {
    animation: fadeIn 0.5s ease-out;
}
</style>
@endsection
