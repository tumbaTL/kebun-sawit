<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pekerjaan - Sihombing Group</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --green: #2f7e3b;
            --dark-green: #08752b;
            --border: #d6dfd2;
            --text: #29342c;
            --muted: #697369;
        }

        body {
            margin: 0;
            min-height: 100%;
            font-family: 'Inter', Arial, sans-serif;
            background: #f8f9f8;
            color: #242824;
            font-size: 12px;
        }

        /* Sidebar disamakan dengan resources/views/dashboard/arahan-tugas.blade.php */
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

        .sidebar-bottom a {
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
            height: 52px;
            background: #fff;
            border-bottom: 1px solid #d8e0d5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 22px;
        }

        .topbar-title {
            font-size: 13px;
            font-weight: 700;
            color: #126524;
            white-space: nowrap;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .search-top {
            width: 192px;
            height: 36px;
            border: 1px solid #d6ded3;
            border-radius: 22px;
            padding: 0 12px;
            display: flex;
            align-items: center;
            gap: 9px;
            background: #f8f9f8;
        }

        .search-top svg {
            width: 16px;
            height: 16px;
            color: #38513c;
            flex-shrink: 0;
        }

        .search-top input {
            width: 100%;
            min-width: 0;
            border: 0;
            outline: 0;
            background: transparent;
            font-family: inherit;
            font-size: 10px;
            color: #364139;
        }

        .search-top input::placeholder {
            color: #7b857b;
        }

        .top-icon {
            border: 0;
            background: transparent;
            color: #354237;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3px;
        }

        .top-icon svg {
            width: 16px;
            height: 16px;
            color: #354237;
        }

        .avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: 1px solid #08752b;
            background: #f7faf7;
            color: #08752b;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .avatar svg {
            width: 16px;
            height: 16px;
        }

        .content {
            padding: 17px 28px 35px;
            max-width: 1000px;
        }

        .page-title {
            margin: 0 0 4px;
            font-size: 21px;
            line-height: 1.3;
            color: #202722;
        }

        .page-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(150px, .8fr);
            gap: 12px;
            align-items: start;
        }

        .panel {
            background: #fff;
            border: 1px solid #d4dfd0;
            border-radius: 7px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
        }

        .form-panel {
            padding: 13px 12px 12px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px 12px;
        }

        .field {
            min-width: 0;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        .field label {
            display: block;
            margin-bottom: 5px;
            font-size: 10px;
            color: #354237;
        }

        .field input,
        .field select,
        .field textarea {
            width: 100%;
            border: 1px solid #d5dfd2;
            border-radius: 5px;
            padding: 7px 9px;
            font-family: inherit;
            font-size: 10px;
            color: #364139;
            outline: none;
            background: #fff;
        }

        .field input,
        .field select {
            height: 29px;
        }

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            border-color: #27833a;
            box-shadow: 0 0 0 2px rgba(39, 131, 58, .08);
        }

        .field input[readonly] {
            background: #f0f1ef;
        }

        .field textarea {
            resize: vertical;
            min-height: 71px;
            line-height: 1.5;
        }

        .upload-area {
            min-height: 80px;
            border: 1px dashed #b9c9b5;
            border-radius: 7px;
            background: #f4f5f3;
            display: flex !important;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            cursor: pointer;
            text-align: center;
            color: #08752b !important;
            margin: 0 !important;
        }

        .upload-area svg {
            width: 24px;
            height: 24px;
        }

        .upload-area strong {
            font-size: 10px;
        }

        .upload-area small {
            font-size: 8px;
            color: #59635a;
        }

        .upload-area input {
            display: none;
        }

        .photo-preview {
            display: flex;
            gap: 5px;
            margin-top: 5px;
            flex-wrap: wrap;
        }

        .photo-preview img {
            width: 41px;
            height: 41px;
            border: 1px solid #d5dfd2;
            border-radius: 5px;
            object-fit: cover;
        }

        .submit-btn {
            width: 100%;
            min-height: 31px;
            margin-top: 12px;
            background: #2d7e35;
            color: #fff;
            border: 0;
            border-radius: 6px;
            font-weight: 600;
            font-size: 11px;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0, 0, 0, .12);
        }

        .submit-btn:hover {
            background: #236b2b;
        }

        .side-info {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .tips-card {
            background: #347f40;
            color: #fff;
            padding: 13px 12px;
            border-radius: 7px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, .12);
        }

        .tips-card svg {
            width: 17px;
            height: 17px;
            margin-bottom: 5px;
        }

        .tips-card h3 {
            font-size: 12px;
            margin: 0 0 8px;
        }

        .tips-card p {
            font-size: 10px;
            line-height: 1.55;
            margin: 0;
            color: #e3f0e3;
        }

        .summary-card {
            padding: 13px 12px;
        }

        .summary-title {
            font-size: 9px;
            letter-spacing: .3px;
            color: #465347;
            margin-bottom: 12px;
        }

        .summary-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 10px;
        }

        .summary-row strong {
            color: #08752b;
            font-weight: 500;
        }

        .progress {
            width: 100%;
            height: 5px;
            background: #e9ece8;
            border-radius: 10px;
            overflow: hidden;
            margin: 9px 0 10px;
        }

        .progress span {
            display: block;
            height: 100%;
            background: #08752b;
            border-radius: 10px;
        }

        .summary-card p {
            margin: 0;
            font-size: 9px;
            line-height: 1.55;
            color: #687268;
        }

        .history {
            margin-top: 12px;
        }

        .history-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 11px;
        }

        .history-heading h2 {
            margin: 0;
            font-size: 13px;
        }

        .history-heading a {
            color: #08752b;
            text-decoration: none;
            font-size: 9px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 420px;
        }

        thead {
            background: #f0f1ef;
        }

        th {
            text-align: left;
            padding: 9px 12px;
            font-size: 8px;
            font-weight: 500;
            color: #4c574d;
            white-space: nowrap;
        }

        td {
            padding: 10px 12px;
            border-top: 1px solid #d8e0d5;
            font-size: 9px;
            color: #303a32;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            border-radius: 12px;
            padding: 3px 6px;
            white-space: nowrap;
            font-size: 8px;
        }

        .status svg {
            width: 9px;
            height: 9px;
        }

        .status.verified {
            color: #075f27;
            background: #8af18e;
        }

        .status.pending {
            color: #515951;
            background: #e6e8e5;
        }

        .view-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 28px;
            padding: 0;
            border: 0;
            border-radius: 6px;
            color: #354237;
            background: transparent;
            cursor: pointer;
            transition: background .18s ease, color .18s ease;
        }

        .view-btn:hover {
            color: #08752b;
            background: #edf7ee;
        }

        .view-btn:focus-visible {
            outline: 2px solid #16803b;
            outline-offset: 2px;
        }

        .view-btn svg {
            width: 15px;
            height: 15px;
        }

        .detail-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 3000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .detail-modal.show { display: flex; }

        .detail-modal-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(17, 31, 20, .48);
            backdrop-filter: blur(2px);
        }

        .detail-modal-card {
            position: relative;
            z-index: 1;
            width: min(620px, 100%);
            max-height: min(82vh, 760px);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid #dce6da;
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 18px 55px rgba(0, 0, 0, .2);
        }

        .detail-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 17px 20px;
            border-bottom: 1px solid #e7ede6;
        }

        .detail-modal-eyebrow {
            display: block;
            margin-bottom: 4px;
            color: #23813a;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: .8px;
        }

        .detail-modal-header h2 {
            margin: 0;
            color: #263329;
            font-size: 16px;
        }

        .detail-modal-close {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 8px;
            background: #f1f5f0;
            color: #435044;
            cursor: pointer;
        }

        .detail-modal-close:hover { background: #e5f1e5; color: #08752b; }
        .detail-modal-close svg { width: 17px; height: 17px; }

        .detail-modal-content {
            padding: 18px 20px;
            overflow-y: auto;
        }

        .detail-summary {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .detail-field {
            min-width: 0;
            padding: 11px 12px;
            border: 1px solid #e5ece3;
            border-radius: 8px;
            background: #fafcfa;
        }

        .detail-field-wide { grid-column: 1 / -1; }
        .detail-field span {
            display: block;
            margin-bottom: 5px;
            color: #788278;
            font-size: 9px;
        }
        .detail-field strong {
            display: block;
            color: #2d382e;
            font-size: 11px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .detail-status {
            width: fit-content;
            padding: 4px 9px;
            border-radius: 20px;
        }
        .detail-status.verified { color: #075f27; background: #dff5e2; }
        .detail-status.pending { color: #586258; background: #ecefec; }

        .detail-section { margin-top: 16px; }
        .detail-section h3 {
            margin: 0 0 7px;
            color: #263329;
            font-size: 11px;
        }
        .detail-section p {
            margin: 0;
            padding: 11px 12px;
            border: 1px solid #e5ece3;
            border-radius: 8px;
            background: #fff;
            color: #4d584e;
            font-size: 10px;
            line-height: 1.65;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }
        .detail-section .detail-muted {
            border: 0;
            padding: 0;
            color: #879087;
            background: transparent;
        }

        .detail-photos {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }
        .detail-photos a {
            display: block;
            width: 160px;
            height: 160px;
            overflow: hidden;
            border: 1px solid #dce6da;
            border-radius: 8px;
            background: #f4f7f3;
        }
        .detail-photos img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: contain;
            background: #f4f7f3;
        }
        .detail-photos a.photo-load-error {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
            color: #697369;
            font-size: 10px;
            text-align: center;
            text-decoration: none;
        }

        .detail-modal-footer {
            display: flex;
            justify-content: flex-end;
            padding: 12px 20px;
            border-top: 1px solid #e7ede6;
            background: #fbfcfb;
        }
        .detail-close-button {
            min-width: 76px;
            padding: 8px 14px;
            border: 0;
            border-radius: 6px;
            background: #287d35;
            color: #fff;
            font-family: inherit;
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
        }
        .detail-close-button:hover { background: #176b2d; }

        .empty-history {
            padding: 18px;
            text-align: center;
            color: #7a837a;
            font-size: 10px;
        }

        .alert {
            margin-bottom: 12px;
            padding: 9px 11px;
            border-radius: 6px;
            background: #e8f7e9;
            color: #17662a;
            border: 1px solid #c5e8c8;
        }

        .alert.error {
            background: #fff0f0;
            color: #a52222;
            border-color: #f2caca;
        }

        @media (max-width:850px) {
            .content {
                padding: 18px 16px;
            }

            .page-layout {
                grid-template-columns: 1fr;
            }

            .side-info {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width:580px) {
            .topbar {
                padding: 0 10px;
            }

            .topbar-right {
                gap: 8px;
            }

            .search-top {
                width: 145px;
                height: 36px;
            }

            .avatar {
                width: 32px;
                height: 32px;
            }

            .content {
                padding: 17px 10px;
            }

            .form-grid,
            .side-info {
                grid-template-columns: 1fr;
            }

            .field.full {
                grid-column: auto;
            }
        }
    

        /* Header disamakan persis dengan halaman Arahan Tugas. */
        .topbar {
            height: 62px;
            min-height: 62px;
            padding: 0 28px;
            gap: 16px;
            flex-shrink: 0;
        }

        .topbar-title {
            min-width: 0;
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

        .dropdown-wrapper {
            position: relative;
            display: flex;
            align-items: center;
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
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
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

        .text-action:disabled { opacity: .45; cursor: default; }
        .notification-list { max-height: 330px; overflow-y: auto; }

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

        .notification-item:hover { background: #f7faf7; }
        .notification-item.is-read { background: #fafbfa; }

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

        .notification-symbol svg { width: 15px; height: 15px; }
        .notification-copy { min-width: 0; flex: 1; }
        .notification-copy strong {
            display: block;
            color: #303830;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 2px;
        }
        .notification-copy p {
            margin: 0;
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
        .notification-item.is-read .notification-copy time { color: #929a92; }

        .unread-indicator {
            width: 7px;
            height: 7px;
            min-width: 7px;
            margin-top: 5px;
            border-radius: 50%;
            background: #e32929;
        }
        .notification-item.is-read .unread-indicator { display: none; }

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

        .settings-panel { width: 290px; }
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
        .switch input { opacity: 0; width: 0; height: 0; }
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
        .switch input:checked + .switch-slider { background: #16813a; }
        .switch input:checked + .switch-slider:before { transform: translateX(16px); }
        .settings-footer { padding: 12px 16px; }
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
        .settings-footer svg { width: 14px; height: 14px; }

        body.compact-mode .content { padding-top: 8px; padding-bottom: 18px; }
        body.compact-mode .form-panel { padding-top: 9px; padding-bottom: 8px; }
        body.compact-mode .history-heading { min-height: 48px; }
        body.reduce-motion *,
        body.reduce-motion *::before,
        body.reduce-motion *::after {
            animation: none !important;
            transition: none !important;
        }

        /* Riwayat laporan menjadi satu panel: judul, pencarian, tautan, dan tabel. */
        .history.panel {
            margin-top: 14px;
            overflow: hidden;
            border: 1px solid #d4dfd0;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
        }

        .history-heading {
            min-height: 58px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            padding: 10px 14px;
            margin: 0;
            border-bottom: 1px solid #d8e0d5;
        }

        .history-heading h2 {
            margin: 0;
            font-size: 13px;
            font-weight: 700;
            color: #263329;
            white-space: nowrap;
        }

        .history-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            min-width: 0;
        }

        .history-search {
            width: 230px;
            max-width: 38vw;
            height: 34px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 11px;
            border: 1px solid #d6dfd2;
            border-radius: 20px;
            background: #f8faf8;
        }
        .history-search:focus-within {
            border-color: #27833a;
            box-shadow: 0 0 0 2px rgba(39, 131, 58, .08);
        }
        .history-search svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
            color: #38513c;
        }
        .history-search input {
            width: 100%;
            min-width: 0;
            border: 0;
            outline: 0;
            background: transparent;
            font-family: inherit;
            font-size: 10px;
            color: #364139;
        }
        .history-search input::placeholder { color: #7b857b; }
        .history-see-all {
            color: #08752b;
            text-decoration: none;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }
        .history-see-all:hover { text-decoration: underline; }
        .history-table-wrap { width: 100%; }
        .history-table-wrap table { min-width: 520px; }

        @media (max-width: 580px) {
            .topbar { height: 56px; min-height: 56px; padding: 0 12px; gap: 8px; }
            .topbar-title { font-size: 12px; transform: none; }
            .topbar-right { gap: 7px; }
            .top-icon { width: 34px; height: 34px; }
            .history-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 9px;
                padding: 11px;
            }
            .history-actions { width: 100%; justify-content: space-between; gap: 8px; }
            .history-search { width: auto; max-width: none; flex: 1; }
            .dropdown-panel {
                position: fixed;
                top: 72px;
                right: 10px;
                width: min(340px, calc(100vw - 84px));
            }
            .detail-modal { padding: 10px; }
            .detail-modal-card { max-height: 88vh; }
            .detail-modal-header, .detail-modal-content { padding-left: 14px; padding-right: 14px; }
            .detail-modal-header h2 { font-size: 14px; }
            .detail-summary { grid-template-columns: 1fr; }
            .detail-field-wide { grid-column: auto; }
            .detail-photos a { width: 112px; height: 112px; }
        }

    </style>

<link rel="stylesheet" href="{{ asset('css/staff-background.css') }}">

</head>

<body>
    @php
        $laporanRoute = \Illuminate\Support\Facades\Route::has('pekerja.laporan-pekerjaan')
            ? route('pekerja.laporan-pekerjaan') : url('/dashboard/pekerja/laporan-pekerjaan');
        $dashboardRoute = \Illuminate\Support\Facades\Route::has('pekerja.dashboard')
            ? route('pekerja.dashboard') : url('/dashboard/pekerja');
        $arahanRoute = \Illuminate\Support\Facades\Route::has('pekerja.arahan-tugas')
            ? route('pekerja.arahan-tugas') : url('/dashboard/pekerja/arahan-tugas');
        $logoutRoute = \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : url('/logout');
        $riwayat = $riwayat ?? collect();
        $tugas = $tugas ?? collect();
        $totalTugas = isset($totalTugas) ? (int) $totalTugas : $tugas->count();
        $tugasSelesai = isset($tugasSelesai) ? (int) $tugasSelesai : 0;
        $persentase = $totalTugas > 0 ? min(100, ($tugasSelesai / $totalTugas) * 100) : 0;
    @endphp

    <aside class="sidebar">
        <div class="brand">
            <h2>Sihombing Group</h2>
            <p>Dashboard Pekerja</p>
        </div>
        <nav class="menu">
            <a href="{{ $dashboardRoute }}" class="{{ request()->routeIs('pekerja.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard"></i><span>Dashboard</span>
            </a>
            <a href="{{ $arahanRoute }}" class="{{ request()->routeIs('pekerja.arahan-tugas') ? 'active' : '' }}">
                <i data-lucide="clipboard-list"></i><span>Arahan Tugas</span>
            </a>
            <a href="{{ $laporanRoute }}" class="{{ request()->routeIs('pekerja.laporan-pekerjaan') ? 'active' : '' }}">
                <i data-lucide="file-text"></i><span>Laporan Pekerjaan</span>
            </a>
        </nav>
        <div class="sidebar-bottom">
            <a href="#" onclick="alert('Silakan hubungi administrator untuk bantuan.'); return false;">
                <i data-lucide="circle-help"></i><span>Support</span>
            </a>
            <a href="{{ $logoutRoute }}" class="logout"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i data-lucide="log-out"></i><span>Logout</span>
            </a>
            <form id="logout-form" action="{{ $logoutRoute }}" method="POST" style="display:none">@csrf</form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="topbar-title">Kirim Laporan Pekerjaan</div>

            @php
                // Ambil lima notifikasi terbaru untuk akun pekerja.
                $headerNotifications = collect();
                $headerUnreadCount = 0;

                if (auth()->check() && \Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                    $headerNotifications = auth()->user()->notifications()->latest()->take(5)->get();
                    $headerUnreadCount = auth()->user()->unreadNotifications()->count();
                }
            @endphp

            <div class="topbar-right">
                <div class="dropdown-wrapper" id="notificationWrapper">
                    <button type="button" class="top-icon" id="notificationButton"
                        aria-label="Buka notifikasi" aria-expanded="false" aria-controls="notificationPanel">
                        <i data-lucide="bell"></i>
                        @if ($headerUnreadCount > 0)
                            <span class="notification-dot" id="notificationDot"></span>
                        @else
                            <span class="notification-dot" id="notificationDot" style="display:none;"></span>
                        @endif
                    </button>

                    <section class="dropdown-panel notification-panel" id="notificationPanel"
                        role="dialog" aria-label="Notifikasi terbaru" aria-hidden="true">
                        <div class="dropdown-header">
                            <div>
                                <strong>Notifikasi</strong>
                                <small>Pembaruan tugas dan laporan terbaru</small>
                            </div>
                            <button type="button" class="text-action" id="markAllRead">Tandai dibaca</button>
                        </div>
                        <div class="notification-list" id="notificationList">
                            @forelse ($headerNotifications as $notification)
                                <button type="button" class="notification-item"
                                    data-notification-id="{{ $notification->id }}"
                                    data-read="{{ $notification->read_at ? 'true' : 'false' }}">
                                    <span class="notification-symbol">
                                        <i data-lucide="clipboard-list"></i>
                                    </span>
                                    <span class="notification-copy">
                                        <strong>{{ data_get($notification->data, 'title', data_get($notification->data, 'judul', 'Notifikasi baru')) }}</strong>
                                        <p>{{ data_get($notification->data, 'message', data_get($notification->data, 'pesan', data_get($notification->data, 'body', 'Ada pembaruan pada sistem kebun.'))) }}</p>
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
                    </section>
                </div>

                <div class="dropdown-wrapper" id="settingsWrapper">
                    <button type="button" class="top-icon" id="settingsButton"
                        aria-label="Buka pengaturan" aria-expanded="false" aria-controls="settingsPanel">
                        <i data-lucide="settings"></i>
                    </button>
                    <section class="dropdown-panel settings-panel" id="settingsPanel"
                        role="dialog" aria-label="Pengaturan tampilan" aria-hidden="true">
                        <div class="dropdown-header">
                            <div>
                                <strong>Pengaturan</strong>
                                <small>Sesuaikan tampilan dashboard</small>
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
                                <small>Mematikan efek transisi</small>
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
                    </section>
                </div>
            </div>
        </header>

        <div class="content">
            @if (session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert error">
                    <strong>Periksa kembali data laporan:</strong>
                    <ul style="margin:8px 0 0;padding-left:18px">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <div class="page-layout">
                <section class="panel form-panel">
                    <form action="{{ $laporanRoute }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-grid">
                            <div class="field">
                                <label for="id_laporan">ID Laporan</label>
                                <input type="text" id="id_laporan" name="id_laporan"
                                    value="{{ old('id_laporan', 'REP-' . now()->format('Ymd') . '-' . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT)) }}"
                                    readonly>
                            </div>
                            <div class="field">
                                <label for="tanggal_pekerjaan">Tanggal Pekerjaan</label>
                                <input type="date" id="tanggal_pekerjaan" name="tanggal_pekerjaan"
                                    value="{{ old('tanggal_pekerjaan', now()->format('Y-m-d')) }}" required>
                            </div>
                            <div class="field full">
                                <label for="tugas_id">Pilih Tugas</label>
                                <select id="tugas_id" name="tugas_id" required>
                                    <option value="">-- Pilih Tugas Sesuai Jadwal --</option>
                                    @forelse ($tugas as $item)
                                        <option value="{{ data_get($item, 'id') }}" @selected((string) old('tugas_id') === (string) data_get($item, 'id'))>
                                            {{ data_get($item, 'task_code') ? data_get($item, 'task_code') . ' — ' : '' }}{{ data_get($item, 'name', data_get($item, 'nama_tugas', data_get($item, 'jenis_tugas', 'Tugas tanpa nama'))) }}@if(data_get($item, 'location', data_get($item, 'lokasi')))
                                                — {{ data_get($item, 'location', data_get($item, 'lokasi')) }}
                                            @endif
                                            @if(data_get($item, 'deadline'))
                                                (Batas:
                                                {{ \Illuminate\Support\Carbon::parse(data_get($item, 'deadline'))->format('d M Y') }})
                                            @endif
                                        </option>
                                    @empty
                                        <option value="" disabled>Belum ada tugas yang ditugaskan kepada Anda</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="field full">
                                <label for="catatan">Hasil Pekerjaan &amp; Catatan</label>
                                <textarea id="catatan" name="catatan"
                                    placeholder="Jelaskan detail pekerjaan, kendala yang dihadapi, atau jumlah pupuk/obat yang digunakan..."
                                    required>{{ old('catatan') }}</textarea>
                            </div>
                            <div class="field full">
                                <label for="foto">Dokumentasi Foto (Maks. 3)</label>
                                <label class="upload-area" for="foto">
                                    <i data-lucide="camera"></i>
                                    <strong>Ambil atau Unggah Foto</strong>
                                    <small>Format JPG/PNG, Maksimal 5MB per file</small>
                                    <input type="file" id="foto" name="foto[]" accept="image/jpeg,image/png,image/jpg"
                                        multiple>
                                </label>
                                <div class="photo-preview" id="photo-preview"></div>
                                <small id="photo-count" style="display:block;margin-top:5px;color:#697369"></small>
                            </div>
                        </div>
                        <button type="submit" class="submit-btn">▷ &nbsp; Kirim Laporan</button>
                    </form>
                </section>

                <aside class="side-info">
                    <section class="tips-card">
                        <i data-lucide="lightbulb"></i>
                        <h3>Tips Lapangan</h3>
                        <p>Pastikan foto dokumentasi jelas dan tidak buram untuk mempercepat proses verifikasi oleh
                            mandor.</p>
                    </section>
                    <section class="panel summary-card">
                        <div class="summary-title">RINGKASAN HARI INI</div>
                        <div class="summary-row"><span>Tugas Selesai</span><strong>{{ $tugasSelesai }} /
                                {{ $totalTugas }}</strong></div>
                        <div class="progress"><span style="width:{{ $persentase }}%"></span></div>
                        <p>
                            @if ($totalTugas > 0)
                                Selesaikan {{ max(0, $totalTugas - $tugasSelesai) }} tugas lagi untuk mencapai target
                                harian.
                            @else
                                Belum ada data tugas hari ini.
                            @endif
                        </p>
                    </section>
                </aside>
            </div>

            <section class="history panel">
                <div class="history-heading">
                    <h2>Riwayat Laporan</h2>
                    <div class="history-actions">
                        <label class="history-search" for="historySearch">
                            <i data-lucide="search"></i>
                            <input type="search" id="historySearch" placeholder="Cari tugas..." autocomplete="off">
                        </label>
                    </div>
                </div>
                <div class="table-wrap history-table-wrap">
                    @if ($riwayat->count())
                        <table id="history-table">
                            <thead>
                                <tr>
                                    <th>TANGGAL</th>
                                    <th>TUGAS PEKERJAAN</th>
                                    <th>STATUS VERIFIKASI</th>
                                    <th>AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($riwayat as $laporan)
                                    @php
                                        $statusText = (string) data_get($laporan, 'status_verification', data_get($laporan, 'status_verifikasi', data_get($laporan, 'status', 'Menunggu')));
                                        $status = \Illuminate\Support\Str::lower($statusText);
                                        $verified = in_array($status, ['terverifikasi', 'verified', 'disetujui', 'approved']);
                                        $tanggal = data_get($laporan, 'work_date', data_get($laporan, 'tanggal_pekerjaan', data_get($laporan, 'created_at')));
                                        $namaTugas = data_get($laporan, 'task.name')
                                            ?: data_get($laporan, 'task_name')
                                            ?: data_get($laporan, 'nama_tugas')
                                            ?: data_get($laporan, 'tugas.nama_tugas')
                                            ?: 'Laporan pekerjaan';
                                    @endphp
                                    <tr>
                                        <td>{{ $tanggal ? \Illuminate\Support\Carbon::parse($tanggal)->format('d M Y') : '-' }}
                                        </td>
                                        <td>{{ $namaTugas }}</td>
                                        <td><span class="status {{ $verified ? 'verified' : 'pending' }}"><i
                                                    data-lucide="{{ $verified ? 'check-circle' : 'clock' }}"></i>{{ $statusText }}</span>
                                        </td>
                                        @php
                                            $detailKey = data_get($laporan, 'id', $loop->index);
                                            $detailId = 'report-detail-' . $detailKey;
                                            $reportCode = data_get($laporan, 'report_code', data_get($laporan, 'id_laporan', '-'));
                                            $reportLocation = data_get($laporan, 'task_location', data_get($laporan, 'lokasi', '-')) ?: '-';
                                            $reportNotes = data_get($laporan, 'notes', data_get($laporan, 'catatan', '-')) ?: '-';
                                            $verificationNotes = data_get($laporan, 'verification_notes', data_get($laporan, 'catatan_verifikasi', ''));
                                            $reportPhotos = data_get($laporan, 'photo_paths', []);
                                            if (is_string($reportPhotos)) {
                                                $decodedPhotos = json_decode($reportPhotos, true);
                                                $reportPhotos = is_array($decodedPhotos)
                                                    ? $decodedPhotos
                                                    : (trim($reportPhotos) !== '' ? [$reportPhotos] : []);
                                            } elseif ($reportPhotos instanceof \Illuminate\Support\Collection) {
                                                $reportPhotos = $reportPhotos->all();
                                            } elseif ($reportPhotos instanceof \Traversable) {
                                                $reportPhotos = iterator_to_array($reportPhotos);
                                            }
                                            if (!is_array($reportPhotos)) {
                                                $reportPhotos = [];
                                            }
                                        @endphp
                                        <td>
                                            <button type="button" class="view-btn" data-report-detail="{{ $detailId }}"
                                                aria-label="Lihat detail {{ $reportCode }}" title="Lihat detail laporan">
                                                <i data-lucide="eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <template id="{{ $detailId }}">
                                        <div class="detail-summary">
                                            <div class="detail-field">
                                                <span>Nomor Laporan</span>
                                                <strong>{{ $reportCode }}</strong>
                                            </div>
                                            <div class="detail-field">
                                                <span>Tanggal Pekerjaan</span>
                                                <strong>{{ $tanggal ? \Illuminate\Support\Carbon::parse($tanggal)->format('d M Y') : '-' }}</strong>
                                            </div>
                                            <div class="detail-field">
                                                <span>Jenis Tugas</span>
                                                <strong>{{ $namaTugas }}</strong>
                                            </div>
                                            <div class="detail-field">
                                                <span>Lokasi</span>
                                                <strong>{{ $reportLocation }}</strong>
                                            </div>
                                            <div class="detail-field detail-field-wide">
                                                <span>Status Verifikasi</span>
                                                <strong class="detail-status {{ $verified ? 'verified' : 'pending' }}">{{ $statusText }}</strong>
                                            </div>
                                        </div>
                                        <div class="detail-section">
                                            <h3>Hasil Pekerjaan &amp; Catatan</h3>
                                            <p>{{ $reportNotes }}</p>
                                        </div>
                                        @if ($verificationNotes)
                                            <div class="detail-section">
                                                <h3>Catatan Verifikasi</h3>
                                                <p>{{ $verificationNotes }}</p>
                                            </div>
                                        @endif
                                        <div class="detail-section">
                                            <h3>Dokumentasi Foto</h3>
                                            @if (count($reportPhotos))
                                                <div class="detail-photos">
                                                    @foreach ($reportPhotos as $photoIndex => $photoPath)
                                                        @php
                                                            // Path dari database biasanya relatif, misalnya:
                                                            // laporan-pekerjaan/3/nama-file.jpg
                                                            $normalizedPhotoPath = str_replace('\\', '/', trim((string) $photoPath));
                                                            $rawPhotoPath = $normalizedPhotoPath;
                                                            $normalizedPhotoPath = preg_replace('#^.*?/(?:storage/app/(?:public|private)/)#i', '', $normalizedPhotoPath);
                                                            $normalizedPhotoPath = preg_replace('#^(?:(?:storage/app/(?:public|private)|app/(?:public|private)|public/storage|storage|public|app)/)+#i', '', $normalizedPhotoPath);
                                                            $normalizedPhotoPath = ltrim($normalizedPhotoPath, '/');
                                                            $publicPhotoUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($normalizedPhotoPath);

                                                            $photoContents = null;
                                                            $photoMimeType = 'image/jpeg';
                                                            $photoDisplayUrl = '';

                                                            // Cek kedua disk Laravel. Pada beberapa versi Laravel, disk local
                                                            // berada di storage/app/private, bukan storage/app/public.
                                                            foreach (['public', 'local'] as $photoDiskName) {
                                                                try {
                                                                    $photoDisk = \Illuminate\Support\Facades\Storage::disk($photoDiskName);
                                                                    if ($photoDisk->exists($normalizedPhotoPath)) {
                                                                        $photoContents = $photoDisk->get($normalizedPhotoPath);
                                                                        $photoMimeType = $photoDisk->mimeType($normalizedPhotoPath) ?: 'image/jpeg';
                                                                        break;
                                                                    }
                                                                } catch (\Throwable $photoReadError) {
                                                                    // Lanjutkan ke disk/lokasi berikutnya.
                                                                }
                                                            }

                                                            // Fallback untuk proyek lama atau konfigurasi storage khusus.
                                                            if ($photoContents === null) {
                                                                $photoCandidates = [
                                                                    $rawPhotoPath,
                                                                    storage_path('app/public/' . $normalizedPhotoPath),
                                                                    storage_path('app/private/' . $normalizedPhotoPath),
                                                                    storage_path('app/' . $normalizedPhotoPath),
                                                                    public_path('storage/' . $normalizedPhotoPath),
                                                                    public_path($normalizedPhotoPath),
                                                                ];

                                                                foreach ($photoCandidates as $photoCandidate) {
                                                                    if (is_file($photoCandidate) && is_readable($photoCandidate)) {
                                                                        $candidateContents = @file_get_contents($photoCandidate);
                                                                        if ($candidateContents === false) {
                                                                            continue;
                                                                        }
                                                                        $photoContents = $candidateContents;
                                                                        if (function_exists('mime_content_type')) {
                                                                            $photoMimeType = mime_content_type($photoCandidate) ?: 'image/jpeg';
                                                                        }
                                                                        break;
                                                                    }
                                                                }
                                                            }

                                                            // Jika database menyimpan URL lengkap, gunakan URL tersebut
                                                            // setelah semua kemungkinan file lokal dicoba.
                                                            if ($photoContents === null && preg_match('#^https?://#i', (string) $photoPath)) {
                                                                $photoDisplayUrl = trim((string) $photoPath);
                                                            } elseif ($photoContents !== null && strpos($photoMimeType, 'image/') === 0) {
                                                                $photoDisplayUrl = 'data:' . $photoMimeType . ';base64,' . base64_encode($photoContents);
                                                            }

                                                            if ($photoDisplayUrl === '') {
                                                                $photoDisplayUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($normalizedPhotoPath);
                                                            }
                                                        @endphp
                                                        <a href="{{ $photoDisplayUrl }}" target="_blank" rel="noopener noreferrer" title="Buka foto dokumentasi">
                                                            <img
                                                                src="{{ $photoDisplayUrl }}"
                                                                data-fallback-src="{{ $publicPhotoUrl }}"
                                                                alt="Dokumentasi laporan"
                                                                loading="lazy"
                                                                onerror="if (this.dataset.fallbackTried !== '1') { this.dataset.fallbackTried = '1'; this.src = this.dataset.fallbackSrc; this.parentElement.href = this.dataset.fallbackSrc; } else { this.style.display = 'none'; this.parentElement.classList.add('photo-load-error'); this.parentElement.textContent = 'Foto belum ditemukan pada disk public/local. Periksa photo_paths dan file di storage/app/private atau storage/app/public.'; }">
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @else
                                                <p class="detail-muted">Tidak ada foto yang dilampirkan.</p>
                                            @endif
                                        </div>
                                    </template>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="empty-history">Belum ada riwayat laporan untuk ditampilkan.</div>
                    @endif
                </div>
            </section>
        </div>

        <div class="detail-modal" id="reportDetailModal" aria-hidden="true">
            <div class="detail-modal-backdrop" data-close-report-detail></div>
            <section class="detail-modal-card" role="dialog" aria-modal="true" aria-labelledby="detailModalTitle">
                <header class="detail-modal-header">
                    <div>
                        <span class="detail-modal-eyebrow">INFORMASI LAPORAN</span>
                        <h2 id="detailModalTitle">Detail Laporan Pekerjaan</h2>
                    </div>
                    <button type="button" class="detail-modal-close" data-close-report-detail aria-label="Tutup detail">
                        <i data-lucide="x"></i>
                    </button>
                </header>
                <div class="detail-modal-content" id="reportDetailContent"></div>
                <footer class="detail-modal-footer">
                    <button type="button" class="detail-close-button" data-close-report-detail>Tutup</button>
                </footer>
            </section>
        </div>
    </main>

    <script>
        if (window.lucide) lucide.createIcons();

        // Preview dokumentasi foto.
        const photoInput = document.getElementById('foto');
        const photoPreview = document.getElementById('photo-preview');
        const photoCount = document.getElementById('photo-count');

        if (photoInput && photoPreview && photoCount) {
            photoInput.addEventListener('change', function () {
                photoPreview.innerHTML = '';
                const files = Array.from(this.files || []);

                if (files.length > 3) {
                    alert('Maksimal hanya 3 foto yang dapat diunggah.');
                    this.value = '';
                    photoCount.textContent = '';
                    return;
                }
                if (files.some(file => file.size > 5 * 1024 * 1024)) {
                    alert('Ukuran setiap foto maksimal 5 MB.');
                    this.value = '';
                    photoCount.textContent = '';
                    return;
                }
                files.forEach(file => {
                    if (!file.type.startsWith('image/')) return;
                    const img = document.createElement('img');
                    img.alt = file.name;
                    img.src = URL.createObjectURL(file);
                    photoPreview.appendChild(img);
                });
                photoCount.textContent = files.length ? files.length + ' foto dipilih' : '';
            });
        }

        // Pencarian hanya memfilter isi tabel Riwayat Laporan.
        const historySearch = document.getElementById('historySearch');
        if (historySearch) {
            historySearch.addEventListener('input', function () {
                const filter = this.value.toLowerCase().trim();
                const rows = document.querySelectorAll('#history-table tbody tr');
                rows.forEach(row => {
                    row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
                });
            });
        }

        // Buka detail laporan melalui ikon mata.
        const reportDetailModal = document.getElementById('reportDetailModal');
        const reportDetailContent = document.getElementById('reportDetailContent');
        let previousFocusedElement = null;

        function closeReportDetail() {
            if (!reportDetailModal) return;
            reportDetailModal.classList.remove('show');
            reportDetailModal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            if (previousFocusedElement) previousFocusedElement.focus();
        }

        document.querySelectorAll('[data-report-detail]').forEach(function (button) {
            button.addEventListener('click', function () {
                const templateId = this.getAttribute('data-report-detail');
                const template = document.getElementById(templateId);
                if (!template || !reportDetailModal || !reportDetailContent) return;

                previousFocusedElement = this;
                reportDetailContent.replaceChildren(template.content.cloneNode(true));
                reportDetailModal.classList.add('show');
                reportDetailModal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';

                if (window.lucide) lucide.createIcons();
                const closeButton = reportDetailModal.querySelector('.detail-modal-close');
                if (closeButton) closeButton.focus();
            });
        });

        if (reportDetailModal) {
            reportDetailModal.querySelectorAll('[data-close-report-detail]').forEach(function (element) {
                element.addEventListener('click', closeReportDetail);
            });
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && reportDetailModal?.classList.contains('show')) {
                closeReportDetail();
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            const notificationButton = document.getElementById('notificationButton');
            const notificationPanel = document.getElementById('notificationPanel');
            const notificationDot = document.getElementById('notificationDot');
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

            // Status baca disimpan di browser perangkat ini, mengikuti header staf.
            const READ_KEY = 'kebunsawit_laporan_pekerjaan_read_notifications';
            const notificationItems = Array.from(document.querySelectorAll('[data-notification-id]'));
            const markAllRead = document.getElementById('markAllRead');

            function getReadIds() {
                try {
                    return JSON.parse(localStorage.getItem(READ_KEY) || '[]');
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
                    if (indicator && isRead) indicator.remove();
                    if (!isRead) unreadCount++;
                });

                if (notificationDot) notificationDot.style.display = unreadCount > 0 ? 'block' : 'none';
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
                        console.warn('Status baca tidak dapat disimpan di browser:', error);
                    }
                    updateReadState();
                });
            });

            if (markAllRead) {
                markAllRead.addEventListener('click', function () {
                    const allIds = notificationItems.map(item => String(item.dataset.notificationId));
                    try {
                        localStorage.setItem(READ_KEY, JSON.stringify(allIds));
                    } catch (error) {
                        console.warn('Status baca tidak dapat disimpan di browser:', error);
                    }
                    updateReadState();
                });
            }
            updateReadState();

            // Pengaturan tampilan disimpan pada browser yang sedang digunakan.
            const SETTINGS_KEY = 'kebunsawit_laporan_pekerjaan_settings';
            const compactMode = document.getElementById('compactMode');
            const reduceMotion = document.getElementById('reduceMotion');
            const resetSettings = document.getElementById('resetSettings');

            function getSettings() {
                try {
                    return JSON.parse(localStorage.getItem(SETTINGS_KEY) || '{}');
                } catch (error) {
                    return {};
                }
            }

            function applySettings(settings) {
                if (compactMode) compactMode.checked = settings.compact === true;
                if (reduceMotion) reduceMotion.checked = settings.reduceMotion === true;
                document.body.classList.toggle('compact-mode', settings.compact === true);
                document.body.classList.toggle('reduce-motion', settings.reduceMotion === true);
            }

            function saveSettings() {
                const settings = {
                    compact: !!(compactMode && compactMode.checked),
                    reduceMotion: !!(reduceMotion && reduceMotion.checked)
                };
                try {
                    localStorage.setItem(SETTINGS_KEY, JSON.stringify(settings));
                } catch (error) {
                    console.warn('Pengaturan tidak dapat disimpan di browser:', error);
                }
                applySettings(settings);
            }

            applySettings(getSettings());
            if (compactMode) compactMode.addEventListener('change', saveSettings);
            if (reduceMotion) reduceMotion.addEventListener('change', saveSettings);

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
    </script>
</body>

</html>