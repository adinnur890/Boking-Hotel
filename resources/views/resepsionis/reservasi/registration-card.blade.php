@extends('layouts.app')

@section('title', 'Registration Card')

@section('content')
<style>
    @media print {
        body * { visibility: hidden; }
        #registration-card, #registration-card * { visibility: visible; }
        #registration-card { position: absolute; left: 0; top: 0; width: 100%; }
        .print-btn { display: none !important; }
    }
    #registration-card {
        max-width: 700px;
        min-width: 500px;
        margin: 30px auto;
        background: linear-gradient(135deg, #f8fafc 60%, #e5e9f2 100%);
        border-radius: 18px;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.18);
        padding: 2.5rem 2.5rem 2rem 2.5rem;
        font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
        color: #2d2d2d;
        border: 1.5px solid #e0e6ed;
        position: relative;
    }
    .hotel-header {
        display: flex;
        align-items: center;
        margin-bottom: 2rem;
    }
    .hotel-logo {
        width: 70px;
        height: 70px;
        object-fit: contain;
        margin-right: 1.5rem;
    }
    .hotel-name {
        font-size: 2.1rem;
        font-weight: 700;
        letter-spacing: 2px;
        color: #2a2a2a;
        font-family: 'Playfair Display', serif;
    }
    .card-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #7b5c2e;
        margin-bottom: 1.2rem;
        letter-spacing: 1px;
    }
    .info-table {
        width: 100%;
        margin-bottom: 1.5rem;
    }
    .info-table td {
        padding: 0.5rem 0.7rem;
        font-size: 1.08rem;
        border: none;
    }
    .info-label {
        color: #7b5c2e;
        font-weight: 500;
        width: 38%;
        vertical-align: top;
    }
    .info-value {
        color: #2d2d2d;
        font-weight: 400;
    }
    .validity {
        margin-top: 1.2rem;
        font-size: 1.08rem;
        color: #4b4b4b;
        font-style: italic;
    }
    .print-btn {
        display: inline-block;
        margin: 1.5rem auto 0 auto;
        padding: 0.6rem 2.2rem;
        font-size: 1.1rem;
        font-weight: 600;
        color: #fff;
        background: linear-gradient(90deg, #b9935a 0%, #7b5c2e 100%);
        border: none;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(123, 92, 46, 0.08);
        transition: background 0.2s;
        cursor: pointer;
    }
    .print-btn:hover {
        background: linear-gradient(90deg, #7b5c2e 0%, #b9935a 100%);
    }
    .watermark {
        position: absolute;
        bottom: 18px;
        right: 24px;
        font-size: 0.95rem;
        color: #b9935a;
        opacity: 0.18;
        font-family: 'Playfair Display', serif;
        pointer-events: none;
        user-select: none;
    }
</style>
<div id="registration-card">
    <div class="hotel-header">
        <img src="{{ asset('build/augusta-logo.png') }}" alt="Augusta Hotels Logo" class="hotel-logo">
        <span class="hotel-name">Augusta Hotels</span>
    </div>
    <div class="card-title">Hotel Guest Registration Card</div>
    <table class="info-table">
        <tr>
            <td class="info-label">Nama Tamu</td>
            <td class="info-value">{{ $reservasi->nama_pemesan }}</td>
        </tr>
        <tr>
            <td class="info-label">No KTP</td>
            <td class="info-value">{{ $reservasi->no_ktp }}</td>
        </tr>
        <tr>
            <td class="info-label">Nomor Kamar</td>
            <td class="info-value">{{ $reservasi->kamar ? $reservasi->kamar->nomor_kamar : '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Tipe Kamar</td>
            <td class="info-value">{{ $reservasi->kamar ? $reservasi->kamar->tipe : '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Tanggal Check-in</td>
            <td class="info-value">{{ \\Carbon\\Carbon::parse($reservasi->tgl_checkin)->format('d M Y') }}</td>
        </tr>
        <tr>
            <td class="info-label">Tanggal Check-out</td>
            <td class="info-value">{{ \\Carbon\\Carbon::parse($reservasi->tgl_checkout)->format('d M Y') }}</td>
        </tr>
        <tr>
            <td class="info-label">Kode Booking</td>
            <td class="info-value">{{ $reservasi->kode_booking }}</td>
        </tr>
    </table>
    <div class="validity">
        Masa berlaku kartu: {{ \\Carbon\\Carbon::parse($reservasi->tgl_checkin)->format('d M Y') }} - {{ \\Carbon\\Carbon::parse($reservasi->tgl_checkout)->format('d M Y') }}
    </div>
    <button class="print-btn" onclick="window.print()">
        <i class="bi bi-printer"></i> Print Card
    </button>
    <div class="watermark">Augusta Hotels</div>
</div>
@endsection
