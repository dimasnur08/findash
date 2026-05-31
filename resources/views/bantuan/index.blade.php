@extends('layouts.app')

@section('content')

<div class="chart-card mb-4 border-0 position-relative overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
    <div class="position-relative p-4 p-md-5 text-center" style="z-index: 2;">
        <h2 class="fw-bold text-white mb-3">Pusat Bantuan & Panduan Sistem</h2>
        <p class="text-white opacity-75 mb-4 mx-auto" style="max-width: 600px; font-size: 15px;">
            Temukan jawaban, panduan teknis, dan informasi seputar komputasi Laporan Keuangan FinDash.
        </p>
        
        <div class="mx-auto position-relative" style="max-width: 600px;">
            <i class="bi bi-search position-absolute top-50 translate-middle-y text-muted" style="left: 20px; font-size: 18px;"></i>
            <input type="text" class="form-control form-control-lg border-0 ps-5" placeholder="Ketik kendala atau pertanyaan Anda di sini..." style="border-radius: 50rem; height: 55px; font-size: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
            <button class="btn btn-primary position-absolute top-50 translate-middle-y" style="right: 6px; border-radius: 50rem; padding: 8px 24px;">Cari</button>
        </div>
    </div>
    <i class="bi bi-question-circle position-absolute text-white opacity-10" style="font-size: 250px; top: -50px; right: -50px; pointer-events: none;"></i>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="chart-card text-center h-100 hover-lift" style="cursor: pointer;">
            <div class="icon icon-blue mx-auto mb-3" style="width: 60px; height: 60px; font-size: 24px;"><i class="bi bi-book"></i></div>
            <h6 class="fw-bold text-dark mb-1">Buku Manual</h6>
            <p class="text-muted small m-0">Unduh PDF panduan operasional sistem.</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="chart-card text-center h-100 hover-lift" style="cursor: pointer;">
            <div class="icon icon-green mx-auto mb-3" style="width: 60px; height: 60px; font-size: 24px;"><i class="bi bi-calculator"></i></div>
            <h6 class="fw-bold text-dark mb-1">Rumus Akuntansi</h6>
            <p class="text-muted small m-0">Dokumentasi formulasi rasio keuangan.</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="chart-card text-center h-100 hover-lift" style="cursor: pointer;">
            <div class="icon icon-orange mx-auto mb-3" style="width: 60px; height: 60px; font-size: 24px;"><i class="bi bi-shield-check"></i></div>
            <h6 class="fw-bold text-dark mb-1">Keamanan Data</h6>
            <p class="text-muted small m-0">Kebijakan privasi & akses pengguna.</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="chart-card text-center h-100 hover-lift" style="cursor: pointer;">
            <div class="icon icon-purple mx-auto mb-3" style="width: 60px; height: 60px; font-size: 24px;"><i class="bi bi-headset"></i></div>
            <h6 class="fw-bold text-dark mb-1">Tiket Dukungan</h6>
            <p class="text-muted small m-0">Hubungi tim pengembang sistem (IT).</p>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="chart-card h-100">
            <h5 class="fw-bold mb-4" style="font-size: 16px;"><i class="bi bi-chat-square-text text-primary me-2"></i>Frequently Asked Questions (FAQ)</h5>
            
            <div class="accordion accordion-flush border rounded-3 overflow-hidden" id="faqAccordion">
                <div class="accordion-item border-bottom">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button fw-semibold bg-light bg-opacity-50 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne" style="font-size: 14px; box-shadow: none;">
                            Bagaimana cara sistem AI menentukan status "Kesehatan Finansial"?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted" style="font-size: 14px; line-height: 1.6;">
                            Sistem bekerja menggunakan <em>Rule-Based Expert System</em> yang mencocokkan hasil perhitungan rasio (Likuiditas, Profitabilitas, Solvabilitas) dengan ambang batas (<em>threshold</em>) standar akuntansi. Jika rasio berada di atas batas aman, algoritma akan melabelinya sebagai "Sehat" dan meng-<em>generate</em> teks rekomendasi yang relevan.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-bottom">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed fw-semibold bg-light bg-opacity-50 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo" style="font-size: 14px; box-shadow: none;">
                            Mengapa Neraca (Posisi Keuangan) saya tidak Balance?
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted" style="font-size: 14px; line-height: 1.6;">
                            Ketidakseimbangan pada Neraca umumnya disebabkan oleh kesalahan pada tahap penjurnalan transaksi. Pastikan setiap entri pengeluaran atau pendapatan memiliki pencatatan <em>Double-Entry</em> (Debit dan Kredit) yang berimbang. Anda dapat mengecek menu <strong>Laporan -> Buku Besar</strong> untuk menelusuri transaksi yang janggal.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed fw-semibold bg-light bg-opacity-50 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree" style="font-size: 14px; box-shadow: none;">
                            Apakah saya bisa mencetak laporan periode tahun lalu?
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted" style="font-size: 14px; line-height: 1.6;">
                            Tentu saja. Pergi ke menu <strong>Pusat Laporan</strong>, kemudian sesuaikan parameter tanggal "Dari" dan "Sampai" ke periode yang Anda inginkan. Sistem secara otomatis akan menarik data historis dari <em>database</em> dan merangkumnya dalam format PDF atau Excel.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="chart-card h-100 text-center d-flex flex-column justify-content-center p-4">
            <div class="mb-4">
                <div class="icon icon-blue mx-auto mb-3" style="width: 70px; height: 70px; font-size: 30px;">
                    <i class="bi bi-person-workspace"></i>
                </div>
                <h5 class="fw-bold mb-1" style="font-size: 16px;">Butuh Bantuan Lanjut?</h5>
                <p class="text-muted small mb-0">Tim administrator & pengembang siap membantu kendala teknis Anda.</p>
            </div>
            
            <div class="bg-light p-3 rounded-3 text-start mb-4 border border-light">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <div style="width: 40px; height: 40px; background-color: #cbd5e1; border-radius: 50%; display: flex; justify-content: center; align-items: center; color: white; font-weight: bold;">
                        DN
                    </div>
                    <div>
                        <h6 class="fw-bold m-0" style="font-size: 14px;">Bagas Sandi</h6>
                        <small class="text-muted" style="font-size: 12px;">Lead Frontend Developer</small>
                    </div>
                </div>
                <hr class="my-2 border-secondary opacity-25">
                <div class="text-muted small">
                    <i class="bi bi-envelope me-2"></i> admin@findash.com
                </div>
            </div>

            <button class="btn btn-primary w-100 fw-medium" style="border-radius: 10px;">
                <i class="bi bi-send me-1"></i> Kirim Pesan Dukungan
            </button>
        </div>
    </div>
</div>

<style>
    .hover-lift { transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .hover-lift:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important; }
    .accordion-button:not(.collapsed) { background-color: #eff6ff !important; color: #2563eb !important; box-shadow: inset 0 -1px 0 rgba(0,0,0,.125); }
    .accordion-button:focus { border-color: #bfdbfe; box-shadow: none; }
</style>

@endsection