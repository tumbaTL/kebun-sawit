<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Jadwal - Sihombing Group</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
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
            background: #f7f8f7;
            color: #303330;
            font-size: 13px;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        /* APP DAN SIDEBAR */
        .app {
            width: 100%;
            min-height: 100vh;
            display: flex;
            background: #f7f8f7;
        }

        .sidebar {
            width: 195px;
            min-width: 195px;
            height: 100vh;
            position: sticky;
            top: 0;
            background: #fff;
            border-right: 1px solid #d9ded9;
            display: flex;
            flex-direction: column;
        }

        .brand {
            height: 83px;
            padding: 25px 22px 0;
            flex-shrink: 0;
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

        .menu {
            padding: 0 10px;
            margin-top: 0;
        }

        .menu-item {
            min-height: 40px;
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
            line-height: 1.35;
        }

        .menu-item svg {
            width: 16px;
            height: 16px;
            min-width: 16px;
            stroke-width: 1.8;
            flex-shrink: 0;
        }

        .menu-item span {
            min-width: 0;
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

        .menu-item.active svg {
            color: #086b22;
        }

        .menu a {
            text-decoration: none;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 0 10px 16px;
            flex-shrink: 0;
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

        /* AREA UTAMA */
        .main {
            flex: 1;
            min-width: 0;
            min-height: calc(100vh - 62px);
            display: flex;
            flex-direction: column;
            padding-top: 62px;
        }

        /* HEADER UTAMA — disamakan dengan Kelola Perawatan */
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
            transform: translateX(16px); /* kompensasi scrollbar agar sejajar dengan Kelola Perawatan */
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
            padding: 10px 14px 20px;
        }

        .main.compact-mode .card-head,
        .main.compact-mode .table-head {
            padding-top: 12px;
            padding-bottom: 12px;
        }

        .main.reduce-motion *,
        .main.reduce-motion *::before,
        .main.reduce-motion *::after {
            animation: none !important;
            transition: none !important;
        }

        /* KONTEN */
        .content {
            flex: 1;
            padding: 16px 20px 26px;
            min-width: 0;
        }

        .flash {
            margin-bottom: 12px;
            padding: 11px 14px;
            border-radius: 8px;
            font-size: 11px;
        }

        .flash.success {
            color: #08751b;
            background: #eaf8e9;
            border: 1px solid #b2e4b0;
        }

        .flash.error {
            color: #b51d1d;
            background: #fff0f0;
            border: 1px solid #f1c2c2;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }

        .page-heading h1 {
            font-size: 25px;
            line-height: 1.2;
            font-weight: 600;
            color: #272b28;
            margin-bottom: 4px;
        }

        .page-heading p {
            color: #626862;
            font-size: 11px;
        }

        .page-status {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 6px;
            margin-top: 7px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 9px;
            border-radius: 14px;
            font-size: 8px;
            white-space: nowrap;
        }

        .status-active {
            background: #8cf083;
            color: #086b22;
        }

        .status-updated {
            background: #367b3f;
            color: #fff;
        }

        .actions,
        .table-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }

        button,
        .btn-link {
            cursor: pointer;
        }

        .btn {
            min-height: 36px;
            border-radius: 8px;
            padding: 0 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            font-size: 11px;
            font-weight: 600;
            border: 1px solid #bfcdbf;
            background: #fff;
            color: #08751b;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn svg {
            width: 15px;
            height: 15px;
        }

        .btn-primary {
            background: #087a2a;
            border-color: #087a2a;
            color: #fff;
        }

        .btn-primary:hover {
            background: #066420;
        }

        .btn:hover:not(:disabled) {
            filter: brightness(.98);
        }

        .btn:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .layout {
            display: grid;
            grid-template-columns: minmax(265px, 310px) minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }

        .side-column {
            min-width: 0;
            display: grid;
            gap: 18px;
        }

        .card {
            background: #fff;
            border: 1px solid #d5ddd5;
            border-radius: 11px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .025);
            min-width: 0;
        }

        .card-head {
            padding: 16px 18px;
            border-bottom: 1px solid #e0e6e0;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .card-head svg {
            width: 17px;
            height: 17px;
            color: #087a2a;
        }

        .form-body {
            padding: 16px 18px 18px;
        }

        .field {
            min-width: 0;
            margin-bottom: 12px;
        }

        .field label {
            display: block;
            margin-bottom: 5px;
            color: #4e584f;
            font-size: 10px;
            font-weight: 500;
        }

        .field input,
        .field select,
        .field textarea {
            width: 100%;
            min-width: 0;
            min-height: 37px;
            padding: 8px 10px;
            border: 1px solid #cfd8cf;
            border-radius: 7px;
            background: #fff;
            color: #39433b;
            outline: 0;
            font-family: inherit;
            font-size: 11px;
        }

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            border-color: #4caf50;
            box-shadow: 0 0 0 2px rgba(76, 175, 80, .09);
        }

        .field input[readonly] {
            background: #f0f3f0;
            color: #5a625b;
        }

        .field textarea {
            height: 72px;
            resize: vertical;
        }

        .field-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 10px;
        }

        .save {
            width: 100%;
            min-height: 39px;
            margin-top: 3px;
            background: #087a2a;
            color: #fff;
            border: 1px solid #087a2a;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 600;
        }

        .save:hover {
            background: #066420;
        }

        .calendar {
            padding: 16px;
        }

        .calendar-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
            font-size: 12px;
            font-weight: 600;
        }

        .calendar-title>div {
            display: flex;
            gap: 4px;
        }

        .calendar-title button {
            border: 0;
            background: transparent;
            color: #4c554d;
            padding: 3px;
            display: flex;
        }

        .calendar-title svg {
            width: 16px;
            height: 16px;
        }

        .weekdays,
        .days {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            text-align: center;
            gap: 4px;
        }

        .weekdays {
            margin-bottom: 7px;
            color: #758076;
            font-size: 9px;
            font-weight: 600;
        }

        .day {
            position: relative;
            display: grid;
            place-items: center;
            min-height: 29px;
            border: 0;
            background: transparent;
            border-radius: 7px;
            font-size: 10px;
            color: #3e493f;
            cursor: pointer;
        }

        .day:hover:not(.muted) {
            background: #eef9ed;
        }

        .day.muted {
            color: #b9c0b9;
            cursor: default;
        }

        .day.selected {
            background: #d9f6dc;
            color: #08752a;
            font-weight: 700;
        }

        .day.has-schedule::after {
            content: '';
            position: absolute;
            bottom: 3px;
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: #08752a;
        }

        .legend {
            border-top: 1px solid #e1e7e1;
            margin-top: 12px;
            padding-top: 11px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            color: #69736a;
            font-size: 9px;
        }

        .dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            margin-right: 5px;
            background: #08752a;
        }

        .dot.red {
            background: #c9473e;
        }

        .table-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 17px;
            border-bottom: 1px solid #e0e6e0;
        }

        .table-title {
            font-size: 14px;
            font-weight: 600;
        }

        .table-actions button {
            border: 1px solid #d5ddd5;
            background: #f7f8f7;
            border-radius: 6px;
            padding: 8px 10px;
            font-size: 10px;
            display: flex;
            align-items: center;
            gap: 5px;
            color: #49534a;
        }

        .table-actions svg {
            width: 13px;
            height: 13px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            min-width: 650px;
            text-align: left;
        }

        thead {
            background: #f0f2f0;
        }

        th {
            padding: 13px 12px;
            color: #586258;
            font-size: 9px;
            font-weight: 600;
        }

        td {
            padding: 13px 12px;
            border-top: 1px solid #e7ebe7;
            font-size: 10.5px;
            line-height: 1.45;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fafcfa;
        }

        tbody tr.selected-row {
            background: #f0faf0;
        }

        .row-select {
            color: #344337;
            text-decoration: none;
            font-weight: 500;
            white-space: nowrap;
        }

        .row-select:hover {
            color: #087a2a;
            text-decoration: underline;
        }

        .person {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }

        .initials {
            width: 27px;
            height: 27px;
            flex: 0 0 27px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #ddf5dd;
            color: #176d2a;
            font-size: 9px;
            font-weight: 700;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 15px;
            font-size: 9px;
            white-space: nowrap;
        }

        .scheduled {
            background: #e2f3e4;
            color: #1e702b;
        }

        .progress-status {
            background: #fff0c7;
            color: #8b6410;
        }

        .completed {
            background: #eceeec;
            color: #606960;
        }

        .urgent {
            background: #ffe3e0;
            color: #b43c32;
        }

        .empty-state {
            padding: 28px 14px;
            color: #758076;
            text-align: center;
            font-size: 11px;
        }

        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 13px 17px;
            color: #788078;
            font-size: 10px;
            border-top: 1px solid #e1e7e1;
            flex-wrap: wrap;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .pagination svg {
            width: 13px;
            height: 13px;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 27px;
            height: 27px;
            padding: 0 7px;
            border: 1px solid #d5ddd5;
            border-radius: 6px;
            text-decoration: none;
            color: #4e584f;
            background: #fff;
            font-size: 10px;
        }

        .pagination span[aria-current="page"] {
            color: #fff;
            background: #087a2a;
            border-color: #087a2a;
        }

        .pagination span[aria-disabled="true"] {
            color: #aeb6ae;
            background: #f7f8f7;
        }

        .validation {
            color: #bb2222;
            font-size: 9px;
            margin-top: 4px;
        }

        @media (max-width: 1100px) {
            .layout {
                grid-template-columns: minmax(245px, 300px) minmax(0, 1fr);
                gap: 13px;
            }

            .content {
                padding: 14px;
            }

            .page-heading h1 {
                font-size: 22px;
            }

            .actions .btn {
                padding: 0 9px;
            }
        }

        @media (max-width: 850px) {
            .layout {
                grid-template-columns: 1fr;
            }

            .side-column {
                display: grid;
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
                gap: 14px;
            }

            .calendar {
                margin-top: 0;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .actions {
                align-self: flex-start;
            }
        }

        @media (max-width: 720px) {
            .sidebar {
                width: 65px;
                min-width: 65px;
            }

            .brand {
                padding: 20px 0;
                text-align: center;
                height: 90px;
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
            }

            .topbar {
                left: 65px;
                padding: 0 12px;
                gap: 8px;
            }

            .top-brand {
                font-size: 15px;
                transform: none;
            }

            .top-right {
                gap: 7px;
                transform: none;
            }

            .search-top {
                display: none;
            }

            .top-icon {
                width: 34px;
                height: 34px;
            }

            .content {
                padding: 12px;
            }

            .side-column {
                grid-template-columns: 1fr;
            }

            .calendar {
                margin-top: 0;
            }

            .field-row {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            }

            .dropdown-panel {
                position: fixed;
                top: 85px;
                right: 12px;
                left: 75px;
                width: auto;
                max-width: 340px;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/staff-background.css') }}">
</head>

<body>
            <header class="topbar">
                <div class="top-brand">Kelola Jadwal</div>
                @php
                    $headerNotifications = collect();
                    $headerUnreadCount = 0;
                    if (auth()->check() && \Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                        $headerNotifications = auth()->user()->notifications()->latest()->take(5)->get();
                        $headerUnreadCount = auth()->user()->unreadNotifications()->count();
                    }
                @endphp
                <div class="top-right">
                    <label class="search-top" for="scheduleSearch">
                        <i data-lucide="search"></i>
                        <input type="search" id="scheduleSearch" placeholder="Cari jadwal..."
                            oninput="searchSchedules()" aria-label="Cari jadwal">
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
                            <div class="settings-footer"><button type="button" id="resetSettings"><i
                                        data-lucide="rotate-ccw"></i>Reset pengaturan</button></div>
                        </div>
                    </div>
                </div>
            </header>

    <div class="app">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-name">Sihombing Group</div>
                <div class="brand-subtitle">Kelola Jadwal</div>
            </div>
            <nav class="menu">
                @if (auth()->user()->role === 'staf')
                    <a href="{{ route('pemilik.dashboard') }}"
                        class="menu-item {{ request()->routeIs('pemilik.dashboard') ? 'active' : '' }}"><i
                            data-lucide="grid-2x2"></i><span>Dashboard</span></a>
                    <a href="{{ route('pemilik.pohon-lokasi') }}"
                        class="menu-item {{ request()->routeIs('pemilik.pohon-lokasi') ? 'active' : '' }}"><i
                            data-lucide="map"></i><span>Data Pohon &amp; Lokasi</span></a>
                    <a href="{{ route('pemilik.input-pekerjaan') }}"
                        class="menu-item {{ request()->routeIs('pemilik.input-pekerjaan') ? 'active' : '' }}"><i
                            data-lucide="tractor"></i><span>Input Pekerjaan</span></a>
                    <a href="{{ route('pemilik.perawatan') }}"
                        class="menu-item {{ request()->routeIs('pemilik.perawatan') ? 'active' : '' }}"><i
                            data-lucide="archive"></i><span>Kelola Perawatan</span></a>
                    <a href="{{ route('pemilik.jadwal') }}"
                        class="menu-item {{ request()->routeIs('pemilik.jadwal') ? 'active' : '' }}"><i
                            data-lucide="calendar-days"></i><span>Kelola Jadwal</span></a>
                    <a href="{{ route('pemilik.verifikasi-laporan') }}"
                        class="menu-item {{ request()->routeIs('pemilik.verifikasi-laporan*') ? 'active' : '' }}"><i
                            data-lucide="clipboard-check"></i><span>Verifikasi Laporan</span></a>
                    <a href="{{ route('staf.penjualan') }}"
                        class="menu-item {{ request()->routeIs('staf.penjualan*') ? 'active' : '' }}"><i
                            data-lucide="chart-no-axes-combined"></i><span>Laporan Penjualan</span></a>
                    <a href="{{ route('staf.hasil-penjualan') }}"
                        class="menu-item {{ request()->routeIs('staf.hasil-penjualan') ? 'active' : '' }}"><i
                            data-lucide="factory"></i><span>Hasil Penjualan ke Pabrik</span></a>
                @elseif (auth()->user()->role === 'pemilik')
                    <a href="{{ route('pemilik.keuangan') }}"
                        class="menu-item {{ request()->routeIs('pemilik.keuangan') ? 'active' : '' }}"><i
                            data-lucide="banknote"></i><span>Laporan Keuangan</span></a>
                @endif
            </nav>
            <div class="sidebar-bottom">
                <div class="sidebar-divider"></div>
                <a href="#" class="support"
                    onclick="alert('Silakan hubungi administrator untuk bantuan.'); return false;"><i
                        data-lucide="circle-help"></i><span>Support</span></a>
                <a href="{{ route('logout') }}" class="logout"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i
                        data-lucide="log-out"></i><span>Logout</span></a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
            </div>
        </aside>

        <main class="main">
<section class="content">
                @if (session('success'))
                <div class="flash success" role="status">{{ session('success') }}</div>@endif
                @if ($errors->any())
                <div class="flash error" role="alert">Periksa kembali formulir. {{ $errors->first() }}</div>@endif

                <div class="page-header">
                    <div class="page-heading">
                        <div class="page-status">
                            <span class="status-badge status-active">{{ $schedules->total() }} Jadwal Terdaftar</span>
                            <span
                                class="status-badge status-updated">{{ $schedules->total() ? 'Terhubung ke database' : 'Belum ada data' }}</span>
                        </div>
                    </div>
                    <div class="actions">
                        <a class="btn btn-primary"
                            href="{{ route('pemilik.jadwal', ['new' => 1, 'month' => $calendarMonth]) }}"><i
                                data-lucide="plus"></i>Tambah Jadwal</a>
                        <button class="btn" type="button" {{ $selectedSchedule ? '' : 'disabled' }}
                            onclick="focusScheduleForm()"><i data-lucide="pencil"></i>Edit</button>
                        @if ($selectedSchedule)
                            <button class="btn" type="button" onclick="deleteSelectedSchedule()"><i
                                    data-lucide="trash-2"></i>Hapus</button>
                            <form id="deleteScheduleForm" action="{{ route('pemilik.jadwal.destroy', $selectedSchedule) }}"
                                method="POST" style="display:none;">@csrf @method('DELETE')</form>
                        @else
                            <button class="btn" type="button" disabled><i data-lucide="trash-2"></i>Hapus</button>
                        @endif
                    </div>
                </div>

                <div class="layout">
                    <div class="side-column">
                        <section class="card" id="scheduleFormCard">
                            <div class="card-head"><i data-lucide="calendar-days"></i>Detail Jadwal</div>
                            @if ($selectedSchedule)
                                <form class="form-body" id="scheduleForm"
                                    action="{{ route('pemilik.jadwal.update', $selectedSchedule) }}" method="POST">
                                    @csrf @method('PUT')
                            @else
                                    <form class="form-body" id="scheduleForm" action="{{ route('pemilik.jadwal.store') }}"
                                        method="POST">
                                        @csrf
                                @endif
                                    <div class="field-row">
                                        <div class="field">
                                            <label for="scheduleCode">ID Jadwal</label>
                                            <input id="scheduleCode" type="text"
                                                value="{{ $selectedSchedule?->schedule_code ?? $nextScheduleCode }}"
                                                readonly>
                                        </div>
                                        <div class="field">
                                            <label for="scheduleStatus">Status</label>
                                            <select id="scheduleStatus" name="status" required>
                                                @foreach (['Terjadwal', 'Dalam Proses', 'Selesai', 'Mendesak'] as $status)
                                                    <option value="{{ $status }}" @selected(old('status', $selectedSchedule?->status ?? 'Terjadwal') === $status)>{{ $status }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('status')
                                            <div class="validation">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="field">
                                        <label for="activity">Kegiatan</label>
                                        <input id="activity" name="activity"
                                            value="{{ old('activity', $selectedSchedule?->activity ?? '') }}"
                                            placeholder="Contoh: Pemupukan Urea" maxlength="150" required>
                                        @error('activity')
                                        <div class="validation">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="field-row">
                                        <div class="field">
                                            <label for="scheduleDate">Tanggal</label>
                                            <input id="scheduleDate" name="schedule_date" type="date"
                                                value="{{ old('schedule_date', $selectedSchedule?->schedule_date?->format('Y-m-d') ?? '') }}"
                                                required>
                                            @error('schedule_date')
                                            <div class="validation">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="field">
                                            <label for="location">Lokasi</label>
                                            <input id="location" name="location"
                                                value="{{ old('location', $selectedSchedule?->location ?? '') }}"
                                                placeholder="Contoh: Blok B-02" maxlength="150" required>
                                            @error('location')
                                            <div class="validation">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="field">
                                        <label for="workerId">Pekerja</label>
                                        <select id="workerId" name="worker_id" required>
                                            <option value="">Pilih pekerja</option>
                                            @foreach ($workers as $worker)
                                                <option value="{{ $worker->id }}" @selected((string) old('worker_id', $selectedSchedule?->worker_id ?? '') === (string) $worker->id)>
                                                    {{ $worker->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('worker_id')
                                        <div class="validation">{{ $message }}</div>@enderror
                                        @if ($workers->isEmpty())
                                            <div class="validation">Belum ada akun dengan role pekerja. Buat akun pekerja
                                        terlebih dahulu.</div>@endif
                                    </div>
                                    <div class="field">
                                        <label for="notes">Catatan (opsional)</label>
                                        <textarea id="notes" name="notes"
                                            placeholder="Tambahkan catatan jadwal jika diperlukan...">{{ old('notes', $selectedSchedule?->notes ?? '') }}</textarea>
                                        @error('notes')
                                        <div class="validation">{{ $message }}</div>@enderror
                                    </div>
                                    <button class="save"
                                        type="submit">{{ $selectedSchedule ? 'Simpan Perubahan' : 'Simpan Jadwal' }}</button>
                                </form>
                        </section>

                        <section class="card calendar">
                            <div class="calendar-title">
                                <span id="monthLabel">Kalender Jadwal</span>
                                <div>
                                    <button type="button" onclick="changeMonth(-1)" aria-label="Bulan sebelumnya"><i
                                            data-lucide="chevron-left"></i></button>
                                    <button type="button" onclick="changeMonth(1)" aria-label="Bulan berikutnya"><i
                                            data-lucide="chevron-right"></i></button>
                                </div>
                            </div>
                            <div class="weekdays">
                                <span>Min</span><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span>
                            </div>
                            <div class="days" id="calendarDays"></div>
                            <div class="legend"><span><i class="dot"></i>Memiliki jadwal</span><span><i
                                        class="dot red"></i>Mendesak</span></div>
                        </section>
                    </div>

                    <section class="card">
                        <div class="table-head">
                            <div class="table-title">Daftar Jadwal Pemeliharaan</div>
                            <div class="table-actions"><button type="button" onclick="exportSchedule()"><i
                                        data-lucide="download"></i>Export</button></div>
                        </div>
                        <div class="table-wrap">
                            <table id="scheduleTable">
                                <thead>
                                    <tr>
                                        <th>TANGGAL</th>
                                        <th>KEGIATAN</th>
                                        <th>LOKASI</th>
                                        <th>PEKERJA</th>
                                        <th>STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($schedules as $schedule)
                                        @php
                                            $statusClass = match ($schedule->status) {
                                                'Terjadwal' => 'scheduled',
                                                'Dalam Proses' => 'progress-status',
                                                'Selesai' => 'completed',
                                                default => 'urgent',
                                            };
                                            $workerName = $schedule->worker?->name ?? 'Pekerja tidak tersedia';
                                            $workerInitials = collect(explode(' ', $workerName))->filter()->map(fn($word) => strtoupper(substr($word, 0, 1)))->take(2)->implode('');
                                        @endphp
                                        <tr
                                            class="{{ $selectedSchedule && $selectedSchedule->id === $schedule->id ? 'selected-row' : '' }}">
                                            <td><a class="row-select"
                                                    href="{{ route('pemilik.jadwal', ['schedule' => $schedule->id, 'month' => $calendarMonth]) }}">{{ $schedule->schedule_date->locale('id')->translatedFormat('d M Y') }}</a>
                                            </td>
                                            <td>{{ $schedule->activity }}</td>
                                            <td>{{ $schedule->location }}</td>
                                            <td>
                                                <div class="person"><span
                                                        class="initials">{{ $workerInitials ?: 'PK' }}</span><span>{{ $workerName }}</span>
                                                </div>
                                            </td>
                                            <td><span class="status {{ $statusClass }}">{{ $schedule->status }}</span></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="empty-state">Belum ada jadwal tersimpan. Klik “Tambah
                                                Jadwal” dan isi formulir di sebelah kiri.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="table-footer">
                            <span id="rowCount">Menampilkan
                                {{ $schedules->firstItem() ?? 0 }}–{{ $schedules->lastItem() ?? 0 }} dari
                                {{ $schedules->total() }} jadwal</span>
                            <div class="pagination">{{ $schedules->links() }}</div>
                        </div>
                    </section>
                </div>
            </section>
        </main>
    </div>

    <script>
        if (window.lucide) lucide.createIcons();

        // DROPDOWN NOTIFIKASI DAN PENGATURAN
        document.addEventListener('DOMContentLoaded', function () {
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

            // Status baca disimpan di browser perangkat ini.
            const READ_KEY = 'kebunsawit_jadwal_read_notifications';
            function getReadIds() {
                try {
                    const parsed = JSON.parse(localStorage.getItem(READ_KEY) || '[]');
                    return Array.isArray(parsed) ? parsed.map(String) : [];
                } catch (error) { return []; }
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

            // PREFERENSI TAMPILAN
            const SETTINGS_KEY = 'kebunsawit_jadwal_settings';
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
                const settings = { compact: compactMode.checked, reduceMotion: reduceMotion.checked };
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

        function focusScheduleForm() {
            document.getElementById('scheduleFormCard').scrollIntoView({ behavior: 'smooth', block: 'start' });
            document.getElementById('activity').focus({ preventScroll: true });
        }

        function deleteSelectedSchedule() {
            const deleteForm = document.getElementById('deleteScheduleForm');
            if (!deleteForm) return;
            if (confirm('Yakin ingin menghapus jadwal yang sedang dipilih?')) deleteForm.submit();
        }

        function searchSchedules() {
            const query = document.getElementById('scheduleSearch').value.toLowerCase().trim();
            const rows = document.querySelectorAll('#scheduleTable tbody tr');
            let visible = 0;
            rows.forEach(row => {
                const isEmpty = !!row.querySelector('.empty-state');
                const match = isEmpty || row.innerText.toLowerCase().includes(query);
                row.hidden = !match;
                if (match && !isEmpty) visible++;
            });
            document.getElementById('rowCount').textContent = query
                ? 'Menampilkan ' + visible + ' jadwal yang cocok'
                : 'Menampilkan {{ $schedules->firstItem() ?? 0 }}–{{ $schedules->lastItem() ?? 0 }} dari {{ $schedules->total() }} jadwal';
        }

        function exportSchedule() {
            const table = document.getElementById('scheduleTable');
            const rows = Array.from(table.querySelectorAll('thead tr, tbody tr'))
                .filter(row => !row.hidden && !row.querySelector('.empty-state'));
            const csv = rows.map(row => Array.from(row.cells)
                .map(cell => '"' + cell.innerText.replace(/"/g, '""').trim() + '"').join(',')).join('\r\n');
            const blob = new Blob(['\ufeff' + csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'daftar-jadwal-pemeliharaan.csv';
            document.body.appendChild(link);
            link.click();
            link.remove();
            URL.revokeObjectURL(url);
        }

        const allScheduleDates = new Set(@json($scheduleDates));
        let currentMonth = new Date(@json($calendarMonth) + '-01T12:00:00');
        function renderCalendar() {
            const year = currentMonth.getFullYear();
            const month = currentMonth.getMonth();
            document.getElementById('monthLabel').textContent = new Intl.DateTimeFormat('id-ID', { month: 'long', year: 'numeric' }).format(currentMonth);
            const holder = document.getElementById('calendarDays');
            holder.innerHTML = '';
            const firstOffset = new Date(year, month, 1).getDay();
            const daysCount = new Date(year, month + 1, 0).getDate();
            const previousCount = new Date(year, month, 0).getDate();
            const currentInputDate = document.getElementById('scheduleDate').value;
            for (let i = 0; i < 42; i++) {
                const day = document.createElement('button');
                day.type = 'button';
                day.className = 'day';
                let dayNumber;
                let muted = false;
                let dateValue;
                if (i < firstOffset) {
                    dayNumber = previousCount - firstOffset + i + 1;
                    muted = true;
                    const d = new Date(year, month - 1, dayNumber);
                    dateValue = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
                } else if (i >= firstOffset + daysCount) {
                    dayNumber = i - firstOffset - daysCount + 1;
                    muted = true;
                    const d = new Date(year, month + 1, dayNumber);
                    dateValue = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
                } else {
                    dayNumber = i - firstOffset + 1;
                    dateValue = `${year}-${String(month + 1).padStart(2, '0')}-${String(dayNumber).padStart(2, '0')}`;
                }
                day.textContent = dayNumber;
                if (muted) day.classList.add('muted');
                if (allScheduleDates.has(dateValue)) day.classList.add('has-schedule');
                if (currentInputDate === dateValue) day.classList.add('selected');
                day.disabled = muted;
                day.addEventListener('click', function () {
                    document.getElementById('scheduleDate').value = dateValue;
                    renderCalendar();
                });
                holder.appendChild(day);
            }
            if (window.lucide) lucide.createIcons();
        }
        function changeMonth(delta) {
            currentMonth.setMonth(currentMonth.getMonth() + delta);
            renderCalendar();
        }
        document.getElementById('scheduleDate').addEventListener('change', renderCalendar);
        renderCalendar();
    </script>
</body>

</html>