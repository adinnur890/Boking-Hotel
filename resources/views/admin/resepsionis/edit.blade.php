@extends('layouts.app')

@section('title', 'Edit Resepsionis')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Resepsionis</h1>
        <a href="{{ route('admin.resepsionis.show', $resepsionis->id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Detail
        </a>
    </div>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.resepsionis.update', $resepsionis->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $resepsionis->nama) }}" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $resepsionis->email) }}" required>
                </div>
                <div class="mb-3">
                    <label for="no_telepon" class="form-label">Telepon</label>
                    <input type="text" name="no_telp" id="no_telp" class="form-control" value="{{ old('no_telp', $resepsionis->no_telp) }}">
                </div>
                <!-- Role field removed, not present in resepsionis table -->
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Simpan Perubahan</button>
                <a href="{{ route('admin.resepsionis.show', $resepsionis->id) }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
