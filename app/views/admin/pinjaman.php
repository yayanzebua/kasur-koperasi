<?php extract($data); ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pinjaman - KASUR Admin</title>
    <link rel="icon" type="image/png" href="<?= BASEURL ?>/assets/images/logokasur.png">
    <link rel="stylesheet" href="<?= BASEURL ?>/assets/css/style.css?v=20">
    <link href='<?= BASEURL ?>/assets/vendor/boxicons/css/boxicons.min.css' rel='stylesheet'>
    <!-- Simple DataTables CSS -->
    <link href="<?= BASEURL ?>/assets/vendor/simple-datatables/dist/style.css" rel="stylesheet" type="text/css">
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
                <li><a href="<?= BASEURL ?>/admin/anggota" class="nav-link" data-tooltip="Data Anggota"><i
                            class='bx bx-group'></i> <span class="nav-text">Data Anggota</span></a></li>
                <li><a href="<?= BASEURL ?>/admin/transaksi" class="nav-link" data-tooltip="Transaksi Kasir"><i
                            class='bx bx-transfer'></i> <span class="nav-text">Transaksi Kasir</span></a></li>
                <li><a href="<?= BASEURL ?>/admin/pinjaman" class="nav-link active" data-tooltip="Data Pinjaman"><i
                            class='bx bx-money'></i> <span class="nav-text">Data Pinjaman<?php if (!empty($pending_pinjaman)): ?><span style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: #ef4444; color: #fff; font-size: 0.72rem; padding: 2px 7px; border-radius: 999px; font-weight: 700;"><?= (int)$pending_pinjaman ?></span><?php endif; ?></span></a></li>
                <li><a href="<?= BASEURL ?>/admin/laporan" class="nav-link" data-tooltip="Laporan Transaksi"><i
                            class='bx bx-receipt'></i> <span class="nav-text">Laporan Transaksi</span></a></li>
                <li><a href="<?= BASEURL ?>/profil/index" class="nav-link" data-tooltip="Profil Admin"><i
                            class='bx bx-user-circle'></i> <span class="nav-text">Profil Admin</span></a></li>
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
            <div class="page-header"
                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <i class="bx bx-menu" id="sidebarToggle"
                        style="font-size: 1.8rem; cursor: pointer; color: var(--text-color);"></i>
                    <div>
                        <h2 style="margin: 0;">Data Pinjaman Koperasi</h2>
                        <p class="text-muted" style="margin-top: 5px;">Kelola status pengajuan dan riwayat pinjaman
                            aktif.</p>
                    </div>
                </div>
            </div>

            <?php if (isset($success_msg)): ?>
                <div
                    style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 16px 20px; border-radius: 8px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; font-size: 0.875rem; font-weight: 500;">
                    <i class='bx bxs-check-circle' style="font-size: 1.25rem; color: #10b981;"></i>
                    <?= htmlspecialchars($success_msg, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error_msg)): ?>
                <div
                    style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 16px 20px; border-radius: 8px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; font-size: 0.875rem; font-weight: 500;">
                    <i class='bx bxs-error-circle' style="font-size: 1.25rem; color: #ef4444;"></i>
                    <?= htmlspecialchars($error_msg, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <style>
                    .badge-soft {
                        padding: 5px 12px;
                        border-radius: 6px;
                        font-size: 0.75rem;
                        font-weight: 700;
                        display: inline-flex;
                        align-items: center;
                        gap: 5px;
                        letter-spacing: 0.3px;
                    }

                    .badge-soft-success {
                        background: #dcfce7;
                        color: #15803d;
                        border: 1px solid #bbf7d0;
                    }

                    .badge-soft-warning {
                        background: #fef3c7;
                        color: #b45309;
                        border: 1px solid #fde68a;
                    }

                    .badge-soft-danger {
                        background: #fee2e2;
                        color: #b91c1c;
                        border: 1px solid #fecaca;
                    }

                    .badge-soft-secondary {
                        background: #f1f5f9;
                        color: #475569;
                        border: 1px solid #e2e8f0;
                    }

                    .btn-action-soft {
                        border: none;
                        padding: 6px 14px;
                        border-radius: 8px;
                        cursor: pointer;
                        display: inline-flex;
                        align-items: center;
                        gap: 6px;
                        font-weight: 600;
                        font-size: 0.8rem;
                        transition: all 0.2s ease;
                    }

                    .btn-approve {
                        background: #ecfdf5;
                        color: #059669;
                        border: 1px solid #a7f3d0;
                    }

                    .btn-approve:hover {
                        background: #d1fae5;
                        transform: translateY(-1px);
                        box-shadow: 0 2px 4px rgba(5, 150, 105, 0.1);
                    }

                    .btn-reject {
                        background: #fef2f2;
                        color: #dc2626;
                        border: 1px solid #fecaca;
                    }

                    .btn-reject:hover {
                        background: #fee2e2;
                        transform: translateY(-1px);
                        box-shadow: 0 2px 4px rgba(220, 38, 38, 0.1);
                    }

                    @keyframes blink {
                        0% {
                            opacity: 1;
                        }

                        50% {
                            opacity: 0.4;
                        }

                        100% {
                            opacity: 1;
                        }
                    }

                    .badge-baru {
                        background-color: #ef4444;
                        color: white;
                        padding: 2px 6px;
                        border-radius: 4px;
                        font-size: 0.65rem;
                        font-weight: bold;
                        margin-left: 6px;
                        text-transform: uppercase;
                        animation: blink 1.5s infinite;
                        vertical-align: middle;
                    }
                </style>
                <style>
                    #dataTable th,
                    #dataTable td {
                        white-space: normal !important;
                        word-wrap: break-word;
                    }

                    #dataTable th:last-child,
                    #dataTable td:last-child {
                        white-space: nowrap !important;
                    }
                </style>
                <div class="table-container">
                    <table class="table" id="dataTable">
                        <thead style="white-space: nowrap;">
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th style="width: 12%;">Tanggal Pinjam</th>
                                <th style="width: 20%;">Nama Anggota</th>
                                <th style="width: 14%;">Total Pinjaman</th>
                                <th style="width: 14%;">Sisa Tagihan</th>
                                <th style="width: 13%;">Jatuh Tempo</th>
                                <th style="width: 12%;">Status</th>
                                <th style="text-align: center; width: 10%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($pinjaman as $p): ?>
                                <tr>
                                    <td style="font-weight: 600; color: #4b5563; text-align: center;"><?= $no++ ?></td>
                                    <td style="color: #64748b; font-size: 0.9rem;">
                                        <?= date('d M Y', strtotime($p['tanggal'])) ?></td>
                                    <td>
                                        <div
                                            style="font-weight: 700; color: #1e293b; font-size: 0.95rem; display: flex; align-items: center;">
                                            <?= htmlspecialchars($p['nama']) ?>
                                            <?php if ($p['status'] == 'menunggu_persetujuan'): ?>
                                                <span class="badge-baru">Baru</span>
                                            <?php endif; ?>
                                        </div>
                                        <div
                                            style="color: #64748b; font-size: 0.75rem; font-family: monospace; letter-spacing: 0.5px; display: flex; align-items: center; gap: 4px; margin-top: 2px;">
                                            <i class='bx bx-id-card'></i> <?= htmlspecialchars($p['nik']) ?></div>
                                    </td>
                                    <td style="font-weight: 600; color: #334155;">
                                        Rp <?= number_format($p['total_pinjaman'], 0, ',', '.') ?>
                                        <div
                                            style="font-size: 0.75rem; color: #64748b; font-weight: 500; display: flex; align-items: center; gap: 4px; margin-top: 2px;">
                                            <i class='bx bx-time-five' style="color: #0284c7;"></i>
                                            <?= !empty($p['tenor_bulan']) ? $p['tenor_bulan'] . ' Bulan' : '12 Bulan' ?>
                                            &middot; Jasa <?= number_format((float)($p['bunga_persen'] ?? 0), 1) ?>%/bln
                                        </div>
                                    </td>
                                    <td
                                        style="font-weight: 700; color: <?= $p['sisa_pinjaman'] > 0 ? '#b91c1c' : '#059669' ?>;">
                                        Rp <?= number_format($p['sisa_pinjaman'], 0, ',', '.') ?></td>
                                    <td
                                        style="color: <?= $p['tanggal_jatuh_tempo'] && strtotime($p['tanggal_jatuh_tempo']) < time() && $p['status'] == 'belum_lunas' ? '#dc2626' : '#64748b' ?>; font-weight: <?= $p['tanggal_jatuh_tempo'] && strtotime($p['tanggal_jatuh_tempo']) < time() && $p['status'] == 'belum_lunas' ? 'bold' : 'normal' ?>;">
                                        <?= $p['tanggal_jatuh_tempo'] ? date('d M Y', strtotime($p['tanggal_jatuh_tempo'])) : '-' ?>
                                    </td>
                                    <td>
                                        <?php if ($p['status'] == 'lunas'): ?>
                                            <span class="badge-soft badge-soft-success"><i class='bx bx-check-circle'></i>
                                                Lunas</span>
                                        <?php elseif ($p['status'] == 'menunggu_persetujuan'): ?>
                                            <span class="badge-soft badge-soft-warning"><i class='bx bx-time-five'></i>
                                                Menunggu</span>
                                        <?php elseif ($p['status'] == 'ditolak'): ?>
                                            <span class="badge-soft badge-soft-secondary"><i class='bx bx-block'></i>
                                                Ditolak</span>
                                        <?php else: ?>
                                            <span class="badge-soft badge-soft-danger"><i class='bx bx-error-circle'></i> Belum
                                                Lunas</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        <?php $angsuranList = $angsuran_map[$p['id']] ?? []; ?>
                                        <?php if ($p['status'] == 'menunggu_persetujuan'): ?>
                                            <form method="POST" style="display: flex; justify-content: center; gap: 6px;"
                                                id="form-action-<?= $p['id'] ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="pinjaman_id" value="<?= $p['id'] ?>">
                                                <input type="hidden" name="action" id="action-<?= $p['id'] ?>" value="">
                                                <input type="hidden" name="alasan_tolak" id="alasan-tolak-<?= $p['id'] ?>" value="">
                                                <button type="button"
                                                    onclick="confirmAction('<?= $p['id'] ?>', 'approve', 'Setujui')"
                                                    class="btn-action-soft btn-approve" title="Setujui"
                                                    style="padding: 6px 10px;">
                                                    <i class='bx bx-check-double' style="font-size: 1.2rem; margin: 0;"></i>
                                                </button>
                                                <button type="button"
                                                    onclick="confirmAction('<?= $p['id'] ?>', 'reject', 'Tolak')"
                                                    class="btn-action-soft btn-reject" title="Tolak" style="padding: 6px 10px;">
                                                    <i class='bx bx-x-circle' style="font-size: 1.2rem; margin: 0;"></i>
                                                </button>
                                            </form>
                                        <?php elseif (!empty($angsuranList)): ?>
                                            <button type="button"
                                                onclick="showAngsuran(<?= (int)$p['id'] ?>, <?= htmlspecialchars(json_encode($p['nama']), ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars(json_encode($angsuranList), ENT_QUOTES, 'UTF-8') ?>)"
                                                class="btn-action-soft" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; padding: 6px 10px; width: auto;" title="Lihat Riwayat Angsuran">
                                                <i class='bx bx-list-ul'></i> <?= count($angsuranList) ?>x
                                            </button>
                                        <?php else: ?>
                                            <span style="color: #94a3b8; font-style: italic; font-size: 0.85rem;"><i
                                                    class='bx bx-minus'></i> Selesai</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <script src="<?= BASEURL ?>/assets/vendor/sweetalert2/dist/sweetalert2.all.min.js"></script>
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

        function escapeHtml(str) {
            return String(str ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        }

        function showAngsuran(pinjamanId, nama, list) {
            let rows = '';
            list.forEach((a, i) => {
                const nominal = new Intl.NumberFormat('id-ID').format(a.jumlah_bayar || 0);
                rows += `<tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:8px;text-align:center;">${i + 1}</td>
                    <td style="padding:8px;">${escapeHtml(a.tanggal)}</td>
                    <td style="padding:8px;text-align:right;font-weight:700;color:#059669;">Rp ${nominal}</td>
                </tr>`;
            });
            Swal.fire({
                title: 'Riwayat Angsuran #' + pinjamanId,
                html: `<div style="text-align:left;font-size:0.88rem;color:#475569;margin-bottom:10px;">Anggota: <b>${escapeHtml(nama)}</b></div>
                       <div style="max-height:260px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:8px;">
                         <table style="width:100%;border-collapse:collapse;font-size:0.85rem;">
                           <thead><tr style="background:#f8fafc;color:#475569;"><th style="padding:8px;">No</th><th style="padding:8px;text-align:left;">Waktu</th><th style="padding:8px;text-align:right;">Dibayar</th></tr></thead>
                           <tbody>${rows}</tbody>
                         </table>
                       </div>`,
                confirmButtonColor: '#5bc0be',
                confirmButtonText: 'Tutup'
            });
        }

        function confirmAction(id, action, actionName) {
            if (action === 'reject') {
                Swal.fire({
                    title: 'Tolak Pengajuan Pinjaman?',
                    text: 'Berikan alasan penolakan (akan dikirim ke notifikasi anggota):',
                    input: 'textarea',
                    inputPlaceholder: 'Contoh: Saldo simpanan belum mencukupi batas minimal...',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#94a3b8',
                    confirmButtonText: 'Ya, Tolak',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('action-' + id).value = 'reject';
                        document.getElementById('alasan-tolak-' + id).value = result.value || '';
                        document.getElementById('form-action-' + id).submit();
                    }
                });
                return;
            }

            Swal.fire({
                title: 'Setujui Pengajuan?',
                text: 'Pinjaman ini akan disetujui dan dananya akan dicairkan.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, ' + actionName,
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    });
                    document.getElementById('action-' + id).value = action;
                    document.getElementById('form-action-' + id).submit();
                }
            });
        }
    </script>
    <script src="<?= BASEURL ?>/assets/vendor/simple-datatables/dist/umd/simple-datatables.js"
        type="text/javascript"></script>
    <script>
        // Init DataTables
        if (document.getElementById("dataTable")) {
            const dataTable = new simpleDatatables.DataTable("#dataTable", {
                searchable: true,
                fixedHeight: false,
                perPage: 10,
                perPageSelect: false,
                sortable: false,
                labels: {
                    placeholder: "Cari nama anggota...",
                    noRows: "Tidak ada data pinjaman yang ditemukan",
                    info: "Menampilkan {start} - {end} dari {rows} total pinjaman",
                }
            });
        }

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
</body>

</html>