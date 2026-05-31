@extends('layouts.app')

@section('content')

<div class="dashboard-header mb-4 d-flex justify-content-between align-items-end">
    <div class="dashboard-left d-flex flex-column gap-2">
        <h1 class="dashboard-title m-0 fw-bold" style="font-size: 32px; color: #111827;">Dashboard</h1>
        <div class="periode-wrapper d-flex align-items-center gap-2">
            <span style="font-size: 14px; color: #6b7280; font-weight: 500;">Periode</span>
            <select class="custom-select-small form-select shadow-sm" style="border-radius: 12px; font-weight: 500;">
                <option>2023</option>
                <option selected>2024</option>
            </select>
        </div>
    </div>
    <div class="dashboard-right">
        <select class="custom-select-company form-select shadow-sm" style="border-radius: 12px; font-weight: 500; min-width: 240px;">
            <option>PT Maju Bersama</option>
        </select>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6>Total Aset</h6>
                    <h3>Rp {{ number_format($report->total_assets ?? 1250000000,0,',','.') }}</h3>
                    <small class="text-success fw-medium">↑ 12.5% dari tahun lalu</small>
                </div>
                <div class="icon icon-blue">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6>Total Liabilitas</h6>
                    <h3>Rp {{ number_format($report->total_liabilities ?? 350000000,0,',','.') }}</h3>
                    <small class="text-danger fw-medium">↑ 8.2% dari tahun lalu</small>
                </div>
                <div class="icon icon-green">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6>Total Ekuitas</h6>
                    <h3>Rp {{ number_format($report->total_equity ?? 900000000,0,',','.') }}</h3>
                    <small class="text-primary fw-medium">↑ 15.3% dari tahun lalu</small>
                </div>
                <div class="icon icon-purple">
                    <i class="bi bi-pie-chart-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6>Laba Bersih</h6>
                    <h3>Rp {{ number_format($report->net_profit ?? 12500000,0,',','.') }}</h3>
                    <small class="text-success fw-medium">↑ 18.1% dari tahun lalu</small>
                </div>
                <div class="icon icon-orange">
                    <i class="bi bi-bar-chart-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
    <div class="chart-card h-100">
        <div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h5 class="m-0 fw-bold" style="font-size: 18px;">Ringkasan Keuangan</h5>
        <small class="text-muted d-block mt-1 fw-medium" style="font-size: 12px;">Dalam Juta Rupiah</small>
    </div>
    
    <select class="custom-select-small form-select shadow-sm" style="border-radius: 8px; width: auto; font-size: 14px;">
        <option selected>2023 - 2024</option>
    </select>
</div>
        <div style="position: relative; height: 300px;">
            <canvas id="financeBarChart"></canvas>
        </div>
    </div>
</div>

    <div class="col-lg-4">
    <div class="chart-card h-100">
        <div class="mb-4">
            <h5 class="m-0 fw-bold" style="font-size: 18px;">Komposisi Aset</h5>
        </div>
        <div style="position: relative; height: 260px;" class="d-flex justify-content-center align-items-center">
            <canvas id="financePieChart"></canvas>
        </div>
    </div>
