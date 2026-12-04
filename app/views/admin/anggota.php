<?php extract($data); ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota - KASUR Admin</title>
    <link rel="icon" type="image/png" href="<?= BASEURL ?>/assets/images/logokasur.png">
    <link rel="stylesheet" href="<?= BASEURL ?>/assets/css/style.css?v=20">
    <link href='<?= BASEURL ?>/assets/vendor/boxicons/css/boxicons.min.css' rel='stylesheet'>
    <!-- Simple DataTables CSS -->
    <link href="<?= BASEURL ?>/assets/vendor/simple-datatables/dist/style.css" rel="stylesheet" type="text/css">
    <style>
        /* ===== Tabel Data Anggota: muat penuh di dalam card ===== */
        .anggota-card .table-container {
            overflow: visible;
            box-shadow: none;
        }

        .anggota-card .datatable-container,
        .anggota-card .dataTable-container {
            overflow-x: auto;
            /* pengaman: scroll hanya jika layar benar-benar sempit */
            border-radius: 12px;
            scrollbar-width: thin;
        }

        .anggota-card #dataTable {
            width: 100%;
            table-layout: auto;
        }

        .anggota-card #dataTable th {
            padding: 12px 10px !important;
            letter-spacing: 0.04em !important;
            font-size: 0.8rem !important;
        }

        .anggota-card #dataTable tbody td {
            padding-left: 10px !important;
            padding-right: 10px !important;
        }

        .anggota-card #dataTable th:last-child,
        .anggota-card #dataTable td:last-child {
            width: 1%;
            white-space: nowrap;
            /* kolom Aksi menyesuaikan lebar tombol secara proporsional */
            padding-left: 8px !important;
            padding-right: 14px !important;
            text-align: center;
        }

        /* 3 Tombol Aksi Anggota */
        .btn-action-soft {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 7px;
            cursor: pointer;
            padding: 0;
            border: 1px solid transparent;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
            flex-shrink: 0;
        }

        .btn-action-soft i {
            font-size: 1.15rem;
            line-height: 1;
            margin: 0;
        }

        .btn-action-soft:hover {
            transform: translateY(-1.5px);
        }

        .btn-action-soft:active {
            transform: translateY(0);
            box-shadow: none;
        }

        /* Varian Warna Tombol Aksi */
        .btn-action-soft.btn-action-view {
            background: #e0f2fe;
            color: #0284c7;
            border-color: #bae6fd;
        }

        .btn-action-soft.btn-action-view:hover {
            background: #bae6fd;
            color: #0369a1;
            border-color: #7dd3fc;
            box-shadow: 0 3px 6px rgba(2, 132, 199, 0.18);
        }

        .btn-action-soft.btn-action-edit {
            background: #f0fdf4;
            color: #16a34a;
            border-color: #bbf7d0;
        }

        .btn-action-soft.btn-action-edit:hover {
            background: #dcfce7;
            color: #15803d;
            border-color: #86efac;
            box-shadow: 0 3px 6px rgba(22, 163, 74, 0.18);
        }

        .btn-action-soft.btn-action-pin {
            background: #fef3c7;
            color: #b45309;
            border-color: #fde68a;
        }

        .btn-action-soft.btn-action-pin:hover {
            background: #fde68a;
            color: #92400e;
            border-color: #fcd34d;
            box-shadow: 0 3px 6px rgba(180, 83, 9, 0.18);
        }

        .btn-action-soft.btn-action-delete {
            background: #fef2f2;
            color: #dc2626;
            border-color: #fecaca;
        }

        .btn-action-soft.btn-action-delete:hover {
            background: #fee2e2;
            color: #b91c1c;
            border-color: #fca5a5;
            box-shadow: 0 3px 6px rgba(220, 38, 38, 0.18);
        }

        /* Tombol Detail */
        .btn-detail {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 32px;
            padding: 0 14px;
            border-radius: 8px;
            border: 1px solid rgba(91, 192, 190, 0.45);
            background: rgba(91, 192, 190, 0.08);
            color: #0f766e;
            font-size: 0.8rem;
            font-weight: 600;
            font-family: inherit;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color .2s ease, color .2s ease, box-shadow .2s ease, transform .15s ease;
        }

        .btn-detail i {
            font-size: 1rem;
        }

        .btn-detail:hover {
            background: var(--primary-color, #5bc0be);
            border-color: var(--primary-color, #5bc0be);
            color: #fff;
            box-shadow: 0 4px 10px rgba(91, 192, 190, 0.35);
            transform: translateY(-1px);
        }

        .btn-detail:active {
            transform: translateY(0);
            box-shadow: none;
        }

        .btn-detail:focus-visible {
            outline: 2px solid var(--primary-color, #5bc0be);
            outline-offset: 2px;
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
                <li><a href="<?= BASEURL ?>/admin/dashboard" class="nav-link" data-tooltip="Dashboard"><i
                            class='bx bx-grid-alt'></i> <span class="nav-text">Dashboard</span></a></li>
                <li><a href="<?= BASEURL ?>/admin/anggota" class="nav-link active" data-tooltip="Data Anggota"><i
                            class='bx bx-group'></i> <span class="nav-text">Data Anggota</span></a></li>
                <li><a href="<?= BASEURL ?>/admin/transaksi" class="nav-link" data-tooltip="Transaksi Kasir"><i
                            class='bx bx-transfer'></i> <span class="nav-text">Transaksi Kasir</span></a></li>
                <li><a href="<?= BASEURL ?>/admin/pinjaman" class="nav-link" data-tooltip="Data Pinjaman"><i
                            class='bx bx-money'></i> <span class="nav-text">Data Pinjaman<?php if (!empty($pending_pinjaman)): ?><span style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: #ef4444; color: #fff; font-size: 0.72rem; padding: 2px 7px; border-radius: 999px; font-weight: 700;"><?= (int)$pending_pinjaman ?></span><?php endif; ?></span></a></li>
                <li><a href="<?= BASEURL ?>/admin/laporan" class="nav-link" data-tooltip="Laporan Transaksi"><i
                            class='bx bx-receipt'></i> <span class="nav-text">Laporan Transaksi</span></a></li>
                <li><a href="<?= BASEURL ?>/profil/index" class="nav-link" data-tooltip="Profil Admin"><i
                            class='bx bx-user-circle'></i>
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

        <!-- Main Content -->
        <div class="main-content">
            <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 12px;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <i class="bx bx-menu" id="sidebarToggle"
                        style="font-size: 1.8rem; cursor: pointer; color: var(--text-color);"></i>
                    <div>
                        <h2 style="margin: 0;">Data Anggota Koperasi</h2>
                        <p class="text-muted" style="margin-top: 5px;">Kelola daftar nasabah dan informasi saldo pokok.
                        </p>
                    </div>
                </div>
                <div>
                    <button type="button" onclick="openModal()" class="btn btn-primary"
                        style="display: flex; align-items: center; gap: 8px; height: 42px; padding: 0 20px; font-weight: 600;"><i
                            class='bx bx-user-plus' style="font-size: 1.2rem; margin:0;"></i> Tambah Anggota</button>
                </div>
            </div>

            <div class="card anggota-card">
                <div class="table-container">
                    <table class="table" id="dataTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>No. Anggota</th>
                                <th>NIK</th>
                                <th>Nama Anggota</th>
                                <th>Saldo Pokok</th>
                                <th style="text-align: center;">Tanggal Daftar</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1;
                            foreach ($anggota as $a): ?>
                                <tr>
                                    <td style="text-align: center; font-weight: 600; color: #4b5563;"><span
                                            style="display:inline-block; transform: translateX(-12px);"><?= $no++ ?></span>
                                    </td>
                                    <td>
                                        <div
                                            style="display: inline-flex; align-items: center; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 5px 10px; gap: 6px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); white-space: nowrap;">
                                            <i class='bx bx-id-card' style="color: #64748b; font-size: 1.1rem;"></i>
                                            <span
                                                style="font-family: 'Inter', sans-serif; font-weight: 700; color: #334155; font-size: 0.85rem; letter-spacing: 0.5px;"><?= htmlspecialchars($a['no_anggota']) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="display:flex; align-items:center; gap:6px;">
                                            <span
                                                style="color: #111827; font-weight: 700; font-family: 'Segoe UI', sans-serif; font-size: 0.95rem;"><?= htmlspecialchars($a['nik']) ?></span>
                                            <button onclick="copyToClipboard('<?= htmlspecialchars($a['nik']) ?>')"
                                                style="background: none; border: none; cursor: pointer; color: #9ca3af; display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 6px; transition: all 0.2s;"
                                                onmouseover="this.style.color='var(--primary-color)'; this.style.background='#f3f4f6';"
                                                onmouseout="this.style.color='#9ca3af'; this.style.background='none';"
                                                title="Salin NIK">
                                                <i class='bx bx-copy' style="font-size: 1.1rem;"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td>
                                        <?php
                                        $words = explode(" ", trim($a['nama']));
                                        $initials = "";
                                        if (count($words) >= 2) {
                                            $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                                        } else {
                                            $initials = strtoupper(substr($words[0], 0, 2));
                                        }

                                        // Professional color palette for avatars
                                        $colors = [
                                            'A' => ['bg' => '#fee2e2', 'text' => '#dc2626'],
                                            'B' => ['bg' => '#ffedd5', 'text' => '#ea580c'],
                                            'C' => ['bg' => '#fef3c7', 'text' => '#d97706'],
                                            'D' => ['bg' => '#fef9c3', 'text' => '#ca8a04'],
                                            'E' => ['bg' => '#ecfccb', 'text' => '#65a30d'],
                                            'F' => ['bg' => '#dcfce7', 'text' => '#16a34a'],
                                            'G' => ['bg' => '#d1fae5', 'text' => '#059669'],
                                            'H' => ['bg' => '#ccfbf1', 'text' => '#0d9488'],
                                            'I' => ['bg' => '#cffafe', 'text' => '#0891b2'],
                                            'J' => ['bg' => '#e0f2fe', 'text' => '#0284c7'],
                                            'K' => ['bg' => '#dbeafe', 'text' => '#2563eb'],
                                            'L' => ['bg' => '#e0e7ff', 'text' => '#4f46e5'],
                                            'M' => ['bg' => '#ede9fe', 'text' => '#7c3aed'],
                                            'N' => ['bg' => '#f3e8ff', 'text' => '#9333ea'],
                                            'O' => ['bg' => '#fae8ff', 'text' => '#c026d3'],
                                            'P' => ['bg' => '#fce7f3', 'text' => '#db2777'],
                                            'Q' => ['bg' => '#ffe4e6', 'text' => '#e11d48'],
                                            'R' => ['bg' => '#e0f2fe', 'text' => '#0369a1'],
                                            'S' => ['bg' => '#d1fae5', 'text' => '#047857'],
                                            'T' => ['bg' => '#ffedd5', 'text' => '#c2410c'],
                                            'U' => ['bg' => '#e0e7ff', 'text' => '#4338ca'],
                                            'V' => ['bg' => '#fce7f3', 'text' => '#be185d'],
                                            'W' => ['bg' => '#f3e8ff', 'text' => '#7e22ce'],
                                            'X' => ['bg' => '#fee2e2', 'text' => '#b91c1c'],
                                            'Y' => ['bg' => '#fef3c7', 'text' => '#b45309'],
                                            'Z' => ['bg' => '#ecfccb', 'text' => '#4d7c0f'],
                                        ];
                                        $first_letter = strtoupper(substr($initials, 0, 1));
                                        if (isset($colors[$first_letter])) {
                                            $avatar_bg = $colors[$first_letter]['bg'];
                                            $avatar_color = $colors[$first_letter]['text'];
                                        } else {
                                            $avatar_bg = '#f1f5f9';
                                            $avatar_color = '#475569';
                                        }
                                        ?>
                                        <div style="display:flex; align-items:center; gap:12px;">
                                            <div
                                                style="width: 36px; height: 36px; border-radius: 50%; background: <?= $avatar_bg ?>; display:flex; justify-content:center; align-items:center; color: <?= $avatar_color ?>; font-size: 0.9rem; font-weight: 700; font-family: 'Inter', sans-serif; box-shadow: 0 1px 3px rgba(0,0,0,0.05); text-transform: uppercase;">
                                                <?= $initials ?>
                                            </div>
                                            <div style="font-weight:600; color: #1e293b; font-size: 0.95rem;">
                                                <?= htmlspecialchars($a['nama']) ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="font-weight:600; color: #111827;">Rp
                                        <?= number_format($a['saldo_pokok'], 0, ',', '.') ?>
                                    </td>
                                    <td style="color: #4b5563; font-size: 0.85rem; text-align: center;">
                                        <?= date('d/m/Y', strtotime($a['created_at'])) ?>
                                    </td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        <?php
                                        $totalSimpananMember = (float)$a["saldo_pokok"] + (float)($a["saldo_wajib"] ?? 0) + (float)($a["saldo_sukarela"] ?? 0);
                                        $hasLoan = in_array(($a["status_pinjaman"] ?? ''), ['belum_lunas', 'menunggu_persetujuan'], true);
                                        $detailData = htmlspecialchars(json_encode([
                                            "no_anggota" => $a["no_anggota"],
                                            "nik" => $a["nik"],
                                            "nama" => $a["nama"],
                                            "saldo_pokok" => (float)$a["saldo_pokok"],
                                            "saldo_wajib" => (float)($a["saldo_wajib"] ?? 0),
                                            "saldo_sukarela" => (float)($a["saldo_sukarela"] ?? 0),
                                            "total_simpanan" => $totalSimpananMember,
                                            "sisa_pinjaman" => (float)($a["sisa_pinjaman"] ?? 0),
                                            "status_pinjaman" => $a["status_pinjaman"] ?? '-',
                                            "tanggal" => date("d F Y", strtotime($a["created_at"])),
                                            "initials" => $initials,
                                            "avatar_bg" => $avatar_bg,
                                            "avatar_color" => $avatar_color
                                        ]), ENT_QUOTES, "UTF-8");
                                        $editData = htmlspecialchars(json_encode([
                                            "id" => $a["id"],
                                            "nik" => $a["nik"],
                                            "nama" => $a["nama"]
                                        ]), ENT_QUOTES, "UTF-8");
                                        ?>
                                        <div style="display:flex; justify-content:center; align-items:center; gap:6px;">
                                            <button type="button" onclick="showDetail(<?= $detailData ?>)"
                                                class="btn-action-soft btn-action-view" title="Lihat Detail">
                                                <i class='bx bx-show'></i>
                                            </button>
                                            <button type="button" onclick="openEditModal(<?= $editData ?>)"
                                                class="btn-action-soft btn-action-edit" title="Edit Anggota">
                                                <i class='bx bx-edit-alt'></i>
                                            </button>
                                            <button type="button"
                                                onclick="confirmResetPin(<?= (int)$a['id'] ?>, <?= htmlspecialchars(json_encode($a['nama']), ENT_QUOTES, 'UTF-8') ?>)"
                                                class="btn-action-soft btn-action-pin" title="Reset PIN ke 123456">
                                                <i class='bx bx-key'></i>
                                            </button>
                                            <button type="button"
                                                onclick="confirmDeleteAnggota(<?= (int)$a['id'] ?>, <?= htmlspecialchars(json_encode($a['nama']), ENT_QUOTES, 'UTF-8') ?>, <?= $hasLoan ? 'true' : 'false' ?>, <?= $totalSimpananMember ?>)"
                                                class="btn-action-soft btn-action-delete" title="Tutup / Hapus Akun Anggota">
                                                <i class='bx bx-trash'></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Anggota -->
    <div id="modalTambah" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Tambah Data Nasabah</h3>
                <button type="button" class="btn-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST" id="formTambahAnggota" autocomplete="off">
                <?= csrf_field() ?>
                <input type="hidden" name="tambah_anggota" value="1">
                <div class="form-group"
                    style="margin-bottom: 15px; background: #f8fafc; padding: 12px 15px; border-radius: 8px; border: 1px dashed #cbd5e1; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <label class="form-label"
                            style="font-size:0.85rem; color:#4b5563; font-weight:600; margin-bottom: 3px; display: block;">Nomor
                            Anggota</label>
                        <span style="font-size: 0.8rem; color: #64748b;">(Dihasilkan otomatis: YYYYMMDDXXX)</span>
                    </div>
                    <div
                        style="background: #e0e7ff; color: #4338ca; padding: 4px 10px; border-radius: 6px; font-weight: 700; font-size: 0.85rem;">
                        <i class='bx bx-bot'></i> AUTO
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label class="form-label" style="font-size:0.85rem; color:#4b5563; font-weight:500;">NIK (16
                        Digit)</label>
                    <input type="text" name="nik" id="input_nik" class="form-control" required maxlength="16"
                        pattern="\d{16}" inputmode="numeric" autocomplete="off" title="NIK harus 16 digit angka"
                        placeholder="Contoh: 3271012345678901" style="border: 1px solid #d1d5db; border-radius: 6px;">
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label class="form-label" style="font-size:0.85rem; color:#4b5563; font-weight:500;">Nama
                        Lengkap</label>
                    <input type="text" name="nama" id="input_nama" class="form-control" required
                        placeholder="NAMA SESUAI KTP" autocomplete="off" autocapitalize="characters" spellcheck="false"
                        style="border: 1px solid #d1d5db; border-radius: 6px; text-transform: uppercase;">
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label class="form-label" style="font-size:0.85rem; color:#4b5563; font-weight:500;">PIN Akun (6
                        Digit)</label>
                    <input type="password" name="pin" id="input_pin" class="form-control" required minlength="6"
                        maxlength="6" pattern="\d{6}" inputmode="numeric" autocomplete="new-password"
                        title="PIN harus 6 digit angka" placeholder="******"
                        style="border: 1px solid #d1d5db; border-radius: 6px;">
                </div>
                <div class="form-group" style="margin-bottom: 25px;">
                    <label class="form-label" style="font-size:0.85rem; color:#4b5563; font-weight:500;">Simpanan Pokok
                        (Rp)</label>
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; background: #f8fafc; border: 1px solid #d1d5db; border-radius: 6px; padding: 9px 12px; cursor: not-allowed;"
                        title="Nominal ditetapkan di Pengaturan Koperasi (Profil Admin)">
                        <span style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #111827;">
                            <i class='bx bx-lock-alt' style="color: #94a3b8;"></i>
                            Rp <?= number_format($data['simpanan_pokok'] ?? 100000, 0, ',', '.') ?>
                        </span>
                        <span
                            style="background: #ecfdf5; color: #047857; padding: 3px 8px; border-radius: 6px; font-weight: 600; font-size: 0.72rem; white-space: nowrap;">
                            Sesuai AD/ART
                        </span>
                    </div>
                    <small style="display: block; margin-top: 6px; color: #64748b; font-size: 0.75rem;">
                        Nominal sama untuk semua anggota. Ubah di
                        <a href="<?= BASEURL ?>/profil/index#pengaturanKoperasi"
                            style="color: var(--primary-color); font-weight: 600; text-decoration: none;">Pengaturan
                            Koperasi</a>.
                    </small>
                </div>
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn btn-outline" onclick="closeModal()"
                        style="border-color: #d1d5db; color: #374151;">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Anggota -->
    <div id="modalEdit" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class='bx bx-edit-alt' style="color:var(--primary-color);"></i> Edit Data Anggota</h3>
                <button type="button" class="btn-close" onclick="closeEditModal()">&times;</button>
            </div>
            <form method="POST" id="formEditAnggota" autocomplete="off">
                <?= csrf_field() ?>
                <input type="hidden" name="edit_anggota" value="1">
                <input type="hidden" name="user_id" id="edit_user_id" value="">
                <div class="form-group" style="margin-bottom: 15px;">
                    <label class="form-label" style="font-size:0.85rem; color:#4b5563; font-weight:600;">NIK (16
                        Digit)</label>
                    <input type="text" name="nik" id="edit_nik" class="form-control" required maxlength="16"
                        pattern="\d{16}" inputmode="numeric" autocomplete="off" title="NIK harus 16 digit angka"
                        placeholder="Contoh: 3271012345678901" style="border: 1px solid #d1d5db; border-radius: 6px;">
                </div>
                <div class="form-group" style="margin-bottom: 25px;">
                    <label class="form-label" style="font-size:0.85rem; color:#4b5563; font-weight:600;">Nama
                        Lengkap</label>
                    <input type="text" name="nama" id="edit_nama" class="form-control" required
                        placeholder="NAMA SESUAI KTP" autocomplete="off" autocapitalize="characters" spellcheck="false"
                        style="border: 1px solid #d1d5db; border-radius: 6px; text-transform: uppercase;">
                </div>
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn btn-outline" onclick="closeEditModal()"
                        style="border-color: #d1d5db; color: #374151;">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSimpanEdit"><i class='bx bx-check'></i> Simpan
                        Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Form Reset PIN (hidden) -->
    <form id="formResetPin" method="POST" style="display:none;">
        <?= csrf_field() ?>
        <input type="hidden" name="reset_pin" value="1">
        <input type="hidden" name="user_id" id="reset_user_id" value="">
    </form>

    <!-- Form Hapus Anggota (hidden) -->
    <form id="formHapusAnggota" method="POST" style="display:none;">
        <?= csrf_field() ?>
        <input type="hidden" name="hapus_anggota" value="1">
        <input type="hidden" name="user_id" id="hapus_user_id" value="">
    </form>

    <script src="<?= BASEURL ?>/assets/vendor/sweetalert2/dist/sweetalert2.all.min.js"></script>
    <script>
        // NIK & PIN: hanya angka (blokir huruf saat diketik / ditempel)
        ['input_nik', 'input_pin'].forEach(function (id) {
            var el = document.getElementById(id);
            if (!el) return;
            el.addEventListener('keydown', function (e) {
                if (e.ctrlKey || e.metaKey || e.altKey || e.key.length > 1) return; // izinkan Backspace, Tab, panah, Ctrl+V, dll
                if (!/^\d$/.test(e.key)) e.preventDefault();
            });
            el.addEventListener('input', function () {
                var clean = this.value.replace(/\D/g, '').slice(0, this.maxLength);
                if (this.value !== clean) this.value = clean;
            });
        });

        // Nama Lengkap: otomatis HURUF KAPITAL, hanya huruf, spasi, titik, koma, apostrof & strip
        var inputNama = document.getElementById('input_nama');
        if (inputNama) {
            inputNama.addEventListener('input', function () {
                var pos = this.selectionStart;
                var before = this.value;
                var clean = before.toUpperCase().replace(/[^A-Z\s.,'\-]/g, '').replace(/\s{2,}/g, ' ');
                if (before !== clean) {
                    this.value = clean;
                    var diff = before.length - clean.length;
                    this.setSelectionRange(Math.max(0, pos - diff), Math.max(0, pos - diff));
                }
            });
            inputNama.addEventListener('blur', function () { this.value = this.value.trim(); });
        }

        var inputSaldo = document.getElementById('saldo_pokok');
        if (inputSaldo) {
            inputSaldo.addEventListener('keyup', function (e) {
                this.value = formatRupiah(this.value, 'Rp ');
            });
        }

        function formatRupiah(angka, prefix) {
            var number_string = angka.replace(/[^,\d]/g, '').toString(),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix == undefined ? rupiah : (rupiah ? 'Rp ' + rupiah : '');
        }

        // Data NIK yang sudah terdaftar (untuk validasi duplikasi instan di sisi klien)
        const existingNik = <?= json_encode(array_reduce($data['anggota'] ?? [], function ($carry, $row) {
            $carry[$row['nik']] = ['nama' => $row['nama'], 'no_anggota' => $row['no_anggota']];
            return $carry;
        }, []), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?: '{}' ?>;

        function escapeHtml(str) {
            return String(str ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        }

        function showGagalSimpan(title, html) {
            Swal.fire({
                icon: 'error',
                title: '<span style="font-weight:700; color:#111827; font-size: 1.25rem;">' + title + '</span>',
                html: '<p style="color:#6b7280; font-size:0.9rem; margin-top:0px;">' + html + '</p>',
                confirmButtonText: '<span style="font-weight:600;">Mengerti</span>',
                customClass: {
                    popup: 'swal-custom-popup',
                    confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
            });
        }

        // Intercept form submit for 3D Confirmation
        document.getElementById('formTambahAnggota').addEventListener('submit', function (e) {
            e.preventDefault(); // Stop standard form submission

            const nikInput = this.querySelector('input[name="nik"]');
            const nik = nikInput.value.trim();

            if (!/^\d{16}$/.test(nik)) {
                showGagalSimpan('NIK Tidak Valid', 'NIK harus terdiri dari <b>16 digit angka</b> sesuai KTP.');
                return;
            }

            if (Object.prototype.hasOwnProperty.call(existingNik, nik)) {
                const ex = existingNik[nik];
                showGagalSimpan('NIK Sudah Terdaftar',
                    'Gagal menyimpan karena NIK <b>' + escapeHtml(nik) + '</b> sudah terdaftar atas nama <b>' +
                    escapeHtml(ex.nama) + '</b>' + (ex.no_anggota ? ' (No. Anggota <b>' + escapeHtml(ex.no_anggota) + '</b>)' : '') + '.');
                nikInput.focus();
                return;
            }

            Swal.fire({
                title: '<span style="font-weight:700; color:#111827; font-size: 1.25rem;">Simpan Data Anggota?</span>',
                html: '<p style="color:#6b7280; font-size:0.9rem; margin-top:0px; margin-bottom: 5px;">Pastikan NIK dan Nama sudah sesuai KTP.</p>',
                icon: 'question',
                iconColor: 'var(--primary-color)',
                showCancelButton: true,
                confirmButtonColor: 'var(--primary-color)',
                cancelButtonColor: '#f3f4f6',
                confirmButtonText: '<span style="font-weight:600;">Ya, Simpan</span>',
                cancelButtonText: '<span style="color:#374151; font-weight:600;">Batal</span>',
                customClass: {
                    popup: 'swal-custom-popup',
                    actions: 'swal-custom-actions',
                    confirmButton: 'btn btn-primary',
                    cancelButton: 'btn btn-outline',
                    icon: 'swal-3d-icon'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show native loading state
                    Swal.fire({
                        title: '<span style="font-weight:700; color:#111827; font-size: 1.2rem;">Menyimpan...</span>',
                        html: '<span style="color:#6b7280; font-size:0.9rem;">Mohon tunggu sebentar</span>',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        customClass: {
                            popup: 'swal-custom-popup'
                        },
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Submit form natively
                    setTimeout(() => {
                        document.getElementById('formTambahAnggota').submit();
                    }, 1000);
                }
            });
        });
    </script>
    <?php if (isset($_SESSION['success'])): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: <?= json_encode($_SESSION['success'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        </script>
        <?php unset($_SESSION['success']); endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <script>
            showGagalSimpan(
                <?= json_encode($_SESSION['error_title'] ?? 'Gagal Menyimpan', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
                <?= json_encode($_SESSION['error'], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>
            );
        </script>
        <?php unset($_SESSION['error'], $_SESSION['error_title']); endif; ?>

    <!-- Simple DataTables -->
    <script src="<?= BASEURL ?>/assets/vendor/simple-datatables/dist/umd/simple-datatables.js"
        type="text/javascript"></script>
    <script>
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

        function openModal() {
            document.getElementById('modalTambah').classList.add('active');
        }
        function closeModal() {
            document.getElementById('modalTambah').classList.remove('active');
        }

        function openEditModal(data) {
            document.getElementById('edit_user_id').value = data.id;
            document.getElementById('edit_nik').value = data.nik;
            document.getElementById('edit_nama').value = data.nama;
            document.getElementById('modalEdit').classList.add('active');
            document.getElementById('edit_nik').focus();
        }
        function closeEditModal() {
            document.getElementById('modalEdit').classList.remove('active');
        }

        // NIK validation for edit form
        ['edit_nik'].forEach(function (id) {
            var el = document.getElementById(id);
            if (!el) return;
            el.addEventListener('keydown', function (e) {
                if (e.ctrlKey || e.metaKey || e.altKey || e.key.length > 1) return;
                if (!/^\d$/.test(e.key)) e.preventDefault();
            });
            el.addEventListener('input', function () {
                var clean = this.value.replace(/\D/g, '').slice(0, 16);
                if (this.value !== clean) this.value = clean;
            });
        });
        var editNama = document.getElementById('edit_nama');
        if (editNama) {
            editNama.addEventListener('input', function () {
                var pos = this.selectionStart;
                var before = this.value;
                var clean = before.toUpperCase().replace(/[^A-Z\s.,'-]/g, '').replace(/\s{2,}/g, ' ');
                if (before !== clean) { this.value = clean; }
            });
            editNama.addEventListener('blur', function () { this.value = this.value.trim(); });
        }

        document.getElementById('formEditAnggota').addEventListener('submit', function (e) {
            e.preventDefault();
            const nik = document.getElementById('edit_nik').value.trim();
            if (!/^\d{16}$/.test(nik)) {
                showGagalSimpan('NIK Tidak Valid', 'NIK harus terdiri dari <b>16 digit angka</b>.');
                return;
            }
            Swal.fire({
                title: '<span style="font-weight:700; color:#111827; font-size: 1.25rem;">Simpan Perubahan?</span>',
                html: '<p style="color:#6b7280; font-size:0.9rem;">Data anggota akan diperbarui di sistem.</p>',
                icon: 'question', iconColor: 'var(--primary-color)',
                showCancelButton: true,
                confirmButtonColor: 'var(--primary-color)',
                cancelButtonColor: '#f3f4f6',
                confirmButtonText: '<span style="font-weight:600;">Ya, Simpan</span>',
                cancelButtonText: '<span style="color:#374151; font-weight:600;">Batal</span>',
                customClass: { popup: 'swal-custom-popup', confirmButton: 'btn btn-primary', cancelButton: 'btn btn-outline' },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    const btn = document.getElementById('btnSimpanEdit');
                    btn.disabled = true;
                    btn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Menyimpan...';
                    setTimeout(() => { document.getElementById('formEditAnggota').submit(); }, 600);
                }
            });
        });

        function confirmResetPin(userId, nama) {
            Swal.fire({
                title: '<span style="font-weight:700; color:#111827;">Reset PIN?</span>',
                html: '<p style="color:#6b7280; font-size:0.9rem;">PIN akun <b>' + escapeHtml(nama) + '</b> akan direset menjadi <b>123456</b>. Anggota wajib mengganti PIN setelah login.</p>',
                icon: 'warning', iconColor: '#f59e0b',
                showCancelButton: true,
                confirmButtonColor: '#f59e0b',
                cancelButtonColor: '#f3f4f6',
                confirmButtonText: '<span style="font-weight:600;">Ya, Reset</span>',
                cancelButtonText: '<span style="color:#374151; font-weight:600;">Batal</span>',
                customClass: { popup: 'swal-custom-popup', confirmButton: 'btn', cancelButton: 'btn btn-outline' },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('reset_user_id').value = userId;
                    Swal.fire({
                        title: 'Mereset PIN...',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        didOpen: () => Swal.showLoading()
                    });
                    setTimeout(() => { document.getElementById('formResetPin').submit(); }, 800);
                }
            });
        }

        function confirmDeleteAnggota(userId, nama, hasLoan, totalSimpanan) {
            if (hasLoan) {
                showGagalSimpan('Tidak Dapat Dihapus', 'Anggota <b>' + escapeHtml(nama) + '</b> masih memiliki pinjaman aktif atau pengajuan yang belum diselesaikan.');
                return;
            }
            const fmtSimpanan = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalSimpanan || 0);
            Swal.fire({
                title: '<span style="font-weight:700; color:#b91c1c;">Tutup Akun Anggota?</span>',
                html: '<p style="color:#4b5563; font-size:0.9rem; line-height:1.5;">Akun <b>' + escapeHtml(nama) + '</b> akan dihapus permanen dari sistem.</p>' +
                      '<div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:10px 12px;margin-top:8px;font-size:0.82rem;color:#991b1b;">' +
                      'Total Simpanan Tercatat: <b>' + fmtSimpanan + '</b><br>Pastikan pengembalian dana simpanan anggota sudah diselesaikan secara tunai.' +
                      '</div>',
                icon: 'warning',
                iconColor: '#dc2626',
                showCancelButton: true,
                confirmButtonText: '<span style="font-weight:600;color:#fff;">Ya, Hapus Akun</span>',
                cancelButtonText: '<span style="color:#374151; font-weight:600;">Batal</span>',
                customClass: { popup: 'swal-custom-popup', actions: 'swal-custom-actions', confirmButton: 'btn btn-danger', cancelButton: 'btn btn-outline' },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('hapus_user_id').value = userId;
                    document.getElementById('formHapusAnggota').submit();
                }
            });
        }

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'NIK disalin ke clipboard!',
                    showConfirmButton: false,
                    timer: 1500,
                    customClass: {
                        popup: 'swal-custom-popup'
                    }
                });
            });
        }

        function showDetail(data) {
            Swal.fire({
                html: `
            <style>
                .swal-custom-popup {
                    border: 3px solid transparent !important;
                    background: linear-gradient(white, white) padding-box,
                                linear-gradient(135deg, var(--primary-color), #818cf8, var(--primary-color)) border-box !important;
                    border-radius: 24px !important;
                    box-shadow: 0 15px 35px rgba(91, 192, 190, 0.2) !important;
                    overflow: hidden !important;
                }
            </style>
            <!-- Watermark Background -->
            <i class='bx bxs-id-card' style="position: absolute; top: 15px; left: -20px; font-size: 12rem; color: var(--primary-color); opacity: 0.07; z-index: 0; transform: rotate(-15deg);"></i>
            <i class='bx bx-fingerprint' style="position: absolute; bottom: 30px; right: -20px; font-size: 14rem; color: #818cf8; opacity: 0.07; z-index: 0; transform: rotate(15deg);"></i>
            
            <!-- Top Left Badge -->
            <div style="position: absolute; top: 15px; left: 15px; z-index: 2; display: flex; align-items: center; gap: 5px; color: var(--primary-color); font-weight: 700; font-size: 0.75rem; background: rgba(91,192,190,0.15); padding: 5px 12px; border-radius: 20px; letter-spacing: 0.5px;">
                <i class='bx bxs-check-shield' style="font-size: 1rem;"></i> TERVERIFIKASI
            </div>

            <div style="text-align: left; padding-top: 5px; position: relative; z-index: 1;">
                <!-- Header/Profile Section -->
                <div style="display:flex; flex-direction: column; align-items:center; margin-bottom: 20px;">
                    <div style="position: relative; margin-bottom: 12px;">
                        <div style="width: 80px; height: 80px; border-radius: 50%; background: ${escapeHtml(data.avatar_bg)}; color: ${escapeHtml(data.avatar_color)}; display: flex; justify-content: center; align-items: center; font-size: 2rem; font-weight: 800; font-family: 'Inter', sans-serif; box-shadow: 0 8px 16px rgba(0,0,0,0.08); border: 4px solid #fff; text-transform: uppercase;">
                            ${escapeHtml(data.initials)}
                        </div>
                        <div style="position: absolute; bottom: 2px; right: 2px; width: 16px; height: 16px; background: #22c55e; border-radius: 50%; border: 3px solid #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.1);"></div>
                    </div>
                    <h3 style="margin:0 0 5px 0; font-weight:800; color:#1f2937; font-size:1.25rem; line-height: 1.2;">${escapeHtml(data.nama)}</h3>
                    <div style="color:#4b5563; font-weight:700; font-size:0.9rem; letter-spacing: 1px; margin-bottom: 4px;">${escapeHtml(data.no_anggota)}</div>
                    <div style="color:#6b7280; font-size:0.8rem; font-family:monospace; background: #f3f4f6; padding: 4px 12px; border-radius: 20px; margin-top: 2px; letter-spacing: 1px; display: inline-flex; align-items: center; gap: 5px;">
                        <i class='bx bx-id-card'></i> ${escapeHtml(data.nik)}
                    </div>
                </div>
                
                <hr style="border:0; border-top: 2px dashed #f3f4f6; margin: 20px 0;">

                <!-- Stats/Info Section -->
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div style="background: linear-gradient(135deg, rgba(91,192,190,0.08), rgba(91,192,190,0.01)); padding: 14px; border: 1px solid rgba(91,192,190,0.2); border-radius: 12px;">
                        <div style="color:var(--primary-color); font-size:0.7rem; font-weight:700; text-transform:uppercase; margin-bottom: 4px;">Simpanan Pokok</div>
                        <div style="font-weight:800; color:#111827; font-size:1rem;">Rp ${new Intl.NumberFormat('id-ID').format(data.saldo_pokok)}</div>
                    </div>
                    <div style="background: #ecfdf5; padding: 14px; border: 1px solid #bbf7d0; border-radius: 12px;">
                        <div style="color:#059669; font-size:0.7rem; font-weight:700; text-transform:uppercase; margin-bottom: 4px;">Simpanan Wajib</div>
                        <div style="font-weight:800; color:#065f46; font-size:1rem;">Rp ${new Intl.NumberFormat('id-ID').format(data.saldo_wajib || 0)}</div>
                    </div>
                    <div style="background: #faf5ff; padding: 14px; border: 1px solid #e9d5ff; border-radius: 12px;">
                        <div style="color:#7e22ce; font-size:0.7rem; font-weight:700; text-transform:uppercase; margin-bottom: 4px;">Simpanan Sukarela</div>
                        <div style="font-weight:800; color:#581c87; font-size:1rem;">Rp ${new Intl.NumberFormat('id-ID').format(data.saldo_sukarela || 0)}</div>
                    </div>
                    <div style="background: #fff1f2; padding: 14px; border: 1px solid #fecdd3; border-radius: 12px;">
                        <div style="color:#be123c; font-size:0.7rem; font-weight:700; text-transform:uppercase; margin-bottom: 4px;">Sisa Pinjaman</div>
                        <div style="font-weight:800; color:#881337; font-size:1rem;">Rp ${new Intl.NumberFormat('id-ID').format(data.sisa_pinjaman || 0)}</div>
                    </div>
                </div>
                <div style="margin-top: 12px; display:flex; justify-content:space-between; align-items:center; background:#f8fafc; padding:10px 14px; border-radius:10px; border:1px solid #e2e8f0; font-size:0.82rem;">
                    <span style="color:#64748b;">Total Simpanan: <b style="color:#0f172a;">Rp ${new Intl.NumberFormat('id-ID').format(data.total_simpanan || 0)}</b></span>
                    <span style="color:#64748b;">Terdaftar: <b style="color:#334155;">${escapeHtml(data.tanggal)}</b></span>
                </div>
            </div>
        `,
                showConfirmButton: true,
                showCloseButton: true,
                confirmButtonText: '<i class="bx bx-check"></i> Selesai',
                confirmButtonColor: 'var(--primary-color)',
                width: '480px',
                customClass: {
                    popup: 'swal-custom-popup',
                    confirmButton: 'btn btn-primary px-4'
                }
            });
        }

        // Init DataTables
        if (document.getElementById("dataTable")) {
            const dataTable = new simpleDatatables.DataTable("#dataTable", {
                searchable: true,
                fixedHeight: false,
                perPage: 10,
                perPageSelect: false,
                sortable: false,
                labels: {
                    placeholder: "Cari nama, NIK...",
                    noRows: "Tidak ada data anggota yang ditemukan",
                    info: "Menampilkan {start} - {end} dari {rows} total anggota",
                }
            });

            // Inject custom Export button safely after initialization
            setTimeout(() => {
                const topContainer = document.querySelector('.datatable-top') || document.querySelector('.dataTable-top');
                if (topContainer && !document.querySelector('.btn-export')) {
                    const exportDiv = document.createElement('div');
                    exportDiv.style.marginLeft = 'auto';
                    exportDiv.innerHTML = `<button onclick="exportTableToExcel('dataTable', 'Data_Anggota_Koperasi')" class="btn-export"><i class='bx bxs-file-export' style="font-size:1.3rem;"></i> <span>Export Excel</span></button>`;
                    topContainer.appendChild(exportDiv);
                }

                const searchInput = document.querySelector('.datatable-input') || document.querySelector('.dataTable-input');

                // Handle Global Search Param
                const urlParams = new URLSearchParams(window.location.search);
                const searchQuery = urlParams.get('search');
                if (searchQuery && searchInput) {
                    searchInput.value = searchQuery;
                    searchInput.dispatchEvent(new Event('keyup')); // Trigger DataTable filter
                }

                // Typewriter effect for search placeholder
                if (searchInput) {
                    const placeholders = [
                        "Cari nama anggota...",
                        "Cari berdasarkan NIK...",
                        "Ketik pencarian di sini..."
                    ];
                    let i = 0;
                    let j = 0;
                    let isDeleting = false;
                    let text = '';

                    function typeWriter() {
                        const currentText = placeholders[i];
                        if (isDeleting) {
                            text = currentText.substring(0, j - 1);
                            j--;
                        } else {
                            text = currentText.substring(0, j + 1);
                            j++;
                        }

                        searchInput.setAttribute('placeholder', text);

                        let typingSpeed = isDeleting ? 40 : 80;

                        if (!isDeleting && j === currentText.length) {
                            typingSpeed = 2000; // Pause at the end of the phrase
                            isDeleting = true;
                        } else if (isDeleting && j === 0) {
                            isDeleting = false;
                            i = (i + 1) % placeholders.length;
                            typingSpeed = 300; // Pause before starting new phrase
                        }

                        setTimeout(typeWriter, typingSpeed);
                    }
                    typeWriter();
                }
            }, 100);
        }

        function exportTableToExcel(tableID, filename = '') {
            var downloadLink;
            var dataType = 'application/vnd.ms-excel';
            var tableSelect = document.getElementById(tableID);

            // Clone table to safely manipulate it before exporting
            var tableClone = tableSelect.cloneNode(true);

            // Remove the 'Aksi' column (last column) so buttons don't export to excel
            var ths = tableClone.querySelectorAll('th');
            if (ths.length > 0) ths[ths.length - 1].remove();
            var trs = tableClone.querySelectorAll('tbody tr');
            trs.forEach(tr => {
                var tds = tr.querySelectorAll('td');
                if (tds.length > 0) tds[tds.length - 1].remove();
            });

            // Convert to Excel format
            var tableHTML = encodeURIComponent('\ufeff' + tableClone.outerHTML);
            filename = filename ? filename + '.xls' : 'excel_data.xls';

            downloadLink = document.createElement("a");
            document.body.appendChild(downloadLink);

            if (navigator.msSaveOrOpenBlob) {
                var blob = new Blob(['\ufeff', tableClone.outerHTML], { type: dataType });
                navigator.msSaveOrOpenBlob(blob, filename);
            } else {
                downloadLink.href = 'data:' + dataType + ', ' + tableHTML;
                downloadLink.download = filename;
                downloadLink.click();
            }
            document.body.removeChild(downloadLink);

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Berhasil di-export ke Excel!',
                showConfirmButton: false,
                timer: 1500,
                customClass: { popup: 'swal-custom-popup' }
            });
        }
    </script>
    <script>
        // Sidebar Active Indicator Logic
        document.addEventListener('DOMContentLoaded', () => {
            const indicator = document.getElementById('navIndicator');
            const activeLink = document.querySelector('.nav-link.active');
            const navLinks = document.querySelectorAll('.nav-link');
            const navMenu = document.querySelector('.nav-menu');

            function moveIndicator(element) {
                if (!element || !indicator) return;
                // Get position relative to the ul
                const li = element.parentElement;
                indicator.style.top = `${li.offsetTop}px`;
                indicator.style.height = `${li.offsetHeight}px`;
            }

            // Initialize position
            setTimeout(() => {
                if (activeLink) moveIndicator(activeLink);
            }, 100);

            // Hover effect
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
</body>

</html>