@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4">Daftar Reservasi</h1>
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Pemesan</th>
                            <th>Kamar</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservasis as $r)
                        <tr>
                            <td><strong>#{{ $r->id }}</strong></td>
                            <td>{{ $r->nama_pemesan ?? $r->user->name ?? '-' }}</td>
                            <td>{{ $r->kamar->tipe ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($r->tgl_checkin)->format('d M Y') }} - {{ \Carbon\Carbon::parse($r->tgl_checkout)->format('d M Y') }}</td>
                            <td>
                                @if($r->status == 'cancelled')
                                    <span class="badge bg-danger">Batal</span>
                                @elseif($r->status == 'paid')
                                    <span class="badge bg-success">Paid</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($r->status) }}</span>
                                @endif
                            </td>
                            <td>Rp {{ number_format($r->total_harga ?? 0, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('admin.reservasi.show', $r->id) }}" class="btn btn-sm btn-info">Detail</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data reservasi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            {{ $reservasis->links() }}
        </div>
    </div>
</div>
@endsection
