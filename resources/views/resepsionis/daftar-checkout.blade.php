@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Daftar Check-out</h2>
        <a href="{{ route('resepsionis.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            @if($reservasis->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Nama Pelanggan</th>
                                <th>Kamar</th>
                                <th>Tanggal Check-in</th>
                                <th>Tanggal Check-out</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reservasis as $reservasi)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $reservasi->pelanggan->nama }}</td>
                                    <td>
                                        {{ $reservasi->kamar->no_kamar }} ({{ $reservasi->kamar->tipe }})
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($reservasi->tgl_checkin)->format('d F Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($reservasi->tgl_checkout)->format('d F Y') }}</td>
                                    <td>
                                        <span class="badge bg-warning">{{ $reservasi->status }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('resepsionis.checkout.form', $reservasi->id) }}"
                                           class="btn btn-warning btn-sm">
                                            <i class="fas fa-sign-out-alt"></i> Check-out
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-bed fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Tidak ada reservasi untuk check-out</h5>
                    <p class="text-muted">Semua tamu masih menginap atau belum ada yang check-in.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
