@extends('layouts.app')

@section('title', 'Edit Kamar - Hotel Admin')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Kamar</h1>
        <a href="/admin/rooms" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="/admin/rooms/{{ $kamar->id }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor Kamar</label>
                        <input type="text" class="form-control" name="no_kamar" value="{{ $kamar->no_kamar }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tipe Kamar</label>
                        <select class="form-select" name="tipe_kamar_id" required>
                            <option value="">Pilih Tipe</option>
                            @foreach($tipeKamars as $tipe)
                                <option value="{{ $tipe->id }}" {{ $kamar->tipe_kamar_id == $tipe->id ? 'selected' : '' }}>
                                    {{ $tipe->nama_tipe }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="Tersedia" {{ $kamar->status == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="Terisi" {{ $kamar->status == 'Terisi' ? 'selected' : '' }}>Terisi</option>
                            <option value="Bersih-bersih" {{ $kamar->status == 'Bersih-bersih' ? 'selected' : '' }}>Bersih-bersih</option>
                            <option value="Perbaikan" {{ $kamar->status == 'Perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" class="form-control" name="harga" value="{{ $kamar->harga }}" required>
                    </div>



                    <div class="col-12 mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="3">{{ $kamar->deskripsi }}</textarea>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Update Kamar</button>
                        <a href="/admin/rooms" class="btn btn-secondary">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
