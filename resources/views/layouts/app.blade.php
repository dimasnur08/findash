<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinDash</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="wrapper">
    <div class="sidebar">
        <div>
            <div class="logo">
                <div class="logo-box">
                    <i class="bi bi-bar-chart"></i>
                </div>
                <h2>FinDash</h2>
            </div>

<ul class="sidebar-menu">

    <!-- DASHBOARD -->

    <li class="{{ Request::is('/') ? 'active' : '' }}">
        <a href="/">
            <i class="bi bi-house-door-fill"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- LAPORAN KEUANGAN -->

    <li class="{{ Request::is('financial-reports') ? 'active' : '' }}">
        <a href="/financial-reports">
            <i class="bi bi-file-earmark-text"></i>
            <span>Laporan Keuangan</span>
        </a>
    </li>

    <!-- RASIO -->

    <li class="{{ Request::is('ratios') ? 'active' : '' }}">
        <a href="/ratios">
            <i class="bi bi-graph-up-arrow"></i>
            <span>Rasio Keuangan</span>
        </a>
    </li>

    <!-- INTERPRETASI -->

    <li class="{{ Request::is('interpretasi') ? 'active' : '' }}">
        <a href="/interpretasi">
            <i class="bi bi-chat-left-text"></i>
            <span>Interpretasi</span>
        </a>
    </li>

    <!-- PERBANDINGAN -->

    <li class="{{ Request::is('perbandingan') ? 'active' : '' }}">
        <a href="/perbandingan">
            <i class="bi bi-bar-chart-line"></i>
            <span>Perbandingan</span>
        </a>
    </li>

    <!-- LAPORAN -->

    <li class="{{ Request::is('laporan') ? 'active' : '' }}">
        <a href="/laporan">
            <i class="bi bi-file-earmark-bar-graph"></i>
            <span>Laporan</span>
        </a>
    </li>

    <!-- PENGATURAN -->

    <li class="{{ Request::is('pengaturan') ? 'active' : '' }}">
        <a href="/pengaturan">
            <i class="bi bi-gear"></i>
            <span>Pengaturan</span>
        </a>
    </li>

    <!-- BANTUAN -->

    <li class="{{ Request::is('bantuan') ? 'active' : '' }}">
        <a href="/bantuan">
            <i class="bi bi-question-circle"></i>
            <span>Bantuan</span>
        </a>
    </li>

</ul>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="d-grid mt-auto">
    @csrf
    <button type="submit" class="btn btn-danger d-flex align-items-center gap-2" style="border-radius: 12px;">
        <i class="bi bi-box-arrow-right"></i> Keluar Sistem
    </button>
</form>
    </div>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle">
                    <i class="bi bi-list"></i>
                </button>
            </div>

            <div class="topbar-right">
                <button class="notif-btn">
                    <i class="bi bi-bell"></i>
                </button>

                <div class="profile-box">
                    <div class="profile-img"></div>
                    <span>Admin</span>
                    <i class="bi bi-chevron-down small-icon"></i>
                </div>
            </div>
        </div>

        <div class="content">
            @yield('content')
        </div>
    </div>
</div>

</body>
</html>