@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin</h2>
    </div>

    {{-- KPI Cards --}}
    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="card stat-card bg-primary text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-calendar-check me-2"></i>Kedatangan Hari Ini</h6>
                        <h2 class="mb-0 fw-bold">{{ $kedatanganHariIni }}</h2>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-success text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-percentage me-2"></i>Tingkat Okupansi</h6>
                        <h2 class="mb-0 fw-bold">{{ $tingkatOkupansi }}%</h2>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-warning text-white border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><i class="fas fa-money-bill-wave me-2"></i>Pendapatan Harian</h6>
                        <h2 class="mb-0 fw-bold">Rp {{ number_format($pendapatanHarian / 1000000, 1) }}Jt</h2>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Tren Okupansi</h5>
                </div>
                <div class="card-body">
                    <canvas id="occupancyChart" height="250"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Tren Pendapatan</h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Occupancy Chart
const occCtx = document.getElementById('occupancyChart').getContext('2d');
const occGradient = occCtx.createLinearGradient(0, 0, 0, 400);
occGradient.addColorStop(0, 'rgba(16, 185, 129, 0.3)');
occGradient.addColorStop(1, 'rgba(16, 185, 129, 0)');

new Chart(occCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($okupansiLabels) !!},
        datasets: [{
            label: 'Okupansi (%)',
            data: {!! json_encode($okupansiData) !!},
            borderColor: '#10b981',
            backgroundColor: occGradient,
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointHoverRadius: 8,
            pointBackgroundColor: '#ffffff',
            pointBorderColor: '#10b981',
            pointBorderWidth: 3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: true,
                position: 'top',
                labels: {
                    font: { size: 13, weight: '600' },
                    usePointStyle: true,
                    color: '#334155'
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                cornerRadius: 8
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
        }
    }
});

// Revenue Chart
const revCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($pendapatanLabels) !!},
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: {!! json_encode($pendapatanData) !!},
            backgroundColor: '#3b82f6',
            borderRadius: 10,
            borderSkipped: false
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: true,
                position: 'top',
                labels: {
                    font: { size: 13, weight: '600' },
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
                        return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0, 0, 0, 0.05)' },
                ticks: {
                    font: { size: 12, weight: '500' },
                    color: '#64748b',
                    callback: function(value) {
                        if (value >= 1000000) {
                            return 'Rp ' + (value / 1000000).toFixed(1) + 'jt';
                        }
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            },
            x: {
                grid: { display: false },
                ticks: { font: { size: 12, weight: '600' }, color: '#1e293b' }
            }
        }
    }
});
</script>

<style>
body {
    background: linear-gradient(135deg, #f5f7fa 0%, #e8ecef 100%);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.card {
    border-radius: 16px;
    border: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    transition: all 0.3s ease;
}

.card:hover {
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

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
    font-size: 2rem;
    font-weight: 800;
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

.bg-warning {
    background: linear-gradient(135deg, #92400e 0%, #f59e0b 100%) !important;
}

.card-header {
    border-radius: 16px 16px 0 0 !important;
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
    border-bottom: 3px solid #e2e8f0;
    padding: 1.25rem 1.5rem;
}

.card-header h5 {
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}

h2 {
    font-weight: 800;
    color: #1e293b;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.card {
    animation: fadeIn 0.5s ease-out;
}
</style>
@endsection
