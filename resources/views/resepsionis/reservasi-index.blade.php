@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Manajemen Reservasi</h2>

    <div class="card mt-4">
        <div class="card-body">
            @if($reservasis->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Pelanggan</th>
                                <th>Kamar</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reservasis as $reservasi)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $reservasi->pelanggan->nama }}</td>
                                    <td>{{ $reservasi->kamar->no_kamar }}</td>
                                    <td>{{ $reservasi->tgl_checkin }}</td>
                                    <td>{{ $reservasi->tgl_checkout }}</td>
                                    <td>
                                        <span class="badge
                                            @if($reservasi->status == 'Paid') bg-success
                                            @elseif($reservasi->status == 'Checked In') bg-primary
                                            @elseif($reservasi->status == 'Checked Out') bg-secondary
                                            @else bg-warning @endif">
                                            {{ $reservasi->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('resepsionis.reservasi.show', $reservasi->id) }}"
                                           class="btn btn-info btn-sm">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center">Tidak ada data reservasi.</p>
            @endif
        </div>
    </div>
</div>
@endsection
