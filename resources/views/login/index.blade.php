<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FinDash Smart System</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f1f5f9; }
        .login-card { border-radius: 24px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.08); }
        .login-left { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); }
        .form-control { border-radius: 12px; padding: 12px 16px; font-size: 14px; border: 1px solid #e2e8f0; }
        .form-control:focus { border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); }
        .btn-primary { border-radius: 12px; padding: 12px; font-weight: 600; background-color: #2563eb; border: none; }
        .btn-primary:hover { background-color: #1d4ed8; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-9 col-lg-10">
                <div class="card border-0 login-card">
                    <div class="row g-0 h-100">
                        
                        <div class="col-md-5 d-none d-md-flex flex-column justify-content-between p-5 login-left text-white">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-4">
                                    <div class="bg-primary rounded p-2 d-inline-flex">
                                        <i class="bi bi-bar-chart-fill fs-5"></i>
                                    </div>
                                    <h4 class="m-0 fw-bold">FinDash</h4>
                                </div>
                                <h3 class="fw-bold mb-3" style="font-size: 28px; line-height: 1.4;">Smart Financial<br>Decision Support</h3>
                                <p class="opacity-75" style="font-size: 14px;">Akses seluruh interpretasi rasio keuangan dan laporan otomatis perusahaan Anda dalam satu ketukan.</p>
                            </div>
                            
                            <div class="mt-5 p-3 rounded" style="background-color: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);">
                                <div class="d-flex align-items-center gap-3">
                                    <i class="bi bi-shield-check fs-2 text-success"></i>
                                    <div>
                                        <h6 class="m-0 fw-bold" style="font-size: 13px;">Sistem Terenkripsi</h6>
                                        <small class="opacity-75" style="font-size: 11px;">Keamanan standar perbankan</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-7 p-4 p-md-5 bg-white">
                            <div class="mb-4">
                                <h4 class="fw-bold text-dark mb-1">Selamat Datang Kembali 👋</h4>
                                <p class="text-muted small">Silakan masukkan kredensial Anda untuk masuk ke sistem.</p>
                            </div>

                            <form action="/login" method="POST">
                                @csrf 

                                <div class="mb-3">
                                    <label class="form-label fw-semibold text-dark small">Alamat Email</label>
                                    <div class="position-relative">
                                        <i class="bi bi-envelope position-absolute text-muted" style="left: 16px; top: 50%; transform: translateY(-50%);"></i>
                                        <input type="email" name="email" class="form-control" style="padding-left: 45px;" placeholder="admin@findash.com" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <label class="form-label fw-semibold text-dark small m-0">Kata Sandi</label>
                                        <a href="#" class="text-primary text-decoration-none small fw-medium">Lupa sandi?</a>
                                    </div>
                                    <div class="position-relative mt-2">
                                        <i class="bi bi-lock position-absolute text-muted" style="left: 16px; top: 50%; transform: translateY(-50%);"></i>
                                        <input type="password" name="password" class="form-control" style="padding-left: 45px;" placeholder="••••••••" required>
                                    </div>
                                </div>

                                <div class="mb-4 form-check">
                                    <input type="checkbox" class="form-check-input" id="remember" name="remember" style="cursor: pointer;">
                                    <label class="form-check-label text-muted small" for="remember" style="cursor: pointer;">Ingat sesi saya</label>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 d-flex justify-content-center align-items-center gap-2">
                                    Masuk ke Dashboard <i class="bi bi-arrow-right"></i>
                                </button>
                            </form>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>