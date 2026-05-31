@extends('layouts.app')

@section('content')

<div class="dashboard-header mb-4 align-items-center">
    <div class="dashboard-left">
        <h1 class="dashboard-title">Laporan Keuangan</h1>
        <div class="periode-wrapper mt-2">
            <span>Periode Laporan</span>
            <input type="month" class="custom-select-small" style="min-width: 160px; padding: 8px 12px;" value="2026-05">
        </div>
    </div>
    
    <div class="dashboard-right d-flex gap-2 align-items-center">
        <button class="btn btn-outline-success d-flex align-items-center gap-2 px-3 bg-white shadow-sm" style="border-radius: 12px; border-color: #e5e7eb; color: #16a34a; font-weight: 500; height: 42px;">
            <i class="bi bi-file-earmark-excel fs-5"></i>
            <span class="d-none d-md-inline">Export Excel</span>
        </button>
        <button class="btn btn-outline-danger d-flex align-items-center gap-2 px-3 bg-white shadow-sm" style="border-radius: 12px; border-color: #e5e7eb; color: #dc2626; font-weight: 500; height: 42px;">
            <i class="bi bi-file-earmark-pdf fs-5"></i>
            <span class="d-none d-md-inline">Export PDF</span>
        </button>
    </div>
</div>

<ul class="nav nav-pills mb-4 gap-2" id="reportTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active rounded-pill px-4 fw-medium" id="laba-rugi-tab" data-bs-toggle="pill" data-bs-target="#laba-rugi" type="button" role="tab">Laba Rugi</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link rounded-pill px-4 fw-medium" id="neraca-tab" data-bs-toggle="pill" data-bs-target="#neraca" type="button" role="tab">Neraca (Posisi Keuangan)</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link rounded-pill px-4 fw-medium" id="arus-kas-tab" data-bs-toggle="pill" data-bs-target="#arus-kas" type="button" role="tab">Arus Kas</button>
    </li>
</ul>

