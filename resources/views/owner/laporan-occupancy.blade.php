@extends('layouts.app')

@section('title', 'Laporan Okupansi')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-chart-pie me-2"></i>Laporan Okupansi</h2>
        <a href="{{ route('owner.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>

    {{-- Filter Form --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label"><i class="fas fa-calendar-alt me-1"></i>Tanggal Mulai</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="fas fa-calendar-alt me-1"></i>Tanggal Akhir</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="fas fa-bed me-1"></i>Tipe Kamar</label>
                    <select name="room_type" class="form-select">
                        <option value="" {{ $roomType == '' ? 'selected' : '' }}>Semua Tipe</option>
                        <option value="Standard" {{ $roomType == 'Standard' ? 'selected' : '' }}>Standard</option>
                        <option value="Deluxe" {{ $roomType == 'Deluxe' ? 'selected' : '' }}>Deluxe</option>
                        <option value="Premium" {{ $roomType == 'Premium' ? 'selected' : '' }}>Premium</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                        <button type="button" class="btn btn-success" onclick="exportExcel()">
                            <i class="fas fa-file-excel me-1"></i>Export
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row mb-4 g-3">
        <div class="col-md-3">
            <div class="card stat-card bg-primary text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-chart-line me-2"></i>Tingkat Okupansi</h6>
                        <h2 class="mb-0 fw-bold">{{ $occupancyRate }}%</h2>
                        <small class="opacity-90">Rata-rata Periode</small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-percentage"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-success text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-hotel me-2"></i>Total Kamar</h6>
                        <h2 class="mb-0 fw-bold">{{ $totalRooms }}</h2>
                        <small class="opacity-90">Seluruh Kamar</small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-bed"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-danger text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-user-check me-2"></i>Kamar Terisi</h6>
                        <h2 class="mb-0 fw-bold">{{ $roomStatus['terisi'] }}</h2>
                        <small class="opacity-90">Saat Ini</small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-door-closed"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-warning text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-door-open me-2"></i>Kamar Tersedia</h6>
                        <h2 class="mb-0 fw-bold">{{ $roomStatus['tersedia'] }}</h2>
                        <small class="opacity-90">Saat Ini</small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Occupancy Chart --}}
    <div class="card mb-4">
        <div class="card-header">
            <h5>Grafik Okupansi Harian</h5>
        </div>
        <div class="card-body">
            <canvas id="occupancyChart" height="80"></canvas>
        </div>
    </div>

    {{-- Room Type Occupancy --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Okupansi per Tipe Kamar</h5>
                </div>
                <div class="card-body">
                    <canvas id="roomTypeChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Status Kamar Saat Ini</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Tersedia</td>
                                <td class="text-center">{{ $roomStatus['tersedia'] }}</td>
                                <td class="text-end">{{ $totalRooms > 0 ? number_format(($roomStatus['tersedia'] / $totalRooms) * 100, 1) : 0 }}%</td>
                            </tr>
                            <tr>
                                <td>Terisi</td>
                                <td class="text-center">{{ $roomStatus['terisi'] }}</td>
                                <td class="text-end">{{ $totalRooms > 0 ? number_format(($roomStatus['terisi'] / $totalRooms) * 100, 1) : 0 }}%</td>
                            </tr>
                            <tr>
                                <td>Dipesan</td>
                                <td class="text-center">{{ $roomStatus['dipesan'] }}</td>
                                <td class="text-end">{{ $totalRooms > 0 ? number_format(($roomStatus['dipesan'] / $totalRooms) * 100, 1) : 0 }}%</td>
                            </tr>
                            <tr>
                                <td>Maintenance</td>
                                <td class="text-center">{{ $roomStatus['maintenance'] }}</td>
                                <td class="text-end">{{ $totalRooms > 0 ? number_format(($roomStatus['maintenance'] / $totalRooms) * 100, 1) : 0 }}%</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Daily Occupancy Table --}}
    <div class="card">
        <div class="card-header">
            <h5>Rincian Okupansi Harian</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th class="text-center">Total Kamar</th>
                            <th class="text-center">Kamar Terisi</th>
                            <th class="text-center">Kamar Tersedia</th>
                            <th class="text-end">Tingkat Okupansi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dailyOccupancy as $day)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($day['date'])->format('d M Y') }}</td>
                            <td class="text-center">{{ $day['total'] }}</td>
                            <td class="text-center">{{ $day['occupied'] }}</td>
                            <td class="text-center">{{ $day['available'] }}</td>
                            <td class="text-end"><strong>{{ number_format($day['rate'], 2) }}%</strong></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Occupancy Chart - Professional with Animation
