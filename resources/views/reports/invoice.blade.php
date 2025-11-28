<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $booking->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #222; }
        .header { text-align: center; margin-bottom: 30px; }
        .invoice-box { max-width: 700px; margin: auto; border: 1px solid #eee; padding: 30px; background: #fff; }
        .details { margin-bottom: 20px; }
        .details th, .details td { text-align: left; padding: 4px 8px; }
        .summary { margin-top: 30px; }
        .summary th, .summary td { padding: 4px 8px; }
        .total { font-size: 1.2em; font-weight: bold; }
        .right { text-align: right; }
    </style>
</head>
<body>
<div class="invoice-box">
    <div class="header">
        <h2>Hotel Invoice</h2>
        <p>Booking ID: #{{ $booking->id }}</p>
    </div>
    <table class="details" width="100%">
        <tr><th>Guest</th><td>{{ $booking->guest->nama }}</td></tr>
        <tr><th>Email</th><td>{{ $booking->guest->email }}</td></tr>
        <tr><th>Room</th><td>{{ $booking->kamar->no_kamar }}</td></tr>
        <tr><th>Check-in</th><td>{{ $booking->check_in }}</td></tr>
        <tr><th>Check-out</th><td>{{ $booking->check_out }}</td></tr>
        <tr><th>Payment</th><td>{{ ucfirst($booking->payment_method) }}</td></tr>
    </table>
    <table class="summary" width="100%">
        <tr><th>Description</th><th class="right">Amount</th></tr>
        <tr><td>Room Charge</td><td class="right">Rp {{ number_format($booking->total_price,0,',','.') }}</td></tr>
        <tr><td>Tax (10%)</td><td class="right">Rp {{ number_format($booking->total_price*0.1,0,',','.') }}</td></tr>
        <tr class="total"><td>Total</td><td class="right">Rp {{ number_format($booking->total_price*1.1,0,',','.') }}</td></tr>
    </table>
    <p style="margin-top:40px; text-align:center;">Thank you for staying with us!</p>
</div>
</body>
</html>
