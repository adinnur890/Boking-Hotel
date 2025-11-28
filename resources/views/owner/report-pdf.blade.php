<!DOCTYPE html>
<html>
<head>
    <title>Financial Report</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .header { text-align: center; margin-bottom: 30px; }
        .total { font-weight: bold; background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Financial Report</h1>
        <p>Period: {{ $startDate }} to {{ $endDate }}</p>
        <p>Generated: {{ date('d M Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Booking Code</th>
                <th>Room</th>
                <th>Total Bill</th>
                <th>Additional Charges</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; $totalAdditional = 0; @endphp
            @foreach($data as $row)
            <tr>
                <td>{{ \Carbon\Carbon::parse($row->created_at)->format('d M Y') }}</td>
                <td>{{ $row->kode_booking }}</td>
                <td>{{ $row->no_kamar }}</td>
                <td>Rp {{ number_format($row->total_bill, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($row->additional_charges, 0, ',', '.') }}</td>
            </tr>
            @php 
                $total += $row->total_bill; 
                $totalAdditional += $row->additional_charges;
            @endphp
            @endforeach
            <tr class="total">
                <td colspan="3">TOTAL</td>
                <td>Rp {{ number_format($total, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($totalAdditional, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