</div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
    <div class="chart-card h-100 d-flex flex-column">
        <h5 class="fw-bold mb-4" style="font-size: 18px;">Perhitungan Rasio Keuangan</h5>
        
        <div class="table-responsive flex-grow-1">
            <table class="table align-middle table-hover m-0" style="font-family: 'Poppins', sans-serif;">
                <thead style="border-bottom: 2px solid #e2e8f0;">
                    <tr>
                        <th class="py-3 text-dark fw-bold text-start" style="font-size: 14px;">Rasio</th>
                        <th class="py-3 text-dark fw-bold text-start" style="font-size: 14px;">Rumus</th>
                        <th class="py-3 text-dark fw-bold text-center" style="font-size: 14px;">Tahun 2022</th>
                        <th class="py-3 text-dark fw-bold text-center" style="font-size: 14px;">Tahun 2023</th>
                        <th class="py-3 text-dark fw-bold text-center" style="font-size: 14px;">Perubahan</th>
                        <th class="py-3 text-dark fw-bold text-center" style="font-size: 14px;">Status</th>
                    </tr>
                </thead>
                <tbody style="font-size: 14px;">
                    <tr style="border-bottom: 1px solid #f8fafc;">
                        <td class="fw-semibold text-dark py-3">Current Ratio</td>
                        <td class="text-muted"><code class="bg-light px-2 py-1 rounded text-secondary" style="font-size: 12px;">Aset Lancar / Liab. Lancar</code></td>
                        <td class="text-center text-muted">2.15x</td>
                        <td class="text-center fw-bold text-dark">2.45x</td>
                        <td class="text-center text-success fw-semibold"><i class="bi bi-arrow-up-short fs-5 align-middle"></i> 13.9%</td>
                        <td class="text-center">
                            <span class="badge bg-success text-white px-3 py-2 rounded-pill d-inline-block" style="width: 90px; font-weight: 500;">Sangat Baik</span>
                        </td>
                    </tr>
                    <tr style="border-bottom: 1px solid #f8fafc;">
                        <td class="fw-semibold text-dark py-3">Debt to Equity Ratio</td>
                        <td class="text-muted"><code class="bg-light px-2 py-1 rounded text-secondary" style="font-size: 12px;">Total Hutang / Ekuitas</code></td>
                        <td class="text-center text-muted">45.0%</td>
                        <td class="text-center fw-bold text-dark">48.0%</td>
                        <td class="text-center text-danger fw-semibold"><i class="bi bi-arrow-up-short fs-5 align-middle"></i> 3.0%</td>
                        <td class="text-center">
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill d-inline-block" style="width: 90px; font-weight: 500;">Wajar</span>
                        </td>
                    </tr>
                    <tr style="border-bottom: 1px solid #f8fafc;">
                        <td class="fw-semibold text-dark py-3">Return on Assets (ROA)</td>
                        <td class="text-muted"><code class="bg-light px-2 py-1 rounded text-secondary" style="font-size: 12px;">Laba Bersih / Total Aset</code></td>
                        <td class="text-center text-muted">10.2%</td>
                        <td class="text-center fw-bold text-dark">12.8%</td>
                        <td class="text-center text-success fw-semibold"><i class="bi bi-arrow-up-short fs-5 align-middle"></i> 2.6%</td>
                        <td class="text-center">
                            <span class="badge bg-success text-white px-3 py-2 rounded-pill d-inline-block" style="width: 90px; font-weight: 500;">Sangat Baik</span>
                        </td>
                    </tr>
                    <tr style="border-bottom: 1px solid #f8fafc;">
                        <td class="fw-semibold text-dark py-3">Return on Equity (ROE)</td>
                        <td class="text-muted"><code class="bg-light px-2 py-1 rounded text-secondary" style="font-size: 12px;">Laba Bersih / Ekuitas</code></td>
                        <td class="text-center text-muted">18.0%</td>
                        <td class="text-center fw-bold text-dark">21.0%</td>
                        <td class="text-center text-success fw-semibold"><i class="bi bi-arrow-up-short fs-5 align-middle"></i> 3.0%</td>
                        <td class="text-center">
                            <span class="badge text-white px-3 py-2 rounded-pill d-inline-block" style="background-color: #10b981; width: 90px; font-weight: 500;">Baik</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-dark py-3">Net Profit Margin (NPM)</td>
                        <td class="text-muted"><code class="bg-light px-2 py-1 rounded text-secondary" style="font-size: 12px;">Laba Bersih / Pendapatan</code></td>
                        <td class="text-center text-muted">12.5%</td>
                        <td class="text-center fw-bold text-dark">14.2%</td>
                        <td class="text-center text-success fw-semibold"><i class="bi bi-arrow-up-short fs-5 align-middle"></i> 1.7%</td>
                        <td class="text-center">
                            <span class="badge text-white px-3 py-2 rounded-pill d-inline-block" style="background-color: #10b981; width: 90px; font-weight: 500;">Baik</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="mt-4 pt-3 border-top d-flex flex-wrap gap-4 align-items-center justify-content-center" style="font-size: 13px; background-color: #f8fafc; border-radius: 8px; padding: 12px;">
            <span class="text-slate-600 fw-bold">Keterangan Status:</span>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-circle-fill text-success" style="font-size: 10px;"></i> <span class="fw-medium">Sangat Baik</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-circle-fill" style="color: #10b981; font-size: 10px;"></i> <span class="fw-medium">Baik</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-circle-fill text-warning" style="font-size: 10px;"></i> <span class="fw-medium">Wajar</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-circle-fill" style="color: #f97316; font-size: 10px;"></i> <span class="fw-medium">Kurang Baik</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-circle-fill text-danger" style="font-size: 10px;"></i> <span class="fw-medium">Buruk</span>
            </div>
        </div>
    </div>
