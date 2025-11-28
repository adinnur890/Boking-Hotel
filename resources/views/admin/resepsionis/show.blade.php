@extends('layouts.app')

@section('title', 'Detail Resepsionis')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Resepsionis</h1>
        <a href="{{ route('admin.resepsionis.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
        </a>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>Informasi Resepsionis</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">Nama</th>
                            <td>{{ $resepsionis->nama }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $resepsionis->email }}</td>
                        </tr>
                        <tr>
                            <th>Telepon</th>
                            <td>{{ $resepsionis->no_telp ?? '-' }}</td>
                        </tr>
                        <tr>
                            <!-- Role field removed, not present in resepsionis table -->
                        </tr>
                        <tr>
                            <th>Tanggal Dibuat</th>
                            <td>{{ $resepsionis->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('admin.resepsionis.edit', $resepsionis->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-2"></i>Edit Resepsionis
                </a>
                <a href="{{ route('admin.resepsionis.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
