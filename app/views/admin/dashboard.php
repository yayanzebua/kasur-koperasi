<?php extract($data); ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - KASUR</title>
    <link rel="icon" type="image/png" href="<?= BASEURL ?>/assets/images/logokasur.png">
    <link href='<?= BASEURL ?>/assets/vendor/boxicons/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="<?= BASEURL ?>/assets/css/style.css?v=20">
    <!-- Chart.js -->
    <script src="<?= BASEURL ?>/assets/vendor/chart.js/dist/chart.umd.js"></script>
    <style>
        /* Quick Actions Modern Card UI */
        .quick-action-card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .quick-action-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 14px;
        }

        .quick-action-item {
            display: flex;
            align-items: center;
            padding: 10px 14px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            text-decoration: none;
            color: inherit;
            transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
        }

        .quick-action-item:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
            transform: translateY(-1.5px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        }

        .quick-action-item:active {
            transform: translateY(0);
        }

        .qa-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
            margin-right: 12px;
            transition: transform 0.2s ease;
        }

        .quick-action-item:hover .qa-icon {
            transform: scale(1.05);
        }

        /* Icon Color Themes */
        .qa-icon.teal {
            background: linear-gradient(135deg, rgba(91, 192, 190, 0.15), rgba(91, 192, 190, 0.25));
            color: #0d9488;
            border: 1px solid rgba(91, 192, 190, 0.3);
        }

        .qa-icon.blue {
            background: linear-gradient(135deg, rgba(2, 132, 199, 0.12), rgba(2, 132, 199, 0.22));
            color: #0284c7;
            border: 1px solid rgba(2, 132, 199, 0.25);
        }

        .qa-icon.indigo {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.12), rgba(99, 102, 241, 0.22));
            color: #4f46e5;
            border: 1px solid rgba(99, 102, 241, 0.25);
        }

        .qa-icon.purple {
            background: linear-gradient(135deg, rgba(168, 85, 247, 0.12), rgba(168, 85, 247, 0.22));
            color: #7c3aed;
            border: 1px solid rgba(168, 85, 247, 0.25);
        }

        .qa-info {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-width: 0;
        }

        .qa-title {
            font-weight: 600;
            font-size: 0.88rem;
            color: #1e293b;
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .qa-desc {
            font-size: 0.74rem;
            color: #64748b;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .qa-arrow {
            font-size: 1.2rem;
            color: #94a3b8;
            margin-left: 8px;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .quick-action-item:hover .qa-arrow {
            color: var(--primary-color, #5bc0be);
            transform: translateX(3px);
        }

        /* Specific Highlight on hover border */
        .quick-action-item.item-teal:hover { border-color: rgba(91, 192, 190, 0.6); }
        .quick-action-item.item-blue:hover { border-color: rgba(2, 132, 199, 0.5); }
        .quick-action-item.item-indigo:hover { border-color: rgba(99, 102, 241, 0.5); }
        .quick-action-item.item-purple:hover { border-color: rgba(168, 85, 247, 0.5); }

        /* Quick Action Footer / System Status */
        .quick-action-footer {
            margin-top: auto;
            padding-top: 14px;
        }

        .qa-status-box {
            padding: 9px 12px;
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            border-radius: 10px;
            border: 1px dashed #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.75rem;
            color: #64748b;
        }

        .qa-status-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .qa-pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10b981;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.25);
            display: inline-block;
            flex-shrink: 0;
        }

        .qa-badge-secure {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-weight: 600;
            color: #0f766e;
            background: #ccfbf1;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 0.72rem;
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
                <li><a href="<?= BASEURL ?>/admin/dashboard" class="nav-link active" data-tooltip="Dashboard"><i
                            class='bx bx-grid-alt'></i> <span class="nav-text">Dashboard</span></a></li>
                <li><a href="<?= BASEURL ?>/admin/anggota" class="nav-link" data-tooltip="Data Anggota"><i class='bx bx-group'></i>
                        <span class="nav-text">Data Anggota</span></a></li>
                <li><a href="<?= BASEURL ?>/admin/transaksi" class="nav-link" data-tooltip="Transaksi Kasir"><i class='bx bx-transfer'></i> <span class="nav-text">Transaksi Kasir</span></a></li>
                <li><a href="<?= BASEURL ?>/admin/pinjaman" class="nav-link" data-tooltip="Data Pinjaman"><i
                            class='bx bx-money'></i> <span class="nav-text">Data Pinjaman<?php if (!empty($pending_pinjaman)): ?><span style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: #ef4444; color: #fff; font-size: 0.72rem; padding: 2px 7px; border-radius: 999px; font-weight: 700;"><?= (int)$pending_pinjaman ?></span><?php endif; ?></span></a></li>
                <li><a href="<?= BASEURL ?>/admin/laporan" class="nav-link" data-tooltip="Laporan Transaksi"><i
                            class='bx bx-receipt'></i> <span class="nav-text">Laporan Transaksi</span></a></li>
                <li><a href="<?= BASEURL ?>/profil/index" class="nav-link" data-tooltip="Profil Admin"><i class='bx bx-user-circle'></i>
                        <span class="nav-text">Profil Admin</span></a></li>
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

        <!-- Main Wrapper (Header + Content) -->
        <div class="main-wrapper">
            <!-- Top Header -->
            <div class="top-header" style="display: flex; align-items: center; gap: 15px;">
                <i class="bx bx-menu" id="sidebarToggle"
                    style="font-size: 1.8rem; cursor: pointer; color: var(--text-color);"></i>
                <div class="search-bar">
                    <form action="<?= BASEURL ?>/admin/anggota" method="GET" style="position: relative; width: 100%;">
                        <i class='bx bx-search'
                            style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--text-muted); z-index: 10;"></i>
                        <input type="text" id="globalSearchInput" name="search"
                            placeholder="Cari anggota, transaksi, laporan..." autocomplete="off">
                    </form>
                </div>
                <div class="header-actions">
                    <a href="<?= BASEURL ?>/admin/pinjaman" class="icon-btn" title="Pengajuan & Jatuh Tempo Pinjaman">
                        <i class='bx bx-bell'></i>
                        <?php if (!empty($jatuh_tempo) || !empty($pending_pinjaman)): ?>
                            <span class="badge-dot"></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?= BASEURL ?>/admin/laporan" class="icon-btn" title="Laporan Arus Kas">
                        <i class='bx bx-receipt'></i>
                    </a>
                    <a href="<?= BASEURL ?>/profil/index" class="user-profile" style="text-decoration: none; color: inherit;">
                        <img src="<?= BASEURL ?>/assets/images/default-avatar.svg" alt="Admin">
                        <div class="user-profile-meta" style="line-height: 1.2;">
                            <span style="display:block; font-weight:600; font-size:0.9rem;">Administrator</span>
                            <span
                                style="font-size:0.75rem; color:var(--text-muted); display:flex; align-items:center; gap:4px;"><span
                                    class="online-dot"></span> Online</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="main-content" style="padding-top: 20px;">

                <!-- Welcome Banner -->
                <div class="welcome-banner">
                    <div style="position: relative; z-index: 2;">
                        <h2 style="font-size: 1.4rem; font-weight: 700; margin-bottom: 2px;">
                            Selamat Datang, <span style="color: #fde047;">Administrator!</span>
                        </h2>
                        <div
                            style="font-size: 0.8rem; font-weight: 600; opacity: 0.9; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 12px;">
                            KOPERASI <span style="color: #fed7aa;">KASUR</span> Sistem Informasi Koperasi Simpan Pinjam
                        </div>

                        <div style="display: inline-block;">
                            <div id="realtime-time"
                                style="font-size: 2rem; font-weight: 800; color: #fde047; text-shadow: 0 2px 10px rgba(0,0,0,0.15); line-height: 1; letter-spacing: 2px; margin-bottom: 4px;">
                                00:00:00
                            </div>
                            <div id="realtime-date" style="font-size: 0.95rem; font-weight: 500; opacity: 0.9;">
                                Memuat tanggal...
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alert Pengajuan Pinjaman Baru -->
                <?php if (!empty($pending_pinjaman)): ?>
                <div style="background: #fffbeb; border: 1px solid #fde68a; border-left: 4px solid #f59e0b; border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                    <div style="display: flex; align-items: center; gap: 12px; color: #92400e; font-size: 0.9rem; font-weight: 600;">
                        <i class='bx bx-time-five' style="font-size: 1.4rem; color: #d97706;"></i>
                        <span>Ada <b><?= (int)$pending_pinjaman ?> pengajuan pinjaman</b> baru yang menunggu persetujuan pengurus.</span>
                    </div>
                    <a href="<?= BASEURL ?>/admin/pinjaman" class="btn btn-outline" style="width: auto; padding: 6px 14px; font-size: 0.82rem; border-color: #d97706; color: #92400e; background: #fff;">
                        Tinjau Sekarang &rarr;
                    </a>
                </div>
                <?php endif; ?>

                <!-- KPI Cards -->
                <div class="kpi-grid">
                    <div class="kpi-card">
                        <i class='bx bx-group icon-bg'></i>
                        <h4>Total Anggota Aktif</h4>
                        <div class="value"><span class="count-up" data-value="<?= $total_anggota ?>">0</span> <span
                                style="font-size: 1rem;">Orang</span></div>
                        <div class="trend" style="color: #64748b; font-size: 0.8rem; font-weight: 500; display: flex; align-items: center; gap: 4px;"><i class='bx bx-check-shield' style="color: #10b981; font-size: 1rem;"></i> Anggota Koperasi Aktif</div>
                    </div>
                    <div class="kpi-card">
                        <i class='bx bx-wallet icon-bg'></i>
                        <h4>Total Dana Simpanan Anggota</h4>
                        <div class="value">Rp <span class="count-up" data-value="<?= $total_kas ?>">0</span></div>
                        <div class="trend" style="color: #64748b; font-size: 0.8rem; font-weight: 500; display: flex; align-items: center; gap: 4px;"><i class='bx bx-coin-stack' style="color: #0284c7; font-size: 1rem;"></i> Kas Bersih Mutasi: Rp <?= number_format($cashflow_summary['saldo_bersih'] ?? 0, 0, ',', '.') ?></div>
                    </div>
                    <div class="kpi-card">
                        <i class='bx bx-credit-card icon-bg'></i>
                        <h4>Total Piutang Beredar</h4>
                        <div class="value" style="color: var(--danger);">Rp
                            <span class="count-up" data-value="<?= $total_piutang ?>">0</span>
                        </div>
                        <div class="trend" style="color: #64748b; font-size: 0.8rem; font-weight: 500; display: flex; align-items: center; gap: 4px;"><i class='bx bx-credit-card-front' style="color: #f59e0b; font-size: 1rem;"></i> Sisa Pinjaman Belum Lunas</div>
                    </div>
                </div>

                <!-- Dashboard Layout (Charts & Timeline) -->
                <div class="dashboard-layout">

                    <!-- Left Column (Charts) -->
                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        <div class="chart-card" style="margin-bottom: 0;">
                            <div class="card-header-flex">
                                <h3>Arus Kas 6 Bulan Terakhir</h3>
                                <a href="<?= BASEURL ?>/admin/exportExcel" class="btn btn-outline" style="width: auto; padding: 5px 12px; font-size:0.8rem;"><i
                                        class='bx bx-export'></i> Export</a>
                            </div>
                            <canvas id="cashflowChart" height="100"></canvas>
                        </div>

                        <div class="chart-card"
                            style="margin-bottom: 0; flex-grow: 1; display: flex; flex-direction: column;">
                            <div class="card-header-flex" style="margin-bottom: 15px;">
                                <h3>Komposisi Aset Koperasi</h3>
                            </div>
                            <div
                                style="max-width: 300px; margin: auto; flex-grow: 1; display: flex; align-items: center;">
                                <canvas id="assetChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column (Timeline & Actions) -->
                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        <div class="timeline-card" style="margin-bottom: 0;">
                            <div class="card-header-flex">
                                <h3>Aktivitas Terbaru</h3>
                                <a href="<?= BASEURL ?>/admin/laporan" style="font-size:0.85rem; text-decoration:none;">Lihat
                                    Semua</a>
                            </div>
                            <div class="timeline">
                                <?php foreach ($mutasi as $m): ?>
                                    <div class="timeline-item <?= $m['tipe'] == 'masuk' ? 'in' : 'out' ?>">
                                        <div class="timeline-icon"></div>
                                        <div class="timeline-content">
                                            <div class="timeline-title">
                                                <span><?= htmlspecialchars($m['nama']) ?></span>
                                                <span
                                                    class="timeline-time"><?= date('H:i', strtotime($m['tanggal'])) ?></span>
                                            </div>
                                            <p style="font-size:0.85rem; margin-bottom:5px;">
                                                <?= htmlspecialchars($m['keterangan']) ?>
                                            </p>
                                            <strong
                                                style="color: <?= $m['tipe'] == 'masuk' ? 'var(--success)' : 'var(--danger)' ?>;">
                                                <?= $m['tipe'] == 'masuk' ? '+' : '-' ?> Rp
                                                <?= number_format($m['jumlah'], 0, ',', '.') ?>
                                            </strong>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                <?php if (empty($mutasi)): ?>
                                    <p style="text-align:center; color:var(--text-muted);">Belum ada aktivitas.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="chart-card quick-action-card"
                            style="margin-bottom: 0; flex-grow: 1; display: flex; flex-direction: column;">
                            <div class="card-header-flex">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <i class='bx bxs-zap' style="color: #f59e0b; font-size: 1.25rem;"></i>
                                    <h3>Aksi Cepat</h3>
                                </div>
                                <span style="font-size: 0.72rem; font-weight: 600; color: #0d9488; background: #f0fdfa; border: 1px solid #ccfbf1; padding: 2px 8px; border-radius: 6px;">Pintasan</span>
                            </div>
                            
                            <div class="quick-action-list">
                                <a href="<?= BASEURL ?>/admin/anggota" class="quick-action-item item-teal">
                                    <div class="qa-icon teal">
                                        <i class='bx bxs-user-plus'></i>
                                    </div>
                                    <div class="qa-info">
                                        <span class="qa-title">Tambah Anggota Baru</span>
                                        <span class="qa-desc">Registrasi nasabah & saldo pokok</span>
                                    </div>
                                    <i class='bx bx-chevron-right qa-arrow'></i>
                                </a>

                                <a href="<?= BASEURL ?>/admin/pinjaman" class="quick-action-item item-blue">
                                    <div class="qa-icon blue">
                                        <i class='bx bxs-badge-check'></i>
                                    </div>
                                    <div class="qa-info">
                                        <span class="qa-title">Kelola Pengajuan Pinjaman</span>
                                        <span class="qa-desc">Verifikasi pengajuan & pencairan</span>
                                    </div>
                                    <i class='bx bx-chevron-right qa-arrow'></i>
                                </a>

                                <a href="<?= BASEURL ?>/admin/laporan" class="quick-action-item item-indigo">
                                    <div class="qa-icon indigo">
                                        <i class='bx bxs-receipt'></i>
                                    </div>
                                    <div class="qa-info">
                                        <span class="qa-title">Lihat Laporan Transaksi</span>
                                        <span class="qa-desc">Rekapitulasi kas & arus transaksi</span>
                                    </div>
                                    <i class='bx bx-chevron-right qa-arrow'></i>
                                </a>

                                <a href="<?= BASEURL ?>/admin/backupDatabase" id="btnBackupDB" class="quick-action-item item-purple">
                                    <div class="qa-icon purple">
                                        <i class='bx bxs-cloud-download'></i>
                                    </div>
                                    <div class="qa-info">
                                        <span class="qa-title">Backup Database (.sql)</span>
                                        <span class="qa-desc">Unduh cadangan data sistem</span>
                                    </div>
                                    <i class='bx bx-chevron-right qa-arrow'></i>
                                </a>
                            </div>

                            <div class="quick-action-footer">
                                <div class="qa-status-box">
                                    <div class="qa-status-left">
                                        <span class="qa-pulse-dot"></span>
                                        <span style="font-weight: 500; color: #334155;">Sistem KASUR Online</span>
                                    </div>
                                    <div class="qa-badge-secure">
                                        <i class='bx bxs-shield-check'></i> Aman & Aktif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Transaksi Terbaru (Dummy Table) -->
                <div class="chart-card" style="margin-top: 25px; margin-bottom: 40px;">
                    <div class="card-header-flex">
                        <h3>Transaksi Terbaru</h3>
                        <a href="<?= BASEURL ?>/admin/laporan" class="btn btn-outline"
                            style="padding: 5px 15px; font-size:0.85rem;"><i class='bx bx-link-external'></i> Lihat
                            Detail</a>
                    </div>
                    <div style="overflow-x: auto; margin-top: 15px;">
                        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
                            <thead>
                                <tr
                                    style="border-bottom: 2px solid #e5e7eb; color: #6b7280; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;">
                                    <th style="padding: 15px 10px; font-weight: 600;">Waktu</th>
                                    <th style="padding: 15px 10px; font-weight: 600;">Nama Anggota</th>
                                    <th style="padding: 15px 10px; font-weight: 600;">Jenis Transaksi</th>
                                    <th style="padding: 15px 10px; font-weight: 600;">Nominal</th>
                                    <th style="padding: 15px 10px; font-weight: 600;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php if(empty($mutasi)): ?>
                                <tr>
                                    <td colspan="5" style="padding: 20px; text-align: center; color: #6b7280;">Belum ada transaksi terbaru.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($mutasi as $m): ?>
                                <tr style="border-bottom: 1px solid #f3f4f6;">
                                    <td style="padding: 12px 10px; color: #6b7280;">
                                        <?= date('d/m/Y H:i', strtotime($m['tanggal'])) ?>
                                    </td>
                                    <td style="padding: 12px 10px; font-weight: 600; color: #111827;">
                                        <?= htmlspecialchars($m['nama']) ?>
                                    </td>
                                    <td style="padding: 12px 10px;">
                                        <?= htmlspecialchars($m['keterangan']) ?>
                                    </td>
                                    <?php if($m['tipe'] == 'masuk'): ?>
                                        <td style="padding: 12px 10px; font-weight: 600; color: #10b981;">+ Rp <?= number_format($m['jumlah'], 0, ',', '.') ?></td>
                                    <?php else: ?>
                                        <td style="padding: 12px 10px; font-weight: 600; color: #ef4444;">- Rp <?= number_format($m['jumlah'], 0, ',', '.') ?></td>
                                    <?php endif; ?>
                                    <td style="padding: 12px 10px;">
                                        <span style="background: #dcfce7; color: #15803d; padding: 4px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">Sukses</span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ══ WIDGET: ALERT JATUH TEMPO ══════════════════════════════════════ -->
                <?php if (!empty($jatuh_tempo)): ?>
                <div class="chart-card" style="margin-top: 25px; margin-bottom: 0; border-left: 4px solid #ef4444;">
                    <div class="card-header-flex">
                        <h3 style="color: #dc2626; display: flex; align-items: center; gap: 8px;">
                            <i class='bx bx-alarm-exclamation' style="font-size: 1.3rem; animation: pulse 1.5s infinite;"></i>
                            Pinjaman Jatuh Tempo (30 Hari ke Depan)
                            <span style="background: #ef4444; color: white; font-size: 0.7rem; padding: 2px 8px; border-radius: 999px; font-weight: 700; margin-left: 6px;"><?= count($jatuh_tempo) ?> Anggota</span>
                        </h3>
                        <a href="<?= BASEURL ?>/admin/pinjaman" class="btn btn-outline" style="padding: 5px 15px; font-size: 0.85rem; border-color: #ef4444; color: #dc2626;">
                            <i class='bx bx-link-external'></i> Kelola Pinjaman
                        </a>
                    </div>
                    <div style="overflow-x: auto; margin-top: 15px;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem;">
                            <thead>
                                <tr style="background: #fef2f2; color: #991b1b; text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.05em;">
                                    <th style="padding: 10px 12px; font-weight: 700;">No. Anggota</th>
                                    <th style="padding: 10px 12px; font-weight: 700;">Nama Anggota</th>
                                    <th style="padding: 10px 12px; font-weight: 700;">Sisa Pinjaman</th>
                                    <th style="padding: 10px 12px; font-weight: 700;">Jatuh Tempo</th>
                                    <th style="padding: 10px 12px; font-weight: 700; text-align: center;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($jatuh_tempo as $jt): ?>
                                <?php 
                                    $sisa_hari = intval($jt['sisa_hari']);
                                    $badgeColor = $sisa_hari < 0 ? '#7f1d1d' : ($sisa_hari <= 7 ? '#dc2626' : '#d97706');
                                    $badgeBg = $sisa_hari < 0 ? '#fecaca' : ($sisa_hari <= 7 ? '#fee2e2' : '#fef3c7');
                                    $badgeText = $sisa_hari < 0 ? 'LEWAT ' . abs($sisa_hari) . ' HARI' : ($sisa_hari == 0 ? 'HARI INI!' : $sisa_hari . ' HARI LAGI');
                                ?>
                                <tr style="border-bottom: 1px solid #fecaca;">
                                    <td style="padding: 10px 12px; color: #4b5563;"><?= htmlspecialchars($jt['no_anggota'] ?? '-') ?></td>
                                    <td style="padding: 10px 12px; font-weight: 600; color: #111827;"><?= htmlspecialchars($jt['nama']) ?></td>
                                    <td style="padding: 10px 12px; font-weight: 700; color: #dc2626;">Rp <?= number_format($jt['sisa_pinjaman'], 0, ',', '.') ?></td>
                                    <td style="padding: 10px 12px; color: #4b5563;"><?= date('d M Y', strtotime($jt['tanggal_jatuh_tempo'])) ?></td>
                                    <td style="padding: 10px 12px; text-align: center;">
                                        <span style="background: <?= $badgeBg ?>; color: <?= $badgeColor ?>; padding: 3px 10px; border-radius: 999px; font-size: 0.7rem; font-weight: 700; white-space: nowrap;">
                                            <?= $badgeText ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                <!-- ══ WIDGET: AUDIT TRAIL ═══════════════════════════════════════════ -->
                <div class="chart-card" style="margin-top: 25px; margin-bottom: 40px;">
                    <div class="card-header-flex">
                        <h3 style="display: flex; align-items: center; gap: 8px;">
                            <i class='bx bx-shield-quarter' style="color: #6366f1;"></i> Log Aktivitas Admin
                        </h3>
                        <span style="font-size: 0.8rem; color: #6b7280;">10 Aktivitas Terakhir</span>
                    </div>
                    <div style="overflow-x: auto; margin-top: 15px;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem;">
                            <thead>
                                <tr style="background: #f5f3ff; color: #4c1d95; text-transform: uppercase; font-size: 0.7rem; letter-spacing: 0.05em;">
                                    <th style="padding: 10px 12px; font-weight: 700;">Waktu</th>
                                    <th style="padding: 10px 12px; font-weight: 700;">Admin</th>
                                    <th style="padding: 10px 12px; font-weight: 700;">Aksi</th>
                                    <th style="padding: 10px 12px; font-weight: 700;">Deskripsi</th>
                                    <th style="padding: 10px 12px; font-weight: 700;">IP</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($audit_logs)): ?>
                                <tr><td colspan="5" style="padding: 20px; text-align: center; color: #9ca3af; font-size: 0.85rem;">Belum ada aktivitas yang dicatat.</td></tr>
                                <?php else: ?>
                                <?php foreach($audit_logs as $log): ?>
                                <tr style="border-bottom: 1px solid #f3f4f6;">
                                    <td style="padding: 10px 12px; color: #6b7280; white-space: nowrap;"><?= date('d/m/Y H:i', strtotime($log['created_at'])) ?></td>
                                    <td style="padding: 10px 12px; font-weight: 600; color: #111827;"><?= htmlspecialchars($log['nama'] ?? 'System') ?></td>
                                    <td style="padding: 10px 12px;">
                                        <span style="background: #ede9fe; color: #5b21b6; padding: 3px 8px; border-radius: 6px; font-size: 0.7rem; font-weight: 700; white-space: nowrap;"><?= htmlspecialchars($log['aksi']) ?></span>
                                    </td>
                                    <td style="padding: 10px 12px; color: #374151; max-width: 350px;"><?= htmlspecialchars($log['deskripsi']) ?></td>
                                    <td style="padding: 10px 12px; color: #9ca3af; font-size: 0.75rem;"><?= htmlspecialchars($log['ip_address'] ?? '-') ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="<?= BASEURL ?>/assets/vendor/sweetalert2/dist/sweetalert2.all.min.js"></script>
    <script>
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
                    window.location.href = url; }, 3000);
            }
        });
            });
        });

        // Chart.js Configuration
        const chartData = <?= json_encode($chart_data) ?>;
        
        const ctx1 = document.getElementById('cashflowChart').getContext('2d');
        const gradientIn = ctx1.createLinearGradient(0, 0, 0, 400);
        gradientIn.addColorStop(0, 'rgba(40, 167, 69, 0.5)');
        gradientIn.addColorStop(1, 'rgba(40, 167, 69, 0.0)');
        const ctxFlow = document.getElementById('cashflowChart').getContext('2d');
        new Chart(ctxFlow, {
            type: 'line',
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: 'Uang Masuk (Setoran, Angsuran)',
                    data: chartData.masuk,
                    borderColor: '#5bc0be',
                    backgroundColor: 'rgba(91, 192, 190, 0.1)',
                    fill: true,
                    tension: 0.4
                }, {
                    label: 'Uang Keluar (Penarikan, Pencairan)',
                    data: chartData.keluar,
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                animation: {
                    duration: 2000,
                    easing: 'easeOutQuart'
                }
            }
        });

        const ctxAsset = document.getElementById('assetChart').getContext('2d');
        new Chart(ctxAsset, {
            type: 'doughnut',
            data: {
                labels: ['Kas Tunai', 'Piutang Beredar'],
                datasets: [{
                    data: [<?= $total_kas ?>, <?= $total_piutang ?>],
                    backgroundColor: ['#5bc0be', '#f59e0b'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                animation: {
                    duration: 2000,
                    easing: 'easeOutBounce'
                }
            }
        });

        // Sidebar Collapse Logic
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.querySelector('.sidebar');
        
        if (sidebarToggle && sidebar) {
            if (localStorage.getItem('sidebarState') === 'collapsed' && window.innerWidth > 768) { sidebar.classList.add('collapsed'); }
            sidebarToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                sidebar.classList.toggle('collapsed');
                if (window.innerWidth > 768) { localStorage.setItem('sidebarState', sidebar.classList.contains('collapsed') ? 'collapsed' : 'open'); }
            });
            
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 768 && sidebar.classList.contains('collapsed')) {
                    if (!sidebar.contains(e.target)) {
                        sidebar.classList.remove('collapsed');
                    }
                }
            });
        }

        // Sidebar Active Indicator Logic
        document.addEventListener('DOMContentLoaded', () => {
            // Real-time Typography Clock Logic
            const timeEl = document.getElementById('realtime-time');
            const dateEl = document.getElementById('realtime-date');
            if (timeEl && dateEl) {
                const updateClock = () => {
                    const now = new Date();
                    const optionsDate = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                    dateEl.innerText = now.toLocaleDateString('id-ID', optionsDate);
                    timeEl.innerText = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }).replace(/\./g, ':');
                };
                setInterval(updateClock, 1000);
                updateClock();
            }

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
            // Typewriter Effect for Global Search
            const globalSearch = document.getElementById('globalSearchInput');
            if (globalSearch) {
                const searchPhrases = [
                    "Ketik nama anggota...",
                    "Cari berdasarkan NIK...",
                    "Cek riwayat transaksi...",
                    "Lihat status pinjaman...",
                    "Cari data laporan..."
                ];
                let phraseIndex = 0;
                let charIndex = 0;
                let isDeleting = false;

                function typeWriterSearch() {
                    const currentPhrase = searchPhrases[phraseIndex];

                    if (isDeleting) {
                        globalSearch.setAttribute("placeholder", currentPhrase.substring(0, charIndex - 1));
                        charIndex--;
                    } else {
                        globalSearch.setAttribute("placeholder", currentPhrase.substring(0, charIndex + 1));
                        charIndex++;
                    }

                    // Prevent deleting animation from being too slow
                    let typeSpeed = isDeleting ? 30 : 60;

                    if (!isDeleting && charIndex === currentPhrase.length) {
                        typeSpeed = 2000; // Pause at the end before deleting
                        isDeleting = true;
                    } else if (isDeleting && charIndex === 0) {
                        isDeleting = false;
                        phraseIndex = (phraseIndex + 1) % searchPhrases.length;
                        typeSpeed = 500; // Pause before typing next phrase
                    }

                    setTimeout(typeWriterSearch, typeSpeed);
                }

                // Start animation
                setTimeout(typeWriterSearch, 1500);
            }

            // Number Count Up Animation
            const countElements = document.querySelectorAll('.count-up');
            countElements.forEach(el => {
                const target = parseInt(el.getAttribute('data-value'), 10);
                if (isNaN(target)) return;

                const duration = 2000; // 2 seconds
                const fps = 60;
                const frames = Math.max(1, duration / (1000 / fps));
                let current = 0;
                const increment = target / frames;

                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    el.innerText = Math.floor(current).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                }, 1000 / fps);
            });
        });
    </script>

<?php if (isset($_GET['login']) && $_GET['login'] == 'success'): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            html: `
                <div style="margin-bottom: 20px;">
                    <img src="<?= BASEURL ?>/assets/images/logokasur.png" alt="KASUR" style="height: 60px;">
                </div>
                <h2 style="color: #0f172a; font-weight: 800; font-size: 1.5rem; margin-bottom: 10px;">Login Berhasil!</h2>
                <p style="color: #64748b; font-size: 0.95rem;">Selamat datang di Dashboard Admin KASUR.</p>
                <div style="margin-top: 20px; display: flex; justify-content: center;">
                    <div style="width: 50px; height: 50px; background: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);">
                        <i class='bx bx-check' style="color: white; font-size: 2rem;"></i>
                    </div>
                </div>
            `,
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true,
            background: '#ffffff',
            backdrop: 'rgba(0,0,0,0.4)',
            customClass: {
                popup: 'swal2-border-radius'
            }
        });
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.pathname);
        }
    });
</script>
<?php endif; ?>
</body>

</html>





