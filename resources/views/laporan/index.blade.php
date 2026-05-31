@extends('layouts.app')

@section('content')

<div class="dashboard-header mb-4 align-items-center">
    <div class="dashboard-left">
        <h1 class="dashboard-title">Pusat Laporan</h1>
        <p class="text-muted mt-2 mb-0" style="font-size: 14px;">Generate dan kelola dokumen laporan keuangan perusahaan.</p>
    </div>
</div>

<div class="row g-4 mb-4">
    
    <div class="col-lg-5">
        <div class="chart-card h-100">
            <div class="d-flex align-items-center gap-3 mb-4 border-bottom pb-3">
                <div class="icon icon-blue rounded-3" style="width: 45px; height: 45px;">
                    <i class="bi bi-printer fs-5"></i>
                </div>
                <div>
                    <h5 class="fw-bold m-0" style="font-size: 16px;">Konfigurasi Cetak Laporan</h5>
                    <small class="text-muted">Pilih parameter data yang ingin diekspor</small>
                </div>
            </div>

            <form action="#" method="GET">
                <div class="mb-4">
                    <label class="form-label text-dark fw-semibold" style="font-size: 14px;">Jenis Laporan</label>
                    <select class="form-select form-select-lg" style="border-radius: 12px; font-size: 14px; border-color: #e5e7eb;">
                        <option value="" disabled selected>Pilih jenis laporan...</option>
                        <option value="laba_rugi">Laporan Laba Rugi (Income Statement)</option>
                        <option value="neraca">Neraca (Posisi Keuangan)</option>
                        <option value="arus_kas">Laporan Arus Kas (Cash Flow)</option>
                        <option value="buku_besar">Buku Besar (General Ledger)</option>
                        <option value="rasio">Ringkasan Rasio & Interpretasi</option>
                    </select>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label text-dark fw-semibold" style="font-size: 14px;">Dari Tanggal</label>
                        <input type="date" class="form-control form-control-lg" style="border-radius: 12px; font-size: 14px; border-color: #e5e7eb;">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-dark fw-semibold" style="font-size: 14px;">Sampai Tanggal</label>
                        <input type="date" class="form-control form-control-lg" style="border-radius: 12px; font-size: 14px; border-color: #e5e7eb;">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-dark fw-semibold mb-3" style="font-size: 14px;">Format Ekspor</label>
                    <div class="d-flex gap-3">
                        <div class="flex-fill">
                            <input type="radio" class="btn-check" name="format" id="formatPDF" autocomplete="off" checked>
                            <label class="btn btn-outline-danger w-100 d-flex flex-column align-items-center p-3" for="formatPDF" style="border-radius: 12px;">
                                <i class="bi bi-file-earmark-pdf fs-2 mb-2"></i>
                                <span class="fw-medium" style="font-size: 14px;">PDF Formal</span>
                            </label>
                        </div>
                        <div class="flex-fill">
                            <input type="radio" class="btn-check" name="format" id="formatExcel" autocomplete="off">
                            <label class="btn btn-outline-success w-100 d-flex flex-column align-items-center p-3" for="formatExcel" style="border-radius: 12px;">
                                <i class="bi bi-file-earmark-excel fs-2 mb-2"></i>
                                <span class="fw-medium" style="font-size: 14px;">Excel (Raw Data)</span>
                            </label>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-primary w-100 py-3 d-flex justify-content-center align-items-center gap-2 fw-bold shadow-sm" style="border-radius: 12px;">
                    <i class="bi bi-cloud-download fs-5"></i> Generate & Unduh Dokumen
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="chart-card h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0" style="font-size: 16px;">Riwayat Laporan Terakhir</h5>
                <button class="btn btn-sm btn-light text-primary fw-medium" style="border-radius: 8px;">Lihat Semua</button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3 ps-3 text-muted fw-semibold" style="font-size: 13px;">TANGGAL GENERATE</th>
                            <th class="py-3 text-muted fw-semibold" style="font-size: 13px;">NAMA LAPORAN</th>
                            <th class="py-3 text-muted fw-semibold" style="font-size: 13px;">FORMAT</th>
                            <th class="py-3 text-center text-muted fw-semibold" style="font-size: 13px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="ps-3">
                                <span class="d-block fw-medium text-dark" style="font-size: 14px;">21 Mei 2026</span>
                                <small class="text-muted" style="font-size: 12px;">14:30 WIB</small>
                            </td>
                            <td>
                                <span class="d-block fw-semibold text-dark" style="font-size: 14px;">Laba Rugi (Q2 2026)</span>
                                <small class="text-muted" style="font-size: 12px;">Periode: Apr - Mei</small>
                            </td>
                            <td>
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1 rounded">PDF</span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light text-primary rounded-circle" data-bs-toggle="tooltip" title="Unduh Ulang"><i class="bi bi-download"></i></button>
                            </td>
                        </tr>

                        <tr>
                            <td class="ps-3">
                                <span class="d-block fw-medium text-dark" style="font-size: 14px;">20 Mei 2026</span>
                                <small class="text-muted" style="font-size: 12px;">09:15 WIB</small>
                            </td>
                            <td>
                                <span class="d-block fw-semibold text-dark" style="font-size: 14px;">Rekap Arus Kas Harian</span>
                                <small class="text-muted" style="font-size: 12px;">Periode: 1 Mei - 20 Mei</small>
                            </td>
                            <td>
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1 rounded">EXCEL</span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light text-primary rounded-circle" data-bs-toggle="tooltip" title="Unduh Ulang"><i class="bi bi-download"></i></button>
                            </td>
                        </tr>

                        <tr>
                            <td class="ps-3">
                                <span class="d-block fw-medium text-dark" style="font-size: 14px;">15 Mei 2026</span>
                                <small class="text-muted" style="font-size: 12px;">16:45 WIB</small>
                            </td>
                            <td>
                                <span class="d-block fw-semibold text-dark" style="font-size: 14px;">Neraca Posisi Keuangan</span>
                                <small class="text-muted" style="font-size: 12px;">Periode: Per 15 Mei</small>
                            </td>
                            <td>
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1 rounded">PDF</span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light text-primary rounded-circle" data-bs-toggle="tooltip" title="Unduh Ulang"><i class="bi bi-download"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-4 p-3 bg-light rounded-3 d-flex gap-3 align-items-center border border-light">
                <div class="icon icon-blue flex-shrink-0" style="width: 35px; height: 35px; font-size: 16px;">
                    <i class="bi bi-info-circle"></i>
                </div>
                <p class="text-muted m-0" style="font-size: 13px;">
                    Dokumen hasil *generate* akan disimpan sementara di server selama 30 hari. Pastikan Anda mengarsipkan dokumen penting ke penyimpanan lokal perusahaan.
                </p>
            </div>
        </div>
    </div>
</div>

@endsection