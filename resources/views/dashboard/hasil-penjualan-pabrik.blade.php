<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Hasil Penjualan ke Pabrik - Sihombing Group</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f7f9f7;
            color: #263128;
            font-size: 13px
        }

        :root {
            --green: #08752a;
            --border: #d6e0d5;
            --muted: #687168
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 212px;
            height: 100vh;
            background: #fff;
            border-right: 1px solid #d9ded9;
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto
        }

        .brand {
            padding: 29px 23px 20px
        }

        .brand strong {
            display: block;
            color: #08752a;
            font-size: 14px;
            margin-bottom: 4px
        }

        .brand span {
            font-size: 13px;
            color: #5b655e
        }

        .nav {
            padding: 0 9px;
            display: flex;
            flex-direction: column;
            gap: 5px
        }

        .nav a {
            min-height: 43px;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 8px 17px;
            color: #505b52;
            text-decoration: none;
            border-radius: 0 25px 25px 0;
            font-size: 14px;
            line-height: 1.3;
            transition: background .15s
        }

        .nav a svg {
            width: 19px;
            height: 19px;
            flex: 0 0 19px;
            stroke-width: 1.8
        }

        .nav a:hover {
            background: #eff8ee;
            color: #08752a
        }

        .nav a.active {
            background: #8cf083;
            color: #12672a;
            border-left: 3px solid #087b24;
            padding-left: 14px
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 20px 16px 13px
        }

        .sidebar-divider {
            height: 1px;
            background: #d9ded9;
            margin-bottom: 20px
        }

        .sidebar-bottom a {
            display: flex;
            align-items: center;
            gap: 14px;
            min-height: 42px;
            padding: 8px 12px;
            text-decoration: none;
            font-size: 14px;
            color: #505b52
        }

        .sidebar-bottom a svg {
            width: 19px;
            height: 19px
        }

        .sidebar-bottom .logout {
            color: #e32929
        }

        .main {
            margin-left: 212px;
            padding: 24px 22px 38px;
            min-height: 100vh
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 24px
        }

        .topbar h1 {
            font-size: 19px;
            color: #08752a
        }

        .top-user {
            font-size: 12px;
            color: #667066
        }

        .page-description {
            color: #6b746b;
            font-size: 12px;
            margin-top: 6px;
            line-height: 1.5
        }

        .month-select {
            height: 32px;
            border: 1px solid #ced9cc;
            border-radius: 6px;
            background: #fff;
            padding: 0 9px;
            font-size: 11px;
            max-width: 100%
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 32px;
            padding: 0 13px;
            border: 0;
            border-radius: 6px;
            background: #08752a;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer
        }

        .btn svg {
            width: 14px;
            height: 14px
        }

        .filter-form {
            display: flex;
            align-items: center;
            gap: 8px
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 22px
        }

        .summary-card {
            background: #fff;
            border: 1px solid #e0e7df;
            border-top: 3px solid #08752a;
            border-radius: 9px;
            padding: 16px;
            min-height: 118px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, .035)
        }

        .summary-card:nth-child(2) {
            border-top-color: #699b54
        }

        .summary-card:nth-child(3) {
            border-top-color: #2c8034
        }

        .summary-label {
            font-size: 11px;
            color: #687168;
            margin-bottom: 10px
        }

        .summary-value {
            font-size: 22px;
            font-weight: 700;
            color: #223629;
            overflow-wrap: anywhere
        }

        .summary-value small {
            font-size: 12px;
            font-weight: 600
        }

        .summary-note {
            font-size: 10px;
            color: #687168;
            margin-top: 6px
        }

        .panel {
            background: #fff;
            border: 1px solid #d7e1d5;
            border-radius: 9px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, .03)
        }

        .panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            background: #f0f3f0;
            border-bottom: 1px solid #d7e1d5
        }

        .panel-head h2 {
            font-size: 14px
        }

        .table-wrap {
            overflow-x: auto
        }

        table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse
        }

        thead {
            background: #e4e6e4
        }

        th {
            font-size: 8px;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #495149;
            text-align: left;
            padding: 11px 9px;
            white-space: nowrap
        }

        td {
            border-top: 1px solid #e1e7df;
            padding: 12px 9px;
            font-size: 10px;
            line-height: 1.45
        }

        tbody tr:hover {
            background: #fbfdfb
        }

        .money {
            color: #08752a;
            font-weight: 700;
            white-space: nowrap
        }

        .status {
            display: inline-block;
            border-radius: 20px;
            padding: 4px 8px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap
        }

        .status.paid {
            background: #dff6df;
            color: #176a23
        }

        .status.pending {
            background: #fff0d6;
            color: #8b6116
        }

        .status.partial {
            background: #e7e9ff;
            color: #424c99
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #6b746b
        }

        .table-footer {
            padding: 10px 15px;
            background: #f3f5f3;
            border-top: 1px solid #d7e1d5;
            color: #687168;
            font-size: 10px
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

        @media(max-width:950px) {
            .summary {
                grid-template-columns: 1fr 1fr
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column
            }
        }

        @media(max-width:760px) {
            .sidebar {
                width: 70px
            }

            .brand {
                padding: 21px 5px;
                text-align: center
            }

            .brand strong {
                font-size: 9px;
                overflow-wrap: anywhere
            }

            .brand span,
            .nav a span,
            .sidebar-bottom a span {
                display: none
            }

            .nav {
                padding: 0 5px
            }

            .nav a {
                justify-content: center;
                padding: 0;
                min-height: 43px
            }

            .nav a.active {
                padding-left: 0;
                border-left: 0
            }

            .sidebar-bottom {
                padding: 15px 5px
            }

            .sidebar-bottom a {
                justify-content: center;
                padding: 0
            }

            .main {
                margin-left: 70px;
                padding: 15px 12px
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column
            }
        }

        @media(max-width:560px) {
            .summary {
                grid-template-columns: 1fr
            }

            .panel-head {
                align-items: flex-start;
                flex-direction: column
            }

            .filter-form {
                width: 100%
            }

            .month-select {
                flex: 1
            }
        }

        /* SIDEBAR — disamakan dengan Kelola Perawatan */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            flex: 0 0 195px;
            width: 195px;
            min-width: 195px;
            height: 100vh;
            max-height: 100vh;
            background: #fff;
            border-right: 1px solid #d9ded9;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar .brand {
            height: 83px;
            padding: 25px 22px 0;
            flex: 0 0 83px;
            color: #086b22;
            font-family: 'Poppins', sans-serif;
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
            width: 100%;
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
            flex: 0 0 16px;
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

        .sidebar .sidebar-bottom {
            margin-top: auto;
            padding: 0 10px 16px;
            flex: 0 0 auto;
            background: #fff;
        }

        .sidebar .sidebar-divider {
            height: 1px;
            background: #d9ddd9;
            margin: 0 6px 18px;
        }

        .sidebar .support,
        .sidebar .logout {
            height: 40px;
            min-height: 40px;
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
            flex: 0 0 16px;
        }

        /* Konten dimulai tepat setelah sidebar 195 px */
        .main {
            margin-left: 195px;
            min-width: 0;
        }

        @media (max-width: 720px) {
            .sidebar {
                width: 65px;
                min-width: 65px;
                flex-basis: 65px;
            }

            .sidebar .brand {
                height: 90px;
                flex-basis: 90px;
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

            .main {
                margin-left: 65px;
                padding-left: 12px;
                padding-right: 12px;
            }
        }

        /* HEADER HALAMAN — diseragamkan dengan halaman dashboard lainnya */
        .main {
            padding: 0 22px 38px;
        }

        .topbar {
            width: calc(100% + 44px);
            height: 55px;
            min-height: 55px;
            margin: 0 -22px 18px;
            padding: 0 28px;
            font-family: 'Poppins', sans-serif;
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            background: #fff;
            border-bottom: 1px solid #d9ded9;
            box-sizing: border-box;
        }

        .topbar h1 {
            margin: 0;
            color: #08752a;
            font-family: 'Poppins', sans-serif;
            font-size: 22px;
            font-weight: 700;
            line-height: 1.2;
        }

        .top-user {
            color: #667066;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            font-weight: 400;
            white-space: nowrap;
        }

        .page-description {
            margin: 0 0 22px;
            color: #6b746b;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            line-height: 1.5;
        }

        @media (max-width: 950px) {
            .topbar {
                align-items: center;
                flex-direction: row;
            }
        }

        @media (max-width: 560px) {
            .main {
                padding: 0 12px 24px;
            }

            .topbar {
                width: calc(100% + 24px);
                height: 55px;
                min-height: 55px;
                margin: 0 -12px 16px;
                padding: 0 16px;
                align-items: center;
                flex-direction: row;
            }

            .topbar h1 {
                font-size: 17px;
            }

            .top-user {
                font-size: 10px;
            }
        }


        /* Wrapper mengikuti tinggi konten agar tabel tetap bisa digulir. */
        .app {
            height: auto;
            min-height: 100vh;
            overflow: visible;
        }

        /* HEADER UTAMA — disamakan dengan Kelola Perawatan dan Kelola Jadwal */
        .topbar {
            position: fixed;
            z-index: 300;
            top: 0;
            left: 195px;
            right: 0;
            width: auto;
            height: 62px;
            min-height: 62px;
            margin: 0;
            padding: 0 28px;
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            background: #fff;
            border-bottom: 1px solid #e5eae5;
            box-sizing: border-box;
        }

        .top-brand {
            min-width: 0;
            margin: 0;
            color: #117232;
            font-family: 'Poppins', sans-serif;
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
            height: 38px;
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
            border: 0;
            outline: 0;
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

        .main.compact-mode .summary {
            gap: 10px;
            margin-bottom: 14px;
        }

        .main.compact-mode .summary-card {
            padding: 12px;
            min-height: 100px;
        }

        .main.compact-mode .panel-head {
            padding-top: 11px;
            padding-bottom: 11px;
        }

        .main.reduce-motion *,
        .main.reduce-motion *::before,
        .main.reduce-motion *::after {
            animation: none !important;
            transition: none !important;
        }

        /* Header desktop tetap sejajar dengan halaman Kelola Jadwal */
        .main {
            width: calc(100% - 195px);
            margin-left: 195px;
            padding: 80px 22px 38px;
            min-width: 0;
        }

        .page-description {
            margin-top: 0;
        }

        @media (max-width: 720px) {
            .topbar {
                left: 65px;
                padding: 0 12px;
                gap: 8px;
            }

            .top-brand {
                font-size: 15px;
                transform: none;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .top-right {
                gap: 7px;
            }

            .search-top {
                width: min(175px, 31vw);
                height: 34px;
                padding: 0 9px;
            }

            .search-top input {
                font-size: 9px;
            }

            .top-icon {
                width: 34px;
                height: 34px;
            }

            .main {
                width: calc(100% - 65px);
                margin-left: 65px;
                padding: 72px 12px 24px;
            }

            .dropdown-panel {
                position: fixed;
                top: 74px;
                right: 12px;
                left: 75px;
                width: auto;
                max-width: 340px;
            }
        }

        @media (max-width: 560px) {
            .topbar {
                height: 55px;
                min-height: 55px;
            }

            .top-brand {
                font-size: 13px;
                max-width: 34vw;
            }

            .search-top {
                width: min(145px, 29vw);
            }

            .top-right {
                gap: 5px;
            }

            .main {
                padding-top: 70px;
            }
        }
    </style>

    <link rel="stylesheet" href="{{ asset('css/staff-background.css') }}">

</head>

<body>
    <div class="app">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-name">Sihombing Group</div>
                <div class="brand-subtitle">Hasil Penjualan ke Pabrik</div>
            </div>
            <nav class="menu">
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
            </nav>
            <div class="sidebar-bottom">
                <div class="sidebar-divider"></div>
                <a href="#" class="support"
                    onclick="alert('Silakan hubungi administrator untuk bantuan.'); return false;">
                    <i data-lucide="circle-help"></i><span>Support</span>
                </a>
                <a href="{{ route('logout') }}" class="logout"
                    onclick="event.preventDefault(); document.getElementById('logout-result-form').submit();">
                    <i data-lucide="log-out"></i><span>Logout</span>
                </a>
                <form id="logout-result-form" action="{{ route('logout') }}" method="POST" hidden>@csrf</form>
            </div>
        </aside>
        <main class="main">
            <header class="topbar">
                <div class="top-brand">Hasil Penjualan ke Pabrik</div>
                @php
                    $headerNotifications = collect();
                    $headerUnreadCount = 0;
                    if (auth()->check() && \Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                        $headerNotifications = auth()->user()->notifications()->latest()->take(5)->get();
                        $headerUnreadCount = auth()->user()->unreadNotifications()->count();
                    }
                @endphp
                <div class="top-right">
                    <label class="search-top" for="salesResultSearch">
                        <i data-lucide="search"></i>
                        <input type="search" id="salesResultSearch" placeholder="Cari hasil penjualan..."
                            aria-label="Cari hasil penjualan" autocomplete="off">
                    </label>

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
                                <div><strong>Notifikasi</strong><small>Informasi terbaru sistem kebun</small></div>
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
                                        @if (!$notification->read_at)<span class="unread-indicator"></span>@endif
                                    </button>
                                @empty
                                    <div class="dropdown-empty"><i data-lucide="bell-off"></i><br>Belum ada notifikasi
                                        terbaru.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="dropdown-wrapper" id="settingsWrapper">
                        <button type="button" class="top-icon" id="settingsButton" aria-label="Buka pengaturan"
                            aria-expanded="false"><i data-lucide="settings"></i></button>
                        <div class="dropdown-panel settings-panel" id="settingsPanel" role="dialog"
                            aria-label="Pengaturan dashboard">
                            <div class="dropdown-header">
                                <div><strong>Pengaturan</strong><small>Sesuaikan tampilan halaman</small></div>
                            </div>
                            <div class="settings-option">
                                <div><strong>Tampilan ringkas</strong><small>Mengurangi jarak antar komponen</small>
                                </div>
                                <label class="switch"><input type="checkbox" id="compactMode"><span
                                        class="switch-slider"></span></label>
                            </div>
                            <div class="settings-option">
                                <div><strong>Kurangi animasi</strong><small>Mengurangi efek transisi</small></div>
                                <label class="switch"><input type="checkbox" id="reduceMotion"><span
                                        class="switch-slider"></span></label>
                            </div>
                            <div class="settings-footer">
                                <button type="button" id="resetSettings"><i data-lucide="rotate-ccw"></i>Reset
                                    pengaturan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <section class="summary">
                <article class="summary-card">
                    <div class="summary-value">
                        <span data-count-up="{{ (float) $totalTons }}"
                            data-count-decimals="0">{{ number_format($totalTons, 0, ',', '.') }}</span>
                        <small>kg</small>
                        <div class="summary-label">Total Berat TBS(Kg)</div>
                    </div>
                </article>
                <article class="summary-card">
                    <div class="summary-value">
                        Rp <span data-count-up="{{ (float) $totalAmount }}"
                            data-count-decimals="0">{{ number_format($totalAmount, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-note">Nilai seluruh catatan penjualan</div>
                </article>
                <article class="summary-card">
                    <div class="summary-value">
                        <span data-count-up="{{ (float) $periodCount }}"
                            data-count-decimals="0">{{ number_format($periodCount, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-note">Jumlah periode panen 14 hari</div>
                </article>
            </section>
            <section class="panel">
                <div class="panel-head">
                    <h2>Rekap Penjualan per 2 Minggu Panen</h2>
                    <form class="filter-form" method="GET" action="{{ route('staf.hasil-penjualan') }}"><select
                            name="month" class="month-select" aria-label="Pilih bulan">
                            <option value="all" {{ $selectedMonth === 'all' ? 'selected' : '' }}>Semua Periode</option>
                            @foreach ($monthOptions as $monthOption)
                            <option value="{{ $monthOption['value'] }}" {{ $selectedMonth === $monthOption['value'] ? 'selected' : '' }}>{{ $monthOption['label'] }}</option>@endforeach
                        </select><button class="btn" type="submit"><i data-lucide="list-filter"></i> Terapkan
                            Filter</button></form>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Periode Panen</th>
                                <th>Pabrik Tujuan</th>
                                <th>Jumlah Pengiriman</th>
                                <th>Total TBS (Ton)</th>
                                <th>Total Penjualan</th>
                                <th>Status Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($periodReports as $report)
                                <tr class="sales-result-row">
                                    <td>{{ $report['period_start']->format('d M Y') }} –
                                        {{ $report['period_end']->format('d M Y') }}
                                    </td>
                                    <td>{{ $report['factory_name'] }}</td>
                                    <td>{{ $report['shipments'] }}</td>
                                    <td>{{ number_format($report['total_tons'], 3, ',', '.') }}</td>
                                    <td class="money">Rp {{ number_format($report['total_amount'], 0, ',', '.') }}</td>
                                    <td><span
                                            class="status {{ $report['status'] === 'Lunas' ? 'paid' : ($report['status'] === 'Sebagian Lunas' ? 'partial' : 'pending') }}">{{ $report['status'] }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty">Belum ada hasil penjualan. Tambahkan data melalui menu
                                        Laporan Penjualan.</td>
                                </tr>
                            @endforelse
                            <tr id="salesNoMatchRow" style="display:none;">
                                <td colspan="6" class="empty">Tidak ada hasil penjualan yang cocok dengan pencarian.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="table-footer">Setiap periode mencakup tanggal awal sampai 13 hari sesudahnya (total 14
                    hari). Data di halaman ini dihitung dari laporan penjualan yang diinput staf.</div>
            </section>
        </main>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) window.lucide.createIcons();

            // PENCARIAN REKAP PENJUALAN — menyaring baris yang sudah ditampilkan.
            const salesSearch = document.getElementById('salesResultSearch');
            const salesRows = Array.from(document.querySelectorAll('.sales-result-row'));
            const noMatchRow = document.getElementById('salesNoMatchRow');

            function filterSalesResults() {
                const keyword = (salesSearch?.value || '').trim().toLocaleLowerCase('id');
                let visibleCount = 0;

                salesRows.forEach(function (row) {
                    const content = row.textContent.toLocaleLowerCase('id');
                    const matched = !keyword || content.includes(keyword);
                    row.style.display = matched ? '' : 'none';
                    if (matched) visibleCount++;
                });

                if (noMatchRow) {
                    noMatchRow.style.display = keyword && salesRows.length > 0 && visibleCount === 0 ? '' : 'none';
                }
            }

            salesSearch?.addEventListener('input', filterSalesResults);

            // DROPDOWN NOTIFIKASI DAN PENGATURAN.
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
                const wasOpen = notificationPanel?.classList.contains('show');
                closeHeaderPanels();
                if (!wasOpen && notificationPanel) {
                    notificationPanel.classList.add('show');
                    notificationButton.setAttribute('aria-expanded', 'true');
                }
            });

            settingsButton?.addEventListener('click', function (event) {
                event.stopPropagation();
                const wasOpen = settingsPanel?.classList.contains('show');
                closeHeaderPanels();
                if (!wasOpen && settingsPanel) {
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

            // Status baca lokal di browser perangkat ini.
            const READ_KEY = 'kebunsawit_hasil_penjualan_read_notifications';
            function getReadIds() {
                try {
                    const saved = JSON.parse(localStorage.getItem(READ_KEY) || '[]');
                    return Array.isArray(saved) ? saved.map(String) : [];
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
                    try { localStorage.setItem(READ_KEY, JSON.stringify(ids)); }
                    catch (error) { console.warn('Status baca tidak dapat disimpan:', error); }
                    updateReadState();
                });
            });

            markAllRead?.addEventListener('click', function () {
                const ids = notificationItems.map(item => String(item.dataset.notificationId));
                try { localStorage.setItem(READ_KEY, JSON.stringify(ids)); }
                catch (error) { console.warn('Status baca tidak dapat disimpan:', error); }
                updateReadState();
            });
            updateReadState();

            // PREFERENSI TAMPILAN disimpan pada browser perangkat ini.
            const SETTINGS_KEY = 'kebunsawit_hasil_penjualan_settings';
            const compactMode = document.getElementById('compactMode');
            const reduceMotion = document.getElementById('reduceMotion');
            const resetSettings = document.getElementById('resetSettings');
            const mainArea = document.querySelector('.main');

            function getSettings() {
                try { return JSON.parse(localStorage.getItem(SETTINGS_KEY) || '{}') || {}; }
                catch (error) { return {}; }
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
                try { localStorage.setItem(SETTINGS_KEY, JSON.stringify(settings)); }
                catch (error) { console.warn('Pengaturan tidak dapat disimpan:', error); }
                applySettings(settings);
            }

            if (compactMode && reduceMotion) {
                applySettings(getSettings());
                compactMode.addEventListener('change', saveSettings);
                reduceMotion.addEventListener('change', saveSettings);
            }

            resetSettings?.addEventListener('click', function () {
                try { localStorage.removeItem(SETTINGS_KEY); }
                catch (error) { console.warn('Pengaturan tidak dapat direset:', error); }
                applySettings({});
            });
        });
    </script>

    <script src="{{ asset('js/count-up.js') }}" defer></script>

</body>

</html>