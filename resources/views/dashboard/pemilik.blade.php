<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Pemilik</title>

    <!-- Poppins -->

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        * {

            margin: 0;

            padding: 0;

            box-sizing: border-box;

        }

        body {

            font-family: 'Poppins', sans-serif;

            background: #f7f8f7;

            color: #343434;

            font-size: 13px;

        }

        /* =====================================================

           LAYOUT

        ===================================================== */

        .app {

            width: 100%;

            height: 100vh;

            margin: 0;

            background: #f7f8f7;

            display: flex;

            overflow: hidden;

        }

        /* =====================================================

           SIDEBAR

        ===================================================== */

        .sidebar {

            width: 195px;

            min-width: 195px;

            background: #ffffff;

            border-right: 1px solid #d9ded9;

            display: flex;

            flex-direction: column;

        }

        .brand {

            height: 83px;

            padding: 25px 22px 0 22px;

        }

        .brand-name {

            color: #086b22;

            font-size: 12px;

            font-weight: 700;

            margin-bottom: 2px;

        }

        .brand-subtitle {

            color: #666;

            font-size: 11px;

        }

        /* MENU */

        .menu {

            padding: 0 10px;

            margin-top: 0;

        }

        .menu-item {

            height: 40px;

            display: flex;

            align-items: center;

            gap: 12px;

            padding: 0 15px;

            margin-bottom: 5px;

            color: #525852;

            text-decoration: none;

            border-radius: 0 22px 22px 0;

            transition: .2s;

            font-size: 11.5px;

        }

        .menu-item svg {

            width: 16px;

            height: 16px;

            stroke-width: 1.8;

        }

        .menu-item:hover {

            background: #eaf8e9;

            color: #08751b;

        }

        .menu-item.active {

            background: #8cf083;

            color: #086b22;

            border-left: 3px solid #08751b;

            padding-left: 12px;

        }

        /* BOTTOM SIDEBAR */

        .sidebar-bottom {

            margin-top: auto;

            padding: 0 10px 22px;

        }

        .sidebar-divider {

            height: 1px;

            background: #d9ddd9;

            margin: 0 6px 18px;

        }

        .support,

        .logout {

            height: 40px;

            display: flex;

            align-items: center;

            gap: 12px;

            padding: 0 15px;

            text-decoration: none;

            font-size: 11.5px;

            border-radius: 5px;

        }

        .support {

            color: #555;

            margin-bottom: 4px;

        }

        .logout {

            color: #e32929;

        }

        .support svg,

        .logout svg {

            width: 16px;

            height: 16px;

        }

        /* =====================================================

           MAIN

        ===================================================== */

        .main {

            flex: 1;

            min-width: 0;

            display: flex;

            flex-direction: column;

        }

        /* =====================================================
           HEADER - MODERN CLEAN
        ===================================================== */

        .topbar {
            min-height: 62px;
            background: #ffffff;
            border-bottom: 1px solid #e5eae5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            gap: 20px;
            flex-shrink: 0;
        }

        .page-heading {
            min-width: 0;
        }

        .page-title {
            color: #117232;
            font-size: 18px;
            font-weight: 700;
            line-height: 1.3;
            letter-spacing: -0.4px;
            margin-left: 0;
            transform: translateX(-6px);
        }

        .page-subtitle {
            color: #858d85;
            font-size: 11px;
            font-weight: 400;
            margin-top: 3px;
        }

        .top-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .top-icon {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            border-radius: 10px;
            background: #f4f7f4;
            color: #4e594f;
            cursor: pointer;
            transition: all .2s ease;
        }

        .top-icon:hover {
            background: #e9f4e9;
            color: #167a37;
        }

        .top-icon svg {
            width: 19px;
            height: 19px;
            stroke-width: 1.8;
        }

        .notification-dot {
            width: 7px;
            height: 7px;
            background: #e32929;
            border: 1.5px solid #ffffff;
            border-radius: 50%;
            position: absolute;
            right: 8px;
            top: 7px;
        }

        .profile-divider {
            width: 1px;
            height: 35px;
            background: #e5eae5;
            margin: 0 5px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-left: 3px;
        }

        .profile-avatar {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 50%;
            background: #087c32;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            border: 2px solid #dceee0;
        }

        .profile-info {
            display: none;
        }

        .profile-name {
            font-size: 13px;
            font-weight: 600;
            color: #292f29;
        }

        .profile-role {
            font-size: 11px;
            color: #858d85;
        }

        /* =====================================================

           CONTENT

        ===================================================== */

        .content {

            flex: 1;

            overflow-y: auto;

            padding: 22px;

            position: relative;

        }

        /* =====================================================

           STAT CARDS

        ===================================================== */

        .stats {

            display: grid;

            grid-template-columns: repeat(4, 1fr);

            gap: 10px;

            margin-bottom: 16px;

        }

        .stat-card {

            height: 102px;

            background: #fff;

            border: 1px solid #d3dbd2;

            border-radius: 8px;

            display: flex;

            align-items: center;

            padding: 15px 17px;

            box-shadow: 0 1px 2px rgba(0, 0, 0, .02);

        }

        .stat-icon {

            width: 34px;

            height: 34px;

            min-width: 34px;

            border-radius: 7px;

            display: flex;

            justify-content: center;

            align-items: center;

            margin-right: 15px;

        }

        .stat-icon svg {

            width: 17px;

            height: 17px;

        }

        .stat-icon.dark {

            background: #328543;

            color: white;

        }

        .stat-icon.light {

            background: #8bf083;

            color: #08751b;

        }

        .stat-icon.green {

            background: #317e41;

            color: white;

        }

        .stat-icon.gray {

            background: #e8e9e8;

            color: #08751b;

        }

        .stat-title {

            font-size: 11px;

            color: #555;

            margin-bottom: 2px;

        }

        .stat-value {

            font-size: 13px;

            font-weight: 600;

            color: #303530;

        }

        .stat-change {

            color: #08751b;

            font-size: 10px;

            font-weight: 600;

            margin-top: 1px;

        }

        .stat-normal {

            color: #555;

            font-size: 10px;

        }

        .stat-urgent {

            color: #dc1515;

            font-size: 10px;

            font-weight: 600;

        }

        /* =====================================================

           MIDDLE SECTION

        ===================================================== */

        .middle {

            display: grid;

            grid-template-columns: minmax(0, 1fr) 205px;

            gap: 16px;

            margin-bottom: 16px;

        }

        /* CHART */

        .chart-card {

            height: 278px;

            background: white;

            border: 1px solid #d3dbd2;

            border-radius: 8px;

            overflow: hidden;

        }

        .card-header {

            height: 65px;

            padding: 18px 17px 0;

            display: flex;

            justify-content: space-between;

            align-items: flex-start;

        }

        .card-title {

            font-size: 11.5px;

            font-weight: 600;

            color: #333;

        }

        .card-subtitle {

            font-size: 10px;

            color: #666;

            margin-top: 2px;

        }

        .select-box {

            width: 123px;

            height: 30px;

            border: 1px solid #aab4aa;

            border-radius: 6px;

            background: white;

            color: #555;

            font-family: inherit;

            font-size: 10px;

            padding: 0 8px;

            outline: none;

        }

        .chart {

            height: 212px;

            display: flex;

            align-items: flex-end;

            padding: 0 17px 0;

            gap: 0;

        }

        .bar {

            flex: 1;

            border-radius: 6px 6px 0 0;

            background: #086b22;

            margin-right: 1px;

        }

        .bar:nth-child(1) {

            height: 57%;

        }

        .bar:nth-child(2) {

            height: 74%;

        }

        .bar:nth-child(3) {

            height: 39%;

        }

        .bar:nth-child(4) {

            height: 83%;

        }

        .bar:nth-child(5) {

            height: 62%;

        }

        .bar:nth-child(6) {

            height: 70%;

        }

        .bar:nth-child(7) {

            height: 48%;

            background: #70d66c;

        }

        .bar:nth-child(8) {

            height: 79%;

        }

        .chart-column {
            flex: 1;
            min-width: 0;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            align-items: center;
            margin-right: 2px;
        }

        .chart-column .bar {
            width: 100%;
            flex: 0 0 auto;
            margin-right: 0;
        }

        .chart-label {
            display: block;
            width: 100%;
            height: 20px;
            margin-top: 4px;
            overflow: hidden;
            color: #666;
            font-size: 7px;
            line-height: 1.15;
            text-align: center;
        }

        .chart-empty {
            align-self: center;
            margin: auto;
            color: #666;
            font-size: 11px;
        }

        .status.pending {
            background: #e8f3e8;
            color: #086b22;
        }

        /* =====================================================

           ESTATE SUMMARY

        ===================================================== */

        .estate-card {

            height: 268px;

            background: linear-gradient(150deg, #076c20, #18752c);

            border-radius: 8px;

            padding: 17px;

            color: white;

            box-shadow: 0 3px 7px rgba(0, 80, 20, .15);

        }

        .estate-title {

            font-size: 11.5px;

            font-weight: 600;

            margin-bottom: 12px;

        }

        .estate-description {

            font-size: 10px;

            line-height: 1.6;

            color: #d2ead4;

            margin-bottom: 7px;

        }

        .estate-row {

            height: 40px;

            border-bottom: 1px solid rgba(255, 255, 255, .18);

            display: flex;

            align-items: center;

            justify-content: space-between;

            font-size: 10px;

        }

        .estate-status {

            font-weight: 600;

        }

        .estate-button {

            width: 100%;

            height: 40px;

            border: none;

            border-radius: 6px;

            background: white;

            color: #086b22;

            font-family: inherit;

            font-size: 10px;

            font-weight: 600;

            margin-top: 15px;

            cursor: pointer;

        }

        .estate-button:hover {

            background: #f0f0f0;

        }

        /* =====================================================

           ACTIVITY TABLE

        ===================================================== */

        .activity-card {

            background: white;

            border: 1px solid #d3dbd2;

            border-radius: 8px;

            overflow: hidden;

        }

        .activity-header {

            height: 50px;

            padding: 0 17px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            border-bottom: 1px solid #e1e4e1;

        }

        .activity-title {

            font-size: 11.5px;

            font-weight: 600;

        }

        .view-all {

            color: #08751b;

            text-decoration: none;

            font-size: 10px;

            font-weight: 600;

        }

        table {

            width: 100%;

            border-collapse: collapse;

        }

        thead {

            background: #f1f3f1;

        }

        th {

            height: 35px;

            text-align: left;

            padding: 0 17px;

            font-size: 9.5px;

            color: #555d56;

            font-weight: 600;

            letter-spacing: .2px;

        }

        td {

            height: 50px;

            padding: 5px 17px;

            border-bottom: 1px solid #d9ded9;

            font-size: 10px;

            color: #3e423f;

        }

        tbody tr:last-child td {

            border-bottom: none;

        }

        .date {

            line-height: 1.4;

        }

        .activity-name {

            font-weight: 600;

            color: #303530;

        }

        .worker {

            display: flex;

            align-items: center;

            gap: 8px;

        }

        .worker-avatar {

            width: 21px;

            height: 21px;

            border-radius: 50%;

            background: #e9ece9;

            display: flex;

            justify-content: center;

            align-items: center;

            font-size: 7px;

            font-weight: 600;

            color: #19722d;

        }

        .status {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            min-width: 60px;

            height: 20px;

            padding: 0 9px;

            border-radius: 15px;

            font-size: 9px;

            font-weight: 600;

        }

        .status.done {

            background: #8af184;

            color: #08751b;

        }

        .status.running {

            background: #377d45;

            color: white;

            line-height: 10px;

            text-align: center;

        }

        .status.urgent {

            background: #ffd7d7;

            color: #e22121;

        }

        .action {

            text-align: center;

            color: #444;

        }

        .action svg {

            width: 16px;

            height: 16px;

        }

        /* =====================================================

           FLOATING BUTTON

        ===================================================== */

        .floating-button {

            position: fixed;

            right: 25px;

            bottom: 17px;

            width: 40px;

            height: 40px;

            border-radius: 50%;

            background: #08751b;

            color: white;

            border: none;

            display: flex;

            align-items: center;

            justify-content: center;

            box-shadow: 0 3px 10px rgba(0, 0, 0, .2);

            cursor: pointer;

        }

        .floating-button svg {

            width: 20px;

            height: 20px;

        }

        .floating-button:hover {

            background: #066414;

        }

        /* =====================================================

           RESPONSIVE

        ===================================================== */

        @media (max-width: 1000px) {

            .stats {

                grid-template-columns: repeat(2, 1fr);

            }

            .middle {

                grid-template-columns: 1fr;

            }

            .estate-card {

                height: auto;

            }

        }

        @media (max-width: 750px) {

            body {

                background: #f7f8f7;

            }

            .app {

                width: 100%;

                height: 100vh;

                margin: 0;

            }

            .sidebar {

                width: 65px;

                min-width: 65px;

            }

            .brand {

                padding: 20px 0;

                text-align: center;

            }

            .brand-name {

                font-size: 9px;

            }

            .brand-subtitle,

            .menu-item span,

            .support span,

            .logout span {

                display: none;

            }

            .menu-item,

            .support,

            .logout {

                justify-content: center;

                padding: 0;

                border-radius: 8px;

            }

            .menu-item.active {

                padding-left: 0;

                border-left: none;

            }

            .content {

                padding: 12px;

            }

            .stats {

                grid-template-columns: 1fr;

            }

            .topbar {
                min-height: 75px;
                padding: 0 12px;
                gap: 8px;
            }

            .page-title {
                font-size: 18px;
            }

            .page-subtitle {
                font-size: 9px;
            }

            .top-right {
                gap: 7px;
            }

            .top-icon {
                width: 34px;
                height: 34px;
            }

            .profile-divider {
                display: none !important;
            }

            .profile {
                gap: 5px;
            }

            .profile-avatar {
                width: 36px;
                height: 36px;
                min-width: 36px;
            }

            .profile-name {
                font-size: 10px;
            }

            .profile-role {
                font-size: 9px;
            }

            .profile-info {
                display: block;
            }

            @media (max-width: 400px) {

                .page-subtitle,
                .profile-info {
                    display: none;
                }
            }

            .activity-card {

                overflow-x: auto;

            }

            table {

                min-width: 650px;

            }

        }

        /* HILANGKAN AVATAR DAN GARIS PROFIL */
        .profile,
        .profile-divider {
            display: none !important;
        }
    </style>

    <link rel="stylesheet" href="{{ asset('css/staff-background.css') }}">

</head>

<body>

    <div class="app">

        <!-- =====================================================

         SIDEBAR

    ====================================================== -->

        <aside class="sidebar">

            <div class="brand">

                <div class="brand-name">

                    Sihombing Group

                </div>

                <div class="brand-subtitle">

                    Dashboard

                </div>

            </div>

            <nav class="menu">

                @if (auth()->user()->role === 'staf')

                    <a href="{{ route('pemilik.dashboard') }}"
                        class="menu-item {{ request()->routeIs('pemilik.dashboard') ? 'active' : '' }}">

                        <i data-lucide="layout-dashboard"></i>

                        <span>Dashboard</span>

                    </a>

                    <a href="{{ route('pemilik.pohon-lokasi') }}"
                        class="menu-item {{ request()->routeIs('pemilik.pohon-lokasi') ? 'active' : '' }}">

                        <i data-lucide="map"></i>

                        <span>Data Pohon &amp; Lokasi</span>

                    </a>

                    <a href="{{ route('pemilik.input-pekerjaan') }}"
                        class="menu-item {{ request()->routeIs('pemilik.input-pekerjaan') ? 'active' : '' }}">

                        <i data-lucide="tractor"></i>

                        <span>Input Pekerjaan</span>

                    </a>

                    <a href="{{ route('pemilik.perawatan') }}"
                        class="menu-item {{ request()->routeIs('pemilik.perawatan') ? 'active' : '' }}">

                        <i data-lucide="archive"></i>

                        <span>Kelola Perawatan</span>

                    </a>

                    <a href="{{ route('pemilik.jadwal') }}"
                        class="menu-item {{ request()->routeIs('pemilik.jadwal') ? 'active' : '' }}">

                        <i data-lucide="calendar"></i>

                        <span>Kelola Jadwal</span>
                    </a>

                    <a href="{{ route('pemilik.verifikasi-laporan') }}"
                        class="menu-item {{ request()->routeIs('pemilik.verifikasi-laporan*') ? 'active' : '' }}">

                        <i data-lucide="clipboard-check"></i>

                        <span>Verifikasi Laporan</span>
                    </a>

                    <a href="{{ route('staf.penjualan') }}"
                        class="menu-item {{ request()->routeIs('staf.penjualan*') ? 'active' : '' }}">
                        <i data-lucide="chart-no-axes-combined"></i>
                        <span>Laporan Penjualan</span>
                    </a>

                    <a href="{{ route('staf.hasil-penjualan') }}"
                        class="menu-item {{ request()->routeIs('staf.hasil-penjualan') ? 'active' : '' }}">
                        <i data-lucide="factory"></i>
                        <span>Hasil Penjualan ke Pabrik</span>
                    </a>


                @elseif (auth()->user()->role === 'pemilik')

                    <a href="{{ route('pemilik.keuangan') }}"
                        class="menu-item {{ request()->routeIs('pemilik.keuangan') ? 'active' : '' }}">

                        <i data-lucide="banknote"></i>

                        <span>Laporan Keuangan</span>

                    </a>

                @endif

            </nav>

            <div class="sidebar-bottom">

                <div class="sidebar-divider"></div>

                <a href="#" class="support">

                    <i data-lucide="circle-help"></i>

                    <span>Support</span>

                </a>

                <a href="{{ route('logout') }}" class="logout"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

                    <i data-lucide="log-out"></i>

                    <span>Logout</span>

                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">

                    @csrf

                </form>

            </div>

        </aside>

        <!-- =====================================================

         MAIN

    ====================================================== -->

        <main class="main">

            <!-- TOPBAR -->

            <header class="topbar">

                <!-- JUDUL DAN SUBJUDUL -->
                <div class="page-heading">
                    <div class="page-title">
                        Dashboard
                    </div>
                </div>

                <!-- BAGIAN KANAN -->
                <div class="top-right">

                    <!-- NOTIFIKASI -->
                    <div class="top-icon">
                        <i data-lucide="bell"></i>
                        <span class="notification-dot"></span>
                    </div>

                    <!-- PENGATURAN -->
                    <div class="top-icon">
                        <i data-lucide="settings"></i>
                    </div>

                </div>

            </header>

            <!-- =================================================

             CONTENT

        ================================================== -->

            <section class="content">

                <!-- STATISTICS -->

                <div class="stats">

                    <!-- TOTAL POHON -->

                    <div class="stat-card">

                        <div class="stat-icon dark">

                            <i data-lucide="trees"></i>

                        </div>

                        <div>

                            <div class="stat-title">

                                Total Pohon

                            </div>

                            <div class="stat-value">

                                {{ number_format($totalTrees) }}

                            </div>

                            <div class="stat-change">

                                Data aktual dari database

                            </div>

                        </div>

                    </div>

                    <!-- TOTAL PEKERJA -->

                    <div class="stat-card">

                        <div class="stat-icon light">

                            <i data-lucide="users"></i>

                        </div>

                        <div>

                            <div class="stat-title">

                                Total Pekerja

                            </div>

                            <div class="stat-value">

                                {{ number_format($totalWorkers) }}

                            </div>

                            <div class="stat-normal">

                                Akun ber-role pekerja

                            </div>

                        </div>

                    </div>

                    <!-- TUGAS AKTIF -->

                    <div class="stat-card">

                        <div class="stat-icon green">

                            <i data-lucide="circle-check"></i>

                        </div>

                        <div>

                            <div class="stat-title">

                                Tugas Aktif

                            </div>

                            <div class="stat-value">

                                {{ number_format($activeTasks) }}

                            </div>

                            <div class="stat-urgent">

                                {{ number_format($overdueTasks) }} tugas terlambat

                            </div>

                        </div>

                    </div>

                    <!-- JADWAL -->

                    <div class="stat-card">

                        <div class="stat-icon gray">

                            <i data-lucide="calendar-days"></i>

                        </div>

                        <div>

                            <div class="stat-title">

                                Jadwal Hari Ini

                            </div>

                            <div class="stat-value">

                                {{ number_format($todaySchedules) }}

                            </div>

                            <div class="stat-normal">

                                Jadwal perawatan hari ini

                            </div>

                        </div>

                    </div>

                </div>

                <!-- MIDDLE -->

                <div class="middle">

                    <!-- KONDISI KEBUN -->

                    <div class="chart-card">

                        <div class="card-header">

                            <div>

                                <div class="card-title">

                                    Kondisi Kebun

                                </div>

                                <div class="card-subtitle">

                                    Persentase pohon berkondisi Sehat per blok

                                </div>

                            </div>

                            <span class="select-box" style="display:flex;align-items:center;">
                                Persentase Sehat
                            </span>

                        </div>

                        <div class="chart">
                            @forelse ($chartBlocks as $block)
                                <div class="chart-column"
                                    title="{{ $block['name'] }}: {{ $block['health_percentage'] }}% sehat">
                                    <div class="bar" style="height: {{ $block['bar_height'] }}px;"
                                        aria-label="{{ $block['name'] }}: {{ $block['health_percentage'] }} persen sehat">
                                    </div>
                                    <span class="chart-label">{{ $block['code'] }}</span>
                                </div>
                            @empty
                                <div class="chart-empty">Belum ada data pohon per blok.</div>
                            @endforelse
                        </div>

                    </div>

                    <!-- RINGKASAN ESTATE -->

                    <div class="estate-card">

                        <div class="estate-title">

                            Ringkasan Estate

                        </div>

                        <div class="estate-description">
                            Kondisi sehat {{ $healthPercentage }}%
                            dari {{ number_format($totalTrees) }} pohon terdaftar.
                            Ringkasan ini dihitung dari kondisi pohon yang tersimpan di database.
                        </div>

                        @forelse ($blockSummaries->take(3) as $block)
                            <div class="estate-row">
                                <span>{{ $block['name'] }}</span>
                                <span class="estate-status">{{ $block['status'] }}</span>
                            </div>
                        @empty
                            <div class="estate-row">
                                <span>Belum ada blok</span>
                                <span class="estate-status">Belum ada data</span>
                            </div>
                        @endforelse

                        <a href="{{ route('pemilik.pohon-lokasi') }}" class="estate-button"
                            style="display:flex;align-items:center;justify-content:center;text-decoration:none;">
                            Lihat Data Pohon
                        </a>

                    </div>

                </div>

                <!-- =================================================

                 AKTIVITAS TERBARU

            ================================================== -->

                <div class="activity-card">

                    <div class="activity-header">

                        <div class="activity-title">

                            Aktivitas Terbaru

                        </div>

                        <a href="#" class="view-all">

                            Lihat Semua ›

                        </a>

                    </div>

                    <table>

                        <thead>

                            <tr>

                                <th>

                                    TANGGAL

                                </th>

                                <th>

                                    AKTIVITAS

                                </th>

                                <th>

                                    PEKERJA

                                </th>

                                <th>

                                    STATUS

                                </th>

                                <th>

                                    AKSI

                                </th>

                            </tr>

                        </thead>

                        <tbody>
                            @forelse ($recentActivities as $activity)
                                @php
                                    $statusText = mb_strtolower($activity['status']);
                                    $statusClass = 'pending';

                                    if (str_contains($statusText, 'selesai')) {
                                        $statusClass = 'done';
                                    } elseif (str_contains($statusText, 'jalan') || str_contains($statusText, 'proses')) {
                                        $statusClass = 'running';
                                    } elseif (str_contains($statusText, 'mendesak') || str_contains($statusText, 'urgent') || str_contains($statusText, 'terlambat')) {
                                        $statusClass = 'urgent';
                                    }
                                @endphp
                                <tr>
                                    <td class="date">
                                        {{ $activity['date'] ? $activity['date']->format('d M Y') : '—' }}
                                    </td>
                                    <td class="activity-name">
                                        {{ $activity['activity'] }}
                                        @if (!empty($activity['location']))
                                            <div style="font-size:9px;font-weight:400;color:#687168;">
                                                {{ $activity['location'] }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="worker">
                                            <div class="worker-avatar">
                                                {{ collect(explode(' ', $activity['worker']))->filter()->map(fn($word) => strtoupper(substr($word, 0, 1)))->take(2)->implode('') }}
                                            </div>
                                            {{ $activity['worker'] }}
                                        </div>
                                    </td>
                                    <td><span class="status {{ $statusClass }}">{{ $activity['status'] }}</span></td>
                                    <td class="action"><i data-lucide="activity"></i></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align:center;padding:24px;">Belum ada aktivitas yang
                                        tersimpan di database.</td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>

                </div>

            </section>

        </main>

        <!-- FLOATING BUTTON -->

        <button class="floating-button">

            <i data-lucide="plus"></i>

        </button>

    </div>

    <script>

        lucide.createIcons();

    </script>

</body>

</html>