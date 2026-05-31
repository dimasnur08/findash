@extends('layouts.app')

@section('content')

<div class="dashboard-header mb-4 align-items-center">
    <div class="dashboard-left">
        <h1 class="dashboard-title">Analisis Rasio Keuangan</h1>
        <div class="periode-wrapper mt-2">
            <span>Periode Analisis</span>
            <input type="month" class="custom-select-small" style="min-width: 160px; padding: 8px 12px;" value="2026-05">
        </div>
    </div>
    
    <div class="dashboard-right d-flex gap-2 align-items-center">
        <button class="btn btn-outline-secondary d-flex align-items-center gap-2 px-3 bg-white shadow-sm" style="border-radius: 12px; border-color: #e5e7eb; color: #475569; font-weight: 500; height: 42px;">
            <i class="bi bi-printer fs-5"></i>
            <span class="d-none d-md-inline">Cetak Analisis</span>
        </button>
    </div>
</div>

<div class="chart-card mb-4 bg-primary text-white position-relative overflow-hidden" style="border: none; background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%) !important;">
    <div class="position-relative" style="z-index: 2;">
        <span class="badge bg-white bg-opacity-20 text-white mb-2 px-3 py-2 rounded-pill fw-medium">
            <i class="bi bi-cpu-fill me-1"></i> Smart Insight AI
        </span>
        <h3 class="fw-bold mb-2">Status Kesehatan Finansial Perusahaan: <span class="text-warning">Sangat Sehat</span></h3>
        <p class="mb-0 opacity-75" style="max-width: 800px; font-size: 14px; id: 'summary-text'">
            Berdasarkan algoritma komputasi rasio periode Mei 2026, likuiditas perusahaan berada pada posisi prima dengan *Current Ratio* sebesar 2.45x (di atas ambang batas aman 2.0x). Tingkat pengembalian aset (ROA) juga tumbuh positif sebesar 12.8%.
        </p>
    </div>
    <div class="position-absolute end-0 top-50 translate-middle-y opacity-10 d-none d-lg-block" style="font-size: 180px; padding-right: 40px; pointer-events: none;">
        <i class="bi bi-heart-pulse-fill"></i>
    </div>
</div>

