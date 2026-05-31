@extends('layouts.app')

@section('content')

<div class="dashboard-header mb-4 align-items-center">
    <div class="dashboard-left">
        <h1 class="dashboard-title">Pengaturan Sistem</h1>
        <p class="text-muted mt-2 mb-0" style="font-size: 14px;">Kelola konfigurasi aplikasi, hak akses pengguna, dan kebijakan akuntansi.</p>
    </div>
    <div class="dashboard-right">
        <button type="button" class="btn btn-primary d-flex align-items-center gap-2 px-4 shadow-sm" style="border-radius: 12px; height: 42px;">
            <i class="bi bi-check-lg fs-5"></i> Simpan Perubahan
        </button>
    </div>
</div>

<div class="row g-4">
    
    <div class="col-lg-3">
        <div class="chart-card p-3">
            <div class="nav flex-column nav-pills gap-1" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                <button class="nav-link active text-start d-flex align-items-center gap-3 py-3 px-3 rounded-3" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab">
                    <i class="bi bi-building fs-5"></i>
                    <span class="fw-medium" style="font-size: 14px;">Profil Perusahaan</span>
                </button>
                <button class="nav-link text-start d-flex align-items-center gap-3 py-3 px-3 rounded-3" id="v-pills-accounting-tab" data-bs-toggle="pill" data-bs-target="#v-pills-accounting" type="button" role="tab">
                    <i class="bi bi-calculator fs-5"></i>
                    <span class="fw-medium" style="font-size: 14px;">Kebijakan Akuntansi</span>
                </button>
                <button class="nav-link text-start d-flex align-items-center gap-3 py-3 px-3 rounded-3" id="v-pills-users-tab" data-bs-toggle="pill" data-bs-target="#v-pills-users" type="button" role="tab">
                    <i class="bi bi-people fs-5"></i>
                    <span class="fw-medium" style="font-size: 14px;">Manajemen Pengguna</span>
                </button>
                <button class="nav-link text-start d-flex align-items-center gap-3 py-3 px-3 rounded-3" id="v-pills-security-tab" data-bs-toggle="pill" data-bs-target="#v-pills-security" type="button" role="tab">
                    <i class="bi bi-shield-lock fs-5"></i>
                    <span class="fw-medium" style="font-size: 14px;">Keamanan & Database</span>
                </button>
            </div>
        </div>
    </div>

    <div class="col-lg-9">
        <div class="chart-card p-4">
            <div class="tab-content" id="v-pills-tabContent">
                
                <div class="tab-pane fade show active" id="v-pills-profile" role="tabpanel" tabindex="0">
                    <h5 class="fw-bold mb-4" style="font-size: 16px;">Identitas Institusi / Perusahaan</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Nama Entitas Bisnis</label>
                            <input type="text" class="form-control" style="border-radius: 10px; font-size: 14px;" value="PT FinDah Teknologi">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">NPWP Perusahaan</label>
                            <input type="text" class="form-control" style="border-radius: 10px; font-size: 14px;" value="01.234.567.8-910.000">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small fw-semibold">Alamat Utama</label>
                            <textarea class="form-control" rows="3" style="border-radius: 10px; font-size: 14px;">Jl. Ring Road Utara, Condongcatur, Sleman, Yogyakarta</textarea>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="v-pills-accounting" role="tabpanel" tabindex="0">
                    <h5 class="fw-bold mb-4" style="font-size: 16px;">Standar Perhitungan Finansial</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Mata Uang Utama (Currency)</label>
                            <select class="form-select" style="border-radius: 10px; font-size: 14px;">
                                <option value="IDR" selected>IDR (Rupiah Indonesia)</option>
                                <option value="USD">USD (Dolar Amerika)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Metode Penyusutan Aset Tetap</label>
                            <select class="form-select" style="border-radius: 10px; font-size: 14px;">
                                <option value="garis_lurus" selected>Metode Garis Lurus (Straight Line)</option>
                                <option value="saldo_menurun">Metode Saldo Menurun (Declining Balance)</option>
                            </select>
                        </div>
                        <div class="col-12 mt-4">
                            <div class="form-check form-switch p-3 bg-light rounded-3 d-flex justify-content-between align-items-center border border-light">
                                <div class="ms-1">
                                    <label class="form-check-label fw-semibold text-dark d-block" for="lockPeriod" style="font-size: 14px;">Kunci Periode Transaksi Lalu</label>
                                    <small class="text-muted d-block" style="font-size: 12px;">Mencegah manipulasi atau modifikasi data jurnal setelah periode laporan bulanan diterbitkan (Audit Control).</small>
                                </div>
                                <input class="form-check-input me-1 fs-5" type="checkbox" role="switch" id="lockPeriod" checked>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="v-pills-users" role="tabpanel" tabindex="0">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold m-0" style="font-size: 16px;">Hak Akses & Pengguna Sistem</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary px-3" style="border-radius: 8px;"><i class="bi bi-person-plus me-1"></i> Tambah User</button>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="py-3 ps-3 text-muted" style="font-size: 13px;">NAMA PENGGUNA</th>
                                    <th class="py-3 text-muted" style="font-size: 13px;">ROLE / LEVEL</th>
                                    <th class="py-3 text-muted" style="font-size: 13px;">STATUS</th>
                                    <th class="py-3 text-center text-muted" style="font-size: 13px;">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-3">
                                        <span class="d-block fw-semibold text-dark" style="font-size: 14px;">Administrator Utama</span>
                                        <small class="text-muted" style="font-size: 12px;">admin@findash.com</small>
                                    </td>
                                    <td><span class="badge bg-dark px-2 py-1 rounded">Super Admin</span></td>
                                    <td><span class="text-success fw-medium small"><i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> Aktif</span></td>
                                    <td class="text-center"><button class="btn btn-sm btn-light text-muted"><i class="bi bi-gear"></i></button></td>
                                    <td class="text-center"><button class="btn btn-sm btn-light text-muted rounded-circle"><i class="bi bi-pencil"></i></button></td>
                                </tr>
                                <tr>
                                    <td class="ps-3">
                                        <span class="d-block fw-semibold text-dark" style="font-size: 14px;">Siti Rahma, S.Ak.</span>
                                        <small class="text-muted" style="font-size: 12px;">accounting@findash.com</small>
                                    </td>
                                    <td><span class="badge bg-primary px-2 py-1 rounded">Staff Akuntan</span></td>
                                    <td><span class="text-success fw-medium small"><i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> Aktif</span></td>
                                    <td class="text-center"><button class="btn btn-sm btn-light text-muted rounded-circle"><i class="bi bi-pencil"></i></button></td>
                                </tr>
                                <tr>
                                    <td class="ps-3">
                                        <span class="d-block fw-semibold text-dark" style="font-size: 14px;">Budi Hartono</span>
                                        <small class="text-muted" style="font-size: 12px;">manager@findash.com</small>
                                    </td>
                                    <td><span class="badge bg-info text-dark px-2 py-1 rounded">Direksi / Manajer</span></td>
                                    <td><span class="text-success fw-medium small"><i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> Aktif</span></td>
                                    <td class="text-center"><button class="btn btn-sm btn-light text-muted rounded-circle"><i class="bi bi-pencil"></i></button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade" id="v-pills-security" role="tabpanel" tabindex="0">
                    <h5 class="fw-bold mb-4" style="font-size: 16px;">Pemeliharaan & Integritas Data</h5>
                    
                    <div class="p-3 mb-4 rounded-3 border bg-light bg-opacity-50">
                        <h6 class="fw-bold text-dark mb-2" style="font-size: 14px;"><i class="bi bi-database-down text-primary me-2"></i>Ekspor Salinan Cadangan (Backup SQL)</h6>
                        <p class="text-muted mb-3" style="font-size: 13px;">Unduh seluruh skema struktur tabel beserta baris data transaksi keuangan saat ini untuk cadangan lokal pengembang.</p>
                        <button type="button" class="btn btn-outline-dark btn-sm px-3" style="border-radius: 8px;"><i class="bi bi-download me-1"></i> Jalankan Ekspor Database</button>
                    </div>

                    <div class="p-3 rounded-3 border bg-light bg-opacity-50">
                        <h6 class="fw-bold text-dark mb-2" style="font-size: 14px;"><i class="bi bi-file-earmark-lock text-danger me-2"></i>Sistem Audit Trail Logs</h6>
                        <p class="text-muted mb-3" style="font-size: 13px;">Catat otomatis setiap aktivitas modifikasi data, waktu eksekusi, serta alamat IP pengguna demi transparansi audit sistem informasi keuangan.</p>
                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill fw-medium" style="font-size: 12px;">
                            <i class="bi bi-check-circle-fill me-1"></i> Log Auditor Aktif (Merekam Otomatis)
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

@endsection