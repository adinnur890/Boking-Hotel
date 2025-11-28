@extends('layouts.app')

@section('title', 'Kelola Kamar')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-door-open me-2"></i>Kelola Kamar</h2>
        <a href="/admin/rooms/create" class="btn btn-primary btn-modern">
            <i class="fas fa-plus me-2"></i>Tambah Kamar
        </a>
    </div>

    <!-- Search Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="/admin/rooms" class="row g-3">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari nomor kamar..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="tipe_kamar_id" class="form-select">
                        <option value="">Semua Tipe</option>
                        @foreach($tipeKamars as $tipe)
                            <option value="{{ $tipe->id }}" {{ request('tipe_kamar_id') == $tipe->id ? 'selected' : '' }}>
                                {{ $tipe->nama_tipe }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-2"></i>Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Rooms Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th><i class="fas fa-hashtag me-2"></i>No Kamar</th>
                            <th><i class="fas fa-bed me-2"></i>Tipe</th>
                            <th><i class="fas fa-info-circle me-2"></i>Status</th>
                            <th><i class="fas fa-money-bill-wave me-2"></i>Harga</th>
                            <th class="text-center"><i class="fas fa-cog me-2"></i>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kamars as $kamar)
                        <tr>
                            <td><span class="badge bg-dark fs-6">{{ $kamar->no_kamar }}</span></td>
                            <td><span class="badge bg-info">{{ $kamar->tipeKamar->nama_tipe ?? '-' }}</span></td>
                            <td>
                                @if($kamar->status == 'tersedia')
                                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Tersedia</span>
                                @elseif($kamar->status == 'terisi')
                                    <span class="badge bg-danger"><i class="fas fa-user me-1"></i>Terisi</span>
                                @elseif($kamar->status == 'dipesan')
                                    <span class="badge bg-warning"><i class="fas fa-clock me-1"></i>Dipesan</span>
                                @else
                                    <span class="badge bg-secondary"><i class="fas fa-tools me-1"></i>Maintenance</span>
                                @endif
                            </td>
                            <td><strong class="text-primary">Rp {{ number_format($kamar->harga, 0, ',', '.') }}</strong></td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="/admin/rooms/{{ $kamar->id }}/edit" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="/admin/rooms/{{ $kamar->id }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin hapus kamar {{ $kamar->no_kamar }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                <div class="text-muted">
                    <i class="fas fa-info-circle me-2"></i>Menampilkan {{ $kamars->firstItem() }} - {{ $kamars->lastItem() }} dari {{ $kamars->total() }} kamar
                </div>
                <div>
                    {{ $kamars->links() }}
                </div>
            </div>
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

.btn-modern:active {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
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