<div class="row g-4 mb-4">
    
    <div class="col-lg-4">
        <div class="chart-card h-100">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="icon icon-blue rounded-3">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <h5 class="m-0 fw-bold" style="font-size: 16px;">Rasio Likuiditas</h5>
                    <small class="text-muted">Kemampuan membayar kewajiban</small>
                </div>
            </div>

            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-medium text-dark" style="font-size: 14px;">Current Ratio</span>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1">2.45x</span>
                </div>
                <div class="progress mb-2" style="height: 6px; border-radius: 10px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 85%; border-radius: 10px;"></div>
                </div>
                <div class="d-flex justify-content-between text-muted" style="font-size: 11px;">
                    <span>Target Ideal: > 2.0x</span>
                    <span class="text-success fw-semibold">Sangat Baik</span>
                </div>
            </div>

            <div class="mb-2">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-medium text-dark" style="font-size: 14px;">Quick Ratio (Acid Test)</span>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1">1.80x</span>
                </div>
                <div class="progress mb-2" style="height: 6px; border-radius: 10px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 72%; border-radius: 10px;"></div>
                </div>
                <div class="d-flex justify-content-between text-muted" style="font-size: 11px;">
                    <span>Target Ideal: > 1.0x</span>
                    <span class="text-success fw-semibold">Aman</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="chart-card h-100">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="icon icon-purple rounded-3">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div>
                    <h5 class="m-0 fw-bold" style="font-size: 16px;">Rasio Profitabilitas</h5>
                    <small class="text-muted">Mengukur tingkat keuntungan</small>
                </div>
            </div>

            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-medium text-dark" style="font-size: 14px;">Return on Assets (ROA)</span>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1">12.8%</span>
                </div>
                <div class="progress mb-2" style="height: 6px; border-radius: 10px;">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: 78%; border-radius: 10px;"></div>
                </div>
                <div class="d-flex justify-content-between text-muted" style="font-size: 11px;">
                    <span>Target Standar: > 5.0%</span>
                    <span class="text-primary fw-semibold">Sangat Tinggi</span>
                </div>
            </div>

            <div class="mb-2">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-medium text-dark" style="font-size: 14px;">Return on Equity (ROE)</span>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-2 py-1">21.0%</span>
                </div>
                <div class="progress mb-2" style="height: 6px; border-radius: 10px;">
                    <div class="progress-bar bg-primary" role="progressbar" style="width: 82%; border-radius: 10px;"></div>
                </div>
                <div class="d-flex justify-content-between text-muted" style="font-size: 11px;">
                    <span>Target Standar: > 8.3%</span>
                    <span class="text-primary fw-semibold">Optimal</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="chart-card h-100">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="icon icon-orange rounded-3">
                    <i class="bi bi-pie-chart"></i>
                </div>
                <div>
                    <h5 class="m-0 fw-bold" style="font-size: 16px;">Rasio Solvabilitas</h5>
                    <small class="text-muted">Mengukur risiko struktur modal</small>
                </div>
            </div>

            <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-medium text-dark" style="font-size: 14px;">Debt to Asset Ratio (DAR)</span>
                    <span class="badge bg-warning bg-opacity-10 text-warning border-0 rounded-pill px-2 py-1" style="color: #d97706 !important;">48.0%</span>
                </div>
                <div class="progress mb-2" style="height: 6px; border-radius: 10px;">
                    <div class="progress-bar bg-warning" role="progressbar" style="width: 48%; border-radius: 10px;"></div>
                </div>
                <div class="d-flex justify-content-between text-muted" style="font-size: 11px;">
                    <span>Batas Maksimal: < 50.0%</span>
                    <span class="text-warning fw-semibold" style="color: #d97706 !important;">Wajar</span>
                </div>
            </div>

            <div class="mb-2">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-medium text-dark" style="font-size: 14px;">Debt to Equity Ratio (DER)</span>
                    <span class="badge bg-warning bg-opacity-10 text-warning border-0 rounded-pill px-2 py-1" style="color: #d97706 !important;">0.38x</span>
                </div>
                <div class="progress mb-2" style="height: 6px; border-radius: 10px;">
                    <div class="progress-bar bg-warning" role="progressbar" style="width: 38%; border-radius: 10px;"></div>
                </div>
                <div class="d-flex justify-content-between text-muted" style="font-size: 11px;">
                    <span>Batas Maksimal: < 1.0x</span>
                    <span class="text-warning fw-semibold" style="color: #d97706 !important;">Batas Aman</span>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="chart-card">
    <h5 class="fw-bold mb-4" style="font-size: 16px;">Formulasi & Komparasi Historis</h5>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th class="py-3 ps-3">Nama Rasio</th>
                    <th class="py-3">Rumus Komputasi (Sistem Informasi)</th>
                    <th class="py-3 text-center">Tahun 2024</th>
                    <th class="py-3 text-center">Tahun 2025</th>
                    <th class="py-3 text-center">Tren</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="fw-semibold text-dark ps-3">Current Ratio</td>
                    <td>
                        <code class="text-danger bg-light p-1 px-2 rounded" style="font-size: 13px;">Total Aset Lancar / Total Liabilitas Jangka Pendek</code>
                    </td>
                    <td class="text-center text-muted">2.15x</td>
                    <td class="text-center fw-bold text-dark">2.45x</td>
                    <td class="text-center">
                        <span class="text-success fw-medium"><i class="bi bi-graph-up me-1"></i> +13.9%</span>
                    </td>
                </tr>
                <tr>
                    <td class="fw-semibold text-dark ps-3">Return on Assets (ROA)</td>
                    <td>
                        <code class="text-danger bg-light p-1 px-2 rounded" style="font-size: 13px;">Laba Bersih / Total Aset</code>
                    </td>
                    <td class="text-center text-muted">10.2%</td>
                    <td class="text-center fw-bold text-dark">12.8%</td>
                    <td class="text-center">
                        <span class="text-success fw-medium"><i class="bi bi-graph-up me-1"></i> +25.4%</span>
                    </td>
                </tr>
                <tr>
                    <td class="fw-semibold text-dark ps-3">Debt to Equity Ratio (DER)</td>
                    <td>
                        <code class="text-danger bg-light p-1 px-2 rounded" style="font-size: 13px;">Total Liabilitas / Total Ekuitas (Modal)</code>
                    </td>
                    <td class="text-center text-muted">0.45x</td>
                    <td class="text-center fw-bold text-dark">0.38x</td>
                    <td class="text-center">
                        <span class="text-success fw-medium"><i class="bi bi-graph-down me-1"></i> -15.5% (Membaik)</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection