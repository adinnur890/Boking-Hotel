@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Check-in Reservasi #{{ $reservasi->kode_booking }}</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Data Tamu</h5>
                            <table class="table table-sm">
                                <tr>
                                    <td width="150">Nama</td>
                                    <td>: {{ $reservasi->nama_pemesan }}</td>
                                </tr>
                                <tr>
                                    <td>No. KTP</td>
                                    <td>: {{ $reservasi->no_ktp }}</td>
                                </tr>
                                <tr>
                                    <td>No. Telepon</td>
                                    <td>: {{ $reservasi->no_telepon_pemesan }}</td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td>: {{ $reservasi->email_pemesan }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Data Reservasi</h5>
                            <table class="table table-sm">
                                <tr>
                                    <td width="150">Kamar</td>
                                    <td>: {{ $reservasi->kamar->nama_kamar ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td>Check-in</td>
                                    <td>: {{ \Carbon\Carbon::parse($reservasi->tgl_checkin)->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td>Check-out</td>
                                    <td>: {{ \Carbon\Carbon::parse($reservasi->tgl_checkout)->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td>Jumlah Tamu</td>
                                    <td>: {{ $reservasi->jumlah_tamu }} orang</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <form action="{{ route('resepsionis.reservasi.checkin.process', $reservasi->id) }}" method="POST" class="mt-4">
                        @csrf
                        <div class="text-center">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-check"></i> Konfirmasi Check-in
                            </button>
                            <a href="{{ route('resepsionis.reservasi.show', $reservasi->id) }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
