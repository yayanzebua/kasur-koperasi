<?php extract($data); ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi - KASUR Admin</title>
    <link rel="icon" type="image/png" href="<?= BASEURL ?>/assets/images/logokasur.png">
    <link href='<?= BASEURL ?>/assets/vendor/boxicons/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="<?= BASEURL ?>/assets/css/style.css?v=20">

    <!-- Simple DataTables CSS -->
    <link href="<?= BASEURL ?>/assets/vendor/simple-datatables/dist/style.css" rel="stylesheet" type="text/css">

    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="<?= BASEURL ?>/assets/vendor/flatpickr/dist/flatpickr.min.css">

    <style>
        .text-right {
            text-align: right;
        }

        /* Filter Toolbar Styles */
        .filter-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-input {
            padding: 8px 12px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background: white;
            min-width: 220px;
        }

        /* Summary Metrics - Professional Minimalist UI (Vercel/Stripe style) */
        .metrics-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-bottom: 30px;
        }

        .report-charts-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        @media (max-width: 992px) {
            .metrics-container {
                grid-template-columns: 1fr;
                gap: 14px;
                margin-bottom: 20px;
            }

            .report-charts-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .report-header-actions {
                width: 100%;
                flex-wrap: wrap;
            }

            .report-header-actions .btn {
                flex: 1;
                justify-content: center;
                min-width: 140px;
            }

            .filter-toolbar {
                margin: 12px 12px 0 12px !important;
                padding: 12px !important;
            }

            .filter-group {
                width: 100%;
                flex-direction: column;
                align-items: stretch !important;
            }

            .filter-input {
                width: 100% !important;
                min-width: 0 !important;
            }
        }

        .metric-box {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02), 0 1px 2px rgba(0, 0, 0, 0.01);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .metric-box:active {
            transform: scale(0.98);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        /* Hover States (Vibrant Colors) */
        .metric-box.income-card:hover {
            border-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15), 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            background: rgba(16, 185, 129, 0.02);
            transform: translateY(-2px);
        }

        .metric-box.income-card:active {
            transform: scale(0.98);
        }

        .metric-box.expense-card:hover {
            border-color: #ef4444;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.15), 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            background: rgba(239, 68, 68, 0.02);
            transform: translateY(-2px);
        }

        .metric-box.expense-card:active {
            transform: scale(0.98);
        }

        .metric-box.balance-card:hover {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(91, 192, 190, 0.15), 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            background: rgba(91, 192, 190, 0.02);
            transform: translateY(-2px);
        }

        .metric-box.balance-card:active {
            transform: scale(0.98);
        }

        .bg-icon {
            position: absolute;
            right: 15px;
            bottom: 5px;
            font-size: 5.5rem;
            color: #f1f5f9;
            z-index: 0;
            pointer-events: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Hover States for BG Icon */
        .metric-box.income-card:hover .bg-icon {
            transform: scale(1.15) rotate(-20deg);
            color: #10b981;
            opacity: 0.25;
        }

        .metric-box.expense-card:hover .bg-icon {
            transform: scale(1.15) rotate(-20deg);
            color: #ef4444;
            opacity: 0.25;
        }

        .metric-box.balance-card:hover .bg-icon {
            transform: scale(1.15) rotate(-20deg);
            color: var(--primary-color);
            opacity: 0.25;
        }

        .metric-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .metric-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .metric-icon.income {
            background: #dcfce7;
            color: #15803d;
        }

        .metric-icon.expense {
            background: #fee2e2;
            color: #b91c1c;
        }

        .metric-icon.balance {
            background: #ccfbf1;
            color: #0f766e;
        }

        .metric-title {
            color: #6b7280;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.025em;
        }

        .metric-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: #111827;
            letter-spacing: -0.025em;
            line-height: 1;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .metric-value span.currency {
            font-size: 1rem;
            font-weight: 600;
            color: #9ca3af;
            margin-right: 6px;
            vertical-align: top;
            line-height: 1.5;
        }

        .metric-footer {
            display: flex;
            align-items: center;
            font-size: 0.75rem;
            color: #6b7280;
            position: relative;
            z-index: 1;
        }

        .metric-trend {
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 2px;
            padding: 2px 8px;
            border-radius: 9999px;
            font-size: 0.75rem;
            margin-right: 8px;
        }

        .trend-up {
            background: #dcfce7;
            color: #15803d;
        }

        .trend-down {
            background: #fee2e2;
            color: #b91c1c;
        }

        .trend-neutral {
            background: #f3f4f6;
            color: #4b5563;
        }
    </style>
</head>

<body>

<div class="app-layout">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="<?= BASEURL ?>/assets/images/logokasur.png" alt="KASUR" class="logo-img">
            <span class="sidebar-brand-text">Admin KASUR</span>
            <img src="<?= BASEURL ?>/assets/images/logokasur.png" alt="KASUR" class="logo-icon">
        </div>
        <ul class="nav-menu">
            <div class="nav-scroll-indicator" id="navIndicator"></div>
            <li><a href="<?= BASEURL ?>/admin/dashboard" class="nav-link" data-tooltip="Dashboard"><i class='bx bx-grid-alt'></i> <span class="nav-text">Dashboard</span></a></li>
            <li><a href="<?= BASEURL ?>/admin/anggota" class="nav-link" data-tooltip="Data Anggota"><i class='bx bx-group'></i> <span class="nav-text">Data Anggota</span></a></li>
            <li><a href="<?= BASEURL ?>/admin/transaksi" class="nav-link" data-tooltip="Transaksi Kasir"><i class='bx bx-transfer'></i> <span class="nav-text">Transaksi Kasir</span></a></li>
            <li><a href="<?= BASEURL ?>/admin/pinjaman" class="nav-link" data-tooltip="Data Pinjaman"><i class='bx bx-money'></i> <span class="nav-text">Data Pinjaman<?php if (!empty($pending_pinjaman)): ?><span style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: #ef4444; color: #fff; font-size: 0.72rem; padding: 2px 7px; border-radius: 999px; font-weight: 700;"><?= (int)$pending_pinjaman ?></span><?php endif; ?></span></a></li>
            <li><a href="<?= BASEURL ?>/admin/laporan" class="nav-link active" data-tooltip="Laporan Transaksi"><i class='bx bx-receipt'></i> <span class="nav-text">Laporan Transaksi</span></a></li>
            <li><a href="<?= BASEURL ?>/profil/index" class="nav-link" data-tooltip="Profil Admin"><i class='bx bx-user-circle'></i> <span class="nav-text">Profil Admin</span></a></li>
        </ul>
        <!-- Sidebar Footer -->
        <div class="sidebar-footer">
            <a href="<?= BASEURL ?>/auth/logout" class="nav-link text-danger" data-tooltip="Logout">
                <i class='bx bx-log-out'></i> <span class="nav-text">Logout</span>
            </a>
            <div class="sidebar-copyright">
                &copy; 2026 Yayan Zebua. All Rights Reserved.
            </div>
        </div>
    </div>

        <!-- Main Content -->
        <div class="main-content">

            <!-- Header -->
            <div class="animate-fade-in-up"
                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <i class="bx bx-menu" id="sidebarToggle"
                        style="font-size: 1.8rem; cursor: pointer; color: var(--text-color);"
                        data-html2canvas-ignore="true"></i>
                    <div>
                        <h2 style="margin: 0;">Laporan Arus Kas Koperasi</h2>
                        <p class="text-muted" style="margin-top: 5px; margin-bottom: 0;">Rekapitulasi transaksi simpan
                            pinjam seluruh anggota.</p>
                    </div>
                </div>
                <div class="report-header-actions" style="display: flex; gap: 12px; align-items: center;"
                    data-html2canvas-ignore="true">
                    <button class="btn btn-outline" id="btnDownloadPdf"
                        style="display: flex; align-items: center; gap: 8px; height: 42px; padding: 0 20px; font-weight: 600; white-space: nowrap;"><i
                            class='bx bxs-file-pdf' style="font-size: 1.2rem; margin:0; transform:none;"></i> Download
                        PDF</button>
                    <a href="<?= BASEURL ?>/admin/exportExcel" class="btn btn-primary" id="btnExportExcel"
                        style="display: flex; align-items: center; gap: 8px; height: 42px; padding: 0 20px; font-weight: 600; white-space: nowrap; text-decoration: none; border-radius: 8px;"><i
                            class='bx bxs-file-export' style="font-size: 1.2rem; margin:0; transform:none;"></i> Export
                        Excel</a>
                </div>
            </div>

            <!-- Summary Metrics -->
            <div class="metrics-container animate-fade-in-up delay-100">
                <div class="metric-box income-card">
                    <i class='bx bx-archive-in bg-icon'></i>
                    <div class="metric-header">
                        <div class="metric-icon income"><i class='bx bxs-archive-in'></i></div>
                        <div class="metric-title">TOTAL PEMASUKAN</div>
                    </div>
                    <div class="metric-value">
                        <span class="currency">Rp</span><span class="count-up" data-value="<?= $total_masuk ?>">0</span>
                    </div>
                    <div class="metric-footer">
                        <span class="metric-trend trend-up"><i class='bx bx-up-arrow-alt'></i> 12%</span>
                        <span>vs bulan lalu</span>
                    </div>
                </div>

                <div class="metric-box expense-card">
                    <i class='bx bx-archive-out bg-icon'></i>
                    <div class="metric-header">
                        <div class="metric-icon expense"><i class='bx bxs-archive-out'></i></div>
                        <div class="metric-title">TOTAL PENGELUARAN</div>
                    </div>
                    <div class="metric-value">
                        <span class="currency">Rp</span><span class="count-up"
                            data-value="<?= $total_keluar ?>">0</span>
                    </div>
                    <div class="metric-footer">
                        <span class="metric-trend trend-down"><i class='bx bx-down-arrow-alt'></i> 5%</span>
                        <span>vs bulan lalu</span>
                    </div>
                </div>

                <div class="metric-box balance-card">
                    <i class='bx bx-building-house bg-icon'></i>
                    <div class="metric-header">
                        <div class="metric-icon balance"><i class='bx bxs-bank'></i></div>
                        <div class="metric-title">SALDO BERSIH KOPERASI</div>
                    </div>
                    <div class="metric-value">
                        <span class="currency">Rp</span><span class="count-up"
                            data-value="<?= $saldo_bersih ?>">0</span>
                    </div>
                    <div class="metric-footer">
                        <span class="metric-trend trend-neutral"><i class='bx bx-minus'></i> 0%</span>
                        <span>relatif stabil</span>
                    </div>
                </div>
            </div>

            <!-- Analytics Chart Section -->
            <div class="animate-fade-in-up delay-200 report-charts-grid">
                <div class="card" style="margin-bottom: 0; padding: 16px;">
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid var(--border-color);">
                        <h3
                            style="display: flex; align-items: center; gap: 8px; font-size: 1rem; color: var(--text-color); margin: 0;">
                            <i class='bx bx-line-chart' style="color: var(--primary-color); font-size: 1.2rem;"></i>
                            Tren Simpanan & Pinjaman
                        </h3>
                    </div>
                    <div style="height: 220px; width: 100%;">
                        <canvas id="trenChart"></canvas>
                    </div>
                </div>

                <div class="card" style="margin-bottom: 0; padding: 16px;">
                    <div
                        style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid var(--border-color);">
                        <h3
                            style="display: flex; align-items: center; gap: 8px; font-size: 1rem; color: var(--text-color); margin: 0;">
                            <i class='bx bx-pie-chart-alt-2' style="color: #f59e0b; font-size: 1.2rem;"></i> Komposisi
                            Aset Koperasi
                        </h3>
                    </div>
                    <div
                        style="height: 220px; width: 100%; display: flex; justify-content: center; align-items: center; padding: 5px;">
                        <canvas id="komposisiChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="card animate-fade-in-up delay-300" style="padding: 0;">
                <!-- Filter Toolbar -->
                <div class="filter-toolbar"
                    style="margin: 20px 20px 0 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 15px;"
                    data-html2canvas-ignore="true">
                    <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">
                        <div class="filter-group" style="display: flex; align-items: center; gap: 8px;">
                            <label for="dateRange"
                                style="font-weight: 600; font-size: 0.88rem; color: #374151; display: flex; align-items: center; gap: 5px;">
                                <i class='bx bx-calendar' style="font-size: 1.1rem; color: #64748b;"></i> Rentang Waktu:
                            </label>
                            <div style="position: relative; display: inline-flex; align-items: center;">
                                <input type="text" id="dateRange" class="filter-input" placeholder="Pilih Tanggal..."
                                    style="padding-right: 28px; cursor: pointer; min-width: 210px;">
                                <button type="button" id="btnClearDate"
                                    style="display: none; position: absolute; right: 8px; background: #e2e8f0; border: none; border-radius: 50%; width: 18px; height: 18px; cursor: pointer; color: #475569; font-size: 11px; line-height: 1; align-items: center; justify-content: center;"
                                    title="Reset Tanggal">&times;</button>
                            </div>
                        </div>
                        <div class="filter-group" style="display: flex; align-items: center; gap: 8px;">
                            <label for="filterJenis"
                                style="font-weight: 600; font-size: 0.88rem; color: #374151; display: flex; align-items: center; gap: 5px;">
                                <i class='bx bx-filter' style="font-size: 1.1rem; color: #64748b;"></i> Jenis:
                            </label>
                            <select id="filterJenis" class="filter-input" style="min-width: 170px; cursor: pointer;">
                                <option value="Semua">Semua Transaksi</option>
                                <option value="Masuk">Hanya Pemasukan</option>
                                <option value="Keluar">Hanya Pengeluaran</option>
                            </select>
                        </div>
                    </div>
                    <div id="filterStatusBadge"
                        style="display: none; align-items: center; gap: 6px; font-size: 0.78rem; font-weight: 600; color: #0f766e; background: #f0fdfa; border: 1px solid #ccfbf1; padding: 4px 10px; border-radius: 20px;">
                        <i class='bx bx-check-circle'></i> <span id="filterStatusText">Filter Aktif</span>
                        <button type="button" id="btnResetAllFilters"
                            style="background: none; border: none; cursor: pointer; color: #0d9488; text-decoration: underline; font-size: 0.75rem; margin-left: 4px; padding: 0;">Reset</button>
                    </div>
                </div>

                <!-- Table Container -->
                <div style="padding: 20px; overflow-x: auto;">
                    <table class="table" id="dataTable">
                        <thead>
                            <tr>
                                <th>ID Transaksi</th>
                                <th>Waktu & Tanggal</th>
                                <th>Nama Anggota</th>
                                <th>Keterangan / Uraian</th>
                                <th>Status Mutasi</th>
                                <th class="text-right">Nominal (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mutasi as $m): ?>
                                <tr data-date="<?= date('Y-m-d', strtotime($m['tanggal'])) ?>"
                                    data-type="<?= $m['tipe'] ?>">
                                    <td><span
                                            style="color: #6b7280; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 0.8rem;">#TRX-<?= sprintf('%05d', $m['id']) ?></span>
                                    </td>
                                    <td data-date="<?= date('Y-m-d', strtotime($m['tanggal'])) ?>"
                                        data-order="<?= date('Y-m-d H:i:s', strtotime($m['tanggal'])) ?>">
                                        <div style="font-weight: 500; color: #111827;"><?= formatTglIndo($m['tanggal']) ?>
                                        </div>
                                        <div style="font-size: 0.75rem; color: #6b7280; margin-top: 2px;">
                                            <?= date('H:i:s', strtotime($m['tanggal'])) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="display:flex; align-items:center; gap:12px;">
                                            <div
                                                style="width: 28px; height: 28px; border-radius: 50%; background: #f3f4f6; display:flex; justify-content:center; align-items:center; color: #9ca3af;">
                                                <i class='bx bxs-user'></i>
                                            </div>
                                            <div>
                                                <div style="font-weight:500; color: #111827;">
                                                    <?= htmlspecialchars($m['nama']) ?>
                                                </div>
                                                <div
                                                    style="font-size: 0.75rem; color: #6b7280; font-family: monospace; margin-top: 2px;">
                                                    <?= htmlspecialchars($m['nik']) ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="display:flex; align-items:center; gap:8px;">
                                            <i class='bx <?= $m['tipe'] == 'masuk' ? 'bx-down-arrow-circle' : 'bx-up-arrow-circle' ?>'
                                                style="font-size: 1.25rem; color: #9ca3af;"></i>
                                            <div>
                                                <div style="font-weight: 500; color: #111827;">
                                                    <?= htmlspecialchars($m['keterangan']) ?>
                                                </div>
                                                <div style="font-size: 0.75rem; color: #6b7280; margin-top: 2px;">Ref:
                                                    <?= strtoupper(substr(md5($m['id']), 0, 8)) ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-type="<?= $m['tipe'] ?>">
                                        <?php if ($m['tipe'] == 'masuk'): ?>
                                            <span
                                                style="display: inline-flex; align-items: center; gap: 6px; font-weight: 500; color: #374151;">
                                                <i class='bx bxs-circle' style="font-size: 6px; color: #10b981;"></i> Kredit
                                            </span>
                                        <?php else: ?>
                                            <span
                                                style="display: inline-flex; align-items: center; gap: 6px; font-weight: 500; color: #374151;">
                                                <i class='bx bxs-circle' style="font-size: 6px; color: #ef4444;"></i> Debit
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-right" style="font-weight:600; font-size: 1rem; color: #111827;">
                                        <span
                                            style="font-size: 0.8rem; color: #6b7280; font-weight: normal; margin-right: 2px;">Rp</span><?= number_format($m['jumlah'], 0, ',', '.') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- SweetAlert2 -->
    <script src="<?= BASEURL ?>/assets/vendor/sweetalert2/dist/sweetalert2.all.min.js"></script>
    <!-- Flatpickr -->
    <script src="<?= BASEURL ?>/assets/vendor/flatpickr/dist/flatpickr.min.js"></script>
    <script src="<?= BASEURL ?>/assets/vendor/flatpickr/dist/l10n/id.js"></script>
    <!-- Simple DataTables -->
    <script src="<?= BASEURL ?>/assets/vendor/simple-datatables/dist/umd/simple-datatables.js"
        type="text/javascript"></script>
    <!-- Chart.js -->
    <script src="<?= BASEURL ?>/assets/vendor/chart.js/dist/chart.umd.js"></script>

    <script>
        // Helper functions for safe extraction from DataTable row/cells
        function formatTglIndoJS(dateStr) {
            if (!dateStr) return "";
            const parts = dateStr.split("-");
            if (parts.length !== 3) return dateStr;
            const months = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
            const day = parts[2].padStart(2, "0");
            const month = months[parseInt(parts[1], 10) - 1] || parts[1];
            const year = parts[0];
            return `${day} ${month} ${year}`;
        }

        function getRowDate(cell, row) {
            if (row && row.attributes && row.attributes["data-date"]) {
                return row.attributes["data-date"];
            }
            if (cell && cell.attributes && cell.attributes["data-date"]) {
                return cell.attributes["data-date"];
            }
            let text = "";
            if (typeof cell === "string") {
                text = cell;
            } else if (cell && typeof cell.text === "string") {
                text = cell.text;
            } else if (cell && typeof cell.data === "string") {
                text = cell.data;
            }
            const match = text.match(/\d{4}[-/]\d{2}[-/]\d{2}/);
            if (match) return match[0].replace(/\//g, "-");

            const matchIndo = text.match(/(\d{1,2})\s+([A-Za-z]{3})\s+(\d{4})/);
            if (matchIndo) {
                const monthMap = {
                    'jan': '01', 'feb': '02', 'mar': '03', 'apr': '04', 'mei': '05', 'may': '05',
                    'jun': '06', 'jul': '07', 'agu': '08', 'aug': '08', 'sep': '09', 'okt': '10', 'oct': '10',
                    'nov': '11', 'des': '12', 'dec': '12'
                };
                const day = matchIndo[1].padStart(2, '0');
                const mKey = matchIndo[2].toLowerCase();
                const mNum = monthMap[mKey] || '01';
                const year = matchIndo[3];
                return `${year}-${mNum}-${day}`;
            }
            return "";
        }

        function getRowType(cell, row) {
            if (row && row.attributes && row.attributes["data-type"]) {
                return String(row.attributes["data-type"]).toLowerCase();
            }
            if (cell && cell.attributes && cell.attributes["data-type"]) {
                return String(cell.attributes["data-type"]).toLowerCase();
            }
            let text = "";
            if (typeof cell === "string") {
                text = cell;
            } else if (cell && typeof cell.text === "string") {
                text = cell.text;
            } else if (cell && typeof cell.data === "string") {
                text = cell.data;
            }
            const lower = text.toLowerCase();
            if (lower.includes("kredit") || lower.includes("masuk")) return "masuk";
            if (lower.includes("debit") || lower.includes("keluar")) return "keluar";
            return "";
        }

        function matchDate(targetTerms, dateVal) {
            if (!targetTerms || targetTerms.length === 0) return true;
            if (!dateVal) return false;
            if (targetTerms.length >= 2) {
                return dateVal >= targetTerms[0] && dateVal <= targetTerms[1];
            } else if (targetTerms.length === 1) {
                return dateVal === targetTerms[0];
            }
            return true;
        }

        function matchType(targetType, typeVal) {
            if (!targetType || targetType === "semua") return true;
            return typeVal === targetType;
        }

        // Init DataTables
        window.dataTable = new simpleDatatables.DataTable("#dataTable", {
            searchable: true,
            fixedHeight: false,
            perPage: 10,
            labels: {
                placeholder: "Cari transaksi, anggota...",
                perPage: "Data per halaman",
                noRows: "Tidak ada data transaksi yang ditemukan",
                noResults: "Tidak ada data transaksi yang ditemukan",
                info: "Menampilkan {start} - {end} dari {rows} total transaksi",
            }
        });

        const dataTable = window.dataTable;

        // State for active filters
        let activeDateTerms = [];
        let activeTypeTerm = "Semua";

        window.applyReportFilters = function () {
            const isFilterActive = (activeTypeTerm && activeTypeTerm !== "Semua") || (activeDateTerms && activeDateTerms.length > 0);

            // Get search input value if user typed in search bar
            const searchInput = dataTable.wrapperDOM ? dataTable.wrapperDOM.querySelector(".datatable-input") : null;
            const searchTerm = searchInput ? searchInput.value.trim().toLowerCase() : "";

            if (!isFilterActive && !searchTerm) {
                dataTable._searchQueries = [];
                dataTable._searchData = [];
                dataTable._currentPage = 1;
                if (dataTable.wrapperDOM) {
                    dataTable.wrapperDOM.classList.remove("search-results");
                }
                dataTable.update();
            } else {
                const matchingIndices = [];
                const targetType = (activeTypeTerm || "Semua").toLowerCase();

                dataTable.data.data.forEach((row, idx) => {
                    const cellDate = row.cells ? row.cells[1] : null;
                    const cellType = row.cells ? row.cells[4] : null;

                    const rowDate = getRowDate(cellDate, row);
                    const rowType = getRowType(cellType, row);

                    const matchesDate = matchDate(activeDateTerms, rowDate);
                    const matchesType = matchType(targetType, rowType);

                    let matchesSearch = true;
                    if (searchTerm) {
                        matchesSearch = row.cells.some(c => {
                            let cText = "";
                            if (typeof c === "string") cText = c;
                            else if (c && typeof c.text === "string") cText = c.text;
                            else if (c && typeof c.data === "string") cText = c.data;
                            return cText.toLowerCase().includes(searchTerm);
                        });
                    }

                    if (matchesDate && matchesType && matchesSearch) {
                        matchingIndices.push(idx);
                    }
                });

                dataTable._searchQueries = [{
                    source: "report-filter",
                    terms: ["filter-applied"],
                    columns: undefined
                }];
                dataTable._searchData = matchingIndices;
                dataTable._currentPage = 1;

                if (matchingIndices.length > 0) {
                    if (dataTable.wrapperDOM) {
                        dataTable.wrapperDOM.classList.add("search-results");
                    }
                    dataTable.update();
                } else {
                    if (dataTable.wrapperDOM) {
                        dataTable.wrapperDOM.classList.remove("search-results");
                    }
                    dataTable.setMessage(dataTable.options.labels.noResults || "Tidak ada data transaksi yang ditemukan");
                }
            }

            // Update filter status badge
            const badge = document.getElementById("filterStatusBadge");
            const badgeText = document.getElementById("filterStatusText");
            if (badge && badgeText) {
                if (isFilterActive) {
                    let desc = [];
                    if (activeDateTerms.length === 2) {
                        desc.push(formatTglIndoJS(activeDateTerms[0]) + " s/d " + formatTglIndoJS(activeDateTerms[1]));
                    } else if (activeDateTerms.length === 1) {
                        desc.push(formatTglIndoJS(activeDateTerms[0]));
                    }
                    if (activeTypeTerm !== "Semua") {
                        desc.push(activeTypeTerm === "Masuk" ? "Hanya Pemasukan" : "Hanya Pengeluaran");
                    }
                    badgeText.textContent = desc.join(" • ");
                    badge.style.display = "inline-flex";
                } else {
                    badge.style.display = "none";
                }
            }
        };

        // Also re-apply report filters when user types in the search bar
        if (dataTable.wrapperDOM) {
            dataTable.wrapperDOM.addEventListener("input", function (e) {
                const inputSelector = ".datatable-input";
                if (e.target && e.target.matches && e.target.matches(inputSelector)) {
                    const isFilterActive = (activeTypeTerm && activeTypeTerm !== "Semua") || (activeDateTerms && activeDateTerms.length > 0);
                    if (isFilterActive) {
                        setTimeout(() => window.applyReportFilters(), 10);
                    }
                }
            });
        }

        // Init Flatpickr with immediate reactive filtering
        const dateRangeInput = document.getElementById("dateRange");
        const btnClearDate = document.getElementById("btnClearDate");
        window.fp = flatpickr("#dateRange", {
            mode: "range",
            dateFormat: "d M Y",
            locale: "id",
            conjunction: " s/d ",
            onChange: function (selectedDates, dateStr, instance) {
                if (selectedDates.length === 2) {
                    const d1 = instance.formatDate(selectedDates[0], "Y-m-d");
                    const d2 = instance.formatDate(selectedDates[1], "Y-m-d");
                    activeDateTerms = [d1, d2];
                    if (btnClearDate) btnClearDate.style.display = "inline-flex";
                    window.applyReportFilters();
                } else if (selectedDates.length === 0) {
                    activeDateTerms = [];
                    if (btnClearDate) btnClearDate.style.display = "none";
                    window.applyReportFilters();
                }
            },
            onClose: function (selectedDates, dateStr, instance) {
                if (selectedDates.length === 1) {
                    const d = instance.formatDate(selectedDates[0], "Y-m-d");
                    activeDateTerms = [d, d];
                    if (btnClearDate) btnClearDate.style.display = "inline-flex";
                    window.applyReportFilters();
                } else if (selectedDates.length === 0) {
                    activeDateTerms = [];
                    if (btnClearDate) btnClearDate.style.display = "none";
                    window.applyReportFilters();
                }
            }
        });

        // Clear Date Button
        if (btnClearDate) {
            btnClearDate.addEventListener("click", function (e) {
                e.preventDefault();
                window.fp.clear();
                activeDateTerms = [];
                this.style.display = "none";
                window.applyReportFilters();
            });
        }

        // Input listener for manual clearing
        if (dateRangeInput) {
            dateRangeInput.addEventListener("input", function () {
                if (!this.value.trim()) {
                    window.fp.clear();
                    activeDateTerms = [];
                    if (btnClearDate) btnClearDate.style.display = "none";
                    window.applyReportFilters();
                }
            });
        }

        // Filter Jenis select immediate reactive change
        const filterJenisSelect = document.getElementById("filterJenis");
        if (filterJenisSelect) {
            const handleJenisChange = function () {
                activeTypeTerm = this.value;
                window.applyReportFilters();
            };
            filterJenisSelect.addEventListener("change", handleJenisChange);
            filterJenisSelect.addEventListener("input", handleJenisChange);
        }

        // Reset all filters button
        const btnResetAll = document.getElementById("btnResetAllFilters");
        if (btnResetAll) {
            btnResetAll.addEventListener("click", function (e) {
                e.preventDefault();
                window.fp.clear();
                activeDateTerms = [];
                if (btnClearDate) btnClearDate.style.display = "none";
                if (filterJenisSelect) filterJenisSelect.value = "Semua";
                activeTypeTerm = "Semua";
                window.applyReportFilters();
            });
        }

        // Number Counter Animation
        document.addEventListener("DOMContentLoaded", () => {
            const formatRupiah = (number) => {
                return new Intl.NumberFormat('id-ID').format(Math.floor(number));
            };

            const countUpElements = document.querySelectorAll('.count-up');

            countUpElements.forEach(el => {
                const target = parseInt(el.getAttribute('data-value'), 10);
                const duration = 2000; // 2 seconds
                const frameRate = 30; // ms per frame
                const totalFrames = Math.round(duration / frameRate);
                let frame = 0;

                // Easing function (easeOutExpo)
                const easeOutExpo = (x) => {
                    return x === 1 ? 1 : 1 - Math.pow(2, -10 * x);
                };

                const counter = setInterval(() => {
                    frame++;
                    const progress = easeOutExpo(frame / totalFrames);
                    const currentVal = target * progress;

                    el.innerText = formatRupiah(currentVal);

                    if (frame >= totalFrames) {
                        el.innerText = formatRupiah(target);
                        clearInterval(counter);
                    }
                }, frameRate);
            });
        });

        // Init Smooth Area Chart (Tren Arus Kas 6 Bulan Terakhir dari Database)
        const reportChartData = <?= json_encode($chart_data ?? ['labels' => [], 'masuk' => [], 'keluar' => []]) ?>;
        const ctxTren = document.getElementById('trenChart').getContext('2d');

        // Create Gradients
        const gradientSimpanan = ctxTren.createLinearGradient(0, 0, 0, 400);
        gradientSimpanan.addColorStop(0, 'rgba(91, 192, 190, 0.4)');
        gradientSimpanan.addColorStop(1, 'rgba(91, 192, 190, 0.05)');

        const gradientPinjaman = ctxTren.createLinearGradient(0, 0, 0, 400);
        gradientPinjaman.addColorStop(0, 'rgba(245, 158, 11, 0.4)');
        gradientPinjaman.addColorStop(1, 'rgba(245, 158, 11, 0.05)');

        new Chart(ctxTren, {
            type: 'line',
            data: {
                labels: reportChartData.labels,
                datasets: [
                    {
                        label: 'Pemasukan (Setoran & Cicilan)',
                        data: reportChartData.masuk,
                        borderColor: '#5bc0be',
                        backgroundColor: gradientSimpanan,
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: '#5bc0be',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 3,
                        pointHoverRadius: 6,
                        pointHitRadius: 10
                    },
                    {
                        label: 'Pengeluaran (Penarikan & Pencairan)',
                        data: reportChartData.keluar,
                        borderColor: '#f59e0b',
                        backgroundColor: gradientPinjaman,
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: '#f59e0b',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 3,
                        pointHoverRadius: 6,
                        pointHitRadius: 10
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { size: 13, family: "'Inter', sans-serif" }
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        usePointStyle: true,
                        backgroundColor: 'rgba(255, 255, 255, 0.95)',
                        titleColor: '#111827',
                        titleFont: { family: "'Inter', sans-serif", size: 14, weight: 'bold' },
                        bodyColor: '#4b5563',
                        bodyFont: { family: "'Inter', sans-serif", size: 13 },
                        borderColor: '#e5e7eb',
                        borderWidth: 1,
                        padding: 12,
                        boxPadding: 6,
                        callbacks: {
                            label: function (context) {
                                return context.dataset.label + ': Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y || 0);
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false, drawBorder: false },
                        border: { display: false },
                        ticks: { font: { family: "'Inter', sans-serif" }, color: '#9ca3af' }
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { borderDash: [4, 4], color: '#f3f4f6', drawBorder: false },
                        ticks: {
                            font: { family: "'Inter', sans-serif" },
                            color: '#9ca3af',
                            maxTicksLimit: 5,
                            padding: 10
                        }
                    }
                },
                interaction: { mode: 'index', intersect: false },
                animation: {
                    duration: 1500,
                    easing: 'easeOutQuart'
                }
            }
        });

        // Init Doughnut Chart (Komposisi Aset Koperasi)
        const ctxKomposisi = document.getElementById('komposisiChart').getContext('2d');
        new Chart(ctxKomposisi, {
            type: 'doughnut',
            data: {
                labels: ['Kas Simpanan', 'Piutang Pinjaman'],
                datasets: [{
                    data: [<?= (float) ($total_kas ?? 0) ?>, <?= (float) ($total_piutang ?? 0) ?>],
                    backgroundColor: [
                        '#5bc0be', // Teal
                        '#f59e0b'  // Orange/Yellow
                    ],
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                animation: {
                    animateScale: true,
                    animateRotate: true,
                    duration: 1500,
                    easing: 'easeOutQuart'
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { size: 13, family: "'Inter', sans-serif" }
                        }
                    },
                    tooltip: {
                        usePointStyle: true,
                        backgroundColor: 'rgba(255, 255, 255, 0.95)',
                        titleColor: '#111827',
                        titleFont: { family: "'Inter', sans-serif", size: 14, weight: 'bold' },
                        bodyColor: '#4b5563',
                        bodyFont: { family: "'Inter', sans-serif", size: 13 },
                        borderColor: '#e5e7eb',
                        borderWidth: 1,
                        padding: 12,
                        callbacks: {
                            label: function (context) {
                                return ' ' + context.label + ': Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed || 0);
                            }
                        }
                    }
                }
            }
        });

        // Logout Interceptor
        document.querySelectorAll('a[href*="/auth/logout"]').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const url = this.getAttribute('href');
                Swal.fire({
                    title: 'Konfirmasi Logout',
                    text: 'Apakah Anda yakin ingin keluar?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#5bc0be',
                    cancelButtonColor: '#dc3545',
                    confirmButtonText: 'Ya, Logout',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            html: `
                        <div class="swal-kasur-spinner-container">
                            <div class="swal-kasur-circular-spinner"></div>
                            <img src="<?= BASEURL ?>/assets/images/logokasur.png" alt="Loading" class="swal-kasur-loading-logo">
                        </div>
                        <h3 style="color: #ffffff; font-weight: 800; letter-spacing: 1px; margin-top: 15px; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">
                            Loading...
                        </h3>
                        <p style="color: rgba(255,255,255,0.9); font-size: 0.95rem; margin-top: 5px; text-shadow: 0 1px 2px rgba(0,0,0,0.5);">Sedang keluar dari sistem</p>
                    `,
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            background: 'transparent',
                            backdrop: 'rgba(0,0,0,0.6)',
                            customClass: {
                                popup: 'swal-transparent-popup'
                            }
                        });
                        setTimeout(() => {
                            window.location.href = url;
                        }, 3000);
                    }
                });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.querySelector('.sidebar');

            if (sidebarToggle && sidebar) {
                if (localStorage.getItem('sidebarState') === 'collapsed' && window.innerWidth > 768) { sidebar.classList.add('collapsed'); }
                sidebarToggle.addEventListener('click', function (e) {
                    e.stopPropagation();
                    sidebar.classList.toggle('collapsed');
                    if (window.innerWidth > 768) { localStorage.setItem('sidebarState', sidebar.classList.contains('collapsed') ? 'collapsed' : 'open'); }
                });

                document.addEventListener('click', function (e) {
                    if (window.innerWidth <= 768 && sidebar.classList.contains('collapsed')) {
                        if (!sidebar.contains(e.target)) {
                            sidebar.classList.remove('collapsed');
                        }
                    }
                });
            }
        });

        // Sidebar Active Indicator Logic
        document.addEventListener('DOMContentLoaded', () => {
            const indicator = document.getElementById('navIndicator');
            const activeLink = document.querySelector('.nav-link.active');
            const navLinks = document.querySelectorAll('.nav-link');

            function moveIndicator(element) {
                if (!element || !indicator) return;
                const li = element.parentElement;
                indicator.style.top = `${li.offsetTop}px`;
                indicator.style.height = `${li.offsetHeight}px`;
            }

            setTimeout(() => {
                if (activeLink) moveIndicator(activeLink);
            }, 100);

            navLinks.forEach(link => {
                link.addEventListener('mouseenter', function () {
                    moveIndicator(this);
                });
                link.addEventListener('mouseleave', function () {
                    if (activeLink) moveIndicator(activeLink);
                });
            });
        });
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        document.getElementById('btnDownloadPdf').addEventListener('click', function () {
            if (typeof html2pdf === 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Library PDF Tidak Tersedia',
                    text: 'Koneksi internet diperlukan untuk memuat generator PDF, atau gunakan Export Excel.',
                    confirmButtonColor: '#5bc0be'
                });
                return;
            }
            const element = document.getElementById('pdf-export-template');

            // We must temporarily display it so html2canvas can capture its height properly
            element.style.display = 'block';

            Swal.fire({
                title: 'Memproses PDF...',
                html: 'Mohon tunggu sebentar, dokumen sedang di-generate.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading()
                }
            });

            const opt = {
                margin: [0.3, 0.3, 0.3, 0.3],
                filename: 'Laporan_Arus_Kas_Koperasi_<?= date("Ymd") ?>.pdf',
                image: { type: 'jpeg', quality: 1.0 },
                html2canvas: { scale: 2, useCORS: true, logging: false },
                jsPDF: { unit: 'in', format: 'legal', orientation: 'landscape' }
            };

            html2pdf().set(opt).from(element).save().then(() => {
                // Hide it again
                element.style.display = 'none';
                Swal.close();
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'PDF Laporan telah berhasil diunduh.',
                    confirmButtonColor: '#10b981'
                });
            });
        });

        document.getElementById('btnExportExcel').addEventListener('click', function (e) {
            e.preventDefault();
            const url = this.getAttribute('href');

            Swal.fire({
                title: 'Memproses Excel...',
                html: 'Mohon tunggu sebentar, file Excel sedang di-generate.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading()
                }
            });

            fetch(url)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');

                    let filename = 'Laporan_Arus_Kas_KASUR.xlsx';
                    const disposition = response.headers.get('content-disposition');
                    if (disposition && disposition.indexOf('attachment') !== -1) {
                        const filenameRegex = /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/;
                        const matches = filenameRegex.exec(disposition);
                        if (matches != null && matches[1]) {
                            filename = matches[1].replace(/['"]/g, '');
                        }
                    }
                    return response.blob().then(blob => ({ blob, filename }));
                })
                .then(({ blob, filename }) => {
                    const downloadUrl = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.style.display = 'none';
                    a.href = downloadUrl;
                    a.download = decodeURIComponent(filename);
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(downloadUrl);
                    document.body.removeChild(a);

                    Swal.close();
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'File Excel Laporan telah berhasil diunduh.',
                        confirmButtonColor: '#10b981'
                    });
                })
                .catch(err => {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Terjadi kesalahan saat mengunduh file.',
                        confirmButtonColor: '#10b981'
                    });
                });
        });
    </script>
    <!-- Hidden Template for PDF Export -->
    <div id="pdf-export-template"
        style="display: none; width: 100%; background: #ffffff; padding: 30px; font-family: 'Helvetica', 'Arial', sans-serif;">
        <!-- Kop Surat -->
        <div
            style="display: flex; justify-content: space-between; align-items: center; border-bottom: 4px solid #1A6B63; padding-bottom: 15px; margin-bottom: 25px;">
            <img src="<?= BASEURL ?>/assets/images/logokasur.png"
                style="width: 85px; height: 85px; object-fit: contain;">
            <div style="text-align: center; flex: 1;">
                <h1 style="margin: 0; color: #1A6B63; font-size: 26px; font-weight: bold; letter-spacing: 1px;">KASUR
                    (Koperasi Aman Simpanan Untuk Rakyat)</h1>
                <h3 style="margin: 8px 0 0 0; color: #111827; font-size: 16px; font-weight: bold;">LAPORAN ARUS KAS
                    KOPERASI</h3>
                <p style="margin: 5px 0 0 0; color: #4B5563; font-size: 13px;">Rekapitulasi Transaksi Simpan Pinjam
                    Seluruh Anggota</p>
            </div>
            <img src="<?= BASEURL ?>/assets/images/logokasur.png"
                style="width: 85px; height: 85px; object-fit: contain;">
        </div>

        <!-- Info & Summary -->
        <div style="display: flex; justify-content: space-between; margin-bottom: 25px; align-items: flex-end;">
            <div style="font-size: 13px; color: #374151; line-height: 1.6;">
                <p style="margin: 0;"><strong>Tanggal Cetak:</strong> <?= date('d F Y, H:i') ?> WIB</p>
                <p style="margin: 0;"><strong>Total Record:</strong> <?= count($mutasi) ?> transaksi</p>
            </div>

            <div style="display: flex; gap: 15px;">
                <div
                    style="border: 1px solid #A7F3D0; border-radius: 6px; padding: 10px 15px; background: #ECFDF5; text-align: center; min-width: 140px;">
                    <div style="font-size: 10px; font-weight: bold; color: #065F46; margin-bottom: 5px;">TOTAL PEMASUKAN
                    </div>
                    <div style="font-size: 15px; font-weight: bold; color: #065F46;">Rp
                        <?= number_format($total_masuk, 0, ',', '.') ?>
                    </div>
                </div>
                <div
                    style="border: 1px solid #FECACA; border-radius: 6px; padding: 10px 15px; background: #FEF2F2; text-align: center; min-width: 140px;">
                    <div style="font-size: 10px; font-weight: bold; color: #991B1B; margin-bottom: 5px;">TOTAL
                        PENGELUARAN</div>
                    <div style="font-size: 15px; font-weight: bold; color: #991B1B;">Rp
                        <?= number_format($total_keluar, 0, ',', '.') ?>
                    </div>
                </div>
                <div
                    style="border: 1px solid #BFDBFE; border-radius: 6px; padding: 10px 15px; background: #EFF6FF; text-align: center; min-width: 140px;">
                    <div style="font-size: 10px; font-weight: bold; color: #1E3A8A; margin-bottom: 5px;">SALDO BERSIH
                    </div>
                    <div style="font-size: 15px; font-weight: bold; color: #1E3A8A;">Rp
                        <?= number_format($saldo_bersih, 0, ',', '.') ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Data -->
        <table style="width: 100%; border-collapse: collapse; font-size: 12px;">
            <thead>
                <tr style="background: #1A6B63; color: white;">
                    <th style="padding: 10px 6px; border: 1px solid #134e4a; text-align: center; width: 4%;">No</th>
                    <th style="padding: 10px 6px; border: 1px solid #134e4a; text-align: center; width: 12%;">ID
                        Transaksi</th>
                    <th style="padding: 10px 6px; border: 1px solid #134e4a; text-align: left; width: 14%;">Tanggal &
                        Waktu</th>
                    <th style="padding: 10px 6px; border: 1px solid #134e4a; text-align: left; width: 20%;">Nama Anggota
                    </th>
                    <th style="padding: 10px 6px; border: 1px solid #134e4a; text-align: left; width: 22%;">Keterangan
                    </th>
                    <th style="padding: 10px 6px; border: 1px solid #134e4a; text-align: center; width: 10%;">Status
                    </th>
                    <th style="padding: 10px 6px; border: 1px solid #134e4a; text-align: right; width: 18%;">Nominal
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                foreach ($mutasi as $m):
                    $isMasuk = strtolower($m['tipe'] ?? $m['jenis_mutasi'] ?? '') == 'masuk';
                    $bgRow = ($no % 2 == 0) ? '#F9FAFB' : '#FFFFFF';
                    ?>
                    <tr style="background: <?= $bgRow ?>;">
                        <td style="padding: 8px 6px; border: 1px solid #D1D5DB; text-align: center; color: #374151;">
                            <?= $no++ ?>
                        </td>
                        <td style="padding: 8px 6px; border: 1px solid #D1D5DB; text-align: center; color: #374151;">
                            <?= htmlspecialchars($m['id_mutasi'] ?? ('#TRX-' . sprintf('%05d', $m['id']))) ?>
                        </td>
                        <td style="padding: 8px 6px; border: 1px solid #D1D5DB; color: #374151;">
                            <?= formatTglIndo($m['tanggal'] ?? $m['tgl_mutasi']) ?>
                            <?= date('H:i', strtotime($m['tanggal'] ?? $m['tgl_mutasi'])) ?>
                        </td>
                        <td style="padding: 8px 6px; border: 1px solid #D1D5DB; font-weight: bold; color: #111827;">
                            <?= htmlspecialchars($m['nama'] ?? ($m['nama_lengkap'] ?? 'System')) ?>
                        </td>
                        <td style="padding: 8px 6px; border: 1px solid #D1D5DB; color: #4B5563;">
                            <?= htmlspecialchars($m['keterangan']) ?>
                        </td>
                        <td style="padding: 8px 6px; border: 1px solid #D1D5DB; text-align: center;">
                            <?php if ($isMasuk): ?>
                                <span
                                    style="color: #065F46; font-weight: bold; background: #D1FAE5; padding: 2px 8px; border-radius: 10px;">MASUK</span>
                            <?php else: ?>
                                <span
                                    style="color: #991B1B; font-weight: bold; background: #FEE2E2; padding: 2px 8px; border-radius: 10px;">KELUAR</span>
                            <?php endif; ?>
                        </td>
                        <td
                            style="padding: 8px 6px; border: 1px solid #D1D5DB; text-align: right; font-weight: bold; color: <?= $isMasuk ? '#065F46' : '#991B1B' ?>;">
                            Rp <?= number_format($m['jumlah'], 0, ',', '.') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Footer Signatures -->
        <div style="margin-top: 50px; display: flex; justify-content: flex-end;">
            <div style="text-align: center; width: 250px;">
                <p style="margin: 0 0 60px 0; color: #374151; font-size: 13px;">Mengetahui,<br><b
                        style="color:#111827;">Ketua Koperasi KASUR</b></p>
                <p
                    style="margin: 0; border-bottom: 1px solid #111827; padding-bottom: 5px; color: #111827; font-weight: bold;">
                </p>
                <p style="margin: 5px 0 0 0; color: #4B5563; font-size: 12px;">( Nama Terang & Tanda Tangan )</p>
            </div>
        </div>
    </div>

</body>

</html>