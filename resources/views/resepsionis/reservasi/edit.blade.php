@extends('layouts.app')

@section('title', 'Edit Reservasi')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Edit Reservasi</h2>
            <p class="text-muted mb-0">Kode Booking: <strong>{{ $reservasi->kode_booking }}</strong></p>
        </div>
        <a href="{{ route('resepsionis.reservasi.show', $reservasi->id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('resepsionis.reservasi.update', $reservasi->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Tamu <span class="text-danger">*</span></label>
                        <input type="text" name="nama_pemesan" class="form-control" value="{{ old('nama_pemesan', $reservasi->nama_pemesan) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email_pemesan" class="form-control" value="{{ old('email_pemesan', $reservasi->email_pemesan) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="no_telepon_pemesan" class="form-control" value="{{ old('no_telepon_pemesan', $reservasi->no_telepon_pemesan) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. KTP <span class="text-danger">*</span></label>
                        <input type="text" name="no_ktp" class="form-control" value="{{ old('no_ktp', $reservasi->no_ktp) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Alamat <span class="text-danger">*</span></label>
                        <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $reservasi->alamat) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pilih Kamar <span class="text-danger">*</span></label>
                        <select name="kamar_id" class="form-select" required>
                            <option value="">-- Pilih Kamar --</option>
                            @foreach($kamars ?? [] as $kamar)
                                <option value="{{ $kamar->id }}" {{ $reservasi->id_kamar == $kamar->id ? 'selected' : '' }}>
                                    {{ $kamar->no_kamar }} - {{ $kamar->tipeKamar->nama ?? 'Standard' }} (Rp {{ number_format($kamar->harga, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Check-in <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_checkin" class="form-control" value="{{ old('tgl_checkin', $reservasi->tgl_checkin) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Check-out <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_checkout" class="form-control" value="{{ old('tgl_checkout', $reservasi->tgl_checkout) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah Tamu <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_tamu" class="form-control" min="1" max="10" value="{{ old('jumlah_tamu', $reservasi->jumlah_tamu) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total Harga <span class="text-danger">*</span></label>
                        <input type="number" name="total_harga" class="form-control" min="0" value="{{ old('total_harga', abs($reservasi->total_harga)) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="unpaid" {{ $reservasi->status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            <option value="paid" {{ $reservasi->status == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="batal" {{ $reservasi->status == 'batal' ? 'selected' : '' }}>Batal</option>
                            <option value="cancelled" {{ $reservasi->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="catatan" class="form-control" rows="3">{{ old('catatan', $reservasi->catatan_tambahan) }}</textarea>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Update Reservasi
                    </button>
                    <a href="{{ route('resepsionis.reservasi.show', $reservasi->id) }}" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 10px;
}
.form-label {
    font-weight: 500;
}
.btn {
    border-radius: 8px;
}
</style>
@endsection
