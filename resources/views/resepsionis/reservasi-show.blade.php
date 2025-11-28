@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detail Reservasi</h2>

    <div class="card mt-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>Data Pelanggan</h5>
                    <p><strong>Nama:</strong> {{ $reservasi->pelanggan->nama }}</p>
                    <p><strong>Email:</strong> {{ $reservasi->pelanggan->email }}</p>
                    <p><strong>Telepon:</strong> {{ $reservasi->pelanggan->telepon ?? '-' }}</p>
                </div>
                <div class="col-md-6">
                    <h5>Data Kamar</h5>
                    <p><strong>No Kamar:</strong> {{ $reservasi->kamar->no_kamar }}</p>
                    <p><strong>Tipe:</strong> {{ $reservasi->kamar->tipe }}</p>
                    <p><strong>Harga:</strong> Rp {{ number_format($reservasi->kamar->harga, 0, ',', '.') }}</p>
                </div>
            </div>

            <hr>

            <div class="row">
                <div class="col-md-6">
                    <h5>Detail Reservasi</h5>
                    <p><strong>Check-in:</strong> {{ $reservasi->tgl_checkin }}</p>
                    <p><strong>Check-out:</strong> {{ $reservasi->tgl_checkout }}</p>
                    <p><strong>Durasi:</strong>
                        {{ \Carbon\Carbon::parse($reservasi->tgl_checkin)->diffInDays($reservasi->tgl_checkout) }} malam
                    </p>
                    <p><strong>Total Harga:</strong> Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</p>
                    <p><strong>DP Dibayar:</strong> Rp {{ number_format($reservasi->dp_dibayar ?? 0, 0, ',', '.') }}</p>
                    <p><strong>Status:</strong>
                        <span class="badge
                            @if(in_array(strtolower($reservasi->status), ['paid', 'confirmed'])) bg-success
                            @elseif(in_array(strtolower($reservasi->status), ['checked in', 'checked_in'])) bg-primary
                            @elseif(in_array(strtolower($reservasi->status), ['checked out', 'checked_out'])) bg-secondary
                            @elseif($reservasi->status == 'unpaid') bg-warning
                            @elseif($reservasi->status == 'cancelled') bg-danger
                            @else bg-info @endif">
                            {{ $reservasi->status }}
                        </span>
                    </p>
                </div>
                <div class="col-md-6">
                    <h5>Informasi Pembayaran</h5>
                    @if($reservasi->bukti_pembayaran)
                        <p><strong>Bukti Pembayaran:</strong></p>
                        <img src="{{ asset('storage/payments/' . $reservasi->bukti_pembayaran) }}"
                             alt="Bukti Pembayaran" class="img-thumbnail" style="max-height: 200px;">
                    @else
                        <p><strong>Bukti Pembayaran:</strong> Belum diupload</p>
                    @endif

                    @if($reservasi->nama_pengirim)
                        <p><strong>Nama Pengirim:</strong> {{ $reservasi->nama_pengirim }}</p>
                        <p><strong>Bank Pengirim:</strong> {{ $reservasi->bank_pengirim }}</p>
                        <p><strong>Jumlah Transfer:</strong> Rp {{ number_format($reservasi->jumlah_transfer ?? 0, 0, ',', '.') }}</p>
                    @endif
                </div>
            </div>

            <hr>

            <!-- ✅ TAMBAHKAN TOMBOL ACTION UNTUK CHECK-IN -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <h5>Aksi Reservasi</h5>

                    <!-- Tombol Check-in -->
                    @if(in_array(strtolower($reservasi->status), ['paid', 'confirmed']))
                        <a href="{{ route('resepsionis.form.checkin.by.id', $reservasi->id) }}"
                           class="btn btn-success btn-lg">
                            📝 Proses Check-in
                        </a>
                        <span class="text-muted ms-2">Reservasi siap untuk check-in</span>
                    @elseif(in_array(strtolower($reservasi->status), ['checked in', 'checked_in']))
                        <button class="btn btn-primary btn-lg" disabled>
                            ✅ Sudah Check-in
                        </button>
                        <span class="text-muted ms-2">Pelanggan sudah check-in</span>

                        <!-- Tombol Check-out untuk yang sudah check-in -->
                        <a href="{{ route('resepsionis.form.checkout.by.id', $reservasi->id) }}"
                           class="btn btn-warning btn-lg ms-2">
                            🚪 Proses Check-out
                        </a>
                    @elseif(in_array(strtolower($reservasi->status), ['checked out', 'checked_out']))
                        <button class="btn btn-secondary btn-lg" disabled>
                            🏁 Selesai
                        </button>
                        <span class="text-muted ms-2">Reservasi sudah selesai</span>
                    @else
                        <button class="btn btn-secondary btn-lg" disabled>
                            ⏳ Menunggu Pembayaran
                        </button>
                        <span class="text-muted ms-2">Reservasi belum dibayar</span>
                    @endif

                    <!-- Tombol Konfirmasi Pembayaran untuk Admin/Resepsionis -->
                    @if(in_array(strtolower($reservasi->status), ['unpaid', 'pending', 'menunggu konfirmasi']))
                        <form action="{{ route('resepsionis.confirm.payment', $reservasi->id) }}"
                              method="POST" class="d-inline ms-2">
                            @csrf
                            <button type="submit" class="btn btn-info btn-lg">
                                ✅ Konfirmasi Pembayaran
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('resepsionis.reservasi.index') }}" class="btn btn-secondary">
                    ← Kembali ke Daftar Reservasi
                </a>

                <!-- Tombol Edit Status (Optional) -->
                <button type="button" class="btn btn-outline-primary ms-2" data-bs-toggle="modal" data-bs-target="#editStatusModal">
                    ✏️ Edit Status
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Status -->
<div class="modal fade" id="editStatusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Status Reservasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('resepsionis.update.status', $reservasi->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="unpaid" {{ $reservasi->status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            <option value="paid" {{ $reservasi->status == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="confirmed" {{ $reservasi->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="checked_in" {{ in_array(strtolower($reservasi->status), ['checked in', 'checked_in']) ? 'selected' : '' }}>Checked In</option>
                            <option value="checked_out" {{ in_array(strtolower($reservasi->status), ['checked out', 'checked_out']) ? 'selected' : '' }}>Checked Out</option>
                            <option value="cancelled" {{ $reservasi->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