</div>

    <div class="col-lg-4">
    <div class="chart-card h-100 d-flex flex-column">
        <h5 class="fw-bold mb-4" style="font-size: 18px;">Interpretasi & Rekomendasi</h5>
        
        <div class="d-flex flex-column gap-3">
            <div class="alert m-0 d-flex gap-3 align-items-start border-0 border-start border-4" style="background-color: #f0fdf4; border-color: #22c55e !important; border-radius: 8px; padding: 16px;">
                <i class="bi bi-check-circle-fill" style="color: #22c55e; font-size: 20px; margin-top: 2px;"></i>
                <div>
                    <strong class="d-block mb-1" style="color: #166534; font-size: 14px;">Likuiditas Sangat Baik</strong>
                    <span style="color: #374151; font-size: 13px; line-height: 1.6; display: block;">Perusahaan memiliki kemampuan yang sangat baik dalam memenuhi kewajiban jangka pendek. Dipertahankan!</span>
                </div>
            </div>

            <div class="alert m-0 d-flex gap-3 align-items-start border-0 border-start border-4" style="background-color: #fffbeb; border-color: #f59e0b !important; border-radius: 8px; padding: 16px;">
                <i class="bi bi-exclamation-triangle-fill" style="color: #f59e0b; font-size: 20px; margin-top: 2px;"></i>
                <div>
                    <strong class="d-block mb-1" style="color: #b45309; font-size: 14px;">Perhatikan Debt Ratio</strong>
                    <span style="color: #374151; font-size: 13px; line-height: 1.6; display: block;">Rasio hutang hampir mendekati batas atas aman (50%). Hindari penambahan hutang baru dalam waktu dekat.</span>
                </div>
            </div>

            <div class="alert m-0 d-flex gap-3 align-items-start border-0 border-start border-4" style="background-color: #eff6ff; border-color: #3b82f6 !important; border-radius: 8px; padding: 16px;">
                <i class="bi bi-graph-up-arrow" style="color: #3b82f6; font-size: 20px; margin-top: 2px;"></i>
                <div>
                    <strong class="d-block mb-1" style="color: #1d4ed8; font-size: 14px;">Profitabilitas Meningkat</strong>
                    <span style="color: #374151; font-size: 13px; line-height: 1.6; display: block;">Efisiensi manajemen dalam menghasilkan laba dari aset dan ekuitas menunjukkan tren yang sangat positif.</span>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="chart-card h-100">
            <h5 class="fw-bold mb-4" style="font-size: 18px;">Tren Rasio Keuangan</h5>
            <div style="position: relative; height: 300px;">
                <canvas id="financeLineChart"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="chart-card h-100 d-flex flex-column">
            
            <h5 class="fw-bold mb-3" style="font-size: 18px;">Upload Data Laporan</h5>
            <div class="upload-area text-center p-4 mb-4" style="border: 2px dashed #cbd5e1; border-radius: 16px; background-color: #f8fafc; cursor: pointer; transition: 0.3s;" onmouseover="this.style.backgroundColor='#f1f5f9'" onmouseout="this.style.backgroundColor='#f8fafc'">
                <i class="bi bi-cloud-arrow-up text-primary mb-2" style="font-size: 36px;"></i>
                <h6 class="fw-bold text-dark m-0 mt-2">Pilih File CSV / Excel</h6>
                <p class="text-muted small m-0 mt-1">atau tarik dan lepaskan file ke sini</p>
                <input type="file" id="fileUpload" class="d-none">
                <button class="btn btn-sm btn-primary mt-3 px-4 py-2 fw-medium" style="border-radius: 8px;" onclick="document.getElementById('fileUpload').click()">Browse File</button>
            </div>

            <h5 class="fw-bold mb-3 mt-auto" style="font-size: 18px;">Export Laporan</h5>
            <button class="btn btn-danger w-100 mb-3 d-flex align-items-center justify-content-center gap-2 fw-medium" style="border-radius: 12px; padding: 12px;">
                <i class="bi bi-file-earmark-pdf fs-5"></i> Export PDF
            </button>
            <button class="btn btn-success w-100 mb-3 d-flex align-items-center justify-content-center gap-2 fw-medium" style="border-radius: 12px; padding: 12px;">
                <i class="bi bi-file-earmark-excel fs-5"></i> Export Excel
            </button>
            <button class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2 fw-medium" style="border-radius: 12px; padding: 12px;">
                <i class="bi bi-file-earmark-word fs-5"></i> Export Word
            </button>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Set Default Font
        Chart.defaults.font.family = "'Poppins', sans-serif";
        Chart.defaults.color = "#64748b";

        // 1. BAR CHART (PERBANDINGAN PER TAHUN)
