@extends('layouts.app')
@section('title', 'Registration Card')
@section('content')
<style>
@media print {
  body { background: #fff !important; }
  .no-print { display: none !important; }
  .card-reg { box-shadow: none !important; border: none !important; }
}
.card-reg {
  max-width: 700px;
  margin: 30px auto;
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 4px 24px rgba(0,0,0,0.10);
  border: 1px solid #e0e0e0;
  padding: 2.5rem 2.5rem 2rem 2.5rem;
  font-family: 'Segoe UI', Arial, sans-serif;
}
.header-hotel {
  display: flex;
  align-items: center;
  gap: 1.5rem;
  border-bottom: 2px solid #198754;
  padding-bottom: 1rem;
  margin-bottom: 2rem;
}
.header-hotel img {
  height: 64px;
  width: 64px;
  object-fit: contain;
  border-radius: 8px;
  background: #f8f9fa;
}
.hotel-name {
  font-size: 2rem;
  font-weight: 700;
  color: #198754;
  letter-spacing: 1px;
}
.reg-title {
  font-size: 1.3rem;
  font-weight: 600;
  color: #333;
  margin-bottom: 1.5rem;
  letter-spacing: 0.5px;
}
.info-table {
  width: 100%;
  font-size: 1.1rem;
  margin-bottom: 1.5rem;
}
.info-table th {
  text-align: left;
  color: #888;
  font-weight: 500;
  width: 38%;
  padding: 6px 0;
}
.info-table td {
  color: #222;
  font-weight: 600;
  padding: 6px 0;
}
.ref-box {
  background: #f1f3f4;
  border-radius: 8px;
  padding: 0.7rem 1.2rem;
  font-size: 1.1rem;
  font-weight: 600;
  color: #198754;
  letter-spacing: 1px;
  margin-bottom: 1.5rem;
  display: inline-block;
}
.print-btn {
  margin-top: 1.5rem;
  display: flex;
  justify-content: flex-end;
}
.print-btn button {
  background: #198754;
  color: #fff;
  border: none;
  border-radius: 6px;
  padding: 0.7rem 2.2rem;
  font-size: 1.1rem;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.2s;
}
.print-btn button:hover {
  background: #145c32;
}
.signature {
  margin-top: 2.5rem;
  display: flex;
  justify-content: flex-end;
  align-items: flex-end;
  gap: 3rem;
}
.signature .label {
  color: #888;
  font-size: 1rem;
}
.signature .sign {
  border-bottom: 1px solid #bbb;
  min-width: 180px;
  height: 2.2rem;
  margin-bottom: 0.2rem;
}
</style>
<div class="card-reg" style="width: 100%;">
  <div class="header-hotel">
    <img src="{{ asset('public/logo-hotel.png') }}" alt="Hotel Logo">
    <div>
      <div class="hotel-name">Hotel Bintang 5</div>
      <div style="color:#888; font-size:1.1rem;">Jl. Contoh Alamat No. 123, Kota</div>
    </div>
  </div>
  <div class="reg-title">Registration Card</div>
  <div class="ref-box">Booking Ref: <b>{{ $reservasi->kode_booking }}</b></div>
  <table class="info-table">
    <tr>
      <th>Nama Tamu</th>
      <td>{{ $reservasi->nama_pemesan ?? $reservasi->pelanggan->nama ?? '-' }}</td>
    </tr>
    <tr>
      <th>No KTP</th>
      <td>{{ $reservasi->no_ktp ?? '-' }}</td>
    </tr>
    <tr>
      <th>No Kamar</th>
      <td>{{ $reservasi->kamar->no_kamar ?? '-' }}</td>
    </tr>
    <tr>
      <th>Tipe Kamar</th>
      <td>{{ $reservasi->kamar->tipe_kamar ?? '-' }}</td>
    </tr>
    <tr>
      <th>Tanggal Check-in</th>
      <td>{{ \Carbon\Carbon::parse($reservasi->tgl_checkin)->format('d F Y') }}</td>
    </tr>
    <tr>
      <th>Tanggal Check-out</th>
      <td>{{ \Carbon\Carbon::parse($reservasi->tgl_checkout)->format('d F Y') }}</td>
    </tr>
    <tr>
      <th>Email</th>
      <td>{{ $reservasi->email_pemesan ?? $reservasi->pelanggan->email ?? '-' }}</td>
    </tr>
    <tr>
      <th>No Telepon</th>
      <td>{{ $reservasi->no_telepon_pemesan ?? $reservasi->pelanggan->no_telp ?? '-' }}</td>
    </tr>
  </table>
  <div class="signature">
    <div>
      <div class="label">Tanda Tangan Tamu</div>
      <div class="sign"></div>
    </div>
    <div>
      <div class="label">Tanda Tangan Resepsionis</div>
      <div class="sign"></div>
    </div>
  </div>
  <div class="print-btn no-print">
    <button onclick="window.print()"><i class="fas fa-print me-2"></i>Print Card</button>
  </div>
</div>
<script>
// Auto print setelah load (optional, bisa di-nonaktifkan jika tidak diinginkan)
// window.onload = function() { window.print(); };
</script>
@endsection
