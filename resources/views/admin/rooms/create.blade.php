@extends('layouts.app')

@section('title', 'Tambah Kamar - Hotel Admin')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Kamar Baru</h1>
        <a href="/admin/rooms" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="/admin/rooms" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor Kamar *</label>
                        <input type="text" class="form-control" name="no_kamar" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tipe Kamar *</label>
                        <select class="form-select" name="tipe_kamar_id" required>
                            <option value="">Pilih Tipe</option>
                            @foreach($tipeKamars as $tipe)
                                <option value="{{ $tipe->id }}">{{ $tipe->nama_tipe }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status *</label>
                        <select class="form-select" name="status" required>
                            <option value="tersedia" selected>Tersedia</option>
                            <option value="terisi">Terisi</option>
                            <option value="dipesan">Dipesan</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga *</label>
                        <input type="number" class="form-control" name="harga" required>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Tambah Kamar</button>
                        <a href="/admin/rooms" class="btn btn-secondary">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
