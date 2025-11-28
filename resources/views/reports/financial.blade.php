@extends('layouts.app')
@section('content')
<link rel="stylesheet" href="/css/print-report.css" media="print">
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold print-header">Financial Report</h1>
    <div class="flex gap-2">
        <a href="{{ route('reports.financial.export', ['range'=>$start.' to '.$end]) }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 export-btn">Export Excel</a>
        <button onclick="window.print()" class="px-4 py-2 bg-gray-600 text-white rounded print-btn">Print</button>
    </div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow p-4 flex flex-col items-center">
        <div class="text-xs text-gray-500">Total Revenue</div>
        <div class="text-xl font-bold text-green-700">Rp {{ number_format($totalRevenue,0,',','.') }}</div>
    </div>
    <div class="bg-white rounded-xl shadow p-4 flex flex-col items-center">
        <div class="text-xs text-gray-500">Bookings</div>
        <div class="text-xl font-bold">{{ $bookings->count() }}</div>
    </div>
    <div class="bg-white rounded-xl shadow p-4 flex flex-col items-center">
        <div class="text-xs text-gray-500">Revenue Change</div>
        <div class="text-xl font-bold {{ $revenueChange > 0 ? 'text-green-600' : ($revenueChange < 0 ? 'text-red-600' : 'text-gray-600') }}">
            {{ $revenueChange > 0 ? '+' : '' }}{{ $revenueChange }}%
        </div>
    </div>
</div>
<form method="GET" class="mb-4 flex gap-2 items-end">
    <input type="date" name="start" value="{{ $start }}" class="border rounded px-3 py-2">
    <input type="date" name="end" value="{{ $end }}" class="border rounded px-3 py-2">
    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Filter</button>
</form>
<div class="mb-4 flex flex-wrap gap-2 items-end">
    <form method="GET" id="dateRangeForm" class="flex gap-2 items-end">
        <input type="hidden" name="start" value="{{ $start }}">
        <input type="hidden" name="end" value="{{ $end }}">
        <input type="text" name="range" class="date-range-input border rounded px-3 py-2" placeholder="Select date range" value="{{ request('range', $start.' to '.$end) }}" autocomplete="off" style="min-width:200px;">
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Filter</button>
    </form>
    <div class="flex gap-1 ml-2">
        <button class="preset-range px-2 py-1 bg-gray-200 rounded" data-range="today">Today</button>
        <button class="preset-range px-2 py-1 bg-gray-200 rounded" data-range="yesterday">Yesterday</button>
        <button class="preset-range px-2 py-1 bg-gray-200 rounded" data-range="this_week">This Week</button>
        <button class="preset-range px-2 py-1 bg-gray-200 rounded" data-range="this_month">This Month</button>
        <button class="preset-range px-2 py-1 bg-gray-200 rounded" data-range="last_month">Last Month</button>
    </div>
</div>
<div class="mb-4">Total Revenue: <span class="font-bold text-green-700">Rp {{ number_format($totalRevenue,0,',','.') }}</span></div>
@if(isset($revenueChange))
    <div class="mb-2 flex items-center gap-2">
        <span class="text-gray-600">vs previous period:</span>
        <span class="font-bold {{ $revenueChange > 0 ? 'text-green-600' : ($revenueChange < 0 ? 'text-red-600' : 'text-gray-600') }}">
            {{ $revenueChange > 0 ? '+' : '' }}{{ $revenueChange }}%
        </span>
        <span class="text-xs text-gray-400">(Prev: Rp {{ number_format($prevRevenue,0,',','.') }})</span>
    </div>
@endif
<div class="mb-4">
    <canvas id="paymentChart" height="80"></canvas>
</div>
<div class="overflow-x-auto bg-white rounded-xl shadow">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2">Booking ID</th>
                <th class="px-4 py-2">Guest</th>
                <th class="px-4 py-2">Room</th>
                <th class="px-4 py-2">Check-in</th>
                <th class="px-4 py-2">Check-out</th>
                <th class="px-4 py-2">Payment</th>
                <th class="px-4 py-2">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $b)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-4 py-2">{{ $b->id }}</td>
                <td class="px-4 py-2">{{ $b->guest->nama ?? '-' }}</td>
                <td class="px-4 py-2">{{ $b->kamar->no_kamar ?? '-' }}</td>
                <td class="px-4 py-2">{{ $b->check_in }}</td>
                <td class="px-4 py-2">{{ $b->check_out }}</td>
                <td class="px-4 py-2">{{ ucfirst($b->payment_method) }}</td>
                <td class="px-4 py-2">Rp {{ number_format($b->total_price,0,',','.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="/js/daterange.js"></script>
<script>
const ctx = document.getElementById('paymentChart').getContext('2d');
new Chart(ctx, {
    type: 'pie',
    data: {
        labels: {!! json_encode($byPayment->keys()) !!},
        datasets: [{
            data: {!! json_encode($byPayment->values()) !!},
            backgroundColor: ['#6366f1','#22c55e','#f59e42','#ef4444','#64748b']
        }]
    },
    options: {plugins: {legend: {position: 'bottom'}}}
});
</script>
<div class="print-footer">Generated by Boking-Hotel &copy; {{ date('Y') }}</div>
@endsection
