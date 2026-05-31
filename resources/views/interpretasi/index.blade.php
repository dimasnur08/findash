@extends('layouts.app')

@section('content')

<div class="dashboard-header mb-4 align-items-center">
    <div class="dashboard-left">
        <h1 class="dashboard-title">Interpretasi & Rekomendasi Pintar</h1>
        <div class="periode-wrapper mt-2">
            <span>Periode Evaluasi</span>
            <input type="month" class="custom-select-small" style="min-width: 160px; padding: 8px 12px;" value="2026-05">
        </div>
    </div>
    
    <div class="dashboard-right d-flex gap-2 align-items-center">
        <button class="btn btn-outline-secondary d-flex align-items-center gap-2 px-3 bg-white shadow-sm" style="border-radius: 12px; border-color: #e5e7eb; color: #475569; font-weight: 500; height: 42px;">
            <i class="bi bi-download fs-5"></i>
            <span class="d-none d-md-inline">Unduh Eksekutif Ringkasan</span>
        </button>
    </div>
</div>

<div class="row g-4 mb-4">
    
    <div class="col-lg-8">
        <div class="chart-card h-100">
            <h5 class="fw-bold mb-4" style="font-size: 16px;">
                <i class="bi bi-cpu text-primary me-2"></i>Hasil Evaluasi Otomatis Sistem
            </h5>

            <div class="p-3 mb-4 rounded-3 border-start border-4 border-success bg-light bg-opacity-50">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold text-success m-0" style="font-size: 15px;">1. Sektor Likuiditas (Current Ratio & Quick Ratio)</h6>
                    <span class="badge bg-success px-3 py-1 rounded-pill">Sangat Aman</span>
                </div>
                <p class="text-muted m-0" style="font-size: 14px; line-height: 1.6;">
                    Sistem mendeteksi bahwa kemampuan perusahaan dalam memenuhi kewajiban jangka pendek berada pada posisi yang sangat prima. Dengan <strong>Current Ratio 2.45x</strong>, PT FinDah Teknologi memiliki Rp 2,45 aset lancar untuk setiap Rp 1,00 hutang lancar. Risiko krisis likuiditas dalam jangka pendek dinilai hampir tidak ada.
                </p>
            </div>

            <div class="p-3 mb-4 rounded-3 border-start border-4 border-primary bg-light bg-opacity-50">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold text-primary m-0" style="font-size: 15px;">2. Sektor Profitabilitas (ROA & ROE)</h6>
                    <span class="badge bg-primary px-3 py-1 rounded-pill">Pertumbuhan Positif</span>
                </div>
                <p class="text-muted m-0" style="font-size: 14px; line-height: 1.6;">
                    Tingkat pengembalian investasi mengalami kenaikan yang signifikan. Nilai <strong>ROE sebesar 21.0%</strong> menunjukkan bahwa manajemen sangat efektif dalam memutarkan modal disetor untuk menghasilkan laba bersih. Tren kenaikan ROA sebesar 25.4% dari tahun lalu menandakan efisiensi pemanfaatan aset IT (seperti server dan infrastruktur cloud) berjalan optimal.
                </p>
            </div>

            <div class="p-3 mb-2 rounded-3 border-start border-4 border-warning bg-light bg-opacity-50">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold text-warning m-0" style="font-size: 15px; color: #d97706 !important;">3. Sektor Solvabilitas / Leverage (DAR & DER)</h6>
                    <span class="badge bg-warning text-dark px-3 py-1 rounded-pill">Perlu Pengawasan</span>
                </div>
                <p class="text-muted m-0" style="font-size: 14px; line-height: 1.6;">
                    Meskipun struktur modal masih dikategorikan aman karena **Debt to Asset Ratio (48.0%)** berada di bawah batas maksimal 50%, sistem menangkap adanya tren peningkatan hutang usaha harian sebesar 8.2%. Manajemen perlu berhati-hati agar ekspansi operasional tidak terlalu bergantung pada pinjaman pihak ketiga.
                </p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="chart-card h-100">
            <h5 class="fw-bold mb-4" style="font-size: 16px;">
                <i class="bi bi-lightning-charge text-warning me-2"></i>Rekomendasi Strategis
            </h5>

            <div class="d-flex gap-3 mb-4">
                <div class="icon icon-green rounded-3 flex-shrink-0" style="width: 40px; height: 40px; font-size: 16px;">
                    <i class="bi bi-arrow-up-right"></i>
                </div>
                <div>
                    <h6 class="fw-bold text-dark mb-1" style="font-size: 14px;">Optimalisasi Kas Menganggur</h6>
                    <p class="text-muted m-0" style="font-size: 12px;">Karena tingkat likuiditas sangat tinggi, sebagian kas murni dapat dialokasikan ke investasi jangka pendek atau ekspansi fitur produk.</p>
                </div>
            </div>

            <div class="d-flex gap-3 mb-4">
                <div class="icon icon-orange rounded-3 flex-shrink-0" style="width: 40px; height: 40px; font-size: 16px;">
                    <i class="bi bi-clock"></i>
                </div>
                <div>
                    <h6 class="fw-bold text-dark mb-1" style="font-size: 14px;">Restrukturisasi Tempo Hutang</h6>
                    <p class="text-muted m-0" style="font-size: 12px;">Disarankan melakukan negosiasi ulang *termin of payment* kepada vendor server untuk menekan laju Debt Ratio.</p>
                </div>
            </div>

            <div class="d-flex gap-3">
                <div class="icon icon-purple rounded-3 flex-shrink-0" style="width: 40px; height: 40px; font-size: 16px;">
                    <i class="bi bi-sliders"></i>
                </div>
                <div>
                    <h6 class="fw-bold text-dark mb-1" style="font-size: 14px;">Pertahankan Efisiensi OPEX</h6>
                    <p class="text-muted m-0" style="font-size: 12px;">Skema pengelolaan biaya operasional (Gaji dan Pemasaran) bulan ini terbukti sukses mendorong profit, wajib dipertahankan untuk kuartal depan.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="chart-card">
    <div class="row align-items-center py-2">
        <div class="col-md-8">
            <h5 class="fw-bold mb-2" style="font-size: 16px;">Catatan Pengembang Sistem Informasi</h5>
            <p class="text-muted m-0" style="font-size: 14px;">
                Modul interpretasi ini bekerja menggunakan metode *Rule-Based Expert System*. Data dikalkulasi secara waktu nyata (*real-time*) mengambil parameter batasan nilai standar akuntansi ikatan akuntan Indonesia (IAI).
            </p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <span class="text-muted small d-block mb-2">Terakhir diperbarui sistem:</span>
            <span class="badge bg-dark px-3 py-2 fw-medium" style="font-size: 12px;">
                <i class="bi bi-arrow-clockwise me-1"></i> Hari ini, 23:00 WIB
            </span>
        </div>
    </div>
</div>

@endsection