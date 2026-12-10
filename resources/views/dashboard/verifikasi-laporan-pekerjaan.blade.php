<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Laporan Pekerjaan - Sihombing Group</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f7f8f7;
            color: #303330;
            font-size: 13px
        }

        .app {
            width: 100%;
            height: 100vh;
            margin: 0;
            background: #f7f8f7;
            display: flex;
            overflow: hidden
        }

        .sidebar {
            width: 195px;
            min-width: 195px;
            background: #fff;
            border-right: 1px solid #d9ded9;
            display: flex;
            flex-direction: column
        }

        .brand {
            height: 83px;
            padding: 25px 22px 0 22px
        }

        .brand-name {
            color: #086b22;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 2px
        }

        .brand-subtitle {
            color: #666;
            font-size: 11px
        }

        .menu {
            padding: 0 10px;
            margin-top: 0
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
            font-size: 11.5px
        }

        .menu-item svg {
            width: 16px;
            height: 16px;
            stroke-width: 1.8
        }

        .menu-item:hover {
            background: #eaf8e9;
            color: #08751b
        }

        .menu-item.active {
            background: #8cf083;
            color: #086b22;
            border-left: 3px solid #08751b;
            padding-left: 12px
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 0 10px 22px
        }

        .sidebar-divider {
            height: 1px;
            background: #d9ddd9;
            margin: 0 6px 18px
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
            border-radius: 5px
        }

        .support {
            color: #555;
            margin-bottom: 4px
        }

        .logout {
            color: #e32929
        }

        .support svg,
        .logout svg {
            width: 16px;
            height: 16px
        }

        .main {
            flex: 1;
            min-width: 0;
            width: calc(100% - 195px);
            height: 100vh;
            min-height: 0;
            padding-top: 68px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* HEADER UTAMA — disamakan dengan halaman Kelola Perawatan */
        .topbar {
            position: fixed;
            z-index: 30;
            top: 0;
            left: 195px;
            right: 0;
            height: 62px;
            min-height: 62px;
            background: #fff;
            border-bottom: 1px solid #e5eae5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            gap: 20px;
            flex-shrink: 0;
        }

        .top-brand {
            min-width: 0;
            color: #117232;
            font-size: 18px;
            font-weight: 700;
            line-height: 1.3;
            letter-spacing: -0.4px;
            transform: translateX(-6px);
            white-space: nowrap;
        }

        .top-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
            transform: translateX(0);
            /* posisi disamakan dengan header Kelola Jadwal */
        }

        .search-top {
            width: 220px;
            height: 34px;
            border: 1px solid #d5dad5;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 0 12px;
            background: #f8f9f8;
            flex-shrink: 0;
        }

        .search-top svg {
            width: 13px;
            height: 13px;
            color: #414841;
            flex-shrink: 0;
        }

        .search-top input {
            width: 100%;
            min-width: 0;
            border: none;
            outline: none;
            background: transparent;
            font-family: inherit;
            font-size: 11px;
            color: #555;
        }

        .search-top input::placeholder {
            color: #8b908b;
        }

        .dropdown-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }

        .top-icon {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            border: 0;
            border-radius: 10px;
            background: #f4f7f4;
            color: #4e594f;
            cursor: pointer;
            transition: all .2s ease;
            flex-shrink: 0;
        }

        .top-icon:hover {
            background: #e9f4e9;
            color: #167a37;
        }

        .top-icon:focus-visible {
            outline: 2px solid #16803b;
            outline-offset: 3px;
        }

        .top-icon svg {
            width: 19px;
            height: 19px;
            stroke-width: 1.8;
        }

        .notification-dot {
            width: 7px;
            height: 7px;
            position: absolute;
            right: 8px;
            top: 7px;
            background: #e32929;
            border: 1.5px solid #fff;
            border-radius: 50%;
        }

        /* DROPDOWN NOTIFIKASI DAN PENGATURAN */
        .dropdown-panel {
            display: none;
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            width: 340px;
            max-width: calc(100vw - 24px);
            background: #fff;
            border: 1px solid #e2e9e2;
            border-radius: 12px;
            box-shadow: 0 12px 32px rgba(25, 55, 30, .14);
            z-index: 1500;
            overflow: hidden;
        }

        .dropdown-panel.show {
            display: block;
            animation: dropdownFade .18s ease;
        }

        @keyframes dropdownFade {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 14px 16px;
            border-bottom: 1px solid #edf1ed;
        }

        .dropdown-header strong {
            display: block;
            color: #263329;
            font-size: 12px;
            font-weight: 600;
        }

        .dropdown-header small {
            display: block;
            color: #7c877d;
            font-size: 10px;
            margin-top: 3px;
        }

        .text-action {
            border: 0;
            background: transparent;
            color: #08751b;
            font-family: inherit;
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .text-action:disabled {
            opacity: .45;
            cursor: default;
        }

        .notification-list {
            max-height: 330px;
            overflow-y: auto;
        }

        .notification-item {
            width: 100%;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 16px;
            border: 0;
            border-bottom: 1px solid #f0f3f0;
            background: #fff;
            text-align: left;
            font-family: inherit;
            cursor: pointer;
        }

        .notification-item:hover {
            background: #f7faf7;
        }

        .notification-item.is-read {
            background: #fafbfa;
        }

        .notification-symbol {
            width: 30px;
            height: 30px;
            min-width: 30px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #167a37;
            background: #edf7ee;
        }

        .notification-symbol svg {
            width: 15px;
            height: 15px;
        }

        .notification-copy {
            min-width: 0;
            flex: 1;
        }

        .notification-copy strong {
            display: block;
            color: #303830;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .notification-copy p {
            color: #687268;
            font-size: 10px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .notification-copy time {
            display: block;
            color: #929a92;
            font-size: 9px;
            margin-top: 4px;
        }

        .notification-item.is-read .notification-copy strong,
        .notification-item.is-read .notification-copy p,
        .notification-item.is-read .notification-copy time {
            color: #929a92;
        }

        .unread-indicator {
            width: 7px;
            height: 7px;
            min-width: 7px;
            margin-top: 5px;
            border-radius: 50%;
            background: #e32929;
        }

        .notification-item.is-read .unread-indicator {
            display: none;
        }

        .dropdown-empty {
            padding: 25px 18px;
            text-align: center;
            color: #7b857b;
            font-size: 11px;
            line-height: 1.6;
        }

        .dropdown-empty svg {
            width: 24px;
            height: 24px;
            color: #91a091;
            margin-bottom: 7px;
        }

        .settings-panel {
            width: 290px;
        }

        .settings-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 16px;
            border-bottom: 1px solid #edf1ed;
        }

        .settings-option strong {
            display: block;
            color: #303830;
            font-size: 11px;
            font-weight: 600;
        }

        .settings-option small {
            display: block;
            color: #788278;
            font-size: 10px;
            margin-top: 3px;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 37px;
            height: 21px;
            flex-shrink: 0;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .switch-slider {
            position: absolute;
            inset: 0;
            background: #cdd5cd;
            border-radius: 20px;
            cursor: pointer;
            transition: .2s;
        }

        .switch-slider:before {
            content: "";
            position: absolute;
            width: 15px;
            height: 15px;
            left: 3px;
            top: 3px;
            background: #fff;
            border-radius: 50%;
            transition: .2s;
        }

        .switch input:checked+.switch-slider {
            background: #16813a;
        }

        .switch input:checked+.switch-slider:before {
            transform: translateX(16px);
        }

        .settings-footer {
            padding: 12px 16px;
        }

        .settings-footer button {
            display: flex;
            align-items: center;
            gap: 8px;
            border: 0;
            background: transparent;
            color: #d33a3a;
            font-family: inherit;
            font-size: 10px;
            cursor: pointer;
        }

        .settings-footer svg {
            width: 14px;
            height: 14px;
        }

        .main.compact-mode .content {
            padding: 16px 18px;
        }

        .main.compact-mode .summary {
            gap: 10px;
            margin-bottom: 13px;
        }

        .main.compact-mode .report-list {
            gap: 10px;
        }

        .main.compact-mode .report-card {
            padding: 14px;
        }

        .main.reduce-motion *,
        .main.reduce-motion *::before,
        .main.reduce-motion *::after {
            animation: none !important;
            transition: none !important;
        }

        .search-result-info {
            min-height: 0;
            margin: -4px 2px 10px;
            color: #788078;
            font-size: 10px;
        }

        .search-empty[hidden],
        .search-result-info:empty {
            display: none;
        }

        .content {
            flex: 1 1 auto;
            min-height: 0;
            padding: 24px;
            background: #f7f8f7;
            overflow-y: auto;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 18px;
            margin-bottom: 18px
        }

        .heading h1 {
            font-size: 22px;
            line-height: 1.3;
            font-weight: 600;
            color: #272b28;
            margin-bottom: 5px
        }

        .heading p {
            font-size: 12px;
            color: #626862
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px
        }

        .summary-card {
            background: #fff;
            border: 1px solid #d9ded9;
            border-radius: 10px;
            padding: 16px
        }

        .summary-label {
            color: #626862;
            font-size: 11px;
            margin-bottom: 7px
        }

        .summary-value {
            font-size: 25px;
            font-weight: 700;
            color: #263b29
        }

        .summary-card.pending .summary-value {
            color: #a46a0a
        }

        .summary-card.approved .summary-value {
            color: #21803b
        }

        .summary-card.rejected .summary-value {
            color: #c83232
        }

        .alert {
            padding: 11px 14px;
            border-radius: 8px;
            margin-bottom: 14px;
            font-size: 12px
        }

        .alert.success {
            background: #e7f7e9;
            border: 1px solid #b8e7bf;
            color: #17672a
        }

        .alert.error {
            background: #fff0f0;
            border: 1px solid #f2c2c2;
            color: #a52727
        }

        .alert ul {
            padding-left: 18px
        }

        .report-list {
            display: grid;
            gap: 14px
        }

        .report-card {
            background: #fff;
            border: 1px solid #d9ded9;
            border-radius: 10px;
            padding: 18px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .025)
        }

        .report-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 13px
        }

        .report-code {
            font-size: 11px;
            color: #687068;
            margin-bottom: 4px
        }

        .report-title {
            font-size: 16px;
            font-weight: 600;
            color: #243128;
            margin-bottom: 5px
        }

        .meta {
            font-size: 11px;
            color: #636a63;
            line-height: 1.8
        }

        .status {
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
            border-radius: 20px;
            padding: 5px 10px;
            font-size: 10px;
            font-weight: 600
        }

        .status.waiting {
            background: #fff4d9;
            color: #906112
        }

        .status.approved {
            background: #e2f7e6;
            color: #1c7631
        }

        .status.rejected {
            background: #ffe6e6;
            color: #ad2828
        }

        .notes {
            background: #f8faf8;
            border: 1px solid #e2e8e2;
            border-radius: 8px;
            padding: 12px;
            margin: 12px 0;
            font-size: 12px;
            line-height: 1.65;
            white-space: pre-wrap;
            overflow-wrap: anywhere
        }

        .section-label {
            font-size: 11px;
            font-weight: 600;
            color: #465046;
            margin: 12px 0 7px
        }

        .photo-links {
            display: flex;
            flex-wrap: wrap;
            gap: 8px
        }

        .photo-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #08751b;
            text-decoration: none;
            background: #edf8ee;
            border: 1px solid #cfe8d1;
            border-radius: 7px;
            padding: 7px 10px;
            font-size: 11px
        }

        .photo-link:hover {
            background: #ddf2df
        }

        .verify-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #e6eae6
        }

        .verify-box {
            border: 1px solid #e0e5e0;
            border-radius: 8px;
            padding: 12px;
            min-width: 0
        }

        .verify-box h3 {
            font-size: 12px;
            margin-bottom: 8px
        }

        .verify-box.approve h3 {
            color: #217c35
        }

        .verify-box.reject h3 {
            color: #b52828
        }

        .verify-box label {
            display: block;
            font-size: 10px;
            color: #525a52;
            margin-bottom: 5px
        }

        textarea {
            width: 100%;
            min-height: 65px;
            border: 1px solid #cfd7cf;
            border-radius: 6px;
            padding: 9px;
            font: inherit;
            font-size: 11px;
            resize: vertical;
            outline-color: #4c9f59;
            margin-bottom: 9px
        }

        .btn {
            border: 0;
            border-radius: 7px;
            padding: 9px 13px;
            color: #fff;
            font-family: inherit;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer
        }

        .btn.approve {
            background: #287d36
        }

        .btn.reject {
            background: #c73535
        }

        .btn:hover {
            filter: brightness(.94)
        }

        .verified-detail {
            margin-top: 14px;
            background: #f5f8f5;
            border-radius: 8px;
            padding: 11px;
            font-size: 11px;
            line-height: 1.7;
            color: #505a50
        }

        .empty {
            background: #fff;
            border: 1px dashed #cbd5cb;
            border-radius: 10px;
            padding: 32px;
            text-align: center;
            color: #697169;
            font-size: 12px
        }

        .pagination {
            margin-top: 18px
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            font-size: 11px
        }

        .pagination a,
        .pagination span {
            display: inline-block;
            padding: 6px 10px;
            border: 1px solid #d7ded7;
            border-radius: 5px;
            text-decoration: none;
            color: #315737;
            background: #fff;
            margin: 2px
        }

        .pagination [aria-current="page"] span {
            background: #e3f5e5
        }

        @media(max-width:900px) {
            .sidebar {
                width: 195px;
                min-width: 195px
            }

            .content {
                padding: 17px
            }

            .summary {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }
        }

        @media(max-width:750px) {
            .sidebar {
                width: 65px;
                min-width: 65px
            }

            .topbar {
                left: 65px;
            }

            .main {
                width: calc(100% - 65px);
            }

            .brand {
                height: auto;
                padding: 20px 0;
                text-align: center
            }

            .brand-name {
                font-size: 9px
            }

            .brand-subtitle,
            .menu-item span,
            .support span,
            .logout span {
                display: none
            }

            .menu-item,
            .support,
            .logout {
                justify-content: center;
                padding: 0;
                border-radius: 8px
            }

            .menu-item.active {
                padding-left: 0;
                border-left: none
            }

            .content {
                padding: 12px
            }

            .stats {
                grid-template-columns: 1fr
            }
        }

        @media(max-width:650px) {
            .topbar {
                height: 58px;
                min-height: 58px;
                padding: 0 12px;
                gap: 8px;
            }

            .top-brand {
                font-size: 14px;
                letter-spacing: -0.3px;
                transform: none;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .top-right {
                gap: 6px;
                transform: none;
            }

            .search-top {
                width: min(190px, 34vw);
                height: 33px;
                padding: 0 9px;
                gap: 6px;
            }

            .search-top input {
                font-size: 9px;
            }

            .top-icon {
                width: 33px;
                height: 33px;
            }

            .dropdown-panel {
                max-width: calc(100vw - 82px);
            }

            .content {
                padding: 13px
            }

            .heading h1 {
                font-size: 19px
            }

            .summary {
                gap: 8px
            }

            .summary-card {
                padding: 12px
            }

            .summary-value {
                font-size: 21px
            }

            .report-card {
                padding: 13px
            }

            .report-top {
                display: block
            }

            .report-top .status {
                margin-top: 10px
            }

            .verify-grid {
                grid-template-columns: 1fr
            }
        }

        @media(max-width:480px) {
            .top-brand {
                display: none;
            }

            .top-right {
                width: 100%;
            }

            .search-top {
                width: auto;
                flex: 1 1 auto;
            }

            .dropdown-panel {
                right: -4px;
            }
        }
    </style>

    <link rel="stylesheet" href="{{ asset('css/staff-background.css') }}">

</head>

<body>
    @php
        $dashboardRoute = \Illuminate\Support\Facades\Route::has('pemilik.dashboard') ? route('pemilik.dashboard') : url('/dashboard/pemilik');
        $pohonRoute = \Illuminate\Support\Facades\Route::has('pemilik.pohon-lokasi') ? route('pemilik.pohon-lokasi') : url('/dashboard/pemilik/pohon-lokasi');
        $pekerjaanRoute = \Illuminate\Support\Facades\Route::has('pemilik.input-pekerjaan') ? route('pemilik.input-pekerjaan') : url('/dashboard/pemilik/input-pekerjaan');
        $perawatanRoute = \Illuminate\Support\Facades\Route::has('pemilik.perawatan') ? route('pemilik.perawatan') : url('/dashboard/pemilik/kelola-perawatan');
        $jadwalRoute = \Illuminate\Support\Facades\Route::has('pemilik.jadwal') ? route('pemilik.jadwal') : url('/dashboard/pemilik/kelola-jadwal');
        $logoutRoute = \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : url('/logout');
    @endphp
    <div class="app">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-name">Sihombing Group</div>
                <div class="brand-subtitle">Dashboard</div>
            </div>
            <nav class="menu">
                <a href="{{ $dashboardRoute }}"
                    class="menu-item {{ request()->routeIs('pemilik.dashboard') ? 'active' : '' }}"><i
                        data-lucide="layout-dashboard"></i><span>Dashboard</span></a>
                <a href="{{ $pohonRoute }}"
                    class="menu-item {{ request()->routeIs('pemilik.pohon-lokasi') ? 'active' : '' }}"><i
                        data-lucide="map"></i><span>Data Pohon &amp; Lokasi</span></a>
                <a href="{{ $pekerjaanRoute }}"
                    class="menu-item {{ request()->routeIs('pemilik.input-pekerjaan') ? 'active' : '' }}"><i
                        data-lucide="tractor"></i><span>Input Pekerjaan</span></a>
                <a href="{{ $perawatanRoute }}"
                    class="menu-item {{ request()->routeIs('pemilik.perawatan') ? 'active' : '' }}"><i
                        data-lucide="archive"></i><span>Kelola Perawatan</span></a>
                <a href="{{ $jadwalRoute }}"
                    class="menu-item {{ request()->routeIs('pemilik.jadwal') ? 'active' : '' }}"><i
                        data-lucide="calendar"></i><span>Kelola Jadwal</span></a>
                <a href="{{ route('pemilik.verifikasi-laporan') }}" class="menu-item active"><i
                        data-lucide="clipboard-check"></i><span>Verifikasi Laporan</span></a>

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

            </nav>
            <div class="sidebar-bottom">
                <div class="sidebar-divider"></div>
                <a href="#" class="support"><i data-lucide="circle-help"></i><span>Support</span></a>
                <a href="{{ $logoutRoute }}" class="logout"
                    onclick="event.preventDefault();document.getElementById('logout-verifikasi-form').submit();"><i
                        data-lucide="log-out"></i><span>Logout</span></a>
                <form id="logout-verifikasi-form" action="{{ $logoutRoute }}" method="POST" style="display:none">@csrf
                </form>
            </div>
        </aside>
        <main class="main">
            <header class="topbar">
                <div class="top-brand">Verifikasi Laporan Pekerjaan</div>

                @php
                    // Ambil lima notifikasi terbaru jika tabel notifikasi tersedia.
                    $headerNotifications = collect();
                    $headerUnreadCount = 0;

                    if (auth()->check() && \Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                        $headerNotifications = auth()->user()->notifications()->latest()->take(5)->get();
                        $headerUnreadCount = auth()->user()->unreadNotifications()->count();
                    }
                @endphp

                <div class="top-right">
                    <!-- PENCARIAN LAPORAN -->
                    <label class="search-top" for="reportSearch">
                        <i data-lucide="search"></i>
                        <input type="search" id="reportSearch" placeholder="Cari laporan pekerjaan..."
                            aria-label="Cari laporan pekerjaan" autocomplete="off">
                    </label>

                    <!-- NOTIFIKASI -->
                    <div class="dropdown-wrapper" id="notificationWrapper">
                        <button type="button" class="top-icon" id="notificationButton" aria-label="Buka notifikasi"
                            aria-expanded="false">
                            <i data-lucide="bell"></i>
                            <span class="notification-dot" id="notificationDot"
                                style="{{ $headerUnreadCount > 0 ? '' : 'display:none;' }}"></span>
                        </button>

                        <div class="dropdown-panel notification-panel" id="notificationPanel" role="dialog"
                            aria-label="Notifikasi terbaru">
                            <div class="dropdown-header">
                                <div>
                                    <strong>Notifikasi</strong>
                                    <small>Informasi terbaru sistem kebun</small>
                                </div>
                                <button type="button" class="text-action" id="markAllRead">Tandai dibaca</button>
                            </div>

                            <div class="notification-list" id="notificationList">
                                @forelse ($headerNotifications as $notification)
                                    <button type="button" class="notification-item"
                                        data-notification-id="{{ $notification->id }}"
                                        data-read="{{ $notification->read_at ? 'true' : 'false' }}">
                                        <span class="notification-symbol"><i data-lucide="clipboard-list"></i></span>
                                        <span class="notification-copy">
                                            <strong>{{ data_get($notification->data, 'title', data_get($notification->data, 'judul', 'Notifikasi baru')) }}</strong>
                                            <p>{{ data_get($notification->data, 'message', data_get($notification->data, 'pesan', data_get($notification->data, 'body', 'Ada pembaruan pada sistem kebun.'))) }}
                                            </p>
                                            <time>{{ $notification->created_at?->diffForHumans() }}</time>
                                        </span>
                                        @if (!$notification->read_at)
                                            <span class="unread-indicator"></span>
                                        @endif
                                    </button>
                                @empty
                                    <div class="dropdown-empty">
                                        <i data-lucide="bell-off"></i><br>Belum ada notifikasi terbaru.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- PENGATURAN -->
                    <div class="dropdown-wrapper" id="settingsWrapper">
                        <button type="button" class="top-icon" id="settingsButton" aria-label="Buka pengaturan"
                            aria-expanded="false">
                            <i data-lucide="settings"></i>
                        </button>

                        <div class="dropdown-panel settings-panel" id="settingsPanel" role="dialog"
                            aria-label="Pengaturan dashboard">
                            <div class="dropdown-header">
                                <div>
                                    <strong>Pengaturan</strong>
                                    <small>Sesuaikan tampilan halaman</small>
                                </div>
                            </div>
                            <div class="settings-option">
                                <div>
                                    <strong>Tampilan ringkas</strong>
                                    <small>Mengurangi jarak antar komponen</small>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" id="compactMode">
                                    <span class="switch-slider"></span>
                                </label>
                            </div>
                            <div class="settings-option">
                                <div>
                                    <strong>Kurangi animasi</strong>
                                    <small>Mengurangi efek transisi</small>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" id="reduceMotion">
                                    <span class="switch-slider"></span>
                                </label>
                            </div>
                            <div class="settings-footer">
                                <button type="button" id="resetSettings">
                                    <i data-lucide="rotate-ccw"></i>Reset pengaturan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <section class="content">

                @if (session('success'))
                <div class="alert success">{{ session('success') }}</div> @endif
                @if (session('error'))
                <div class="alert error">{{ session('error') }}</div> @endif
                @if ($errors->any())
                    <div class="alert error">
                        <ul>@foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <div class="summary">
                    <div class="summary-card">
                        <div class="summary-label">Total Laporan</div>
                        <div class="summary-value">{{ $totalReports }}</div>
                    </div>
                    <div class="summary-card pending">
                        <div class="summary-label">Menunggu Verifikasi</div>
                        <div class="summary-value">{{ $pendingReports }}</div>
                    </div>
                    <div class="summary-card approved">
                        <div class="summary-label">Disetujui</div>
                        <div class="summary-value">{{ $approvedReports }}</div>
                    </div>
                    <div class="summary-card rejected">
                        <div class="summary-label">Ditolak</div>
                        <div class="summary-value">{{ $rejectedReports }}</div>
                    </div>
                </div>

                <div class="report-list">
                    @forelse ($reports as $report)
                        @php
                            $statusClass = match ($report->status_verification) {
                                'Disetujui' => 'approved',
                                'Ditolak' => 'rejected',
                                default => 'waiting',
                            };
                        @endphp
                        <article class="report-card">
                            <div class="report-top">
                                <div>
                                    <div class="report-code">{{ $report->report_code }}</div>
                                    <h2 class="report-title">{{ $report->task_name }}</h2>
                                    <div class="meta">
                                        Pekerja:
                                        <strong>{{ $report->worker?->name ?? ('User #' . $report->worker_id) }}</strong><br>
                                        Tanggal pekerjaan: {{ $report->work_date?->format('d M Y') ?? '-' }}<br>
                                        Lokasi: {{ $report->task_location ?: '-' }}
                                    </div>
                                </div>
                                <span class="status {{ $statusClass }}">{{ $report->status_verification }}</span>
                            </div>

                            <div class="section-label">Catatan dari pekerja</div>
                            <div class="notes">{{ $report->notes }}</div>

                            <div class="section-label">Dokumentasi foto</div>
                            <div class="photo-links">
                                @forelse (($report->photo_paths ?? []) as $photoIndex => $photoPath)
                                    <a class="photo-link"
                                        href="{{ route('pemilik.verifikasi-laporan.foto', ['workReport' => $report->id, 'photoIndex' => $photoIndex]) }}"
                                        target="_blank" rel="noopener noreferrer"><i data-lucide="image"></i> Lihat Foto
                                        {{ $loop->iteration }}</a>
                                @empty
                                    <span class="meta">Tidak ada foto yang dilampirkan.</span>
                                @endforelse
                            </div>

                            @if ($report->status_verification === 'Menunggu')
                                <div class="verify-grid">
                                    <div class="verify-box approve">
                                        <h3>Setujui laporan</h3>
                                        <form action="{{ route('pemilik.verifikasi-laporan.approve', $report) }}" method="POST">
                                            @csrf
                                            <label for="approve-note-{{ $report->id }}">Catatan verifikasi (opsional)</label>
                                            <textarea id="approve-note-{{ $report->id }}" name="catatan_verifikasi"
                                                maxlength="2000"
                                                placeholder="Contoh: hasil pekerjaan sesuai dengan foto dokumentasi."></textarea>
                                            <button type="submit" class="btn approve"
                                                onclick="return confirm('Setujui laporan {{ $report->report_code }}?')">Setujui
                                                Laporan</button>
                                        </form>
                                    </div>
                                    <div class="verify-box reject">
                                        <h3>Tolak laporan</h3>
                                        <form action="{{ route('pemilik.verifikasi-laporan.reject', $report) }}" method="POST">
                                            @csrf
                                            <label for="reject-note-{{ $report->id }}">Alasan penolakan (wajib)</label>
                                            <textarea id="reject-note-{{ $report->id }}" name="catatan_verifikasi" minlength="3"
                                                maxlength="2000" required
                                                placeholder="Tuliskan bagian yang perlu diperbaiki oleh pekerja."></textarea>
                                            <button type="submit" class="btn reject"
                                                onclick="return confirm('Tolak laporan {{ $report->report_code }}?')">Tolak
                                                Laporan</button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <div class="verified-detail">
                                    <strong>Diverifikasi oleh:</strong>
                                    {{ $report->verifier?->name ?? 'Akun verifikator tidak tersedia' }}<br>
                                    <strong>Waktu verifikasi:</strong>
                                    {{ $report->verified_at?->format('d M Y, H:i') ?? '-' }}<br>
                                    <strong>Catatan verifikasi:</strong> {{ $report->verification_notes ?: '-' }}
                                </div>
                            @endif
                        </article>
                    @empty
                        <div class="empty">Belum ada laporan pekerjaan yang dikirim oleh pekerja.</div>
                    @endforelse
                </div>
                <div class="search-result-info" id="searchResultInfo" aria-live="polite"></div>
                <div class="empty search-empty" id="searchEmpty" role="status" hidden>
                    Tidak ada laporan pekerjaan yang cocok dengan pencarian.
                </div>

                @if ($reports->hasPages())
                <div class="pagination" id="reportPagination">{{ $reports->links() }}</div> @endif
            </section>
        </main>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) window.lucide.createIcons();

            // DROPDOWN NOTIFIKASI DAN PENGATURAN
            const notificationButton = document.getElementById('notificationButton');
            const notificationPanel = document.getElementById('notificationPanel');
            const settingsButton = document.getElementById('settingsButton');
            const settingsPanel = document.getElementById('settingsPanel');
            const notificationDot = document.getElementById('notificationDot');
            const notificationItems = Array.from(document.querySelectorAll('[data-notification-id]'));
            const markAllRead = document.getElementById('markAllRead');

            function closeHeaderPanels() {
                notificationPanel?.classList.remove('show');
                settingsPanel?.classList.remove('show');
                notificationButton?.setAttribute('aria-expanded', 'false');
                settingsButton?.setAttribute('aria-expanded', 'false');
            }

            notificationButton?.addEventListener('click', function (event) {
                event.stopPropagation();
                const wasOpen = notificationPanel.classList.contains('show');
                closeHeaderPanels();
                if (!wasOpen) {
                    notificationPanel.classList.add('show');
                    notificationButton.setAttribute('aria-expanded', 'true');
                }
            });

            settingsButton?.addEventListener('click', function (event) {
                event.stopPropagation();
                const wasOpen = settingsPanel.classList.contains('show');
                closeHeaderPanels();
                if (!wasOpen) {
                    settingsPanel.classList.add('show');
                    settingsButton.setAttribute('aria-expanded', 'true');
                }
            });

            document.addEventListener('click', function (event) {
                if (!event.target.closest('.dropdown-wrapper')) closeHeaderPanels();
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') closeHeaderPanels();
            });

            // Status baca notifikasi disimpan di browser perangkat ini.
            const READ_KEY = 'kebunsawit_verifikasi_read_notifications';

            function getReadIds() {
                try {
                    const parsed = JSON.parse(localStorage.getItem(READ_KEY) || '[]');
                    return Array.isArray(parsed) ? parsed.map(String) : [];
                } catch (error) {
                    return [];
                }
            }

            function updateReadState() {
                const savedIds = getReadIds();
                let unreadCount = 0;

                notificationItems.forEach(function (item) {
                    const id = String(item.dataset.notificationId);
                    const readInDatabase = item.dataset.read === 'true';
                    const isRead = readInDatabase || savedIds.includes(id);
                    item.classList.toggle('is-read', isRead);

                    const indicator = item.querySelector('.unread-indicator');
                    if (isRead && indicator) indicator.remove();
                    if (!isRead) unreadCount++;
                });

                if (notificationDot) notificationDot.style.display = unreadCount > 0 ? 'block' : 'none';
                if (markAllRead) markAllRead.disabled = unreadCount === 0;
            }

            notificationItems.forEach(function (item) {
                item.addEventListener('click', function () {
                    const ids = getReadIds();
                    const id = String(item.dataset.notificationId);
                    if (!ids.includes(id)) ids.push(id);
                    try {
                        localStorage.setItem(READ_KEY, JSON.stringify(ids));
                    } catch (error) {
                        console.warn('Status baca tidak dapat disimpan:', error);
                    }
                    updateReadState();
                });
            });

            markAllRead?.addEventListener('click', function () {
                const ids = notificationItems.map(item => String(item.dataset.notificationId));
                try {
                    localStorage.setItem(READ_KEY, JSON.stringify(ids));
                } catch (error) {
                    console.warn('Status baca tidak dapat disimpan:', error);
                }
                updateReadState();
            });
            updateReadState();

            // PREFERENSI TAMPILAN
            const SETTINGS_KEY = 'kebunsawit_verifikasi_settings';
            const compactMode = document.getElementById('compactMode');
            const reduceMotion = document.getElementById('reduceMotion');
            const resetSettings = document.getElementById('resetSettings');
            const mainArea = document.querySelector('.main');

            function getSettings() {
                try {
                    return JSON.parse(localStorage.getItem(SETTINGS_KEY) || '{}') || {};
                } catch (error) {
                    return {};
                }
            }

            function applySettings(settings) {
                if (!mainArea || !compactMode || !reduceMotion) return;
                compactMode.checked = settings.compact === true;
                reduceMotion.checked = settings.reduceMotion === true;
                mainArea.classList.toggle('compact-mode', compactMode.checked);
                mainArea.classList.toggle('reduce-motion', reduceMotion.checked);
            }

            function saveSettings() {
                const settings = {
                    compact: compactMode.checked,
                    reduceMotion: reduceMotion.checked
                };
                try {
                    localStorage.setItem(SETTINGS_KEY, JSON.stringify(settings));
                } catch (error) {
                    console.warn('Pengaturan tidak dapat disimpan:', error);
                }
                applySettings(settings);
            }

            if (compactMode && reduceMotion) {
                applySettings(getSettings());
                compactMode.addEventListener('change', saveSettings);
                reduceMotion.addEventListener('change', saveSettings);
            }

            resetSettings?.addEventListener('click', function () {
                try {
                    localStorage.removeItem(SETTINGS_KEY);
                } catch (error) {
                    console.warn('Pengaturan tidak dapat direset:', error);
                }
                applySettings({});
            });

            // PENCARIAN LAPORAN — mencari di seluruh isi kartu yang sudah dimuat.
            const reportSearch = document.getElementById('reportSearch');
            const reportCards = Array.from(document.querySelectorAll('.report-card'));
            const searchEmpty = document.getElementById('searchEmpty');
            const searchResultInfo = document.getElementById('searchResultInfo');
            const reportPagination = document.getElementById('reportPagination');

            function normalizeSearchText(value) {
                return String(value || '')
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .toLocaleLowerCase('id-ID')
                    .replace(/\s+/g, ' ')
                    .trim();
            }

            function filterReports() {
                const keyword = normalizeSearchText(reportSearch?.value || '');
                let visibleCount = 0;

                reportCards.forEach(function (card) {
                    const searchableText = normalizeSearchText(card.innerText || card.textContent || '');
                    const matched = keyword === '' || searchableText.includes(keyword);
                    card.hidden = !matched;
                    if (matched) visibleCount++;
                });

                if (searchEmpty) {
                    searchEmpty.hidden = keyword === '' || visibleCount > 0 || reportCards.length === 0;
                }

                if (searchResultInfo) {
                    searchResultInfo.textContent = keyword
                        ? `Menampilkan ${visibleCount} dari ${reportCards.length} laporan pada halaman ini.`
                        : '';
                }

                if (reportPagination) reportPagination.hidden = keyword !== '';
            }

            reportSearch?.addEventListener('input', filterReports);
            reportSearch?.addEventListener('search', filterReports);
            filterReports();
        });
    </script>
</body>

</html>