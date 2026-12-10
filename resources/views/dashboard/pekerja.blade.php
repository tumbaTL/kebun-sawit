<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pekerja | Sihombing Group</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --green: #287d35;
            --green-dark: #126524;
            --green-light: #8df58e;
            --border: #d4ded2;
            --text: #292d29;
            --muted: #657064;
            --bg: #f8f9f7;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', Arial, sans-serif;
            color: var(--text);
            background: var(--bg);
            font-size: 12px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font-family: inherit;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 200px;
            background: #fff;
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 20;
        }

        .brand {
            padding: 20px 16px;
            border-bottom: 1px solid #edf0eb;
        }

        .brand h2 {
            color: var(--green);
            font-size: 16px;
            margin: 0 0 8px;
            font-weight: 800;
        }

        .brand p {
            color: var(--green-dark);
            font-size: 10px;
            margin: 0;
            font-weight: 600;
        }

        .menu {
            padding: 12px 8px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 11px;
            min-height: 40px;
            margin-bottom: 4px;
            padding: 0 12px;
            border-radius: 6px;
            font-size: 11px;
            color: #303930;
            transition: background .2s;
        }

        .menu a svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .menu a:hover {
            background: #eff9ee;
            color: var(--green-dark);
        }

        .menu a.active {
            background: var(--green-light);
            color: var(--green-dark);
            font-weight: 600;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid var(--border);
            padding: 12px 10px;
        }

        .sidebar-bottom a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 5px;
            font-size: 10px;
        }

        .sidebar-bottom svg {
            width: 15px;
            height: 15px;
        }

        .sidebar-bottom .logout {
            color: #e11d2e;
        }

        .main {
            margin-left: 200px;
            min-height: 100vh;
        }

        .topbar {
            height: 62px;
            background: #fff;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            gap: 16px;
        }

        .topbar-title {
            font-size: 16px;
            font-weight: 700;
            color: #117232;
            line-height: 1.3;
            letter-spacing: -.3px;
            transform: translateX(-6px);
            white-space: nowrap;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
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
            border: 0;
            border-radius: 10px;
            padding: 0;
            background: #f4f7f4;
            color: #4e594f;
            cursor: pointer;
            font-family: inherit;
            transition: background .2s ease, color .2s ease;
        }

        .top-icon:hover {
            background: #e9f4e9;
            color: #167a37;
        }

        .top-icon svg {
            width: 19px;
            height: 19px;
            color: currentColor;
            stroke-width: 1.8;
        }

        .top-icon:focus-visible {
            outline: 2px solid #16803b;
            outline-offset: 3px;
        }

        .notification-dot {
            width: 7px;
            height: 7px;
            background: #e32929;
            border: 1.5px solid #fff;
            border-radius: 50%;
            position: absolute;
            right: 8px;
            top: 7px;
        }

        .dropdown-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .dropdown-panel {
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            z-index: 2000;
            display: none;
            width: 350px;
            max-width: calc(100vw - 24px);
            overflow: hidden;
            background: #fff;
            border: 1px solid #e0e7e0;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(20, 55, 25, .14);
        }

        .dropdown-panel.show {
            display: block;
            animation: dashboardDropdownIn .16s ease-out;
        }

        @keyframes dashboardDropdownIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .dropdown-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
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
            margin-top: 3px;
            color: #7c877d;
            font-size: 9px;
        }

        .notification-header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .text-action {
            border: 0;
            padding: 3px 0;
            background: transparent;
            color: #08751b;
            font-family: inherit;
            font-size: 9px;
            font-weight: 600;
            cursor: pointer;
        }

        .text-action:hover { text-decoration: underline; }
        .text-action:disabled {
            opacity: .45;
            cursor: default;
            text-decoration: none;
        }
        .clear-action { color: #c43b3b; }

        .notification-list {
            max-height: 330px;
            overflow-y: auto;
        }

        .notification-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            width: 100%;
            padding: 13px 15px;
            border: 0;
            border-bottom: 1px solid #f0f3f0;
            background: #fff;
            color: inherit;
            text-align: left;
            font-family: inherit;
            cursor: pointer;
            transition: background .18s ease;
        }

        .notification-item:last-of-type { border-bottom: 0; }
        .notification-item:hover { background: #f5faf5; }
        .notification-item.is-read { background: #fafbfa; }
        .notification-item.is-read .notification-content strong,
        .notification-item.is-read .notification-content small { color: #929a92; }
        .notification-item.is-dismissed { display: none; }

        .notification-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            min-width: 32px;
            border-radius: 9px;
        }

        .notification-icon svg { width: 16px; height: 16px; }
        .urgent-icon { color: #d83232; background: #fff0ef; }
        .schedule-icon { color: #167a37; background: #edf7ee; }

        .notification-content { flex: 1; min-width: 0; }
        .notification-content strong {
            display: block;
            margin-bottom: 3px;
            color: #303830;
            font-size: 10.5px;
            font-weight: 600;
        }
        .notification-content small {
            display: block;
            color: #687268;
            font-size: 9.5px;
            line-height: 1.5;
        }
        .notification-content .notification-time {
            margin-top: 4px;
            color: #16803b;
            font-size: 9px;
        }

        .unread-indicator {
            width: 7px;
            height: 7px;
            min-width: 7px;
            margin-top: 4px;
            border-radius: 50%;
            background: #e32929;
        }
        .notification-item.is-read .unread-indicator { visibility: hidden; }

        .notification-empty {
            padding: 26px 16px;
            color: #7b857b;
            text-align: center;
        }
        .notification-empty[hidden] { display: none !important; }
        .notification-empty svg {
            display: block;
            width: 25px;
            height: 25px;
            margin: 0 auto 8px;
            color: #91a091;
        }
        .notification-empty strong {
            display: block;
            margin-bottom: 4px;
            color: #596359;
            font-size: 10.5px;
        }
        .notification-empty small { font-size: 9px; }

        .settings-panel { width: 300px; }

        .settings-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            border-bottom: 1px solid #edf1ed;
        }

        .settings-option strong {
            display: block;
            color: #303830;
            font-size: 10.5px;
            font-weight: 600;
        }

        .settings-option small {
            display: block;
            margin-top: 3px;
            color: #788278;
            font-size: 9px;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 37px;
            height: 21px;
            flex-shrink: 0;
            cursor: pointer;
        }

        .switch input {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
        }

        .switch-slider {
            position: absolute;
            inset: 0;
            border-radius: 20px;
            background: #cbd3cb;
            transition: background .2s ease;
        }

        .switch-slider::before {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background: #fff;
            content: "";
            transition: transform .2s ease;
        }

        .switch input:checked + .switch-slider { background: #16803b; }
        .switch input:checked + .switch-slider::before { transform: translateX(16px); }
        .switch input:focus-visible + .switch-slider {
            outline: 2px solid #16803b;
            outline-offset: 3px;
        }

        .settings-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 12px 16px;
        }

        .settings-footer button {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 0;
            padding: 3px 0;
            background: transparent;
            color: #c43b3b;
            font-family: inherit;
            font-size: 9.5px;
            cursor: pointer;
        }

        .settings-footer button:hover { text-decoration: underline; }
        .settings-footer button svg { width: 13px; height: 13px; }
        .settings-footer small {
            color: #899189;
            font-size: 8px;
            text-align: right;
        }

        /* Pengaturan tampilan ringkas dan pengurangan animasi */
        .main.compact-mode .content { padding: 14px; }
        .main.compact-mode .stat-card { min-height: 74px; padding: 12px 14px; }
        .main.compact-mode .stats { margin-bottom: 14px; }
        .main.compact-mode td { padding-top: 11px; padding-bottom: 11px; }

        .main.reduce-motion *,
        .main.reduce-motion *::before,
        .main.reduce-motion *::after {
            scroll-behavior: auto !important;
            animation: none !important;
            transition: none !important;
        }

        .content {
            padding: 24px;
        }

        .welcome {
            background: #fff;
            border: 1px solid #f0f1ee;
            border-radius: 10px;
            min-height: 135px;
            padding: 32px 22px;
            margin-bottom: 20px;
        }

        .welcome h1 {
            color: var(--green-dark);
            font-size: 23px;
            margin: 0 0 9px;
            letter-spacing: -.5px;
            font-weight: 700;
        }

        .welcome p {
            color: #525b50;
            margin: 0 0 5px;
            font-size: 11px;
            line-height: 1.5;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .stat-card {
            min-height: 82px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 9px;
            display: flex;
            align-items: center;
            padding: 15px;
            gap: 14px;
            min-width: 0;
        }

        .stat-card.late {
            border-left: 3px solid #dc2626;
        }

        .stat-icon {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon svg {
            width: 16px;
            height: 16px;
        }

        .stat-icon.green {
            background: #2c8138;
            color: #fff;
        }

        .stat-icon.light {
            background: #91f594;
            color: #17692a;
        }

        .stat-icon.red {
            background: #ffe0de;
            color: #dc2626;
        }

        .stat-label {
            color: #4b5449;
            font-size: 10px;
            margin-bottom: 5px;
        }

        .stat-number {
            font-size: 19px;
            font-weight: 700;
        }

        .task-panel {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 9px;
            overflow: hidden;
            box-shadow: 0 2px 3px #0000000d;
        }

        .task-heading {
            min-height: 52px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
        }

        .task-heading h2 {
            font-size: 13px;
            margin: 0;
            font-weight: 700;
        }

        .task-search {
            width: 225px;
            height: 34px;
            border: 1px solid #d6ded3;
            border-radius: 7px;
            padding: 0 11px;
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f8f9f8;
        }

        .task-search svg {
            width: 15px;
            height: 15px;
            color: #526353;
            flex-shrink: 0;
        }

        .task-search input {
            width: 100%;
            min-width: 0;
            border: 0;
            outline: 0;
            background: transparent;
            font-family: inherit;
            font-size: 10px;
            color: #364139;
        }

        .task-search input::placeholder {
            color: #7b857b;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 680px;
        }

        thead {
            background: #efefed;
        }

        th {
            text-align: left;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: .3px;
            color: #485047;
            padding: 13px 15px;
            white-space: nowrap;
        }

        td {
            padding: 14px 15px;
            border-bottom: 1px solid var(--border);
            font-size: 10px;
            white-space: nowrap;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        tbody tr:hover {
            background: #fbfdf9;
        }

        .task-id {
            color: var(--green);
            font-weight: 700;
        }

        .location {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #51594f;
        }

        .location svg {
            width: 12px;
            height: 12px;
        }

        .status {
            display: inline-block;
            border-radius: 20px;
            padding: 5px 8px;
            font-size: 9px;
        }

        .status::before {
            content: '';
            display: inline-block;
            width: 5px;
            height: 5px;
            border-radius: 50%;
            margin: 0 5px 1px 0;
        }

        .status.selesai,
        .status.berjalan {
            color: #176b2a;
            background: #d8f8d9;
        }

        .status.selesai::before,
        .status.berjalan::before {
            background: #16852a;
        }

        .status.menunggu {
            color: #60645e;
            background: #e7e8e5;
        }

        .status.menunggu::before {
            background: #747970;
        }

        .status.terlambat {
            color: #b91c1c;
            background: #ffdedd;
        }

        .status.terlambat::before {
            background: #dc2626;
        }

        .deadline-late {
            color: #dc2626;
            font-weight: 600;
        }

        .detail-link {
            color: var(--green-dark);
            font-weight: 600;
        }

        .detail-link:hover {
            text-decoration: underline;
        }

        .table-footer {
            min-height: 42px;
            background: #f1f2ef;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 15px;
            font-size: 9px;
            color: #485047;
        }

        .pagination {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .pagination button {
            border: 0;
            background: transparent;
            cursor: pointer;
            padding: 3px;
            color: #485047;
            display: flex;
        }

        .pagination button:disabled {
            cursor: default;
        }

        .pagination svg {
            width: 14px;
            height: 14px;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 175px;
            }

            .main {
                margin-left: 175px;
            }

            .content {
                padding: 16px;
            }

            .stats {
                gap: 8px;
            }

            .stat-card {
                padding: 10px;
                gap: 8px;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                width: 62px;
            }

            .brand {
                padding: 17px 5px;
                overflow: hidden;
            }

            .brand h2 {
                font-size: 9px;
                overflow-wrap: anywhere;
            }

            .brand p {
                display: none;
            }

            .menu {
                padding: 8px 4px;
            }

            .menu a {
                justify-content: center;
                padding: 0;
            }

            .menu a span,
            .sidebar-bottom a span {
                display: none;
            }

            .main {
                margin-left: 62px;
            }

            .topbar {
                height: 56px;
                padding: 0 9px;
                gap: 6px;
            }

            .topbar-title {
                font-size: 12px;
                transform: none;
            }

            .topbar-right {
                gap: 6px;
            }

            .top-icon {
                width: 32px;
                height: 32px;
            }

            .top-icon svg {
                width: 16px;
                height: 16px;
            }

            .content {
                padding: 12px 9px;
            }

            .welcome {
                padding: 22px 14px;
                min-height: auto;
            }

            .welcome h1 {
                font-size: 19px;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 8px;
            }

            .stat-card {
                min-height: 65px;
                padding: 10px 13px;
            }

            .task-heading {
                padding: 10px;
                gap: 10px;
                flex-wrap: wrap;
            }

            .task-heading h2 {
                flex: 1 1 auto;
            }

            .task-search {
                width: min(225px, 100%);
                flex: 0 1 225px;
            }

            .table-footer {
                padding: 0 8px;
            }
        }

        @media (max-width: 480px) {
            .dropdown-panel {
                position: fixed;
                top: 72px;
                right: 10px;
                width: min(350px, calc(100vw - 84px));
                max-width: none;
            }

            .settings-panel {
                width: min(300px, calc(100vw - 84px));
            }

            .notification-header-actions {
                gap: 7px;
            }

            .dropdown-header {
                gap: 7px;
                padding: 12px;
            }
        }
    </style>

    <link rel="stylesheet" href="{{ asset('css/staff-background.css') }}">

</head>

<body>
    @php
        $namaPekerja = auth()->user()->name ?? 'Pekerja';
        $namaDepan = explode(' ', trim($namaPekerja))[0] ?: 'Pekerja';

        // Data berasal dari DashboardPekerjaController.
        $tugas = $tugas ?? [];
        $jumlahTugas = $jumlahTugas ?? 0;
        $jumlahSelesai = $jumlahSelesai ?? 0;
        $jumlahBelumSelesai = $jumlahBelumSelesai ?? 0;
        $jumlahTerlambat = collect($tugas)->filter(function ($item) {
            return ($item['class'] ?? '') === 'terlambat';
        })->count();
    @endphp

    <aside class="sidebar">
        <div class="brand">
            <h2>Sihombing Group</h2>
            <p>Dashboard Pekerja</p>
        </div>

        <nav class="menu">
            <a href="{{ route('pekerja.dashboard') }}"
                class="{{ request()->routeIs('pekerja.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('pekerja.arahan-tugas') }}"
                class="{{ request()->routeIs('pekerja.arahan-tugas') ? 'active' : '' }}">
                <i data-lucide="clipboard-list"></i>
                <span>Arahan Tugas</span>
            </a>

            <a href="{{ route('pekerja.laporan-pekerjaan') }}"
                class="{{ request()->routeIs('pekerja.laporan-pekerjaan') ? 'active' : '' }}">
                <i data-lucide="file-text"></i>
                <span>Laporan Pekerjaan</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <a href="#" onclick="alert('Silakan hubungi administrator untuk bantuan.'); return false;">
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

    <main class="main">
        <header class="topbar">
            <div class="topbar-title">Dashboard Pekerja</div>

            <div class="topbar-right">
                <!-- NOTIFIKASI -->
                <div class="dropdown-wrapper" id="notificationWrapper">
                    <button type="button" class="top-icon" id="notificationButton"
                        aria-label="Buka notifikasi" aria-expanded="false" aria-controls="notificationPanel">
                        <i data-lucide="bell"></i>
                        <span class="notification-dot" id="notificationDot" aria-hidden="true"></span>
                    </button>

                    <section class="dropdown-panel notification-panel" id="notificationPanel"
                        aria-label="Notifikasi terbaru" aria-hidden="true">
                        <div class="dropdown-header">
                            <div>
                                <strong>Notifikasi</strong>
                                <small>Informasi tugas terbaru untuk Anda</small>
                            </div>
                            <div class="notification-header-actions">
                                <button type="button" class="text-action" id="markAllRead">Tandai dibaca</button>
                                <button type="button" class="text-action clear-action" id="clearNotifications">Bersihkan</button>
                            </div>
                        </div>

                        <div class="notification-list" id="notificationList">
                            @if ((int) $jumlahTerlambat > 0)
                                <button type="button" class="notification-item"
                                    data-notification-id="tugas-terlambat-{{ now()->format('Y-m-d') }}-{{ (int) $jumlahTerlambat }}">
                                    <span class="notification-icon urgent-icon">
                                        <i data-lucide="alert-triangle"></i>
                                    </span>
                                    <span class="notification-content">
                                        <strong>Tugas terlambat</strong>
                                        <small>Ada {{ number_format($jumlahTerlambat) }} tugas yang perlu segera diselesaikan.</small>
                                        <small class="notification-time">Perlu perhatian</small>
                                    </span>
                                    <span class="unread-indicator" aria-label="Belum dibaca"></span>
                                </button>
                            @endif

                            @if ((int) $jumlahTugas > 0)
                                <button type="button" class="notification-item"
                                    data-notification-id="tugas-hari-ini-{{ now()->format('Y-m-d') }}-{{ (int) $jumlahTugas }}">
                                    <span class="notification-icon schedule-icon">
                                        <i data-lucide="clipboard-list"></i>
                                    </span>
                                    <span class="notification-content">
                                        <strong>Tugas hari ini</strong>
                                        <small>Anda memiliki {{ number_format($jumlahTugas) }} tugas yang perlu diperhatikan hari ini.</small>
                                        <small class="notification-time">Jadwal hari ini</small>
                                    </span>
                                    <span class="unread-indicator" aria-label="Belum dibaca"></span>
                                </button>
                            @endif

                            <div class="notification-empty" id="notificationEmpty" hidden>
                                <i data-lucide="bell-off"></i>
                                <strong>Tidak ada notifikasi baru</strong>
                                <small>Semua informasi tugas sudah dibaca atau dibersihkan.</small>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- PENGATURAN -->
                <div class="dropdown-wrapper" id="settingsWrapper">
                    <button type="button" class="top-icon" id="settingsButton"
                        aria-label="Buka pengaturan" aria-expanded="false" aria-controls="settingsPanel">
                        <i data-lucide="settings"></i>
                    </button>

                    <section class="dropdown-panel settings-panel" id="settingsPanel"
                        aria-label="Pengaturan tampilan" aria-hidden="true">
                        <div class="dropdown-header">
                            <div>
                                <strong>Pengaturan</strong>
                                <small>Sesuaikan tampilan dashboard</small>
                            </div>
                        </div>

                        <div class="settings-option">
                            <div>
                                <strong>Tampilan ringkas</strong>
                                <small>Mengurangi jarak dan tinggi komponen</small>
                            </div>
                            <label class="switch" for="compactMode">
                                <input type="checkbox" id="compactMode">
                                <span class="switch-slider"></span>
                            </label>
                        </div>

                        <div class="settings-option">
                            <div>
                                <strong>Kurangi animasi</strong>
                                <small>Mematikan efek gerak pada dashboard</small>
                            </div>
                            <label class="switch" for="reduceMotion">
                                <input type="checkbox" id="reduceMotion">
                                <span class="switch-slider"></span>
                            </label>
                        </div>

                        <div class="settings-footer">
                            <button type="button" id="resetSettings">
                                <i data-lucide="rotate-ccw"></i>
                                Reset pengaturan
                            </button>
                            <small id="settingsSavedMessage" role="status" aria-live="polite">
                                Pengaturan tersimpan otomatis di browser ini.
                            </small>
                        </div>
                    </section>
                </div>

            </div>
        </header>

        <section class="content">
            <div class="welcome">
                <h1><span id="salam-waktu">Selamat Pagi</span>, {{ $namaDepan }}!</h1>
                <p>Siap untuk melanjutkan pemeliharaan di Blok C12 hari ini?</p>
                <p>Tetap jaga keselamatan kerja.</p>
            </div>

            <script>
                (function () {
                    const jam = new Date().getHours();
                    let salam = 'Selamat Malam';

                    if (jam >= 4 && jam < 11) {
                        salam = 'Selamat Pagi';
                    } else if (jam >= 11 && jam < 15) {
                        salam = 'Selamat Siang';
                    } else if (jam >= 15 && jam < 18) {
                        salam = 'Selamat Sore';
                    }

                    const elemenSalam = document.getElementById('salam-waktu');
                    if (elemenSalam) {
                        elemenSalam.textContent = salam;
                    }
                })();
            </script>

            <section class="stats">
                <article class="stat-card">
                    <div class="stat-icon green">
                        <i data-lucide="clipboard-list"></i>
                    </div>
                    <div>
                        <div class="stat-label">Tugas Hari Ini</div>
                        <div class="stat-number">
                            {{ str_pad($jumlahTugas, 2, '0', STR_PAD_LEFT) }}
                        </div>
                    </div>
                </article>

                <article class="stat-card">
                    <div class="stat-icon light">
                        <i data-lucide="check-circle"></i>
                    </div>
                    <div>
                        <div class="stat-label">Tugas Selesai</div>
                        <div class="stat-number">
                            {{ str_pad($jumlahSelesai, 2, '0', STR_PAD_LEFT) }}
                        </div>
                    </div>
                </article>

                <article class="stat-card late">
                    <div class="stat-icon red">
                        <i data-lucide="clipboard-clock"></i>
                    </div>
                    <div>
                        <div class="stat-label">Tugas Belum Selesai</div>
                        <div class="stat-number">
                            {{ str_pad($jumlahBelumSelesai, 2, '0', STR_PAD_LEFT) }}
                        </div>
                    </div>
                </article>
            </section>

            <section class="task-panel">
                <div class="task-heading">
                    <h2>Daftar Tugas</h2>

                    <label class="task-search" aria-label="Cari berdasarkan jenis tugas">
                        <i data-lucide="search"></i>
                        <input type="search" id="jenisTugasSearch"
                            placeholder="Cari jenis tugas..." autocomplete="off">
                    </label>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID TUGAS</th>
                                <th>JENIS TUGAS</th>
                                <th>LOKASI</th>
                                <th>DEADLINE</th>
                                <th>STATUS</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>

                        <tbody id="task-body">
                            @forelse ($tugas as $item)
                                <tr data-status="{{ $item['class'] }}">
                                    <td class="task-id">{{ $item['id'] }}</td>
                                    <td>{{ $item['jenis'] }}</td>
                                    <td>
                                        <span class="location">
                                            <i data-lucide="map-pin"></i>
                                            {{ $item['lokasi'] }}
                                        </span>
                                    </td>
                                    <td class="{{ $item['class'] === 'terlambat' ? 'deadline-late' : '' }}">
                                        {{ $item['deadline'] }}
                                    </td>
                                    <td>
                                        <span class="status {{ $item['class'] }}">
                                            {{ $item['status'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <a class="detail-link" href="{{ route('pekerja.arahan-tugas') }}">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr id="empty-row">
                                    <td colspan="6" style="text-align: center; padding: 22px; color: #657064;">
                                        Belum ada tugas yang ditugaskan untuk Anda.
                                    </td>
                                </tr>
                            @endforelse
                            <tr id="task-no-results" style="display:none;">
                                <td colspan="6" style="text-align:center; padding:22px; color:#657064;">
                                    Tidak ada jenis tugas yang cocok dengan pencarian.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="table-footer">
                    <span id="task-count">Menampilkan {{ count($tugas) }} tugas</span>

                    <div class="pagination">
                        <span id="page-info" style="font-size: 9px; color: #485047;"></span>
                        <button type="button" id="prev-page" aria-label="Halaman sebelumnya">
                            <i data-lucide="chevron-left"></i>
                        </button>
                        <button type="button" id="next-page" aria-label="Halaman berikutnya">
                            <i data-lucide="chevron-right"></i>
                        </button>
                    </div>
                </div>
            </section>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                window.lucide.createIcons();
            }

            // =========================================
            // DROPDOWN NOTIFIKASI DAN PENGATURAN
            // =========================================
            const main = document.querySelector('.main');
            const notificationButton = document.getElementById('notificationButton');
            const notificationPanel = document.getElementById('notificationPanel');
            const settingsButton = document.getElementById('settingsButton');
            const settingsPanel = document.getElementById('settingsPanel');

            function closeDropdowns() {
                notificationPanel.classList.remove('show');
                settingsPanel.classList.remove('show');
                notificationButton.setAttribute('aria-expanded', 'false');
                settingsButton.setAttribute('aria-expanded', 'false');
                notificationPanel.setAttribute('aria-hidden', 'true');
                settingsPanel.setAttribute('aria-hidden', 'true');
            }

            notificationButton.addEventListener('click', function (event) {
                event.stopPropagation();
                const shouldOpen = !notificationPanel.classList.contains('show');
                closeDropdowns();

                if (shouldOpen) {
                    notificationPanel.classList.add('show');
                    notificationButton.setAttribute('aria-expanded', 'true');
                    notificationPanel.setAttribute('aria-hidden', 'false');
                }
            });

            settingsButton.addEventListener('click', function (event) {
                event.stopPropagation();
                const shouldOpen = !settingsPanel.classList.contains('show');
                closeDropdowns();

                if (shouldOpen) {
                    settingsPanel.classList.add('show');
                    settingsButton.setAttribute('aria-expanded', 'true');
                    settingsPanel.setAttribute('aria-hidden', 'false');
                }
            });

            document.addEventListener('click', function (event) {
                if (!event.target.closest('.dropdown-wrapper')) {
                    closeDropdowns();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') closeDropdowns();
            });

            // =========================================
            // NOTIFIKASI: BACA DAN BERSIHKAN
            // Status disimpan terpisah untuk akun pekerja.
            // =========================================
            const notificationItems = Array.from(
                document.querySelectorAll('#notificationList [data-notification-id]')
            );
            const notificationDot = document.getElementById('notificationDot');
            const notificationEmpty = document.getElementById('notificationEmpty');
            const markAllReadButton = document.getElementById('markAllRead');
            const clearNotificationsButton = document.getElementById('clearNotifications');

            const READ_KEY = 'sihombing_pekerja_dashboard_read_notifications_v1';
            const DISMISSED_KEY = 'sihombing_pekerja_dashboard_dismissed_notifications_v1';

            function readStoredArray(key) {
                try {
                    const value = JSON.parse(localStorage.getItem(key) || '[]');
                    return Array.isArray(value) ? value : [];
                } catch (error) {
                    return [];
                }
            }

            function storeArray(key, value) {
                try {
                    localStorage.setItem(key, JSON.stringify(value));
                } catch (error) {
                    console.warn('Preferensi notifikasi tidak dapat disimpan:', error);
                }
            }

            function updateNotificationDisplay() {
                const readIds = readStoredArray(READ_KEY);
                const dismissedIds = readStoredArray(DISMISSED_KEY);
                let visibleCount = 0;
                let unreadCount = 0;

                notificationItems.forEach(function (item) {
                    const id = item.dataset.notificationId;
                    const isDismissed = dismissedIds.includes(id);
                    const isRead = readIds.includes(id);

                    item.classList.toggle('is-dismissed', isDismissed);
                    item.classList.toggle('is-read', isRead);
                    item.setAttribute('aria-pressed', isRead ? 'true' : 'false');

                    if (!isDismissed) {
                        visibleCount++;
                        if (!isRead) unreadCount++;
                    }
                });

                notificationDot.style.display = unreadCount > 0 ? 'block' : 'none';
                notificationEmpty.hidden = visibleCount > 0;
                markAllReadButton.disabled = unreadCount === 0;
                clearNotificationsButton.disabled = visibleCount === 0;

                if (window.lucide) {
                    window.lucide.createIcons();
                }
            }

            notificationItems.forEach(function (item) {
                item.addEventListener('click', function () {
                    const id = item.dataset.notificationId;
                    const readIds = readStoredArray(READ_KEY);

                    if (!readIds.includes(id)) {
                        readIds.push(id);
                    }

                    storeArray(READ_KEY, readIds);
                    updateNotificationDisplay();
                });
            });

            markAllReadButton.addEventListener('click', function () {
                const readIds = readStoredArray(READ_KEY);

                notificationItems.forEach(function (item) {
                    const id = item.dataset.notificationId;
                    if (!readIds.includes(id)) readIds.push(id);
                });

                storeArray(READ_KEY, readIds);
                updateNotificationDisplay();
            });

            clearNotificationsButton.addEventListener('click', function () {
                const dismissedIds = readStoredArray(DISMISSED_KEY);

                notificationItems.forEach(function (item) {
                    const id = item.dataset.notificationId;
                    if (!dismissedIds.includes(id)) dismissedIds.push(id);
                });

                storeArray(DISMISSED_KEY, dismissedIds);
                updateNotificationDisplay();
            });

            updateNotificationDisplay();

            // =========================================
            // PENGATURAN TAMPILAN
            // Preferensi disimpan pada browser perangkat ini.
            // =========================================
            const compactMode = document.getElementById('compactMode');
            const reduceMotion = document.getElementById('reduceMotion');
            const resetSettingsButton = document.getElementById('resetSettings');
            const SETTINGS_KEY = 'sihombing_pekerja_dashboard_settings_v1';

            function getSettings() {
                try {
                    const value = JSON.parse(localStorage.getItem(SETTINGS_KEY) || '{}');
                    return value && typeof value === 'object' ? value : {};
                } catch (error) {
                    return {};
                }
            }

            function applySettings(settings) {
                compactMode.checked = settings.compact === true;
                reduceMotion.checked = settings.reduceMotion === true;

                main.classList.toggle('compact-mode', compactMode.checked);
                main.classList.toggle('reduce-motion', reduceMotion.checked);
            }

            function saveSettings() {
                const settings = {
                    compact: compactMode.checked,
                    reduceMotion: reduceMotion.checked
                };

                try {
                    localStorage.setItem(SETTINGS_KEY, JSON.stringify(settings));
                } catch (error) {
                    console.warn('Pengaturan tidak dapat disimpan di browser:', error);
                }

                applySettings(settings);
            }

            applySettings(getSettings());
            compactMode.addEventListener('change', saveSettings);
            reduceMotion.addEventListener('change', saveSettings);

            resetSettingsButton.addEventListener('click', function () {
                try {
                    localStorage.removeItem(SETTINGS_KEY);
                } catch (error) {
                    console.warn('Pengaturan tidak dapat direset:', error);
                }

                applySettings({});
            });

            // =========================================
            // PENCARIAN KHUSUS KOLOM JENIS TUGAS
            // =========================================
            const jenisTugasSearch = document.getElementById('jenisTugasSearch');
            const allRows = Array.from(
                document.querySelectorAll('#task-body tr[data-status]')
            );
            const taskCount = document.getElementById('task-count');
            const pageInfo = document.getElementById('page-info');
            const prevBtn = document.getElementById('prev-page');
            const nextBtn = document.getElementById('next-page');
            const noResultsRow = document.getElementById('task-no-results');

            const perPage = 10;
            let currentPage = 1;

            function renderTable() {
                const searchTerm = (jenisTugasSearch.value || '')
                    .toLocaleLowerCase('id')
                    .trim();

                const filteredRows = allRows.filter(function (row) {
                    const jenisTugas = (row.cells[1]?.textContent || '')
                        .toLocaleLowerCase('id')
                        .trim();

                    return jenisTugas.includes(searchTerm);
                });

                const total = filteredRows.length;
                const totalPages = Math.max(1, Math.ceil(total / perPage));

                if (currentPage > totalPages) {
                    currentPage = totalPages;
                }

                const startIdx = (currentPage - 1) * perPage;
                const endIdx = startIdx + perPage;

                allRows.forEach(function (row) {
                    row.style.display = 'none';
                });

                filteredRows.slice(startIdx, endIdx).forEach(function (row) {
                    row.style.display = '';
                });

                if (noResultsRow) {
                    noResultsRow.style.display = total === 0 && allRows.length > 0 ? '' : 'none';
                }

                if (total === 0) {
                    taskCount.textContent = searchTerm
                        ? 'Tidak ada jenis tugas yang cocok'
                        : 'Menampilkan 0 tugas';
                    pageInfo.textContent = '';
                } else {
                    const from = startIdx + 1;
                    const to = Math.min(endIdx, total);
                    taskCount.textContent = `Menampilkan ${from}-${to} dari ${total} tugas`;
                    pageInfo.textContent = `Hal ${currentPage}/${totalPages}`;
                }

                prevBtn.disabled = currentPage <= 1;
                prevBtn.style.opacity = currentPage <= 1 ? '0.4' : '1';
                nextBtn.disabled = currentPage >= totalPages;
                nextBtn.style.opacity = currentPage >= totalPages ? '0.4' : '1';
            }

            jenisTugasSearch.addEventListener('input', function () {
                currentPage = 1;
                renderTable();
            });

            prevBtn.addEventListener('click', function () {
                if (currentPage > 1) {
                    currentPage--;
                    renderTable();
                }
            });

            nextBtn.addEventListener('click', function () {
                const searchTerm = (jenisTugasSearch.value || '')
                    .toLocaleLowerCase('id')
                    .trim();

                const total = allRows.filter(function (row) {
                    return (row.cells[1]?.textContent || '')
                        .toLocaleLowerCase('id')
                        .trim()
                        .includes(searchTerm);
                }).length;

                const totalPages = Math.max(1, Math.ceil(total / perPage));
                if (currentPage < totalPages) {
                    currentPage++;
                    renderTable();
                }
            });

            renderTable();
        });
    </script>
</body>

</html>