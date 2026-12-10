<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Perawatan - Sihombing Group</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {

            --green: #086b22;

            --green-dark: #096a24;

            --green-soft: #8cf083;

            --line: #d4ddd4;

            --text: #252a26;

            --muted: #505950;

            --page: #f8f9f8;

        }

        * {

            box-sizing: border-box;

            margin: 0;

            padding: 0;

        }

        html,

        body {

            width: 100%;

            min-height: 100%;

        }

        body {

            font-family: 'Poppins', sans-serif;

            color: var(--text);

            background: var(--page);

            font-size: 12px;

        }

        button,

        input,

        select,

        textarea {

            font: inherit;

        }

        /* HEADER UTAMA — disamakan dengan Data Pohon & Lokasi */
        .topbar {
            position: fixed;
            z-index: 30;
            top: 0;
            left: 195px;
            right: 0;
            height: 62px;
            min-height: 62px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            gap: 20px;
            background: #ffffff;
            border-bottom: 1px solid #e5eae5;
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
            border: 1.5px solid #ffffff;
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
            background: #ffffff;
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
            background: #ffffff;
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
            background: #ffffff;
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
            padding: 12px 14px 24px;
        }

        .main.compact-mode .form-card {
            padding: 14px 14px 22px;
        }

        .main.compact-mode .maintenance-grid {
            gap: 12px;
        }

        .main.reduce-motion *,
        .main.reduce-motion *::before,
        .main.reduce-motion *::after {
            animation: none !important;
            transition: none !important;
        }

        @media (max-width: 480px) {
            .dropdown-panel {
                position: fixed;
                top: 85px;
                right: 12px;
                left: 75px;
                width: auto;
                max-width: 340px;
            }

            .topbar {
                padding: 0 12px;
                gap: 8px;
            }

            .top-brand {
                font-size: 15px;
            }

            .top-right {
                gap: 7px;
            }

            .search-top {
                width: min(180px, 32vw);
            }

            .top-icon {
                width: 34px;
                height: 34px;
            }
        }

        /* SIDEBAR — menggunakan aturan yang sama dengan Kelola Jadwal */
        .sidebar {
            flex: 0 0 195px;
            width: 195px;
            min-width: 195px;
            height: 100vh;
            position: sticky;
            top: 0;
            background: #fff;
            border-right: 1px solid #d9ded9;
            display: flex;
            flex-direction: column;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar .brand {
            height: 83px;
            padding: 25px 22px 0;
            flex-shrink: 0;
            color: #086b22;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .sidebar .brand-name {
            color: #086b22;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            font-weight: 700;
            line-height: normal;
            margin-bottom: 2px;
        }

        .sidebar .brand-subtitle {
            color: #666;
            font-family: 'Poppins', sans-serif;
            font-size: 11px;
            font-weight: 400;
            line-height: normal;
        }

        .sidebar nav.menu {
            padding: 0 10px;
            margin-top: 0;
            flex: 0 0 auto;
        }

        .sidebar .menu-item {
            min-height: 40px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 15px;
            margin-bottom: 5px;
            color: #525852;
            text-decoration: none;
            font-family: 'Poppins', sans-serif;
            font-size: 11.5px;
            font-weight: 400;
            line-height: 1.35;
            border-radius: 0 22px 22px 0;
            transition: .2s;
        }

        .sidebar .menu-item svg {
            width: 16px;
            height: 16px;
            min-width: 16px;
            stroke-width: 1.8;
            flex-shrink: 0;
        }

        .sidebar .menu-item span {
            min-width: 0;
        }

        .sidebar .menu-item:hover {
            background: #eaf8e9;
            color: #08751b;
        }

        .sidebar .menu-item.active {
            background: #8cf083;
            color: #086b22;
            border-left: 3px solid #08751b;
            padding-left: 12px;
        }

        .sidebar .menu-item.active svg {
            color: #086b22;
        }

        .sidebar .menu-item a {
            text-decoration: none;
        }

        .sidebar .sidebar-bottom {
            margin-top: auto;
            padding: 0 10px 16px;
            flex-shrink: 0;
        }

        .sidebar .sidebar-divider {
            height: 1px;
            background: #d9ddd9;
            margin: 0 6px 18px;
        }

        .sidebar .support,
        .sidebar .logout {
            height: 40px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 15px;
            text-decoration: none;
            font-family: 'Poppins', sans-serif;
            font-size: 11.5px;
            font-weight: 400;
            border-radius: 5px;
        }

        .sidebar .support {
            color: #555;
            margin-bottom: 4px;
        }

        .sidebar .logout {
            color: #e32929;
        }

        .sidebar .support svg,
        .sidebar .logout svg {
            width: 16px;
            height: 16px;
            min-width: 16px;
        }

        .main {

            margin-left: 195px;

            padding-top: 70px;

            min-height: 100vh;

        }

        .content {

            padding: 18px 20px 30px 20px;

        }

        .page-header {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 12px;

            margin-bottom: 17px;

        }

        .page-title {

            font-size: 19px;

            line-height: 1.15;

            font-weight: 600;

            letter-spacing: -0.6px;

        }

        /* Samakan ukuran dan warna judul navbar dengan halaman Input Pekerjaan */
        .topbar>.brand-subtitle {
            font-size: 18px;
            line-height: 1.15;
            font-weight: 700;
            letter-spacing: -0.6px;
            color: #086b22;
            margin-left: 4px;
            transform: translateY(1px);
        }

        .page-status {

            display: flex;

            align-items: center;

            gap: 6px;

        }

        .status-badge {

            height: 17px;

            padding: 0 9px;

            border-radius: 12px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            font-size: 8px;

            white-space: nowrap;

        }

        .status-active {

            background: #8cf083;

            color: #176526;

        }

        .status-updated {

            background: #367b3f;

            color: white;

        }

        .maintenance-grid {

            display: grid;

            grid-template-columns: minmax(320px, 360px) minmax(0, 1fr);

            gap: 18px;

            align-items: start;

        }

        .card {

            background: #fff;

            border: 1px solid #cbd5cc;

            border-radius: 9px;

            overflow: hidden;

            box-shadow: 0 2px 4px rgba(20, 40, 20, .035);

        }

        .form-card {

            padding: 17px 16px 27px;

        }

        .card-title {

            display: flex;

            align-items: center;

            gap: 8px;

            font-size: 13px;

            font-weight: 600;

            color: #222824;

            padding-bottom: 12px;

            border-bottom: 1px solid #d6ddd6;

            margin-bottom: 16px;

        }

        .card-title svg {

            width: 15px;

            height: 15px;

            color: #188036;

            stroke-width: 2.2;

        }

        .form-row {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 11px;

        }

        .form-group {

            margin-bottom: 11px;

            min-width: 0;

        }

        .form-label {

            display: block;

            font-size: 9.5px;

            color: #39423b;

            margin-bottom: 4px;

        }

        .form-control {

            display: block;

            width: 100%;

            height: 29px;

            border: 1px solid #cbd4cb;

            border-radius: 6px;

            background: white;

            outline: none;

            padding: 0 10px;

            color: #343b35;

            font-size: 10px;

        }

        .form-control::placeholder {

            color: #778079;

        }

        .form-control:focus {

            border-color: #23853b;

            box-shadow: 0 0 0 2px rgba(35, 133, 59, .08);

        }

        .form-control[readonly] {

            background: #f1f3f1;

            color: #4c554d;

        }

        select.form-control {

            cursor: pointer;

            padding-right: 4px;

        }

        textarea.form-control {

            height: 61px;

            resize: none;

            padding: 8px 10px;

            line-height: 1.45;

        }

        .form-actions {

            display: flex;

            align-items: center;

            gap: 9px;

            margin-top: 20px;

        }

        .btn {

            height: 28px;

            border-radius: 8px;

            padding: 0 13px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 6px;

            font-size: 9px;

            cursor: pointer;

            transition: .2s;

        }

        .btn svg {

            width: 12px;

            height: 12px;

        }

        .btn-save {

            min-width: 82px;

            background: #087126;

            color: #fff;

            border: 1px solid #087126;

            box-shadow: 0 2px 3px #00000012;

        }

        .btn-save:hover {

            background: #075e20;

        }

        .btn-edit {

            min-width: 68px;

            background: #fff;

            color: #086d24;

            border: 1px solid #087126;

        }

        .btn-edit:hover {

            background: #f0faf1;

        }

        .delete-row {

            display: flex;

            justify-content: flex-end;

            margin-top: 5px;

        }

        .btn-delete {

            min-width: 77px;

            background: #fff;

            color: #e32626;

            border: 1px solid #f0d8d8;

        }

        .history-card {

            min-width: 0;

        }

        .history-header {

            height: 52px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 0 16px;

            border-bottom: 1px solid #d5ddd5;

        }

        .history-title {

            display: flex;

            align-items: center;

            gap: 8px;

            font-size: 13px;

            font-weight: 600;

        }

        .history-title svg {

            width: 15px;

            height: 15px;

            color: #188036;

            stroke-width: 2.2;

        }

        .table-wrapper {

            width: 100%;

            overflow-x: auto;

        }

        .history-table {

            width: 100%;

            border-collapse: collapse;

            table-layout: fixed;

        }

        .history-table thead {

            background: #f0f2f0;

        }

        .history-table th {

            height: 43px;

            padding: 0 8px;

            text-align: left;

            font-size: 8px;

            font-weight: 500;

            letter-spacing: .2px;

            color: #4b554c;

            border-bottom: 1px solid #d5ddd5;

        }

        .history-table td {

            height: 49px;

            padding: 7px 8px;

            font-size: 10px;

            line-height: 1.35;

            color: #29302a;

            border-bottom: 1px solid #d5ddd5;

            overflow-wrap: anywhere;

        }

        .history-table tbody tr:last-child td {

            border-bottom: 0;

        }

        .history-table th:nth-child(1),

        .history-table td:nth-child(1) {

            width: 12%;

            padding-left: 30px;

        }

        .history-table th:nth-child(2),

        .history-table td:nth-child(2) {

            width: 15%;

        }

        .history-table th:nth-child(3),

        .history-table td:nth-child(3) {

            width: 18%;

        }

        .history-table th:nth-child(4),

        .history-table td:nth-child(4) {

            width: 16%;

        }

        .history-table th:nth-child(5),

        .history-table td:nth-child(5) {

            width: 17%;

        }

        .history-table th:nth-child(6),

        .history-table td:nth-child(6) {

            width: 22%;

        }

        .tree-name {

            color: #087126 !important;

            font-weight: 700 !important;

        }

        .type-badge {

            display: inline-block;

            border-radius: 12px;

            padding: 4px 7px;

            font-size: 8px;

            line-height: 1.15;

            text-align: center;

        }

        .fertilizer {

            background: #8cf083;

            color: #126323;

        }

        .pruning {

            background: #397e43;

            color: white;

        }

        .pest {

            background: #ffdada;

            color: #b90000;

        }

        .sanitation {

            background: #8cf083;

            color: #126323;

        }

        .history-footer {

            min-height: 42px;

            height: auto;

            border-top: 1px solid #d5ddd5;

            display: flex;

            align-items: center;

            justify-content: flex-end;

            gap: 4px;

            padding: 0 11px;

            background: #fbfcfb;

        }

        .page-button {

            width: 12px;

            height: 13px;

            border: 1px solid #cbd3cb;

            border-radius: 3px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            color: #4b554c;

            background: #fff;

        }

        .page-button svg {

            width: 9px;

            height: 9px;

        }

        @media (min-width: 1200px) {

            .maintenance-grid {

                grid-template-columns: 360px minmax(0, 1fr);

            }

            .content {

                padding-right: 14px;

            }

        }

        @media (max-width: 600px) {

            .history-header {
                gap: 10px;
                padding: 0 12px;
            }

            .history-title {
                font-size: 12px;
                min-width: 0;
            }

            .history-search {
                width: min(220px, 48vw);
                flex-shrink: 0;
            }

        }

        @media (max-width: 420px) {

            .history-header {
                align-items: flex-start;
                flex-direction: column;
                height: auto;
                padding: 12px;
            }

            .history-search {
                width: 100%;
            }

        }

        @media (max-width: 850px) {

            .topbar {

                gap: 22px;

            }

            .top-nav {

                gap: 18px;

            }

            .maintenance-grid {

                grid-template-columns: minmax(250px, 1fr);

            }

            .history-table {

                min-width: 520px;

            }

            .page-header {

                align-items: flex-start;

            }

        }

        @media (max-width: 800px) {

            .sidebar {

                width: 180px;

                min-width: 180px;

            }

            .topbar {

                left: 180px;

            }

            .main {

                margin-left: 180px;

            }

            .topbar-right {

                gap: 10px;

            }

            .search-box {

                width: 170px;

            }

        }

        @media (max-width: 650px) {

            .sidebar {

                width: 170px;

                min-width: 170px;

            }

            .topbar {

                left: 170px;

                padding: 0 12px;

            }

            .main {

                margin-left: 170px;

            }

            .top-nav {

                gap: 13px;

            }

            .top-nav a {

                font-size: 10px;

            }

            .top-nav a:nth-child(3) {

                display: none;

            }

            .topbar-right {

                gap: 8px;

            }

            .search-box {

                width: 100px;

            }

            .content {

                padding: 16px 10px;

            }

            .page-header {

                flex-direction: column;

            }

            .page-title {

                font-size: 21px;

            }

            .form-row {

                grid-template-columns: 1fr 1fr;

            }

        }

        .alert {

            padding: 11px 14px;

            border-radius: 7px;

            margin-bottom: 14px;

            font-size: 11px;

        }

        .alert-success {

            color: #176526;

            background: #e8f8e8;

            border: 1px solid #b7e5b7;

        }

        .alert-error {

            color: #9f2020;

            background: #fff0f0;

            border: 1px solid #f0c4c4;

        }

        .alert-error ul {

            padding-left: 18px;

            margin: 4px 0 0;

        }

        .history-table tbody tr {

            cursor: pointer;

        }

        .history-table tbody tr:hover {

            background: #f4faf4;

        }

        .history-table tbody tr.selected {

            background: #e8f8e8;

            outline: 1px solid #8dd594;

        }

        .table-actions {

            display: flex;

            align-items: center;

            gap: 8px;

        }

        .table-action {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            width: 22px;

            height: 22px;

            background: transparent;

            border: 0;

            cursor: pointer;

            color: #4d574e;

            border-radius: 4px;

        }

        .table-action:hover {

            background: #e9f7e9;

            color: #087126;

        }

        .table-action.delete {

            color: #e32626;

        }

        .table-action svg {

            width: 14px;

            height: 14px;

        }

        .form-help {

            display: block;

            margin-top: 4px;

            color: #6a746b;

            font-size: 9px;

        }

        .empty-row {

            text-align: center;

            color: #6a746b !important;

            padding: 24px 10px !important;

        }

        .history-summary {

            margin-right: auto;

            font-size: 9px;

            color: #626862;

        }

        .page-button {

            min-width: 22px;

            height: 22px;

            text-decoration: none;

        }

        .page-button.disabled {

            opacity: .4;

            pointer-events: none;

        }

        @media (max-width: 1100px) {

            .maintenance-grid {

                grid-template-columns: minmax(300px, 360px) minmax(0, 1fr);

            }

        }

        /* Sidebar tetap 195px pada ukuran tablet lebar, seperti Kelola Jadwal */
        @media (min-width: 721px) and (max-width: 800px) {
            .sidebar {
                width: 195px;
                min-width: 195px;
                flex-basis: 195px;
            }

            .topbar {
                left: 195px;
            }

            .main {
                margin-left: 195px;
            }
        }

        /* Breakpoint sidebar mengikuti Kelola Jadwal */
        @media (max-width: 720px) {
            .sidebar {
                width: 65px;
                min-width: 65px;
                flex-basis: 65px;
            }

            .sidebar .brand {
                height: 90px;
                padding: 20px 0;
                text-align: center;
            }

            .sidebar .brand-name {
                font-size: 9px;
                overflow: hidden;
            }

            .sidebar .brand-subtitle,
            .sidebar .menu-item span,
            .sidebar .support span,
            .sidebar .logout span {
                display: none;
            }

            .sidebar .menu-item,
            .sidebar .support,
            .sidebar .logout {
                justify-content: center;
                padding: 0;
                border-radius: 8px;
            }

            .sidebar .menu-item.active {
                padding-left: 0;
            }

            .topbar {
                left: 65px;
            }

            .main {
                margin-left: 65px;
            }
        }

        /* ================================================
           FIX LAYOUT: halaman tidak ikut bergeser/scroll
           Sidebar dan topbar tetap, konten pas di viewport
        ================================================ */
        html,
        body {
            width: 100%;
            height: 100%;
            min-height: 0;
            margin: 0;
            overflow: hidden !important;
        }

        body {
            position: relative;
        }

        .sidebar {
            position: fixed !important;
            top: 0;
            left: 0;
            z-index: 20;
            width: 195px;
            min-width: 195px;
            height: 100vh;
            max-height: 100vh;
            overflow: hidden;
        }

        /* Posisi dan ukuran header diatur pada .topbar di bagian awal CSS.
           Aturan media query di bawah hanya mengubah posisi kiri pada layar kecil. */

        .main {
            display: flex;
            flex-direction: column;
            margin-left: 195px !important;
            padding-top: 70px !important;
            width: calc(100% - 195px);
            height: 100vh;
            min-height: 0 !important;
            max-height: 100vh;
            overflow: hidden !important;
        }

        .content {
            flex: 1 1 auto;
            width: 100%;
            min-height: 0;
            height: auto;
            overflow: hidden !important;
        }

        @media (min-width: 721px) and (max-width: 800px) {
            .sidebar {
                width: 195px;
                min-width: 195px;
            }

            .topbar {
                left: 195px;
            }

            .main {
                margin-left: 195px !important;
                width: calc(100% - 195px);
            }
        }

        @media (max-width: 720px) {
            .sidebar {
                width: 65px;
                min-width: 65px;
            }

            .topbar {
                left: 65px;
            }

            .main {
                margin-left: 65px !important;
                width: calc(100% - 65px);
            }
        }
    </style>

    <link rel="stylesheet" href="{{ asset('css/staff-background.css') }}">

</head>

<body>

    <header class="topbar">
        <div class="top-brand">Kelola Perawatan</div>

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
                            <button type="button" class="notification-item" data-notification-id="{{ $notification->id }}"
                                data-read="{{ $notification->read_at ? 'true' : 'false' }}">
                                <span class="notification-symbol">
                                    <i data-lucide="clipboard-list"></i>
                                </span>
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
                                <i data-lucide="bell-off"></i><br>
                                Belum ada notifikasi terbaru.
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
                            <i data-lucide="rotate-ccw"></i>
                            Reset pengaturan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-name">Sihombing Group</div>
            <div class="brand-subtitle">Kelola Perawatan</div>
        </div>

        <nav class="menu">
            @if (auth()->check() && auth()->user()->role === 'staf')
                <a href="{{ route('pemilik.dashboard') }}"
                    class="menu-item {{ request()->routeIs('pemilik.dashboard') ? 'active' : '' }}">
                    <i data-lucide="grid-2x2"></i><span>Dashboard</span>
                </a>
                <a href="{{ route('pemilik.pohon-lokasi') }}"
                    class="menu-item {{ request()->routeIs('pemilik.pohon-lokasi') ? 'active' : '' }}">
                    <i data-lucide="map"></i><span>Data Pohon &amp; Lokasi</span>
                </a>
                <a href="{{ route('pemilik.input-pekerjaan') }}"
                    class="menu-item {{ request()->routeIs('pemilik.input-pekerjaan') ? 'active' : '' }}">
                    <i data-lucide="tractor"></i><span>Input Pekerjaan</span>
                </a>
                <a href="{{ route('pemilik.perawatan') }}"
                    class="menu-item {{ request()->routeIs('pemilik.perawatan') ? 'active' : '' }}">
                    <i data-lucide="archive"></i><span>Kelola Perawatan</span>
                </a>
                <a href="{{ route('pemilik.jadwal') }}"
                    class="menu-item {{ request()->routeIs('pemilik.jadwal') ? 'active' : '' }}">
                    <i data-lucide="calendar-days"></i><span>Kelola Jadwal</span>
                </a>
                <a href="{{ route('pemilik.verifikasi-laporan') }}"
                    class="menu-item {{ request()->routeIs('pemilik.verifikasi-laporan*') ? 'active' : '' }}">
                    <i data-lucide="clipboard-check"></i><span>Verifikasi Laporan</span>
                </a>
                <a href="{{ route('staf.penjualan') }}"
                    class="menu-item {{ request()->routeIs('staf.penjualan*') ? 'active' : '' }}">
                    <i data-lucide="chart-no-axes-combined"></i><span>Laporan Penjualan</span>
                </a>
                <a href="{{ route('staf.hasil-penjualan') }}"
                    class="menu-item {{ request()->routeIs('staf.hasil-penjualan') ? 'active' : '' }}">
                    <i data-lucide="factory"></i><span>Hasil Penjualan ke Pabrik</span>
                </a>
            @elseif (auth()->check() && auth()->user()->role === 'pemilik')
                <a href="{{ route('pemilik.keuangan') }}"
                    class="menu-item {{ request()->routeIs('pemilik.keuangan') ? 'active' : '' }}">
                    <i data-lucide="chart-no-axes-combined"></i><span>Laporan Penjualan</span>
                </a>
            @endif
        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-divider"></div>
            <a href="#" class="support" onclick="alert('Silakan hubungi administrator untuk bantuan.'); return false;">
                <i data-lucide="circle-help"></i><span>Support</span>
            </a>
            <a href="{{ route('logout') }}" class="logout"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i data-lucide="log-out"></i><span>Logout</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </div>
    </aside>

    <main class="main">

        <section class="content">

            @if (session('success'))

                <div class="alert alert-success" role="status">{{ session('success') }}</div>

            @endif

            @if ($errors->any())

                <div class="alert alert-error" role="alert">

                    <strong>Data belum bisa disimpan.</strong>

                    <ul>@foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>@endforeach

                    </ul>

                </div>

            @endif

            <div class="maintenance-grid">

                <section class="card form-card">

                    <h2 class="card-title"><i data-lucide="list-checks"></i><span>Form Perawatan</span></h2>

                    <form id="maintenance-form" method="POST" action="{{ route('pemilik.perawatan.store') }}"
                        data-store-url="{{ route('pemilik.perawatan.store') }}"
                        data-update-base="{{ url('/dashboard/pemilik/kelola-perawatan') }}">

                        @csrf

                        <input type="hidden" id="http-method">

                        <input type="hidden" id="selected-maintenance-id">

                        <div class="form-row">

                            <div class="form-group">

                                <label class="form-label" for="maintenance-code">ID Perawatan</label>

                                <input class="form-control" id="maintenance-code" name="maintenance_code" type="text"
                                    value="{{ old('maintenance_code', $nextMaintenanceCode) }}" readonly required>

                            </div>

                            <div class="form-group">

                                <label class="form-label" for="maintenance-date">Tanggal Perawatan</label>

                                <input class="form-control" id="maintenance-date" name="maintenance_date" type="date"
                                    value="{{ old('maintenance_date') }}" required>

                            </div>

                        </div>

                        <div class="form-group">

                            <label class="form-label" for="maintenance-type">Jenis Perawatan</label>

                            <select class="form-control" id="maintenance-type" name="maintenance_type" required>

                                <option value="">Pilih jenis perawatan</option>

                                @foreach (['Pemupukan NPK', 'Pruning', 'Pest Control', 'Sanitation'] as $type)

                                    <option value="{{ $type }}" @selected(old('maintenance_type') === $type)>{{ $type }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="form-row">

                            <div class="form-group">

                                <label class="form-label" for="tree-id">Pilih Pohon</label>

                                <select class="form-control" id="tree-id" name="tree_id" required>

                                    <option value="">Pilih pohon</option>

                                    @foreach ($trees as $tree)

                                        <option value="{{ $tree->id }}" @selected((string) old('tree_id') === (string) $tree->id)>

                                            {{ $tree->tree_code }}{{ $tree->block ? ' — ' . $tree->block->name : '' }}

                                        </option>

                                    @endforeach

                                </select>

                                @if ($trees->isEmpty()) <small class="form-help">Belum ada data pohon. Tambahkan

                                terlebih dahulu di Data Pohon &amp; Lokasi.</small> @endif

                            </div>

                            <div class="form-group">

                                <label class="form-label" for="worker-id">Pilih Pekerja</label>

                                <select class="form-control" id="worker-id" name="worker_id" required>

                                    <option value="">Pilih pekerja</option>

                                    @foreach ($workers as $worker)

                                        <option value="{{ $worker->id }}" @selected((string) old('worker_id') === (string) $worker->id)>{{ $worker->name }}</option>

                                    @endforeach

                                </select>

                                @if ($workers->isEmpty()) <small class="form-help">Belum ada akun dengan role pekerja di

                                tabel users.</small> @endif

                            </div>

                        </div>

                        <div class="form-group">

                            <label class="form-label" for="maintenance-notes">Keterangan</label>

                            <textarea class="form-control" id="maintenance-notes" name="notes" maxlength="3000"
                                placeholder="Tambahkan catatan perawatan detail di sini...">{{ old('notes') }}</textarea>

                        </div>

                        <div class="form-actions">

                            <button type="submit" class="btn btn-save" id="save-button"><i data-lucide="save"></i><span
                                    id="save-label">Simpan</span></button>

                            <button type="button" class="btn btn-edit" id="edit-button"><i
                                    data-lucide="pencil"></i>Edit</button>

                        </div>

                        <div class="delete-row">

                            <button type="button" class="btn btn-delete" id="delete-button"><i
                                    data-lucide="trash-2"></i>Hapus</button>

                        </div>

                    </form>

                    <form id="delete-form" method="POST" action="" style="display:none;">

                        @csrf

                        @method('DELETE')

                    </form>

                </section>

                <section class="card history-card">

                    <div class="history-header">

                        <h2 class="history-title"><i data-lucide="history"></i><span>History Perawatan</span></h2>

                        <label class="search-top history-search" for="maintenance-search">
                            <i data-lucide="search"></i>
                            <input type="search" id="maintenance-search" placeholder="Cari history perawatan..."
                                aria-label="Cari history perawatan">
                        </label>

                    </div>

                    <div class="table-wrapper">

                        <table class="history-table" id="maintenance-table">

                            <thead>

                                <tr>

                                    <th>ID</th>

                                    <th>POHON</th>

                                    <th>JENIS</th>

                                    <th>TANGGAL</th>

                                    <th>PEKERJA</th>

                                    <th>AKSI</th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse ($maintenances as $maintenance)

                                    @php

                                        $typeClass = match ($maintenance->maintenance_type) {

                                            'Pemupukan NPK' => 'fertilizer',

                                            'Pruning' => 'pruning',

                                            'Pest Control' => 'pest',

                                            default => 'sanitation',

                                        };

                                    @endphp

                                    <tr tabindex="0" role="button"
                                        aria-label="Pilih perawatan {{ $maintenance->maintenance_code }}"
                                        data-maintenance-id="{{ $maintenance->id }}"
                                        data-code="{{ $maintenance->maintenance_code }}"
                                        data-date="{{ $maintenance->maintenance_date->format('Y-m-d') }}"
                                        data-type="{{ $maintenance->maintenance_type }}"
                                        data-tree-id="{{ $maintenance->tree_id }}"
                                        data-worker-id="{{ $maintenance->worker_id }}"
                                        data-notes="{{ $maintenance->notes ?? '' }}" onclick="selectMaintenance(this)"
                                        onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();selectMaintenance(this);}">

                                        <td>{{ $maintenance->maintenance_code }}</td>

                                        <td class="tree-name">{{ $maintenance->tree->tree_code ?? 'Pohon dihapus' }}</td>

                                        <td><span
                                                class="type-badge {{ $typeClass }}">{{ $maintenance->maintenance_type }}</span>

                                        </td>

                                        <td>{{ $maintenance->maintenance_date->format('d M Y') }}</td>

                                        <td>{{ $maintenance->worker->name ?? 'Pekerja tidak tersedia' }}</td>

                                        <td>

                                            <div class="table-actions">

                                                <button type="button" class="table-action" title="Edit perawatan"
                                                    onclick="event.stopPropagation();selectMaintenance(this.closest('tr'));prepareEdit();"><i
                                                        data-lucide="pencil"></i></button>

                                                <button type="button" class="table-action delete" title="Hapus perawatan"
                                                    onclick="event.stopPropagation();selectMaintenance(this.closest('tr'));deleteSelectedMaintenance();"><i
                                                        data-lucide="trash-2"></i></button>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="6" class="empty-row">Belum ada riwayat perawatan. Isi formulir di

                                            sebelah kiri untuk menambahkan data.</td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <div class="history-footer">

                        <div class="history-summary">Menampilkan {{ $maintenances->count() }} dari

                            {{ $maintenances->total() }} data

                        </div>

                        @if ($maintenances->previousPageUrl())

                            <a class="page-button" href="{{ $maintenances->previousPageUrl() }}"
                                aria-label="Halaman sebelumnya"><i data-lucide="chevron-left"></i></a>

                        @else

                            <span class="page-button disabled" aria-hidden="true"><i data-lucide="chevron-left"></i></span>

                        @endif

                        <span class="page-button" style="width:auto;padding:0 6px;">{{ $maintenances->currentPage() }} /

                            {{ max(1, $maintenances->lastPage()) }}</span>

                        @if ($maintenances->nextPageUrl())

                            <a class="page-button" href="{{ $maintenances->nextPageUrl() }}"
                                aria-label="Halaman berikutnya"><i data-lucide="chevron-right"></i></a>

                        @else

                            <span class="page-button disabled" aria-hidden="true"><i data-lucide="chevron-right"></i></span>

                        @endif

                    </div>

                </section>

            </div>

        </section>

    </main>

    <script>

        // ==============================================
        // DROPDOWN NOTIFIKASI DAN PENGATURAN HEADER
        // ==============================================
        document.addEventListener('DOMContentLoaded', function () {
            const notificationButton = document.getElementById('notificationButton');
            const notificationPanel = document.getElementById('notificationPanel');
            const settingsButton = document.getElementById('settingsButton');
            const settingsPanel = document.getElementById('settingsPanel');
            const notificationDot = document.getElementById('notificationDot');
            const markAllRead = document.getElementById('markAllRead');
            const notificationItems = Array.from(document.querySelectorAll('[data-notification-id]'));
            const mainArea = document.querySelector('.main');

            if (notificationButton && notificationPanel && settingsButton && settingsPanel) {
                function closeHeaderPanels() {
                    notificationPanel.classList.remove('show');
                    settingsPanel.classList.remove('show');
                    notificationButton.setAttribute('aria-expanded', 'false');
                    settingsButton.setAttribute('aria-expanded', 'false');
                }

                notificationButton.addEventListener('click', function (event) {
                    event.stopPropagation();
                    const wasOpen = notificationPanel.classList.contains('show');
                    closeHeaderPanels();
                    if (!wasOpen) {
                        notificationPanel.classList.add('show');
                        notificationButton.setAttribute('aria-expanded', 'true');
                    }
                });

                settingsButton.addEventListener('click', function (event) {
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
            }

            // Status baca disimpan di browser. Untuk lintas perangkat,
            // status baca perlu dihubungkan ke endpoint/database Laravel.
            const READ_KEY = 'kebunsawit_perawatan_read_notifications';

            function getReadIds() {
                try {
                    const value = JSON.parse(localStorage.getItem(READ_KEY) || '[]');
                    return Array.isArray(value) ? value.map(String) : [];
                } catch (error) {
                    return [];
                }
            }

            function updateNotificationReadState() {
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

                if (notificationDot) {
                    notificationDot.style.display = unreadCount > 0 ? 'block' : 'none';
                }
                if (markAllRead) markAllRead.disabled = unreadCount === 0;
            }

            notificationItems.forEach(function (item) {
                item.addEventListener('click', function () {
                    const id = String(item.dataset.notificationId);
                    const savedIds = getReadIds();
                    if (!savedIds.includes(id)) savedIds.push(id);
                    try {
                        localStorage.setItem(READ_KEY, JSON.stringify(savedIds));
                    } catch (error) {
                        console.warn('Status baca tidak dapat disimpan:', error);
                    }
                    updateNotificationReadState();
                });
            });

            if (markAllRead) {
                markAllRead.addEventListener('click', function () {
                    const allIds = notificationItems.map(item => String(item.dataset.notificationId));
                    try {
                        localStorage.setItem(READ_KEY, JSON.stringify(allIds));
                    } catch (error) {
                        console.warn('Status baca tidak dapat disimpan:', error);
                    }
                    updateNotificationReadState();
                });
            }
            updateNotificationReadState();

            // Pengaturan tampilan tersimpan pada browser perangkat ini.
            const SETTINGS_KEY = 'kebunsawit_perawatan_settings';
            const compactMode = document.getElementById('compactMode');
            const reduceMotion = document.getElementById('reduceMotion');
            const resetSettings = document.getElementById('resetSettings');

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

            if (resetSettings) {
                resetSettings.addEventListener('click', function () {
                    try {
                        localStorage.removeItem(SETTINGS_KEY);
                    } catch (error) {
                        console.warn('Pengaturan tidak dapat direset:', error);
                    }
                    applySettings({});
                });
            }
        });

        lucide.createIcons();

        const maintenanceForm = document.getElementById('maintenance-form');

        const methodField = document.getElementById('http-method');

        const selectedIdField = document.getElementById('selected-maintenance-id');

        const codeField = document.getElementById('maintenance-code');

        const dateField = document.getElementById('maintenance-date');

        const typeField = document.getElementById('maintenance-type');

        const treeField = document.getElementById('tree-id');

        const workerField = document.getElementById('worker-id');

        const notesField = document.getElementById('maintenance-notes');

        const saveLabel = document.getElementById('save-label');

        const storeUrl = maintenanceForm.dataset.storeUrl;

        const updateBase = maintenanceForm.dataset.updateBase;

        let selectedRow = null;

        let selectedMaintenanceId = null;

        let editMode = false;

        function selectMaintenance(row) {

            if (!row || !row.dataset.maintenanceId) return;

            document.querySelectorAll('#maintenance-table tbody tr.selected').forEach(item => item.classList.remove('selected'));

            row.classList.add('selected');

            selectedRow = row;

            selectedMaintenanceId = row.dataset.maintenanceId;

            selectedIdField.value = selectedMaintenanceId;

        }

        function prepareEdit() {

            if (!selectedRow || !selectedMaintenanceId) {

                alert('Pilih satu baris pada History Perawatan terlebih dahulu.');

                return;

            }

            codeField.value = selectedRow.dataset.code || '';

            dateField.value = selectedRow.dataset.date || '';

            typeField.value = selectedRow.dataset.type || '';

            treeField.value = selectedRow.dataset.treeId || '';

            workerField.value = selectedRow.dataset.workerId || '';

            notesField.value = selectedRow.dataset.notes || '';

            maintenanceForm.action = updateBase + '/' + encodeURIComponent(selectedMaintenanceId);

            methodField.name = '_method';

            methodField.value = 'PUT';

            editMode = true;

            saveLabel.textContent = 'Simpan Perubahan';

            document.getElementById('save-button').title = 'Simpan perubahan perawatan terpilih';

            dateField.focus();

        }

        document.getElementById('edit-button').addEventListener('click', prepareEdit);

        document.getElementById('delete-button').addEventListener('click', deleteSelectedMaintenance);

        function deleteSelectedMaintenance() {

            if (!selectedMaintenanceId || !selectedRow) {

                alert('Pilih satu riwayat perawatan yang ingin dihapus.');

                return;

            }

            const code = selectedRow.dataset.code || 'perawatan ini';

            if (!confirm('Yakin ingin menghapus ' + code + '? Data yang dihapus tidak dapat dipulihkan.')) return;

            const deleteForm = document.getElementById('delete-form');

            deleteForm.action = updateBase + '/' + encodeURIComponent(selectedMaintenanceId);

            deleteForm.submit();

        }

        document.getElementById('maintenance-search').addEventListener('input', function () {

            const filter = this.value.toLocaleLowerCase();

            document.querySelectorAll('#maintenance-table tbody tr[data-maintenance-id]').forEach(row => {

                row.style.display = row.textContent.toLocaleLowerCase().includes(filter) ? '' : 'none';

            });

        });

    </script>

</body>

</html>