const occupancyCtx = document.getElementById('occupancyChart').getContext('2d');
const occupancyGradient = occupancyCtx.createLinearGradient(0, 0, 0, 400);
occupancyGradient.addColorStop(0, 'rgba(16, 185, 129, 0.3)');
occupancyGradient.addColorStop(1, 'rgba(16, 185, 129, 0)');

new Chart(occupancyCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_map(function($d) { return \Carbon\Carbon::parse($d['date'])->format('d M'); }, $dailyOccupancy)) !!},
        datasets: [{
            label: 'Tingkat Okupansi',
            data: {!! json_encode(array_column($dailyOccupancy, 'rate')) !!},
            borderColor: '#10b981',
            backgroundColor: occupancyGradient,
            borderWidth: 3,
            tension: 0.4,
            fill: true,
            pointRadius: 5,
            pointHoverRadius: 8,
            pointBackgroundColor: '#ffffff',
            pointBorderColor: '#10b981',
            pointBorderWidth: 3,
            pointHoverBackgroundColor: '#10b981',
            pointHoverBorderColor: '#ffffff'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true,
                position: 'top',
                align: 'end',
                labels: {
                    font: { size: 13, weight: '600', family: "'Segoe UI', sans-serif" },
                    usePointStyle: true,
                    color: '#334155'
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                cornerRadius: 8,
                callbacks: {
                    label: function(context) {
                        return 'Okupansi: ' + context.parsed.y.toFixed(2) + '%';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                grid: { color: 'rgba(0, 0, 0, 0.05)' },
                ticks: {
                    font: { size: 12, weight: '500' },
                    color: '#64748b',
                    callback: function(value) { return value + '%'; }
                }
            },
            x: {
                grid: { display: false },
                ticks: { font: { size: 12, weight: '500' }, color: '#64748b' }
            }
        },
        animation: {
            duration: 2000,
            easing: 'easeInOutQuart',
            delay: (context) => context.dataIndex * 150
        }
    }
});

// Room Type Chart - Horizontal Bar with Gradient (Super Professional)
const roomTypeCtx = document.getElementById('roomTypeChart').getContext('2d');

// Create gradients for each bar
const gradient1 = roomTypeCtx.createLinearGradient(0, 0, 400, 0);
gradient1.addColorStop(0, '#1e3a8a');
gradient1.addColorStop(1, '#3b82f6');

const gradient2 = roomTypeCtx.createLinearGradient(0, 0, 400, 0);
gradient2.addColorStop(0, '#065f46');
gradient2.addColorStop(1, '#10b981');

const gradient3 = roomTypeCtx.createLinearGradient(0, 0, 400, 0);
gradient3.addColorStop(0, '#92400e');
gradient3.addColorStop(1, '#f59e0b');

new Chart(roomTypeCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($roomTypeOccupancy->pluck('tipe')->toArray()) !!},
        datasets: [{
            label: 'Okupansi',
            data: {!! json_encode($roomTypeOccupancy->pluck('rate')->toArray()) !!},
            backgroundColor: [gradient1, gradient2, gradient3],
            borderRadius: 10,
            borderSkipped: false,
            barThickness: 40
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.9)',
                padding: 15,
                cornerRadius: 10,
                titleFont: { size: 14, weight: 'bold' },
                bodyFont: { size: 13 },
                callbacks: {
                    label: function(context) {
                        return ' Okupansi: ' + context.parsed.x.toFixed(1) + '%';
                    },
                    afterLabel: function(context) {
                        const total = {!! json_encode($roomTypeOccupancy->pluck('total')->toArray()) !!}[context.dataIndex];
                        const occupied = {!! json_encode($roomTypeOccupancy->pluck('occupied')->toArray()) !!}[context.dataIndex];
                        return ' Terisi: ' + occupied + ' dari ' + total + ' kamar';
                    }
                }
            },
            datalabels: {
                anchor: 'end',
                align: 'end',
                formatter: (value) => value.toFixed(1) + '%',
                color: '#1e293b',
                font: { weight: 'bold', size: 13 }
            }
        },
        scales: {
            x: {
                beginAtZero: true,
                max: 100,
                grid: { color: 'rgba(0, 0, 0, 0.05)', drawBorder: false },
                ticks: {
                    font: { size: 11, weight: '500' },
                    color: '#64748b',
                    callback: function(value) { return value + '%'; }
                }
            },
            y: {
                grid: { display: false, drawBorder: false },
                ticks: {
                    font: { size: 13, weight: '700' },
                    color: '#1e293b',
                    padding: 10
                }
            }
        },
        animation: {
            duration: 2000,
            easing: 'easeInOutQuart',
            delay: (context) => context.dataIndex * 300,
            onProgress: function(animation) {
                const chart = animation.chart;
                const ctx = chart.ctx;
                ctx.save();
                
                chart.data.datasets.forEach((dataset, i) => {
                    const meta = chart.getDatasetMeta(i);
                    meta.data.forEach((bar, index) => {
                        const data = dataset.data[index];
                        if (data > 0) {
                            ctx.fillStyle = '#1e293b';
                            ctx.font = 'bold 13px Segoe UI';
                            ctx.textAlign = 'left';
                            ctx.fillText(data.toFixed(1) + '%', bar.x + 10, bar.y + 5);
                        }
                    });
                });
                
                ctx.restore();
            }
        }
    }
});

