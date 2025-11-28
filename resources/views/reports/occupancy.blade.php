@extends('layouts.app')
@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Occupancy Analytics</h1>
    <form method="GET" class="mb-4 flex gap-2 items-end">
        <input type="date" name="start" value="{{ $start }}" class="border rounded px-3 py-2">
        <input type="date" name="end" value="{{ $end }}" class="border rounded px-3 py-2">
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Filter</button>
    </form>
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold print-header">Occupancy Analytics</h1>
        <div class="flex gap-2">
            <a href="{{ route('reports.occupancy.export', ['range'=>$start.' to '.$end]) }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 export-btn">Export Excel</a>
            <button onclick="window.print()" class="px-4 py-2 bg-gray-600 text-white rounded print-btn">Print</button>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-4 flex flex-col items-center">
            <div class="text-xs text-gray-500">Avg. Occupancy</div>
            <div class="text-xl font-bold text-blue-700">{{ round(collect($occupancyData)->avg('rate'),1) }}%</div>
        </div>
        <div class="bg-white rounded-xl shadow p-4 flex flex-col items-center">
            <div class="text-xs text-gray-500">Days</div>
            <div class="text-xl font-bold">{{ count($occupancyData) }}</div>
        </div>
        <div class="bg-white rounded-xl shadow p-4 flex flex-col items-center">
            <div class="text-xs text-gray-500">Rooms</div>
            <div class="text-xl font-bold">{{ \App\Models\Kamar::count() }}</div>
        </div>
    </div>
    <div class="mb-4">
        <canvas id="occChart" height="80"></canvas>
    </div>
    @if(isset($prevData))
        <div class="mb-4">
            <canvas id="occCompareChart" height="60"></canvas>
        </div>
    @endif
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const occCtx = document.getElementById('occChart').getContext('2d');
new Chart(occCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_column($occupancyData,'date')) !!},
        datasets: [{
            label: 'Occupancy Rate (%)',
            data: {!! json_encode(array_column($occupancyData,'rate')) !!},
            borderColor: '#2563eb',
            backgroundColor: 'rgba(99,102,241,0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {responsive: true, plugins: {legend: {display: true}}}
});
@if(isset($prevData))
const occCompareCtx = document.getElementById('occCompareChart').getContext('2d');
new Chart(occCompareCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_column($prevData,'date')) !!},
        datasets: [
            {
                label: 'Previous Period',
                data: {!! json_encode(array_column($prevData,'rate')) !!},
                borderColor: '#f59e42',
                backgroundColor: 'rgba(245,158,66,0.1)',
                fill: true,
                tension: 0.4
            },
            {
                label: 'Current Period',
                data: {!! json_encode(array_column($occupancyData,'rate')) !!},
                borderColor: '#2563eb',
                backgroundColor: 'rgba(99,102,241,0.1)',
                fill: true,
                tension: 0.4
            }
        ]
    },
    options: {responsive: true, plugins: {legend: {display: true}}}
});
@endif
</script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="/js/daterange.js"></script>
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
<div class="print-footer">Generated by Boking-Hotel &copy; {{ date('Y') }}</div>
@endsection