const financeBarChart = document.getElementById('financeBarChart');
new Chart(financeBarChart, {
    type: 'bar',
    data: {
        // Label kategori di sumbu X
        labels: ['Aset', 'Liabilitas', 'Ekuitas', 'Pendapatan', 'Beban'], 
        datasets: [
            {
                label: 'Tahun 2023',
                data: [20, 8, 12, 25, 15],
                backgroundColor: '#cbd5e1', // Warna abu-abu untuk tahun lalu
                borderRadius: 4,
                barPercentage: 0.6,      // Mengatur ketebalan batang
                categoryPercentage: 0.8  // Mengatur jarak antar kelompok batang
            },
            {
                label: 'Tahun 2024',
                data: [25, 10, 15, 30, 18],
                backgroundColor: '#2563eb', // Warna biru utama untuk tahun ini
                borderRadius: 4,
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
                display: true,
                position: 'top',
                align: 'end', // Memposisikan keterangan tahun di kanan atas
                labels: {
                    usePointStyle: true,
                    boxWidth: 8,
                    font: { size: 12, family: "'Poppins', sans-serif" }
                }
            },
            tooltip: {
                mode: 'index',
                intersect: false,
                padding: 12,
                cornerRadius: 8
            }
        },
        scales: {
            x: { 
                grid: { display: false },
                ticks: { font: { size: 13, weight: 500 }, color: '#64748b' }
            },
            y: { 
                beginAtZero: true,
                grid: { 
                    color: '#f1f5f9',
                    borderDash: [5, 5] // Membuat garis horizontal putus-putus
                },
                border: { display: false }
            }
        },
        interaction: {
            mode: 'index',
            intersect: false,
        },
    }
});

        // 2. PIE / DOUGHNUT CHART (KOMPOSISI ASET) DENGAN CENTER TEXT
const financePieChartCanvas = document.getElementById('financePieChart');

// Custom Plugin untuk menggambar teks tepat di tengah donat
const centerTextPlugin = {
    id: 'centerTextPlugin',
    beforeDraw(chart, args, pluginOptions) {
        const { ctx, chartArea: { top, bottom, left, right, width, height } } = chart;
        
        ctx.save();
        // Mengambil koordinat X dan Y tepat di titik tengah grafik donat
        const xCenter = chart.getDatasetMeta(0).data[0].x;
        const yCenter = chart.getDatasetMeta(0).data[0].y;

        // Menggambar teks baris pertama (Total Aset)
        ctx.font = '500 13px Poppins, sans-serif';
        ctx.fillStyle = '#64748b'; // Warna abu-abu teks
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('Total Aset', xCenter, yCenter - 12); // Geser ke atas sedikit

        // Menggambar teks baris kedua (Nominal)
        ctx.font = 'bold 16px Poppins, sans-serif';
        ctx.fillStyle = '#0f172a'; // Warna gelap
        ctx.fillText('Rp 25,43 M', xCenter, yCenter + 12); // Geser ke bawah sedikit
        
        ctx.restore();
    }
};

