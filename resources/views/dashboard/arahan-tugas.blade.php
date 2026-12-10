<!DOCTYPE html>

<html lang="id">



<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Arahan Tugas - Sihombing Group</title>



    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://unpkg.com/lucide@latest"></script>



    <style>
        :root {

            --green: #08752b;

            --green-light: #8cf28a;

            --green-soft: #e1f3e3;

            --border: #d2ded1;

            --text: #242824;

            --muted: #697168;

            --background: #f8f9f8;

        }



        * {

            box-sizing: border-box;

        }



        html,

        body {

            margin: 0;

            min-height: 100%;

            font-family: 'Inter', sans-serif;

            color: var(--text);

            background: var(--background);

            font-size: 12px;

        }



        body {

            min-width: 760px;

        }



        button,

        input {

            font: inherit;

        }



        /* SIDEBAR - disamakan persis dengan Dashboard Pekerja */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 200px;
            height: 100vh;
            background: #fff;
            border-right: 1px solid #d4ded2;
            display: flex;
            flex-direction: column;
            z-index: 20;
            box-sizing: border-box;
            font-family: 'Inter', Arial, sans-serif;
        }

        .brand {
            padding: 20px 16px;
            border-bottom: 1px solid #edf0eb;
        }

        .brand h2 {
            color: #287d35;
            font-size: 16px;
            margin: 0 0 8px;
            font-weight: 800;
        }

        .brand p {
            color: #126524;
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
            text-decoration: none;
            transition: background .2s;
        }

        .menu a svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .menu a:hover {
            background: #eff9ee;
            color: #126524;
        }

        .menu a.active {
            background: #8df58e;
            color: #126524;
            font-weight: 600;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #d4ded2;
            padding: 12px 10px;
        }

        .sidebar-bottom a,
        .sidebar-bottom button {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 10px 5px;
            border: 0;
            background: transparent;
            font-family: inherit;
            font-size: 10px;
            text-align: left;
            text-decoration: none;
            color: #303930;
            cursor: pointer;
            box-sizing: border-box;
        }

        .sidebar-bottom svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        .sidebar-bottom .logout {
            color: #e11d2e;
        }

        .sidebar-bottom form {
            margin: 0;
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

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid var(--green-dark);
            background: #f7faf7;
            color: var(--green-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .avatar svg {
            width: 19px;
            height: 19px;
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

        .text-action:hover {
            text-decoration: underline;
        }

        .text-action:disabled {
            opacity: .45;
            cursor: default;
            text-decoration: none;
        }

        .clear-action {
            color: #c43b3b;
        }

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

        .notification-item:last-of-type {
            border-bottom: 0;
        }

        .notification-item:hover {
            background: #f5faf5;
        }

        .notification-item.is-read {
            background: #fafbfa;
        }

        .notification-item.is-read .notification-content strong,
        .notification-item.is-read .notification-content small {
            color: #929a92;
        }

        .notification-item.is-dismissed {
            display: none;
        }

        .notification-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            min-width: 32px;
            border-radius: 9px;
        }

        .notification-icon svg {
            width: 16px;
            height: 16px;
        }

        .urgent-icon {
            color: #d83232;
            background: #fff0ef;
        }

        .schedule-icon {
            color: #167a37;
            background: #edf7ee;
        }

        .notification-content {
            flex: 1;
            min-width: 0;
        }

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

        .notification-item.is-read .unread-indicator {
            visibility: hidden;
        }

        .notification-empty {
            padding: 26px 16px;
            color: #7b857b;
            text-align: center;
        }

        .notification-empty[hidden] {
            display: none !important;
        }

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

        .notification-empty small {
            font-size: 9px;
        }

        .settings-panel {
            width: 300px;
        }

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

        .switch input:checked+.switch-slider {
            background: #16803b;
        }

        .switch input:checked+.switch-slider::before {
            transform: translateX(16px);
        }

        .switch input:focus-visible+.switch-slider {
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

        .settings-footer button:hover {
            text-decoration: underline;
        }

        .settings-footer button svg {
            width: 13px;
            height: 13px;
        }

        .settings-footer small {
            color: #899189;
            font-size: 8px;
            text-align: right;
        }

        /* Pengaturan tampilan ringkas dan pengurangan animasi */
        .main.compact-mode .content {
            padding: 14px;
        }

        .main.compact-mode .stat-card {
            min-height: 74px;
            padding: 12px 14px;
        }

        .main.compact-mode .stats {
            margin-bottom: 14px;
        }

        .main.compact-mode td {
            padding-top: 11px;
            padding-bottom: 11px;
        }

        .main.reduce-motion *,
        .main.reduce-motion *::before,
        .main.reduce-motion *::after {
            scroll-behavior: auto !important;
            animation: none !important;
            transition: none !important;
        }

        @media (max-width: 600px) {
            .topbar {
                height: 56px;
                padding: 0 12px;
                gap: 8px;
            }

            .topbar-title {
                font-size: 12px;
                transform: none;
            }

            .topbar-right {
                gap: 7px;
            }

            .top-icon {
                width: 34px;
                height: 34px;
            }

            .dropdown-panel {
                position: fixed;
                top: 72px;
                right: 12px;
                left: 80px;
                width: auto;
                max-width: 340px;
            }
        }

        .content {
            padding: 24px 20px 35px;
            max-width: 1200px;
            margin: 0 auto;
        }



        .page-title {

            font-size: 22px;

            line-height: 1.3;

            font-weight: 700;

            letter-spacing: -.5px;

            margin: 0 0 3px;

        }



        .page-description {

            margin: 0;

            font-size: 9px;

            color: #667064;

        }



        .stats {

            display: grid;

            grid-template-columns: repeat(4, minmax(0, 1fr));

            gap: 10px;

            margin-top: 17px;

        }



        .stat-card {

            min-width: 0;

            height: 100px;

            padding: 11px 11px 9px;

            background: #fff;

            border: 1px solid var(--border);

            border-radius: 10px;

        }



        .stat-top {

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 5px;

        }



        .stat-icon {

            font-size: 16px;

        }



        .stat-label {

            font-size: 8px;

            white-space: nowrap;

        }



        .green {

            color: #07822d;

        }



        .orange {

            color: #f07800;

        }



        .red {

            color: #ff252c;

        }



        .stat-number {

            font-size: 32px;

            line-height: 1.2;

            font-weight: 700;

            margin-top: 6px;

        }



        .stat-caption {

            font-size: 9px;

            margin-top: 1px;

            color: #4d554c;

        }



        .task-panel {

            margin-top: 18px;

            background: #fff;

            border: 1px solid var(--border);

            border-radius: 10px;

            overflow: hidden;

        }



        .filter-bar {

            min-height: 60px;

            padding: 15px 16px;

            display: flex;

            align-items: center;

            gap: 11px;

            flex-wrap: wrap;

        }



        .task-search {

            height: 29px;

            width: min(260px, 42%);

            display: flex;

            align-items: center;

            gap: 9px;

            padding: 0 10px;

            border: 1px solid #cbd6ca;

            border-radius: 9px;

            background: #fafbfa;

            color: #414b40;

        }



        .task-search input {

            width: 100%;

            min-width: 0;

            outline: none;

            border: none;

            background: transparent;

            font-size: 10px;

        }



        .filter-label {

            white-space: nowrap;

            font-size: 9px;

        }



        .filter-buttons {

            display: flex;

            align-items: center;

            gap: 5px;

            flex-wrap: wrap;

        }



        .filter-button {

            border: none;

            background: #e9e9e9;

            color: #424742;

            border-radius: 14px;

            padding: 5px 12px;

            font-size: 8px;

            cursor: pointer;

            white-space: nowrap;

        }



        .filter-button.active {

            background: #258238;

            color: #fff;

        }



        .table-wrap {

            width: 100%;

            overflow-x: auto;

        }



        .task-table {

            width: 100%;

            border-collapse: collapse;

            table-layout: fixed;

        }



        .task-table thead {

            background: #eeeeee;

        }



        .task-table th {

            height: 43px;

            text-align: left;

            padding: 0 10px;

            font-size: 8px;

            font-weight: 500;

            color: #444b43;

            letter-spacing: .3px;

        }



        .task-table th:first-child,

        .task-table td:first-child {

            padding-left: 16px;

            width: 78px;

        }



        .task-table th:nth-child(2) {

            width: 24%;

        }



        .task-table th:nth-child(3) {

            width: 18%;

        }



        .task-table th:nth-child(4) {

            width: 12%;

        }



        .task-table th:nth-child(5) {

            width: 15%;

        }



        .task-table th:last-child,

        .task-table td:last-child {

            width: 86px;

            text-align: center;

            padding-right: 12px;

        }



        .task-table td {

            height: 55px;

            padding: 8px 10px;

            border-bottom: 1px solid var(--border);

            vertical-align: middle;

            font-size: 10px;

            color: #465045;

        }



        .task-id {

            color: #08752b;

            font-size: 10px;

            line-height: 1.25;

            font-weight: 800;

        }



        .task-name {

            font-size: 13px;

            font-weight: 600;

            line-height: 1.35;

            color: #262926;

        }



        .task-name.urgent-name {

            color: #ff252c;

        }



        .task-detail {

            margin-top: 2px;

            font-size: 9px;

            line-height: 1.35;

            color: #667064;

        }



        .location {

            display: flex;

            align-items: flex-start;

            gap: 4px;

            line-height: 1.4;

        }



        .location i {

            margin-top: 2px;

            font-size: 11px;

            flex-shrink: 0;

        }



        .status {

            display: inline-flex;

            align-items: center;

            gap: 5px;

            border-radius: 6px;

            padding: 5px 7px;

            font-size: 8px;

            white-space: nowrap;

        }



        .status::before {

            content: "";

            display: inline-block;

            width: 5px;

            height: 5px;

            border-radius: 50%;

            background: currentColor;

        }



        .status-progress {

            color: #08752b;

            background: #8cf28a;

        }



        .status-pending {

            color: #555b55;

            background: #e9e9e9;

        }



        .status-completed {

            color: #176f2c;

            background: #d6ead8;

        }



        .status-urgent {

            color: #ed222b;

            background: #ffe0e1;

        }



        .detail-button {

            display: inline-block;

            min-width: 61px;

            padding: 4px 8px;

            border: 1px solid #23813a;

            border-radius: 6px;

            background: #fff;

            color: #176e2c;

            text-decoration: none;

            font-size: 9px;

            cursor: pointer;

        }



        .detail-button:hover {

            background: #eef8ef;

        }



        .table-footer {

            height: 43px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 0 12px;

            font-size: 8px;

            color: #444c43;

        }



        .pagination {

            display: flex;

            align-items: center;

            gap: 7px;

        }



        .page-button {

            min-width: 22px;

            height: 22px;

            border: none;

            background: transparent;

            border-radius: 6px;

            color: #424b42;

            font-size: 9px;

            cursor: pointer;

        }



        .page-button.active {

            background: #08752b;

            color: #fff;

        }



        .empty-row {

            text-align: center;

            padding: 25px !important;

            color: #70786f !important;

        }



        @media (max-width: 900px) {

            .content {

                padding-left: 14px;

                padding-right: 14px;

            }



            .stats {

                gap: 7px;

            }



            .stat-card {

                padding-left: 8px;

                padding-right: 8px;

            }



            .filter-bar {

                gap: 8px;

            }



            .task-search {

                width: 42%;

            }

        }
    </style>

    <link rel="stylesheet" href="{{ asset('css/staff-background.css') }}">

</head>



<body>



    @php
        $tasks = $tasks ?? [];
        $jumlahTugasHeader = isset($totalTugas)
            ? (int) $totalTugas
            : (is_countable($tasks) ? count($tasks) : 0);
        $jumlahTerlambatHeader = isset($terlambat)
            ? (int) $terlambat
            : collect($tasks)->where('status', 'Urgent')->count();
    @endphp



    {{-- SIDEBAR PEKERJA - sama dengan Dashboard Pekerja --}}
    <aside class="sidebar">
        <div class="brand">
            <h2>Sihombing Group</h2>
            <p>Dashboard Pekerja</p>
        </div>

        <nav class="menu">
            <a href="{{ route('pekerja.dashboard') }}">
                <i data-lucide="layout-dashboard"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('pekerja.arahan-tugas') }}" class="active">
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
            <div class="topbar-title">Arahan Tugas</div>

            <div class="topbar-right">
                <!-- NOTIFIKASI PEKERJA -->
                <div class="dropdown-wrapper" id="notificationWrapper">
                    <button type="button" class="top-icon" id="notificationButton" aria-label="Buka notifikasi"
                        aria-expanded="false" aria-controls="notificationPanel">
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
                                <button type="button" class="text-action clear-action"
                                    id="clearNotifications">Bersihkan</button>
                            </div>
                        </div>

                        <div class="notification-list" id="notificationList">
                            @if ((int) $jumlahTerlambatHeader > 0)
                                <button type="button" class="notification-item"
                                    data-notification-id="tugas-terlambat-{{ now()->format('Y-m-d') }}-{{ (int) $jumlahTerlambatHeader }}">
                                    <span class="notification-icon urgent-icon">
                                        <i data-lucide="alert-triangle"></i>
                                    </span>
                                    <span class="notification-content">
                                        <strong>Tugas terlambat</strong>
                                        <small>Ada {{ number_format($jumlahTerlambatHeader) }} tugas yang perlu segera
                                            diselesaikan.</small>
                                        <small class="notification-time">Perlu perhatian</small>
                                    </span>
                                    <span class="unread-indicator" aria-label="Belum dibaca"></span>
                                </button>
                            @endif

                            @if ((int) $jumlahTugasHeader > 0)
                                <button type="button" class="notification-item"
                                    data-notification-id="tugas-hari-ini-{{ now()->format('Y-m-d') }}-{{ (int) $jumlahTugasHeader }}">
                                    <span class="notification-icon schedule-icon">
                                        <i data-lucide="clipboard-list"></i>
                                    </span>
                                    <span class="notification-content">
                                        <strong>Tugas ditugaskan</strong>
                                        <small>Anda memiliki {{ number_format($jumlahTugasHeader) }} tugas dalam daftar
                                            arahan.</small>
                                        <small class="notification-time">Daftar tugas Anda</small>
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
                    <button type="button" class="top-icon" id="settingsButton" aria-label="Buka pengaturan"
                        aria-expanded="false" aria-controls="settingsPanel">
                        <i data-lucide="settings"></i>
                    </button>

                    <section class="dropdown-panel settings-panel" id="settingsPanel" aria-label="Pengaturan tampilan"
                        aria-hidden="true">
                        <div class="dropdown-header">
                            <div>
                                <strong>Pengaturan</strong>
                                <small>Sesuaikan tampilan halaman arahan tugas</small>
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
                                <small>Mematikan efek gerak pada halaman</small>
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
            @if (session('success'))
                <div
                    style="margin-top:12px; padding:10px 14px; border-radius:8px; background:#e1f3e3; border:1px solid #08752b; color:#08752b; font-size:11px; font-weight:600;">
                    {{ session('success') }}
                </div>
            @endif



            <div class="stats">

                <div class="stat-card">

                    <div class="stat-top">

                        <i class="fa-regular fa-clipboard stat-icon green"></i>

                        <span class="stat-label green">Active</span>

                    </div>

                    <div class="stat-number">{{ $totalTugas ?? 0 }}</div>

                    <div class="stat-caption">Total Assigned</div>

                </div>



                <div class="stat-card">

                    <div class="stat-top">

                        <i class="fa-solid fa-stopwatch stat-icon orange"></i>

                        <span class="stat-label orange">Action Required</span>

                    </div>

                    <div class="stat-number">{{ $sedangBerjalan ?? 0 }}</div>

                    <div class="stat-caption">In Progress</div>

                </div>



                <div class="stat-card">

                    <div class="stat-top">

                        <i class="fa-solid fa-exclamation stat-icon red"></i>

                        <span class="stat-label red">Urgent</span>

                    </div>

                    <div class="stat-number">{{ $terlambat ?? 0 }}</div>

                    <div class="stat-caption">Overdue Tasks</div>

                </div>



                <div class="stat-card">

                    <div class="stat-top">

                        <i class="fa-regular fa-circle-check stat-icon green"></i>

                        <span class="stat-label green">Done</span>

                    </div>

                    <div class="stat-number">{{ $selesai ?? 0 }}</div>

                    <div class="stat-caption">Completed Today</div>

                </div>

            </div>



            <section class="task-panel">

                <div class="filter-bar">
                    <label class="task-search" for="jenisTugasSearch" aria-label="Cari berdasarkan jenis tugas">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" id="jenisTugasSearch" placeholder="Cari jenis tugas..." autocomplete="off">
                    </label>
                </div>

                <div class="table-wrap">

                    <table class="task-table">

                        <thead>

                            <tr>

                                <th>ID<br>TUGAS</th>

                                <th>NAMA TUGAS</th>

                                <th>LOKASI</th>

                                <th>TANGGAL</th>

                                <th>STATUS</th>

                                <th>AKSI</th>

                            </tr>

                        </thead>



                        <tbody id="taskTableBody">

                            @foreach ($tasks as $task)

                                @php

                                    $statusClass = match ($task['status']) {

                                        'In Progress' => 'status-progress',

                                        'Pending' => 'status-pending',

                                        'Completed' => 'status-completed',

                                        'Urgent' => 'status-urgent',

                                        default => 'status-pending',

                                    };

                                @endphp



                                <tr class="task-row" data-status="{{ $task['status'] }}">

                                    <td>

                                        <div class="task-id">

                                            {{ $task['id'] }}

                                        </div>

                                    </td>



                                    <td>

                                        <div class="task-name {{ $task['status'] === 'Urgent' ? 'urgent-name' : '' }}">

                                            {{ $task['name'] }}

                                        </div>

                                        <div class="task-detail">{{ $task['detail'] }}</div>

                                    </td>



                                    <td>

                                        <div class="location">

                                            <i class="fa-solid fa-location-dot"></i>

                                            <span>{{ $task['location'] }}</span>

                                        </div>

                                    </td>



                                    <td>{{ $task['date'] }}</td>



                                    <td>

                                        <span class="status {{ $statusClass }}">

                                            {{ $task['status'] }}

                                        </span>

                                    </td>



                                    <td>
                                        @if (($task['raw_status'] ?? '') === 'Belum Dimulai')
                                            <form action="{{ route('pekerja.arahan-tugas.start', $task['raw_id']) }}"
                                                method="POST" style="margin:0;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="detail-button"
                                                    style="background:#08752b; color:#fff;">
                                                    Mulai
                                                </button>
                                            </form>
                                        @elseif (($task['raw_status'] ?? '') !== 'Selesai')
                                            <a href="{{ route('pekerja.laporan-pekerjaan') }}" class="detail-button">
                                                Lapor
                                            </a>
                                        @else
                                            <span style="font-size:9px; color:#176f2c; font-weight:600;">Selesai</span>
                                        @endif
                                    </td>



                                </tr>

                            @endforeach



                            <tr id="emptyRow" style="display:none">

                                <td colspan="6" class="empty-row">Tugas tidak ditemukan.</td>

                            </tr>

                        </tbody>

                    </table>

                </div>



                <footer class="table-footer">

                    <span id="taskCount">Showing {{ count($tasks) }} of {{ count($tasks) }} tasks</span>



                    <div class="pagination">

                        <button class="page-button" type="button" aria-label="Halaman sebelumnya"
                            onclick="changePage(-1)">

                            <i class="fa-solid fa-chevron-left"></i>

                        </button>

                        <button class="page-button active" type="button" data-page="1">1</button>

                        <button class="page-button" type="button" data-page="2">2</button>

                        <button class="page-button" type="button" data-page="3">3</button>

                        <button class="page-button" type="button" aria-label="Halaman berikutnya"
                            onclick="changePage(1)">

                            <i class="fa-solid fa-chevron-right"></i>

                        </button>

                    </div>

                </footer>

            </section>

        </section>

    </main>



    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                window.lucide.createIcons();
            }

            const main = document.querySelector('.main');

            // =========================================
            // DROPDOWN NOTIFIKASI DAN PENGATURAN
            // =========================================
            const notificationButton = document.getElementById('notificationButton');
            const notificationPanel = document.getElementById('notificationPanel');
            const settingsButton = document.getElementById('settingsButton');
            const settingsPanel = document.getElementById('settingsPanel');

            function closeDropdowns() {
                if (notificationPanel) {
                    notificationPanel.classList.remove('show');
                    notificationPanel.setAttribute('aria-hidden', 'true');
                }
                if (settingsPanel) {
                    settingsPanel.classList.remove('show');
                    settingsPanel.setAttribute('aria-hidden', 'true');
                }
                if (notificationButton) notificationButton.setAttribute('aria-expanded', 'false');
                if (settingsButton) settingsButton.setAttribute('aria-expanded', 'false');
            }

            if (notificationButton && notificationPanel) {
                notificationButton.addEventListener('click', function (event) {
                    event.stopPropagation();
                    const shouldOpen = !notificationPanel.classList.contains('show');
                    closeDropdowns();
                    if (shouldOpen) {
                        notificationPanel.classList.add('show');
                        notificationPanel.setAttribute('aria-hidden', 'false');
                        notificationButton.setAttribute('aria-expanded', 'true');
                    }
                });
            }

            if (settingsButton && settingsPanel) {
                settingsButton.addEventListener('click', function (event) {
                    event.stopPropagation();
                    const shouldOpen = !settingsPanel.classList.contains('show');
                    closeDropdowns();
                    if (shouldOpen) {
                        settingsPanel.classList.add('show');
                        settingsPanel.setAttribute('aria-hidden', 'false');
                        settingsButton.setAttribute('aria-expanded', 'true');
                    }
                });
            }

            document.addEventListener('click', function (event) {
                if (!event.target.closest('.dropdown-wrapper')) closeDropdowns();
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') closeDropdowns();
            });

            // =========================================
            // NOTIFIKASI PEKERJA
            // Preferensi baca/disembunyikan sama dengan Dashboard Pekerja.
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

                if (notificationDot) notificationDot.style.display = unreadCount > 0 ? 'block' : 'none';
                if (notificationEmpty) notificationEmpty.hidden = visibleCount > 0;
                if (markAllReadButton) markAllReadButton.disabled = unreadCount === 0;
                if (clearNotificationsButton) clearNotificationsButton.disabled = visibleCount === 0;

                if (window.lucide) window.lucide.createIcons();
            }

            notificationItems.forEach(function (item) {
                item.addEventListener('click', function () {
                    const id = item.dataset.notificationId;
                    const readIds = readStoredArray(READ_KEY);
                    if (!readIds.includes(id)) readIds.push(id);
                    storeArray(READ_KEY, readIds);
                    updateNotificationDisplay();
                });
            });

            if (markAllReadButton) {
                markAllReadButton.addEventListener('click', function () {
                    const readIds = readStoredArray(READ_KEY);
                    notificationItems.forEach(function (item) {
                        const id = item.dataset.notificationId;
                        if (!readIds.includes(id)) readIds.push(id);
                    });
                    storeArray(READ_KEY, readIds);
                    updateNotificationDisplay();
                });
            }

            if (clearNotificationsButton) {
                clearNotificationsButton.addEventListener('click', function () {
                    const dismissedIds = readStoredArray(DISMISSED_KEY);
                    notificationItems.forEach(function (item) {
                        const id = item.dataset.notificationId;
                        if (!dismissedIds.includes(id)) dismissedIds.push(id);
                    });
                    storeArray(DISMISSED_KEY, dismissedIds);
                    updateNotificationDisplay();
                });
            }

            updateNotificationDisplay();

            // =========================================
            // PENGATURAN TAMPILAN
            // Preferensi sama dengan Dashboard Pekerja.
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
                if (!main || !compactMode || !reduceMotion) return;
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
                    console.warn('Pengaturan tidak dapat disimpan:', error);
                }
                applySettings(settings);
            }

            applySettings(getSettings());
            if (compactMode) compactMode.addEventListener('change', saveSettings);
            if (reduceMotion) reduceMotion.addEventListener('change', saveSettings);

            if (resetSettingsButton) {
                resetSettingsButton.addEventListener('click', function () {
                    try {
                        localStorage.removeItem(SETTINGS_KEY);
                    } catch (error) {
                        console.warn('Pengaturan tidak dapat direset:', error);
                    }
                    applySettings({});
                });
            }

            // =========================================
            // PENCARIAN KHUSUS KOLOM JENIS / NAMA TUGAS
            // =========================================
            const taskRows = Array.from(document.querySelectorAll('.task-row'));
            const taskSearch = document.getElementById('jenisTugasSearch');
            const emptyRow = document.getElementById('emptyRow');
            const taskCount = document.getElementById('taskCount');

            function filterTasks() {
                const keyword = (taskSearch?.value || '').toLocaleLowerCase('id').trim();
                let visibleCount = 0;

                taskRows.forEach(function (row) {
                    const taskName = (row.querySelector('.task-name')?.textContent || '')
                        .toLocaleLowerCase('id')
                        .trim();
                    const visible = taskName.includes(keyword);
                    row.style.display = visible ? '' : 'none';
                    if (visible) visibleCount++;
                });

                if (emptyRow) emptyRow.style.display = visibleCount === 0 ? '' : 'none';
                if (taskCount) {
                    taskCount.textContent = `Showing ${visibleCount} of ${taskRows.length} tasks`;
                }
            }

            if (taskSearch) taskSearch.addEventListener('input', filterTasks);

            // Nomor halaman dipertahankan seperti tampilan sebelumnya.
            const pageButtons = document.querySelectorAll('.page-button[data-page]');
            let currentPage = 1;

            function setPage(page) {
                currentPage = Math.max(1, Math.min(3, page));
                pageButtons.forEach(function (button) {
                    button.classList.toggle('active', Number(button.dataset.page) === currentPage);
                });
            }

            document.querySelectorAll('.page-button[data-page]').forEach(function (button) {
                button.addEventListener('click', function () {
                    setPage(Number(button.dataset.page));
                });
            });

            const paginationButtons = document.querySelectorAll('.page-button[aria-label]');
            if (paginationButtons.length >= 2) {
                paginationButtons[0].addEventListener('click', function () {
                    setPage(currentPage - 1);
                });
                paginationButtons[paginationButtons.length - 1].addEventListener('click', function () {
                    setPage(currentPage + 1);
                });
            }

            filterTasks();
        });
    </script>



    <script>
        if (window.lucide) lucide.createIcons();
    </script>
</body>



</html>