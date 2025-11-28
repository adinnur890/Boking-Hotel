@extends('layouts.app')

@section('title', 'Dashboard Pemilik')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-tachometer-alt me-2"></i>Dashboard Pemilik</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('owner.laporan-keuangan') }}" class="btn btn-primary">
                <i class="fas fa-chart-line me-1"></i>Laporan Keuangan
            </a>
            <a href="{{ route('owner.staff-management') }}" class="btn btn-info">
                <i class="fas fa-users me-1"></i>Manajemen Staf
            </a>
        </div>
    </div>
    
    {{-- Revenue Cards --}}
    <div class="row mb-4 g-3">
        <div class="col-md-3">
            <div class="card stat-card bg-primary text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-money-bill-wave me-2"></i>Total Pendapatan</h6>
                        <h2 class="mb-0 fw-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
                        <small class="opacity-90">Sepanjang Waktu</small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-success text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-calendar-day me-2"></i>Pendapatan Hari Ini</h6>
                        <h2 class="mb-0 fw-bold">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h2>
                        <small class="opacity-90">{{ date('d M Y') }}</small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-coins"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-info text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-calendar-alt me-2"></i>Pendapatan Bulan Ini</h6>
                        <h2 class="mb-0 fw-bold">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</h2>
                        <small class="opacity-90">{{ date('F Y') }}</small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-warning text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-percentage me-2"></i>Tingkat Okupansi</h6>
                        <h2 class="mb-0 fw-bold">{{ $occupancyRate }}%</h2>
                        <small class="opacity-90">Check-in: {{ $todayCheckins }}</small>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Tren Pendapatan (7 Hari)</h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueTrendChart" height="80"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Status Kamar</h5>
                </div>
                <div class="card-body">
                    <canvas id="roomStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Revenue Breakdown & Top Rooms --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Rincian Pendapatan (Bulan Ini)</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <tr>
                            <td>Pendapatan Kamar</td>
                            <td class="text-end"><strong>Rp {{ number_format($roomRevenue, 0, ',', '.') }}</strong></td>
                        </tr>
                        <tr>
                            <td>Biaya Tambahan</td>
                            <td class="text-end"><strong>Rp {{ number_format($additionalRevenue, 0, ',', '.') }}</strong></td>
                        </tr>
                        <tr class="table-primary">
                            <td><strong>Total</strong></td>
                            <td class="text-end"><strong>Rp {{ number_format($roomRevenue + $additionalRevenue, 0, ',', '.') }}</strong></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Kamar Terbaik</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Kamar</th>
                                <th>Pemesanan</th>
                                <th class="text-end">Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topRooms as $room)
                            <tr>
                                <td>{{ $room->no_kamar }}</td>
                                <td>{{ $room->bookings }}x</td>
                                <td class="text-end">Rp {{ number_format($room->revenue, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Stats --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5>Statistik Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <h4>{{ $roomStatus['tersedia'] }}</h4>
                            <p class="text-muted">Kamar Tersedia</p>
                        </div>
                        <div class="col-md-3">
                            <h4>{{ $roomStatus['terisi'] }}</h4>
                            <p class="text-muted">Kamar Terisi</p>
                        </div>
                        <div class="col-md-3">
                            <h4>{{ $roomStatus['dipesan'] }}</h4>
                            <p class="text-muted">Kamar Dipesan</p>
                        </div>
                        <div class="col-md-3">
                            <h4>{{ $staffCount }}</h4>
                            <p class="text-muted">Staf</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Professional Hotel Booking System Style */
body {
    background: #f5f7fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Card Styling - Clean & Professional */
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
    transform: translateY(-2px);
}

/* Stat Cards - Modern Style */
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
    font-size: 1.5rem;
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
.bg-info {
    background: linear-gradient(135deg, #0c4a6e 0%, #0ea5e9 100%) !important;
}
.bg-warning {
    background: linear-gradient(135deg, #92400e 0%, #f59e0b 100%) !important;
}

/* Card Headers - Professional */
.card-header {
    border-radius: 12px 12px 0 0 !important;
    font-weight: 600;
    padding: 1rem 1.25rem;
    background: white;
    border-bottom: 2px solid #f0f2f5;
    color: #1e293b;
}
.card-header h5 {
    margin: 0;
    font-size: 1rem;
    font-weight: 600;
    color: #1e293b;
}

/* Table - Clean Hotel Style */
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
    vertical-align: middle;
    color: #334155;
    font-weight: 500;
}
.table tbody td strong {
    color: #1e293b;
    font-weight: 600;
}
.table-primary {
    background: #eff6ff !important;
    font-weight: 600;
}

/* Buttons - Hotel Booking Style */
.btn {
    border-radius: 8px;
    padding: 0.625rem 1.5rem;
    font-weight: 600;
    transition: all 0.2s;
    border: none;
    font-size: 0.875rem;
    letter-spacing: 0.3px;
}
.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.btn-primary {
    background: #1e3a8a;
    color: white;
}
.btn-primary:hover {
    background: #1e40af;
}
.btn-info {
    background: linear-gradient(135deg, #0c4a6e 0%, #0ea5e9 100%);
    color: white;
}
.btn-info:hover {
    background: linear-gradient(135deg, #0ea5e9 0%, #0c4a6e 100%);
}
.btn-secondary {
    background: #64748b;
    color: white;
}
.btn-secondary:hover {
    background: #475569;
}

/* Typography */
h2 {
    font-weight: 700;
    color: #1e293b;
    font-size: 1.75rem;
}
h5 {
    font-weight: 600;
    color: #334155;
    font-size: 1rem;
}

/* Statistics Section */
.text-center h4 {
    font-size: 2.25rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 0.25rem;
}
.text-center p {
    font-weight: 500;
    color: #64748b;
    font-size: 0.875rem;
    margin: 0;
}

/* Chart Container */
canvas {
    border-radius: 8px;
}

/* Responsive spacing */
.mb-4 {
    margin-bottom: 1.5rem !important;
}

/* Professional hover effects */
.row.text-center > div {
    padding: 1.25rem;
    transition: all 0.2s;
}
.row.text-center > div:hover {
    background: #f8fafc;
    border-radius: 8px;
}

/* Clean borders */
.card-body {
    padding: 1.25rem;
}

/* Professional color scheme */
.text-end strong {
    color: #1e293b;
    font-weight: 600;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Revenue Trend Chart - Professional Hotel Style with Animation
const revenueTrendCtx = document.getElementById('revenueTrendChart').getContext('2d');

// Create gradient
const gradient = revenueTrendCtx.createLinearGradient(0, 0, 0, 400);
gradient.addColorStop(0, 'rgba(30, 58, 138, 0.3)');
gradient.addColorStop(0.5, 'rgba(30, 58, 138, 0.15)');
gradient.addColorStop(1, 'rgba(30, 58, 138, 0)');

new Chart(revenueTrendCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_column($revenueTrend, 'date')) !!},
        datasets: [{
            label: 'Pendapatan',
            data: {!! json_encode(array_column($revenueTrend, 'revenue')) !!},
            borderColor: '#1e3a8a',
            backgroundColor: gradient,
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointHoverRadius: 8,
            pointBackgroundColor: '#ffffff',
            pointBorderColor: '#1e3a8a',
            pointBorderWidth: 3,
            pointHoverBackgroundColor: '#1e3a8a',
            pointHoverBorderColor: '#ffffff',
            pointHoverBorderWidth: 3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        interaction: {
            intersect: false,
            mode: 'index'
        },
        plugins: {
            legend: {
                display: true,
                position: 'top',
                align: 'end',
                labels: {
                    padding: 15,
                    font: {
                        size: 13,
                        weight: '600',
                        family: "'Segoe UI', sans-serif"
                    },
                    usePointStyle: true,
                    pointStyle: 'circle',
                    color: '#334155'
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                titleFont: {
                    size: 14,
                    weight: 'bold'
                },
                bodyFont: {
                    size: 13
                },
                cornerRadius: 8,
                displayColors: true,
                callbacks: {
                    label: function(context) {
                        let label = context.dataset.label || '';
                        if (label) {
                            label += ': ';
                        }
                        label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                        return label;
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)',
                    drawBorder: false
                },
                ticks: {
                    padding: 10,
                    font: {
                        size: 12,
                        weight: '500'
                    },
                    color: '#64748b',
                    callback: function(value) {
                        if (value >= 1000000) {
                            return 'Rp ' + (value / 1000000).toFixed(1) + 'jt';
                        } else if (value >= 1000) {
                            return 'Rp ' + (value / 1000).toFixed(0) + 'rb';
                        }
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            },
            x: {
                grid: {
                    display: false,
                    drawBorder: false
                },
                ticks: {
                    padding: 10,
                    font: {
                        size: 12,
                        weight: '500'
                    },
                    color: '#64748b'
                }
            }
        },
        animation: {
            duration: 2000,
            easing: 'easeInOutQuart',
            delay: (context) => {
                let delay = 0;
                if (context.type === 'data' && context.mode === 'default') {
                    delay = context.dataIndex * 150;
                }
                return delay;
            }
        }
    }
});

// Room Status Chart - Professional Hotel Style
const roomStatusCtx = document.getElementById('roomStatusChart').getContext('2d');
new Chart(roomStatusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Tersedia', 'Terisi', 'Dipesan', 'Maintenance'],
        datasets: [{
            data: [
                {{ $roomStatus['tersedia'] }},
                {{ $roomStatus['terisi'] }},
                {{ $roomStatus['dipesan'] }},
                {{ $roomStatus['maintenance'] }}
            ],
            backgroundColor: [
                '#10b981', // Green - Tersedia
                '#ef4444', // Red - Terisi
                '#f59e0b', // Orange - Dipesan
                '#6b7280'  // Gray - Maintenance
            ],
            borderWidth: 3,
            borderColor: '#ffffff',
            hoverOffset: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 15,
                    font: {
                        size: 13,
                        weight: '600',
                        family: "'Segoe UI', sans-serif"
                    },
                    usePointStyle: true,
                    pointStyle: 'circle',
                    color: '#334155'
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                titleFont: {
                    size: 14,
                    weight: 'bold'
                },
                bodyFont: {
                    size: 13
                },
                cornerRadius: 8,
                displayColors: true,
                callbacks: {
                    label: function(context) {
                        const label = context.label || '';
                        const value = context.parsed || 0;
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((value / total) * 100).toFixed(1);
                        return label + ': ' + value + ' kamar (' + percentage + '%)';
                    }
                }
            }
        },
        cutout: '65%',
        animation: {
            animateRotate: true,
            animateScale: true,
            duration: 2000,
            easing: 'easeInOutQuart',
            onProgress: function(animation) {
                const chart = animation.chart;
                const ctx = chart.ctx;
                ctx.save();
                
                // Add center text animation
                const centerX = (chart.chartArea.left + chart.chartArea.right) / 2;
                const centerY = (chart.chartArea.top + chart.chartArea.bottom) / 2;
                
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                
                // Total rooms text
                const total = {{ $roomStatus['tersedia'] + $roomStatus['terisi'] + $roomStatus['dipesan'] + $roomStatus['maintenance'] }};
                ctx.font = 'bold 32px Segoe UI';
                ctx.fillStyle = '#1e293b';
                ctx.fillText(total, centerX, centerY - 10);
                
                // Label text
                ctx.font = '600 14px Segoe UI';
                ctx.fillStyle = '#64748b';
                ctx.fillText('Total Kamar', centerX, centerY + 20);
                
                ctx.restore();
            },
            onComplete: function(animation) {
                const chart = animation.chart;
                const ctx = chart.ctx;
                ctx.save();
                
                // Add center text after animation
                const centerX = (chart.chartArea.left + chart.chartArea.right) / 2;
                const centerY = (chart.chartArea.top + chart.chartArea.bottom) / 2;
                
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                
                const total = {{ $roomStatus['tersedia'] + $roomStatus['terisi'] + $roomStatus['dipesan'] + $roomStatus['maintenance'] }};
                ctx.font = 'bold 32px Segoe UI';
                ctx.fillStyle = '#1e293b';
                ctx.fillText(total, centerX, centerY - 10);
                
                ctx.font = '600 14px Segoe UI';
                ctx.fillStyle = '#64748b';
                ctx.fillText('Total Kamar', centerX, centerY + 20);
                
                ctx.restore();
            }
        }
    }
});

// Add hover animation effect
const roomChart = Chart.getChart('roomStatusChart');
if (roomChart) {
    document.getElementById('roomStatusChart').addEventListener('mousemove', function() {
        roomChart.update('none');
    });
}
</script>
@endsection
