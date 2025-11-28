@extends('layouts.app')

@section('title', 'Kelola Tamu')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-users me-2"></i>Kelola Tamu</h2>
        <a href="{{ route('admin.guests.create') }}" class="btn btn-primary btn-modern">
            <i class="fas fa-user-plus me-2"></i>Tambah Tamu
        </a>
    </div>

    <!-- Search Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-9">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari nama/email/telepon..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-2"></i>Cari</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Guests Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th><i class="fas fa-user me-2"></i>Nama</th>
                            <th><i class="fas fa-envelope me-2"></i>Email</th>
                            <th><i class="fas fa-phone me-2"></i>Telepon</th>
                            <th><i class="fas fa-id-card me-2"></i>No Identitas</th>
                            <th><i class="fas fa-star me-2"></i>Loyalty Points</th>
                            <th class="text-center"><i class="fas fa-cog me-2"></i>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($guests as $guest)
                        <tr>
                            <td><strong>{{ $guest->name }}</strong></td>
                            <td><span class="text-muted">{{ $guest->email }}</span></td>
                            <td><span class="badge bg-secondary">{{ $guest->phone }}</span></td>
                            <td><code>{{ $guest->identity_number }}</code></td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    <i class="fas fa-trophy me-1"></i>{{ $guest->loyalty_points }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.guests.show', $guest->id) }}" class="btn btn-info btn-sm" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.guests.edit', $guest->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.guests.destroy', $guest->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin hapus tamu {{ $guest->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Tidak ada data tamu.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($guests->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                <div>
                    @if($guests->onFirstPage())
                        <span class="btn btn-secondary btn-sm disabled"><i class="fas fa-chevron-left me-1"></i>Previous</span>
                    @else
                        <a href="{{ $guests->previousPageUrl() }}" class="btn btn-primary btn-sm"><i class="fas fa-chevron-left me-1"></i>Previous</a>
                    @endif
                </div>
                <div class="text-muted">
                    <i class="fas fa-info-circle me-2"></i>Halaman {{ $guests->currentPage() }} dari {{ $guests->lastPage() }}
                </div>
                <div>
                    @if($guests->hasMorePages())
                        <a href="{{ $guests->nextPageUrl() }}" class="btn btn-primary btn-sm">Next<i class="fas fa-chevron-right ms-1"></i></a>
                    @else
                        <span class="btn btn-secondary btn-sm disabled">Next<i class="fas fa-chevron-right ms-1"></i></span>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
body {
    background: linear-gradient(135deg, #f5f7fa 0%, #e8ecef 100%);
}

.card {
    border-radius: 16px;
    border: none;
    transition: all 0.3s ease;
}

.card:hover {
    box-shadow: 0 8px 24px rgba(0,0,0,0.12) !important;
}

.btn-modern {
    border-radius: 12px;
    padding: 0.75rem 2rem;
    font-weight: 700;
    font-size: 1rem;
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    border: none;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s;
}

.btn-modern:hover::before {
    left: 100%;
}

.btn-modern:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.6);
    background: linear-gradient(135deg, #2563eb 0%, #1e3a8a 100%);
}

.table thead th {
    font-weight: 700;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
    color: #1e293b;
}

.table tbody tr {
    transition: all 0.2s ease;
}

.table tbody tr:hover {
    background: #f8fafc;
    transform: scale(1.01);
}

.badge {
    padding: 0.5rem 0.75rem;
    font-weight: 600;
}

.btn-group .btn {
    border-radius: 8px;
    margin: 0 2px;
}

h2 {
    font-weight: 800;
    color: #1e293b;
}

.input-group-text {
    background: #f8fafc;
    border-right: none;
}

.form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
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
