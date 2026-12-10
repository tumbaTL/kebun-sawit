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

            padding: 0 10px 16px;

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

            min-height: 50px;

            padding: 0 17px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 14px;

            border-bottom: 1px solid #e1e4e1;

        }

        .activity-title {

            font-size: 11.5px;

            font-weight: 600;

            flex: 0 0 auto;

        }

        .activity-tools {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 14px;
            min-width: 0;
        }

        .activity-search {
            width: 220px;
            max-width: 34vw;
            height: 30px;
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 0 10px;
            border: 1px solid #d5dad5;
            border-radius: 9px;
            background: #f8f9f8;
            min-width: 0;
        }

        .activity-search svg {
            width: 13px;
            height: 13px;
            color: #687168;
            flex: 0 0 auto;
        }

        .activity-search input {
            width: 100%;
            min-width: 0;
            border: 0;
            outline: 0;
            background: transparent;
            color: #444b44;
            font: inherit;
            font-size: 10px;
        }

        .activity-search input::placeholder {
            color: #8b908b;
        }

        .activity-search:focus-within {
            border-color: #58a861;
            box-shadow: 0 0 0 2px rgba(75, 170, 88, .08);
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

            .activity-header {
                flex-wrap: wrap;
                padding: 10px 12px;
                gap: 8px;
            }

            .activity-tools {
                width: 100%;
                justify-content: space-between;
                gap: 10px;
            }

            .activity-search {
                width: min(220px, 65%);
                max-width: none;
            }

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


        /* =====================================================
           DROPDOWN NOTIFIKASI DAN PENGATURAN
        ===================================================== */
        .dropdown-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .top-icon {
            border: 0;
            padding: 0;
            font-family: inherit;
        }

        .top-icon:focus-visible {
            outline: 2px solid #16803b;
            outline-offset: 3px;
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
            background: #ffffff;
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
            background: #ffffff;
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
            background: #ffffff;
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

        /* Mode tampilan ringkas */
        .app.compact-mode .content {
            padding: 14px;
        }

        .app.compact-mode .stat-card {
            height: 88px;
            padding: 12px 14px;
        }

        .app.compact-mode .stats {
            margin-bottom: 10px;
        }

        .app.compact-mode .middle {
            margin-bottom: 10px;
        }

        .app.compact-mode .chart-card {
            height: 250px;
        }

        .app.compact-mode .activity-header {
            height: 44px;
        }

        .app.compact-mode td {
            height: 42px;
        }

        /* Kurangi animasi */
        .app.reduce-motion *,
        .app.reduce-motion *::before,
        .app.reduce-motion *::after {
            scroll-behavior: auto !important;
            animation: none !important;
            transition: none !important;
        }

        @media (max-width: 480px) {
            .dropdown-panel {
                position: fixed;
                top: 82px;
                right: 10px;
                width: min(350px, calc(100vw - 85px));
                max-width: none;
            }

            .settings-panel {
                width: min(300px, calc(100vw - 85px));
            }

            .notification-header-actions {
                gap: 7px;
            }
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

                <!-- BAGIAN KANAN: NOTIFIKASI DAN PENGATURAN -->
                <div class="top-right">

                    <!-- NOTIFIKASI -->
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
                                    <small>Informasi terbaru dari dashboard kebun</small>
                                </div>
                                <div class="notification-header-actions">
                                    <button type="button" class="text-action" id="markAllRead">Tandai dibaca</button>
                                    <button type="button" class="text-action clear-action"
                                        id="clearNotifications">Bersihkan</button>
                                </div>
                            </div>

                            <div class="notification-list" id="notificationList">
                                @if ((int) $overdueTasks > 0)
                                    <button type="button" class="notification-item"
                                        data-notification-id="overdue-tasks-{{ (int) $overdueTasks }}">
                                        <span class="notification-icon urgent-icon">
                                            <i data-lucide="alert-triangle"></i>
                                        </span>
                                        <span class="notification-content">
                                            <strong>Tugas terlambat</strong>
                                            <small>Ada {{ number_format($overdueTasks) }} tugas yang perlu segera
                                                diperiksa.</small>
                                            <small class="notification-time">Perlu perhatian</small>
                                        </span>
                                        <span class="unread-indicator" aria-label="Belum dibaca"></span>
                                    </button>
                                @endif

                                @if ((int) $todaySchedules > 0)
                                    <button type="button" class="notification-item"
                                        data-notification-id="today-schedules-{{ now()->format('Y-m-d') }}-{{ (int) $todaySchedules }}">
                                        <span class="notification-icon schedule-icon">
                                            <i data-lucide="calendar-days"></i>
                                        </span>
                                        <span class="notification-content">
                                            <strong>Jadwal perawatan hari ini</strong>
                                            <small>Terdapat {{ number_format($todaySchedules) }} jadwal perawatan hari
                                                ini.</small>
                                            <small class="notification-time">Jadwal hari ini</small>
                                        </span>
                                        <span class="unread-indicator" aria-label="Belum dibaca"></span>
                                    </button>
                                @endif

                                <div class="notification-empty" id="notificationEmpty" hidden>
                                    <i data-lucide="bell-off"></i>
                                    <strong>Tidak ada notifikasi baru</strong>
                                    <small>Semua informasi sudah dibaca atau dibersihkan.</small>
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
                                <small id="settingsSavedMessage" role="status" aria-live="polite">Pengaturan tersimpan
                                    otomatis di browser ini.</small>
                            </div>
                        </section>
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

                        <div class="activity-tools">
                            <label class="activity-search" for="activitySearch">
                                <i data-lucide="search"></i>
                                <input type="search" id="activitySearch" placeholder="Cari aktivitas..."
                                    aria-label="Cari aktivitas berdasarkan tanggal, kegiatan, pekerja, atau status">
                            </label>

                            <a href="#" class="view-all">
                                Lihat Semua ›
                            </a>
                        </div>

                    </div>

                    <table id="activityTable">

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

                        <tbody id="activityTableBody">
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
                                <tr class="activity-row">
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
                                <tr class="activity-empty-db">
                                    <td colspan="5" style="text-align:center;padding:24px;">Belum ada aktivitas yang
                                        tersimpan di database.</td>
                                </tr>
                            @endforelse
                            <tr id="activityNoSearchResults" hidden>
                                <td colspan="5" style="text-align:center;padding:24px;color:#687168;">
                                    Tidak ada aktivitas yang cocok dengan pencarian.
                                </td>
                            </tr>
                        </tbody>

                    </table>

                </div>

            </section>

        </main>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Render ikon Lucide setelah elemen HTML tersedia.
            if (window.lucide) {
                window.lucide.createIcons();
            }

            const app = document.querySelector('.app');

            // =========================================
            // BUKA / TUTUP DROPDOWN
            // =========================================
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
            // NOTIFIKASI: STATUS BACA DAN BERSIHKAN
            // =========================================
            const notificationItems = Array.from(
                document.querySelectorAll('[data-notification-id]')
            );
            const notificationDot = document.getElementById('notificationDot');
            const notificationEmpty = document.getElementById('notificationEmpty');
            const markAllReadButton = document.getElementById('markAllRead');
            const clearNotificationsButton = document.getElementById('clearNotifications');

            const READ_KEY = 'kebunsawit_dashboard_read_notifications_v1';
            const DISMISSED_KEY = 'kebunsawit_dashboard_dismissed_notifications_v1';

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
                    console.warn('Preferensi browser tidak dapat disimpan:', error);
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
            // PENGATURAN TAMPILAN: SIMPAN DI BROWSER
            // =========================================
            const compactMode = document.getElementById('compactMode');
            const reduceMotion = document.getElementById('reduceMotion');
            const resetSettingsButton = document.getElementById('resetSettings');
            const SETTINGS_KEY = 'kebunsawit_dashboard_settings_v1';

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
                app.classList.toggle('compact-mode', compactMode.checked);
                app.classList.toggle('reduce-motion', reduceMotion.checked);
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

            // PENCARIAN AKTIVITAS TERBARU
            const activitySearch = document.getElementById('activitySearch');
            const activityRows = Array.from(document.querySelectorAll('#activityTableBody .activity-row'));
            const activityNoSearchResults = document.getElementById('activityNoSearchResults');
            const activityEmptyDatabase = document.querySelector('#activityTableBody .activity-empty-db');

            if (activitySearch) {
                activitySearch.addEventListener('input', function () {
                    const keyword = this.value.trim().toLocaleLowerCase('id');
                    let visibleRows = 0;

                    activityRows.forEach(function (row) {
                        const rowText = row.textContent.toLocaleLowerCase('id');
                        const matches = rowText.includes(keyword);
                        row.style.display = matches ? '' : 'none';
                        if (matches) visibleRows++;
                    });

                    // Baris ini hanya muncul ketika database tidak memiliki aktivitas.
                    if (activityEmptyDatabase) {
                        activityEmptyDatabase.style.display = activityRows.length === 0 ? '' : 'none';
                    }

                    if (activityNoSearchResults) {
                        activityNoSearchResults.hidden = activityRows.length > 0 && visibleRows === 0;
                    }
                });
            }
        });
    </script>

</body>

</html>