new Chart(financePieChartCanvas, {
    type: 'doughnut',
    data: {
        // Label disesuaikan dengan instruksi, ditambah persentasenya
        labels: ['Aset Lancar (45,2%)', 'Aset Tetap (35,1%)', 'Aset Lainnya (19,7%)'],
        datasets: [{
            data: [45.2, 35.1, 19.7],
            // Palet Warna: Biru, Hijau, Oranye cerah & modern
            backgroundColor: ['#3b82f6', '#10b981', '#f97316'], 
            borderWidth: 0,
            hoverOffset: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '75%', // Memperbesar lubang donat agar teks muat
        plugins: {
            legend: { 
                display: true,
                position: 'right', // Legend di sebelah kanan
                labels: { 
                    usePointStyle: true, // Lingkaran untuk warna legend
                    boxWidth: 8,
                    padding: 20,
                    font: { size: 12, family: "'Poppins', sans-serif" },
                    color: '#475569'
                } 
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return ' ' + context.label.split(' (')[0] + ': ' + context.raw + '%';
                    }
                }
            }
        },
        layout: {
            padding: { left: -10, right: 0, top: 0, bottom: 0 }
        }
    },
    plugins: [centerTextPlugin] // Mendaftarkan custom plugin
});

        // 3. LINE CHART (TREN RASIO KEUANGAN MULTI-LINE LIGHT THEME)
const financeLineChart = document.getElementById('financeLineChart');
new Chart(financeLineChart, {
    type: 'line',
    data: {
        labels: ['2021', '2022', '2023'], 
        datasets: [
            {
                label: 'Current Ratio',
                data: [1.8, 2.15, 2.45], 
                borderColor: '#3b82f6', 
                backgroundColor: '#3b82f6',
                tension: 0.4, 
                borderWidth: 3,
                pointRadius: 4,
                pointBackgroundColor: '#ffffff', 
                pointBorderWidth: 2,
                pointHoverRadius: 6
            },
            {
                label: 'Debt to Equity',
                data: [1.2, 1.1, 0.9], 
                borderColor: '#10b981', 
                backgroundColor: '#10b981',
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 4,
                pointBackgroundColor: '#ffffff',
                pointBorderWidth: 2,
                pointHoverRadius: 6
            },
            {
                label: 'ROA (%)',
                data: [8.5, 10.2, 12.8], 
                borderColor: '#f59e0b', 
                backgroundColor: '#f59e0b',
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 4,
                pointBackgroundColor: '#ffffff',
                pointBorderWidth: 2,
                pointHoverRadius: 6
            },
            {
                label: 'ROE (%)',
                data: [15.0, 18.0, 21.0], 
                borderColor: '#8b5cf6', 
                backgroundColor: '#8b5cf6',
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 4,
                pointBackgroundColor: '#ffffff',
                pointBorderWidth: 2,
                pointHoverRadius: 6
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { 
                position: 'top', // Tetap di atas grafik
                align: 'center', // DIUBAH KE CENTER AGAR PAS DI TENGAH
                labels: { 
                    usePointStyle: true, 
                    boxWidth: 8,
                    padding: 20,
                    color: '#475569', 
                    font: { size: 12, family: "'Poppins', sans-serif", weight: 500 }
                }
            },
            tooltip: {
                mode: 'index',
                intersect: false,
                backgroundColor: 'rgba(255, 255, 255, 0.9)', 
                titleColor: '#0f172a',
                bodyColor: '#334155',
                borderColor: '#e2e8f0',
                borderWidth: 1,
                padding: 12,
                cornerRadius: 8
            }
        },
        scales: {
            x: { 
                grid: { display: false },
                ticks: { color: '#64748b', font: { size: 13 } } 
            },
            y: { 
                beginAtZero: true,
                grid: { 
                    color: '#f1f5f9', 
                    borderDash: [5, 5] 
                },
                border: { display: false },
                ticks: { color: '#64748b', font: { size: 13 } } 
            }
        },
        interaction: {
            mode: 'index',
            intersect: false,
        }
    }
});
    });
</script>

@endsection