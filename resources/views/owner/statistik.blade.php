@extends('layouts.app')

@section('title', 'Statistik Hotel')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-chart-bar me-2"></i>Statistik Hotel</h2>
        <a href="{{ route('owner.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>

    @php
        $totalReservasi = \App\Models\Reservasi::count();
        $paidReservasi = \App\Models\Reservasi::where('status', 'paid')->count();
        $unpaidReservasi = \App\Models\Reservasi::where('status', 'unpaid')->count();
        
        // Hitung total pendapatan dari reservasi yang sudah lunas
        $totalRevenue = \App\Models\Reservasi::whereIn('status', ['paid', 'confirmed', 'checked-in', 'completed'])
            ->sum('total_harga');
        
        $totalKamar = \App\Models\Kamar::count();
        $kamarTersedia = \App\Models\Kamar::where('status', 'tersedia')->count();
        $kamarTerisi = \App\Models\Reservasi::whereIn('status', ['paid', 'confirmed', 'checked-in'])
            ->whereDate('tgl_checkin', '<=', today())
            ->whereDate('tgl_checkout', '>=', today())
            ->distinct('id_kamar')
            ->count('id_kamar');
        $occupancyRate = $totalKamar > 0 ? round(($kamarTerisi / $totalKamar) * 100, 1) : 0;
    @endphp

    {{-- Summary Cards --}}
    <div class="row mb-4 g-3">
        <div class="col-md-3">
            <div class="card stat-card bg-primary text-white border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1"><i class="fas fa-clipboard-list me-2"></i>Total Reservasi</h6>
                            <h2 class="mb-0 fw-bold">{{ $totalReservasi }}</h2>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-hotel"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-success text-white border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1"><i class="fas fa-money-bill-wave me-2"></i>Total Pendapatan</h6>
                            <h2 class="mb-0 fw-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-info text-white border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1"><i class="fas fa-door-open me-2"></i>Total Kamar</h6>
                            <h2 class="mb-0 fw-bold">{{ $totalKamar }}</h2>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-bed"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-warning text-white border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1"><i class="fas fa-percentage me-2"></i>Okupansi</h6>
                            <h2 class="mb-0 fw-bold">{{ $occupancyRate }}%</h2>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-chart-pie"></i>
                        </div>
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
                    <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Status Reservasi</h5>
                </div>
                <div class="card-body">
                    <canvas id="reservasiChart" height="250"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Status Kamar</h5>
                </div>
                <div class="card-body">
                    <canvas id="kamarChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Detail Statistics --}}
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Rincian Reservasi</h5>
                </div>
                <div class="card-body">
                    <div class="stat-list">
                        <div class="stat-item">
                            <div class="stat-item-icon bg-success-light">
                                <i class="fas fa-check-circle text-success"></i>
                            </div>
                            <div class="stat-item-content">
                                <div class="stat-item-label">Reservasi Lunas</div>
                                <div class="stat-item-value text-success">{{ $paidReservasi }}</div>
                            </div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-item-icon bg-warning-light">
                                <i class="fas fa-clock text-warning"></i>
                            </div>
                            <div class="stat-item-content">
                                <div class="stat-item-label">Belum Bayar</div>
                                <div class="stat-item-value text-warning">{{ $unpaidReservasi }}</div>
                            </div>
                        </div>
                        <div class="stat-item stat-item-total">
                            <div class="stat-item-icon bg-primary-light">
                                <i class="fas fa-clipboard-list text-primary"></i>
                            </div>
                            <div class="stat-item-content">
                                <div class="stat-item-label fw-bold">Total Reservasi</div>
                                <div class="stat-item-value text-primary fw-bold">{{ $totalReservasi }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-door-open me-2"></i>Rincian Kamar</h5>
                </div>
                <div class="card-body">
                    <div class="stat-list">
                        <div class="stat-item">
                            <div class="stat-item-icon bg-success-light">
                                <i class="fas fa-door-open text-success"></i>
                            </div>
                            <div class="stat-item-content">
                                <div class="stat-item-label">Kamar Tersedia</div>
                                <div class="stat-item-value text-success">{{ $kamarTersedia }}</div>
                            </div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-item-icon bg-danger-light">
                                <i class="fas fa-door-closed text-danger"></i>
                            </div>
                            <div class="stat-item-content">
                                <div class="stat-item-label">Kamar Terisi</div>
                                <div class="stat-item-value text-danger">{{ $kamarTerisi }}</div>
                            </div>
                        </div>
                        <div class="stat-item stat-item-total">
                            <div class="stat-item-icon bg-info-light">
                                <i class="fas fa-bed text-info"></i>
                            </div>
                            <div class="stat-item-content">
                                <div class="stat-item-label fw-bold">Total Kamar</div>
                                <div class="stat-item-value text-info fw-bold">{{ $totalKamar }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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
}

.stat-card h6 {
    font-size: 0.75rem;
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

.table {
    margin-bottom: 0;
}

.table tbody tr {
    transition: all 0.2s ease;
}

.table tbody tr:hover {
    background: #f8fafc;
}

.table tbody td {
    padding: 1rem;
    color: #334155;
    font-weight: 500;
    vertical-align: middle;
}

.btn {
    border-radius: 10px;
    padding: 0.625rem 1.5rem;
    font-weight: 600;
    border: none;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.2);
}

.btn-secondary {
    background: linear-gradient(135deg, #64748b 0%, #475569 100%);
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

/* Stat List Styling */
.stat-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.stat-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    border-radius: 12px;
    background: #f8fafc;
    transition: all 0.3s ease;
}

.stat-item:hover {
    background: #f1f5f9;
    transform: translateX(5px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.stat-item-total {
    background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    border: 2px solid #bfdbfe;
}

.stat-item-total:hover {
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
}

.stat-item-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-right: 1rem;
}

.bg-success-light {
    background: rgba(16, 185, 129, 0.1);
}

.bg-warning-light {
    background: rgba(245, 158, 11, 0.1);
}

.bg-danger-light {
    background: rgba(239, 68, 68, 0.1);
}

.bg-primary-light {
    background: rgba(59, 130, 246, 0.1);
}

.bg-info-light {
    background: rgba(14, 165, 233, 0.1);
}

.stat-item-content {
    flex: 1;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.stat-item-label {
    font-size: 0.95rem;
    color: #64748b;
    font-weight: 500;
}

.stat-item-value {
    font-size: 1.75rem;
    font-weight: 800;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Reservasi Chart - Doughnut like Dashboard
const reservasiCtx = document.getElementById('reservasiChart').getContext('2d');
new Chart(reservasiCtx, {
    type: 'doughnut',
    data: {
        labels: ['Lunas', 'Belum Bayar'],
        datasets: [{
            data: [{{ $paidReservasi }}, {{ $unpaidReservasi }}],
            backgroundColor: ['#10b981', '#f59e0b'],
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
                    font: { size: 13, weight: '600', family: "'Segoe UI', sans-serif" },
                    usePointStyle: true,
                    pointStyle: 'circle',
                    color: '#334155'
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                titleFont: { size: 14, weight: 'bold' },
                bodyFont: { size: 13 },
                cornerRadius: 8,
                displayColors: true,
                callbacks: {
                    label: function(context) {
                        const label = context.label || '';
                        const value = context.parsed || 0;
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((value / total) * 100).toFixed(1);
                        return label + ': ' + value + ' reservasi (' + percentage + '%)';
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
                
                const centerX = (chart.chartArea.left + chart.chartArea.right) / 2;
                const centerY = (chart.chartArea.top + chart.chartArea.bottom) / 2;
                
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                
                const total = {{ $totalReservasi }};
                ctx.font = 'bold 32px Segoe UI';
                ctx.fillStyle = '#1e293b';
                ctx.fillText(total, centerX, centerY - 10);
                
                ctx.font = '600 14px Segoe UI';
                ctx.fillStyle = '#64748b';
                ctx.fillText('Total Reservasi', centerX, centerY + 20);
                
                ctx.restore();
            },
            onComplete: function(animation) {
                const chart = animation.chart;
                const ctx = chart.ctx;
                ctx.save();
                
                const centerX = (chart.chartArea.left + chart.chartArea.right) / 2;
                const centerY = (chart.chartArea.top + chart.chartArea.bottom) / 2;
                
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                
                const total = {{ $totalReservasi }};
                ctx.font = 'bold 32px Segoe UI';
                ctx.fillStyle = '#1e293b';
                ctx.fillText(total, centerX, centerY - 10);
                
                ctx.font = '600 14px Segoe UI';
                ctx.fillStyle = '#64748b';
                ctx.fillText('Total Reservasi', centerX, centerY + 20);
                
                ctx.restore();
            }
        }
    }
});

// Kamar Chart - Same as Dashboard
const kamarCtx = document.getElementById('kamarChart').getContext('2d');
new Chart(kamarCtx, {
    type: 'doughnut',
    data: {
        labels: ['Tersedia', 'Terisi', 'Dipesan', 'Maintenance'],
        datasets: [{
            data: [
                {{ $kamarTersedia }},
                {{ $kamarTerisi }},
                {{ \App\Models\Kamar::where('status', 'dipesan')->count() }},
                {{ \App\Models\Kamar::where('status', 'maintenance')->count() }}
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
                    font: { size: 13, weight: '600', family: "'Segoe UI', sans-serif" },
                    usePointStyle: true,
                    pointStyle: 'circle',
                    color: '#334155'
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                titleFont: { size: 14, weight: 'bold' },
                bodyFont: { size: 13 },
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
                
                const centerX = (chart.chartArea.left + chart.chartArea.right) / 2;
                const centerY = (chart.chartArea.top + chart.chartArea.bottom) / 2;
                
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                
                const total = {{ $totalKamar }};
                ctx.font = 'bold 32px Segoe UI';
                ctx.fillStyle = '#1e293b';
                ctx.fillText(total, centerX, centerY - 10);
                
                ctx.font = '600 14px Segoe UI';
                ctx.fillStyle = '#64748b';
                ctx.fillText('Total Kamar', centerX, centerY + 20);
                
                ctx.restore();
            },
            onComplete: function(animation) {
                const chart = animation.chart;
                const ctx = chart.ctx;
                ctx.save();
                
                const centerX = (chart.chartArea.left + chart.chartArea.right) / 2;
                const centerY = (chart.chartArea.top + chart.chartArea.bottom) / 2;
                
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                
                const total = {{ $totalKamar }};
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
</script>
@endsection