<div class="tab-content" id="reportTabsContent">

    <div class="tab-pane fade show active" id="laba-rugi" role="tabpanel" tabindex="0">
        <div class="chart-card">
            <div class="text-center mb-5">
                <h4 class="fw-bold mb-1">PT FINDAH TEKNOLOGI</h4>
                <h5 class="text-muted fw-normal mb-1">Laporan Laba Rugi</h5>
                <p class="text-muted small">Untuk periode yang berakhir pada 31 Mei 2026</p>
            </div>

            <div class="table-responsive px-md-4">
                <table class="table table-borderless table-hover align-middle" style="font-size: 15px;">
                    <tbody>
                        <tr>
                            <td colspan="3" class="fw-bold text-primary pb-2 border-bottom">PENDAPATAN (REVENUE)</td>
                        </tr>
                        <tr>
                            <td class="ps-4 text-muted">4-1000</td>
                            <td class="ps-4 fw-medium">Pendapatan Jasa Konsultasi</td>
                            <td class="text-end">Rp 85.000.000</td>
                        </tr>
                        <tr>
                            <td class="ps-4 text-muted">4-2000</td>
                            <td class="ps-4 fw-medium">Pendapatan Proyek IT</td>
                            <td class="text-end">Rp 120.000.000</td>
                        </tr>
                        <tr>
                            <td colspan="2" class="fw-bold text-end pe-4 pt-3">Total Pendapatan</td>
                            <td class="text-end fw-bold text-success border-top pt-3">Rp 205.000.000</td>
                        </tr>
                    </tbody>

                    <tbody class="border-top border-white" style="border-width: 20px !important;">
                        <tr>
                            <td colspan="3" class="fw-bold text-primary pb-2 border-bottom">BEBAN POKOK PENDAPATAN (COGS)</td>
                        </tr>
                        <tr>
                            <td class="ps-4 text-muted">5-1000</td>
                            <td class="ps-4 fw-medium">Biaya Server & Cloud</td>
                            <td class="text-end">Rp 15.000.000</td>
                        </tr>
                        <tr>
                            <td class="ps-4 text-muted">5-2000</td>
                            <td class="ps-4 fw-medium">Lisensi Software Engineer</td>
                            <td class="text-end">Rp 8.500.000</td>
                        </tr>
                        <tr>
                            <td colspan="2" class="fw-bold text-end pe-4 pt-3">Total Beban Pokok</td>
                            <td class="text-end fw-bold text-danger border-top pt-3">(Rp 23.500.000)</td>
                        </tr>
                        <tr class="bg-light rounded">
                            <td colspan="2" class="fw-bold text-end pe-4 py-3">LABA KOTOR (GROSS PROFIT)</td>
                            <td class="text-end fw-bold text-dark py-3">Rp 181.500.000</td>
                        </tr>
                    </tbody>

                    <tbody class="border-top border-white" style="border-width: 20px !important;">
                        <tr>
                            <td colspan="3" class="fw-bold text-primary pb-2 border-bottom">BEBAN OPERASIONAL (OPEX)</td>
                        </tr>
                        <tr>
                            <td class="ps-4 text-muted">6-1000</td>
                            <td class="ps-4 fw-medium">Gaji Karyawan</td>
                            <td class="text-end">Rp 45.000.000</td>
                        </tr>
                        <tr>
                            <td class="ps-4 text-muted">6-2000</td>
                            <td class="ps-4 fw-medium">Biaya Pemasaran</td>
                            <td class="text-end">Rp 12.000.000</td>
                        </tr>
                        <tr>
                            <td class="ps-4 text-muted">6-3000</td>
                            <td class="ps-4 fw-medium">Biaya Utilitas & Internet</td>
                            <td class="text-end">Rp 3.500.000</td>
                        </tr>
                        <tr>
                            <td colspan="2" class="fw-bold text-end pe-4 pt-3">Total Beban Operasional</td>
                            <td class="text-end fw-bold text-danger border-top pt-3">(Rp 60.500.000)</td>
                        </tr>
                    </tbody>

                    <tbody class="border-top border-white" style="border-width: 20px !important;">
                        <tr style="background: #eff6ff; border-radius: 12px;">
                            <td colspan="2" class="fw-bold text-end pe-4 py-3 text-primary fs-5">LABA BERSIH (NET INCOME)</td>
                            <td class="text-end fw-bold text-primary py-3 fs-5">Rp 121.000.000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="neraca" role="tabpanel" tabindex="0">
        <div class="chart-card">
            <div class="text-center mb-5">
                <h4 class="fw-bold mb-1">PT FINDAH TEKNOLOGI</h4>
                <h5 class="text-muted fw-normal mb-1">Laporan Posisi Keuangan (Neraca)</h5>
                <p class="text-muted small">Per 31 Mei 2026</p>
            </div>
            
            <div class="row g-5 px-md-4">
                <div class="col-lg-6">
                    <h5 class="fw-bold text-primary border-bottom pb-2">ASET (ASSETS)</h5>
                    <table class="table table-borderless table-sm mt-3 mb-4">
                        <tr><td colspan="2" class="fw-bold text-dark pb-2">Aset Lancar</td></tr>
                        <tr><td class="ps-3 text-muted">Kas & Bank</td><td class="text-end">Rp 450.000.000</td></tr>
                        <tr><td class="ps-3 text-muted">Piutang Usaha</td><td class="text-end">Rp 85.000.000</td></tr>
                        <tr><td colspan="2" class="fw-bold border-top mt-2"></td></tr>
                    </table>

                    <table class="table table-borderless table-sm mb-4">
                        <tr><td colspan="2" class="fw-bold text-dark pb-2">Aset Tidak Lancar</td></tr>
                        <tr><td class="ps-3 text-muted">Peralatan Kantor</td><td class="text-end">Rp 120.000.000</td></tr>
                        <tr><td class="ps-3 text-muted">Akumulasi Penyusutan</td><td class="text-end text-danger">(Rp 15.000.000)</td></tr>
                        <tr><td colspan="2" class="fw-bold border-top mt-2"></td></tr>
                    </table>

                    <div class="d-flex justify-content-between bg-light p-3 rounded">
                        <span class="fw-bold fs-6">TOTAL ASET</span>
                        <span class="fw-bold fs-6 text-success">Rp 640.000.000</span>
                    </div>
                </div>

                <div class="col-lg-6">
                    <h5 class="fw-bold text-orange border-bottom pb-2">LIABILITAS & EKUITAS</h5>
                    <table class="table table-borderless table-sm mt-3 mb-4">
                        <tr><td colspan="2" class="fw-bold text-dark pb-2">Liabilitas Jangka Pendek</td></tr>
                        <tr><td class="ps-3 text-muted">Hutang Usaha</td><td class="text-end">Rp 45.000.000</td></tr>
                        <tr><td class="ps-3 text-muted">Hutang Gaji</td><td class="text-end">Rp 15.000.000</td></tr>
                        <tr><td colspan="2" class="fw-bold border-top mt-2"></td></tr>
                    </table>

                    <table class="table table-borderless table-sm mb-4">
                        <tr><td colspan="2" class="fw-bold text-dark pb-2">Ekuitas (Modal)</td></tr>
                        <tr><td class="ps-3 text-muted">Modal Disetor</td><td class="text-end">Rp 459.000.000</td></tr>
                        <tr><td class="ps-3 text-muted">Laba Ditahan</td><td class="text-end">Rp 121.000.000</td></tr>
                        <tr><td colspan="2" class="fw-bold border-top mt-2"></td></tr>
                    </table>

                    <div class="d-flex justify-content-between bg-light p-3 rounded">
                        <span class="fw-bold fs-6">TOTAL LIABILITAS & EKUITAS</span>
                        <span class="fw-bold fs-6 text-success">Rp 640.000.000</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="arus-kas" role="tabpanel" tabindex="0">
        <div class="chart-card text-center p-5">
            <div class="icon icon-blue mx-auto mb-3" style="width: 80px; height: 80px; font-size: 32px;">
                <i class="bi bi-clock-history"></i>
            </div>
            <h5 class="fw-bold">Laporan Arus Kas Sedang Dikembangkan</h5>
            <p class="text-muted">Modul Cash Flow akan terintegrasi setelah modul Jurnal Transaksi selesai dibangun.</p>
        </div>
    </div>

</div>

@endsection