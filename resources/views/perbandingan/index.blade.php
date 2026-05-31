@extends('layouts.app')

@section('content')

<div class="dashboard-header mb-4 align-items-center">
    <div class="dashboard-left">
        <h1 class="dashboard-title">Perbandingan Finansial</h1>
        <div class="d-flex align-items-center gap-2 mt-2">
            <select class="custom-select-small text-primary fw-bold" style="min-width: 120px; padding: 8px 12px; background-color: #eff6ff; border-color: #bfdbfe;">
                <option value="2025" selected>Tahun 2025</option>
                <option value="2024">Tahun 2024</option>
            </select>
            <span class="text-muted fw-medium px-2">VS</span>
            <select class="custom-select-small text-muted fw-medium" style="min-width: 120px; padding: 8px 12px;">
                <option value="2026">Tahun 2026</option>
                <option value="2024" selected>Tahun 2024</option>
            </select>
        </div>
    </div>
    
    <div class="dashboard-right d-flex gap-2 align-items-center">
        <button class="btn btn-primary d-flex align-items-center gap-2 px-4 shadow-sm" style="border-radius: 12px; height: 42px;">
            <i class="bi bi-funnel"></i>
            <span class="d-none d-md-inline">Terapkan Filter</span>
        </button>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="chart-card position-relative overflow-hidden">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h6 class="text-muted fw-semibold m-0">Total Pendapatan</h6>
                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 border border-success border-opacity-25">
                    <i class="bi bi-arrow-up-right"></i> +18.5%
                </span>
            </div>
            <div class="d-flex align-items-end gap-3 mt-3">
                <div>
                    <h3 class="fw-bold text-dark m-0 fs-4">Rp 205 Juta</h3>
                    <small class="text-muted">Tahun 2025</small>
                </div>
                <div class="pb-1 text-muted">
                    <i class="bi bi-arrow-right-short"></i>
                </div>
                <div>
                    <h5 class="fw-medium text-muted m-0 fs-6">Rp 173 Juta</h5>
                    <small class="text-muted">Tahun 2024</small>
                </div>
            </div>
            <i class="bi bi-wallet2 position-absolute text-success opacity-10" style="font-size: 80px; bottom: -15px; right: -10px;"></i>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="chart-card position-relative overflow-hidden">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h6 class="text-muted fw-semibold m-0">Laba Bersih</h6>
                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 border border-success border-opacity-25">
                    <i class="bi bi-arrow-up-right"></i> +25.4%
                </span>
            </div>
            <div class="d-flex align-items-end gap-3 mt-3">
                <div>
                    <h3 class="fw-bold text-primary m-0 fs-4">Rp 121 Juta</h3>
                    <small class="text-muted">Tahun 2025</small>
                </div>
                <div class="pb-1 text-muted">
                    <i class="bi bi-arrow-right-short"></i>
                </div>
                <div>
                    <h5 class="fw-medium text-muted m-0 fs-6">Rp 96.5 Juta</h5>
                    <small class="text-muted">Tahun 2024</small>
                </div>
            </div>
            <i class="bi bi-graph-up-arrow position-absolute text-primary opacity-10" style="font-size: 80px; bottom: -15px; right: -10px;"></i>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="chart-card position-relative overflow-hidden">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <h6 class="text-muted fw-semibold m-0">Beban Operasional</h6>
                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1 border border-danger border-opacity-25">
                    <i class="bi bi-arrow-up-right"></i> +12.0% (Membengkak)
                </span>
            </div>
            <div class="d-flex align-items-end gap-3 mt-3">
                <div>
                    <h3 class="fw-bold text-danger m-0 fs-4">Rp 60.5 Juta</h3>
                    <small class="text-muted">Tahun 2025</small>
                </div>
                <div class="pb-1 text-muted">
                    <i class="bi bi-arrow-right-short"></i>
                </div>
                <div>
                    <h5 class="fw-medium text-muted m-0 fs-6">Rp 54 Juta</h5>
                    <small class="text-muted">Tahun 2024</small>
                </div>
            </div>
            <i class="bi bi-calculator position-absolute text-danger opacity-10" style="font-size: 80px; bottom: -15px; right: -10px;"></i>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="chart-card h-100">
            <h5 class="fw-bold mb-4 fs-6">Pertumbuhan Pendapatan vs Laba Bersih</h5>
            <div style="height: 300px;">
                <canvas id="comparisonBarChart"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="chart-card h-100">
            <h5 class="fw-bold mb-4 fs-6">Analisis Tren Horizontal</h5>
            
            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon icon-blue" style="width: 35px; height: 35px; font-size: 16px;"><i class="bi bi-box-seam"></i></div>
                    <div>
                        <h6 class="m-0 fw-bold" style="font-size: 14px;">Total Aset</h6>
                        <small class="text-muted" style="font-size: 12px;">Selisih: Rp 45 Juta</small>
                    </div>
                </div>
                <span class="text-success fw-bold">+7.5%</span>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon icon-orange" style="width: 35px; height: 35px; font-size: 16px;"><i class="bi bi-credit-card"></i></div>
                    <div>
                        <h6 class="m-0 fw-bold" style="font-size: 14px;">Total Liabilitas</h6>
                        <small class="text-muted" style="font-size: 12px;">Selisih: Rp 8 Juta</small>
                    </div>
                </div>
                <span class="text-danger fw-bold">+15.3%</span>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon icon-purple" style="width: 35px; height: 35px; font-size: 16px;"><i class="bi bi-piggy-bank"></i></div>
                    <div>
                        <h6 class="m-0 fw-bold" style="font-size: 14px;">Total Ekuitas</h6>
                        <small class="text-muted" style="font-size: 12px;">Selisih: Rp 37 Juta</small>
                    </div>
                </div>
                <span class="text-success fw-bold">+6.2%</span>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('comparisonBarChart').getContext('2d');
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Q1', 'Q2', 'Q3', 'Q4'],
                datasets: [
                    {
                        label: 'Tahun 2024',
                        data: [35, 42, 45, 51],
                        backgroundColor: '#94a3b8', // Slate grey
                        borderRadius: 6,
                        barPercentage: 0.6,
                        categoryPercentage: 0.8
                    },
                    {
                        label: 'Tahun 2025',
                        data: [45, 55, 48, 57],
                        backgroundColor: '#2563eb', // Primary Blue
                        borderRadius: 6,
                        barPercentage: 0.6,
                        categoryPercentage: 0.8
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { usePointStyle: true, boxWidth: 8 }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [4, 4], color: '#e2e8f0' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>

@endsection