function exportExcel() {
    window.location.href = '{{ route("owner.export-report") }}?start_date={{ $startDate }}&end_date={{ $endDate }}&format=excel&type=occupancy';
}
</script>
<style>
/* Professional Hotel Booking System Style */
body {
    background: #f5f7fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Card Styling */
.card {
    border-radius: 12px;
    border: 1px solid #e8ecef;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
    background: white;
    margin-bottom: 1.5rem;
}
.card:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
}

/* Stats Cards */
.stat-card {
    border-left: 5px solid rgba(255,255,255,0.3);
    transition: all 0.3s ease;
}
.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.2) !important;
}
.stat-card h6 {
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    opacity: 0.95;
}
.stat-card h2 {
    font-size: 2.5rem;
    font-weight: 800;
}
.stat-card small {
    font-size: 0.75rem;
    font-weight: 500;
}
.stat-icon {
    font-size: 3rem;
    opacity: 0.2;
}

.bg-primary {
    background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%) !important;
}
.bg-success {
    background: linear-gradient(135deg, #065f46 0%, #10b981 100%) !important;
}
.bg-danger {
    background: linear-gradient(135deg, #991b1b 0%, #ef4444 100%) !important;
}
.bg-warning {
    background: linear-gradient(135deg, #92400e 0%, #f59e0b 100%) !important;
}

/* Card Headers */
.card-header {
    border-radius: 12px 12px 0 0 !important;
    font-weight: 600;
    padding: 1rem 1.25rem;
    background: white;
    border-bottom: 2px solid #f0f2f5;
}
.card-header h5 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: #1e293b;
}

/* Table Professional */
.table {
    margin-bottom: 0;
}
.table thead th {
    background: #f8fafc;
    font-weight: 600;
    font-size: 0.8rem;
    letter-spacing: 0.5px;
    color: #475569;
    border-bottom: 2px solid #e2e8f0;
    padding: 0.875rem 1rem;
    text-transform: uppercase;
}
.table tbody tr {
    transition: background 0.2s;
    border-bottom: 1px solid #f1f5f9;
}
.table tbody tr:hover {
    background: #f8fafc;
}
.table tbody td {
    padding: 0.875rem 1rem;
    color: #334155;
    font-weight: 500;
}
.table tbody td strong {
    color: #1e293b;
    font-weight: 600;
}

/* Buttons */
.btn {
    border-radius: 10px;
    padding: 0.7rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    font-size: 0.875rem;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.2);
}
.btn-primary {
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
}
.btn-success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}
.btn-secondary {
    background: linear-gradient(135deg, #64748b 0%, #475569 100%);
}

/* Form Controls */
.form-control, .form-select {
    border-radius: 10px;
    border: 2px solid #e2e8f0;
    padding: 0.7rem 1rem;
    transition: all 0.3s ease;
    font-size: 0.875rem;
}
.form-control:focus, .form-select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.15);
    transform: translateY(-1px);
}
.form-label {
    font-weight: 600;
    color: #475569;
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
}

/* Typography */
h2 {
    font-weight: 700;
    color: #1e293b;
    font-size: 1.75rem;
}

/* Chart Container */
canvas {
    border-radius: 8px;
}

/* Table Enhancements */
.table tbody td:last-child strong {
    font-size: 1.05rem;
    color: #1e3a8a;
}

/* Percentage Colors */
.table tbody tr:hover td {
    font-weight: 500;
}

/* Card Body Padding */
.card-body {
    padding: 1.25rem;
}

/* Responsive Table */
.table-responsive {
    border-radius: 8px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

/* Stats Table Special */
.table tbody td:first-child {
    font-weight: 600;
    color: #334155;
}

/* Number Emphasis */
.text-center {
    font-weight: 600;
}

/* Hover Effect for Stats */
.row.mb-4 .card:hover {
    transform: translateY(-3px);
}
</style>
@endsection
