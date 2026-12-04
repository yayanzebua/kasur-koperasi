<?php extract($data); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat - KASUR</title>
    <link rel="icon" type="image/png" href="<?= BASEURL ?>/assets/images/logokasur.png">
    <link rel="stylesheet" href="<?= BASEURL ?>/assets/css/style.css?v=20">
    <link href='<?= BASEURL ?>/assets/vendor/boxicons/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

<div class="app-layout">
    <!-- Sidebar -->
    <div class="sidebar">
                <div class="sidebar-header">
            <img src="<?= BASEURL ?>/assets/images/logokasur.png" alt="KASUR" class="logo-img">
            <span class="sidebar-brand-text" style="font-size: 0.95rem; text-transform: uppercase; letter-spacing: 0.05em;"><?= isset($user['nama']) ? htmlspecialchars($user['nama']) : (isset($user['role']) && $user['role'] == 'admin' ? 'Admin KASUR' : 'KASUR Koperasi') ?></span>
            <img src="<?= BASEURL ?>/assets/images/logokasur.png" alt="KASUR" class="logo-icon">
        </div>
        <ul class="nav-menu">
            <li><a href="<?= BASEURL ?>/member/dashboard" class="nav-link"><i class='bx bx-home-smile'></i> <span class="nav-text">Beranda</span></a></li>
            <li><a href="<?= BASEURL ?>/member/simpanan" class="nav-link"><i class='bx bx-wallet'></i> <span class="nav-text">Simpanan</span></a></li>
            <li><a href="<?= BASEURL ?>/member/pinjaman" class="nav-link"><i class='bx bx-credit-card-front'></i> <span class="nav-text">Pinjaman</span></a></li>
            <li><a href="<?= BASEURL ?>/member/riwayat" class="nav-link active"><i class='bx bx-history'></i> <span class="nav-text">Riwayat Transaksi</span></a></li>
            <li><a href="<?= BASEURL ?>/member/notifikasi" class="nav-link"><i class='bx bx-bell'></i> <span class="nav-text">Notifikasi <?php if(isset($unread_notif) && $unread_notif > 0): ?><span style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); background: #ef4444; color: white; font-size: 0.75rem; padding: 2px 7px; border-radius: 999px; font-weight: bold; animation: pulseBadge 2s infinite;"><?= $unread_notif ?></span><?php endif; ?></span></a></li>
            <li><a href="<?= BASEURL ?>/profil/index" class="nav-link"><i class='bx bx-user'></i> <span class="nav-text">Profil Saya</span></a></li>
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
    <div class="main-content" style="background-color: #f8fafc; padding: 30px; min-height: 100vh;">
        <!-- Top Header -->
        <div class="member-top-header" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 32px; flex-wrap: wrap; gap: 12px;">
            <div style="display: flex; align-items: center; gap: 16px;">
                <i class="bx bx-menu" id="sidebarToggle" style="font-size: 1.5rem; cursor: pointer; color: #475569; padding: 8px; background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 1px 2px rgba(0,0,0,0.02);"></i>
                <div>
                    <h2 style="margin: 0; font-size: 1.25rem; color: #0f172a; font-weight: 700; letter-spacing: -0.02em;">Riwayat Transaksi</h2>
                    <div style="font-size: 0.875rem; color: #64748b; margin-top: 2px;">Pantau semua aktivitas mutasi saldo Anda</div>
                </div>
            </div>
        </div>

        <!-- Summary Rekening Anggota -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr)); gap: 16px; margin-bottom: 24px;">
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px;">
                <div style="font-size: 0.75rem; font-weight: 600; color: #059669; text-transform: uppercase;">Total Simpanan / Masuk</div>
                <div style="font-size: 1.35rem; font-weight: 800; color: #0f172a; margin-top: 6px;">Rp <?= number_format($total_masuk ?? 0, 0, ',', '.') ?></div>
            </div>
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px;">
                <div style="font-size: 0.75rem; font-weight: 600; color: #dc2626; text-transform: uppercase;">Total Penarikan / Keluar</div>
                <div style="font-size: 1.35rem; font-weight: 800; color: #0f172a; margin-top: 6px;">Rp <?= number_format($total_keluar ?? 0, 0, ',', '.') ?></div>
            </div>
            <div style="background: linear-gradient(135deg, #f0fdfa 0%, #ffffff 100%); border: 1px solid #99f6e4; border-radius: 12px; padding: 18px;">
                <div style="font-size: 0.75rem; font-weight: 600; color: #0f766e; text-transform: uppercase;">Saldo Simpanan Saat Ini</div>
                <div style="font-size: 1.35rem; font-weight: 800; color: #115e59; margin-top: 6px;">Rp <?= number_format($saldo_akhir ?? 0, 0, ',', '.') ?></div>
            </div>
        </div>

        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
            <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <h3 style="margin: 0; font-size: 1rem; color: #0f172a; font-weight: 600;">Daftar Mutasi</h3>
                <button id="btnDownloadRekeningKoran" style="display: flex; align-items: center; gap: 8px; background: #1A6B63; color: white; border: none; padding: 8px 16px; border-radius: 8px; font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.background='#134e4a'" onmouseout="this.style.background='#1A6B63'">
                    <i class='bx bxs-file-pdf' style="font-size: 1rem;"></i> Download Rekening Koran
                </button>
            </div>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                            <th style="padding: 14px 24px; font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; white-space: nowrap;">Tanggal & Waktu</th>
                            <th style="padding: 14px 24px; font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; white-space: nowrap;">Deskripsi Transaksi</th>
                            <th style="padding: 14px 24px; font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; white-space: nowrap;">Tipe Mutasi</th>
                            <th style="padding: 14px 24px; font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; text-align: right; white-space: nowrap;">Nominal</th>
                            <th style="padding: 14px 24px; font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; text-align: center; white-space: nowrap;">Bukti</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($mutasi as $m): $isPencairan = (stripos($m['keterangan'], 'pencairan pinjaman') !== false); ?>
                        <tr style="border-bottom: 1px solid #e2e8f0; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='transparent'">
                            <td style="padding: 16px 24px; font-size: 0.875rem; color: #475569; white-space: nowrap;">
                                <?= date('d M Y', strtotime($m['tanggal'])) ?>
                                <div style="font-size: 0.75rem; color: #94a3b8;"><?= date('H:i', strtotime($m['tanggal'])) ?></div>
                            </td>
                            <td style="padding: 16px 24px; font-size: 0.875rem; color: #0f172a; font-weight: 500; white-space: nowrap;">
                                <?php $style = getMutasiStyle($m['keterangan'], $m['tipe']); ?>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 36px; height: 36px; border-radius: 8px; background: <?= $style['bg'] ?>; color: <?= $style['color'] ?>; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; box-shadow: 0 1px 2px rgba(0,0,0,0.02); flex-shrink: 0;">
                                        <i class='bx <?= $style['icon'] ?>'></i>
                                    </div>
                                    <?= htmlspecialchars($m['keterangan']) ?>
                                </div>
                            </td>
                            <td style="padding: 16px 24px; white-space: nowrap;">
                                <?php if($isPencairan): ?>
                                    <span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; background: #eff6ff; color: #1d4ed8; border-radius: 6px; font-size: 0.75rem; font-weight: 600; border: 1px solid #bfdbfe;"><i class='bx bx-credit-card'></i> Pinjaman Cair</span>
                                <?php elseif($m['tipe'] == 'masuk'): ?>
                                    <span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; background: #ecfdf5; color: #059669; border-radius: 6px; font-size: 0.75rem; font-weight: 600; border: 1px solid #a7f3d0;"><i class='bx bx-down-arrow-alt'></i> Masuk</span>
                                <?php else: ?>
                                    <span style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; background: #fef2f2; color: #dc2626; border-radius: 6px; font-size: 0.75rem; font-weight: 600; border: 1px solid #fecaca;"><i class='bx bx-up-arrow-alt'></i> Keluar</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 16px 24px; font-size: 0.875rem; font-weight: 600; text-align: right; color: <?= $isPencairan ? '#1d4ed8' : ($m['tipe'] == 'masuk' ? '#059669' : '#dc2626') ?>; white-space: nowrap;">
                                <?= ($m['tipe'] == 'masuk' || $isPencairan) ? '+' : '-' ?> Rp <?= number_format($m['jumlah'], 0, ',', '.') ?>
                            </td>
                            <td style="padding: 16px 24px; text-align: center; white-space: nowrap;">
                                <button type="button" onclick="showReceiptMember(<?= htmlspecialchars(json_encode([
                                    'ref' => 'TRX-' . sprintf('%05d', $m['id']),
                                    'waktu' => date('d/m/Y H:i:s', strtotime($m['tanggal'])) . ' WIB',
                                    'nama' => $user['nama'],
                                    'no_anggota' => $user['no_anggota'] ?? $user['nik'],
                                    'keterangan' => $m['keterangan'],
                                    'nominal' => (float)$m['jumlah'],
                                    'tipe' => $isPencairan ? 'PINJAMAN CAIR' : strtoupper($m['tipe']),
                                ]), ENT_QUOTES, 'UTF-8') ?>)" style="background:#f8fafc; border:1px solid #cbd5e1; color:#334155; padding:4px 10px; border-radius:6px; font-size:0.78rem; font-weight:600; cursor:pointer;">
                                    <i class='bx bx-receipt'></i> Struk
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($mutasi)): ?>
                        <tr>
                            <td colspan="5" style="padding: 32px 24px; text-align: center; color: #64748b; font-size: 0.875rem;">
                                <i class='bx bx-info-circle' style="font-size: 1.5rem; margin-bottom: 8px; display: block; color: #cbd5e1;"></i>
                                Belum ada data transaksi.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Rekening Koran Template untuk PDF -->
<div id="rekening-koran-template" style="display: none; width: 100%; background: #ffffff; padding: 30px; font-family: 'Helvetica', 'Arial', sans-serif;">
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 4px solid #1A6B63; padding-bottom: 15px; margin-bottom: 25px;">
        <img src="<?= BASEURL ?>/assets/images/logokasur.png" style="width: 75px; height: 75px; object-fit: contain;">
        <div style="text-align: center; flex: 1;">
            <h1 style="margin: 0; color: #1A6B63; font-size: 22px; font-weight: bold;">KASUR (Koperasi Aman Simpanan Untuk Rakyat)</h1>
            <h3 style="margin: 8px 0 0 0; color: #111827; font-size: 15px; font-weight: bold;">REKENING KORAN / MUTASI SALDO ANGGOTA</h3>
        </div>
        <img src="<?= BASEURL ?>/assets/images/logokasur.png" style="width: 75px; height: 75px; object-fit: contain;">
    </div>

    <div style="background: #F0FDFA; border: 1px solid #A7F3D0; border-radius: 8px; padding: 15px 20px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <div style="font-size: 12px; color: #4B5563; margin-bottom: 3px;">Nama Anggota</div>
            <div style="font-size: 16px; font-weight: 700; color: #111827;"><?= htmlspecialchars($user['nama'] ?? '-') ?></div>
            <div style="font-size: 12px; color: #6B7280; margin-top: 2px;">No. Anggota: <?= htmlspecialchars($user['no_anggota'] ?? '-') ?></div>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 12px; color: #4B5563; margin-bottom: 3px;">Dicetak Pada</div>
            <div style="font-size: 13px; font-weight: 600; color: #111827;"><?= date('d F Y, H:i') ?> WIB</div>
            <div style="font-size: 12px; color: #6B7280; margin-top: 2px;">Total <?= count($mutasi) ?> Transaksi</div>
        </div>
    </div>

    <div style="display: flex; gap: 12px; margin-bottom: 25px;">
        <div style="flex: 1; background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 8px; padding: 12px 15px; text-align: center;">
            <div style="font-size: 10px; font-weight: 700; color: #065F46; margin-bottom: 5px;">TOTAL PEMASUKAN</div>
            <div style="font-size: 16px; font-weight: 700; color: #065F46;">Rp <?= number_format($total_masuk ?? 0, 0, ',', '.') ?></div>
        </div>
        <div style="flex: 1; background: #FEF2F2; border: 1px solid #FECACA; border-radius: 8px; padding: 12px 15px; text-align: center;">
            <div style="font-size: 10px; font-weight: 700; color: #991B1B; margin-bottom: 5px;">TOTAL PENGELUARAN</div>
            <div style="font-size: 16px; font-weight: 700; color: #991B1B;">Rp <?= number_format($total_keluar ?? 0, 0, ',', '.') ?></div>
        </div>
        <div style="flex: 1; background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 8px; padding: 12px 15px; text-align: center;">
            <div style="font-size: 10px; font-weight: 700; color: #1E3A8A; margin-bottom: 5px;">SALDO SIMPANAN AKHIR</div>
            <div style="font-size: 16px; font-weight: 700; color: #1E3A8A;">Rp <?= number_format($saldo_akhir ?? 0, 0, ',', '.') ?></div>
        </div>
    </div>

    <table style="width: 100%; border-collapse: collapse; font-size: 11px;">
        <thead>
            <tr style="background: #1A6B63; color: white;">
                <th style="padding: 9px 6px; border: 1px solid #134e4a; text-align: center; width: 5%;">No</th>
                <th style="padding: 9px 6px; border: 1px solid #134e4a; text-align: left; width: 18%;">Tanggal &amp; Waktu</th>
                <th style="padding: 9px 6px; border: 1px solid #134e4a; text-align: left; width: 40%;">Keterangan</th>
                <th style="padding: 9px 6px; border: 1px solid #134e4a; text-align: center; width: 12%;">Tipe</th>
                <th style="padding: 9px 6px; border: 1px solid #134e4a; text-align: right; width: 25%;">Nominal</th>
            </tr>
        </thead>
        <tbody>
            <?php $rno = 1; foreach($mutasi as $m): $isIn = ($m['tipe'] === 'masuk'); $isCair = (stripos($m['keterangan'], 'pencairan pinjaman') !== false); ?>
            <tr style="background: <?= $rno % 2 == 0 ? '#F9FAFB' : '#FFFFFF' ?>;">
                <td style="padding: 7px 6px; border: 1px solid #D1D5DB; text-align: center;"><?= $rno++ ?></td>
                <td style="padding: 7px 6px; border: 1px solid #D1D5DB;"><?= date('d/m/Y H:i', strtotime($m['tanggal'])) ?></td>
                <td style="padding: 7px 6px; border: 1px solid #D1D5DB;"><?= htmlspecialchars($m['keterangan']) ?></td>
                <td style="padding: 7px 6px; border: 1px solid #D1D5DB; text-align: center;">
                    <span style="color: <?= $isCair ? '#1E40AF' : ($isIn ? '#065F46' : '#991B1B') ?>; font-weight: 700; background: <?= $isCair ? '#DBEAFE' : ($isIn ? '#D1FAE5' : '#FEE2E2') ?>; padding: 2px 7px; border-radius: 8px;">
                        <?= $isCair ? 'PINJAMAN' : ($isIn ? 'MASUK' : 'KELUAR') ?>
                    </span>
                </td>
                <td style="padding: 7px 6px; border: 1px solid #D1D5DB; text-align: right; font-weight: 700; color: <?= $isCair ? '#1E40AF' : ($isIn ? '#065F46' : '#991B1B') ?>;">
                    <?= ($isIn || $isCair) ? '+' : '-' ?> Rp <?= number_format($m['jumlah'], 0, ',', '.') ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>


<script src="<?= BASEURL ?>/assets/vendor/sweetalert2/dist/sweetalert2.all.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function escapeHtml(str) {
    return String(str ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}

function showReceiptMember(rc) {
    const nom = 'Rp ' + new Intl.NumberFormat('id-ID').format(rc.nominal || 0);
    Swal.fire({
        title: '<span style="font-size:1.1rem;color:#0f172a;">Bukti Mutasi Koperasi</span>',
        html: `<div style="text-align:left;background:#f8fafc;border:1px dashed #cbd5e1;border-radius:10px;padding:14px 16px;font-size:0.86rem;line-height:1.8;">
            <div><b>No. Referensi:</b> ${escapeHtml(rc.ref)}</div>
            <div><b>Waktu:</b> ${escapeHtml(rc.waktu)}</div>
            <div><b>Anggota:</b> ${escapeHtml(rc.nama)} (${escapeHtml(rc.no_anggota)})</div>
            <div><b>Keterangan:</b> ${escapeHtml(rc.keterangan)}</div>
            <div><b>Jenis:</b> ${escapeHtml(rc.tipe)}</div>
            <div style="margin-top:6px;padding-top:6px;border-top:1px dashed #cbd5e1;font-size:1rem;"><b>Nominal:</b> <span style="color:#0f766e;font-weight:800;">${nom}</span></div>
        </div>`,
        confirmButtonColor: '#1A6B63',
        confirmButtonText: 'Tutup'
    });
}

// Download Rekening Koran PDF
const btnRekeningKoran = document.getElementById('btnDownloadRekeningKoran');
if (btnRekeningKoran) {
    btnRekeningKoran.addEventListener('click', function() {
        if (typeof html2pdf === 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Library PDF Tidak Tersedia',
                text: 'Koneksi internet diperlukan untuk membuat file PDF Rekening Koran.',
                confirmButtonColor: '#5bc0be'
            });
            return;
        }
        const el = document.getElementById('rekening-koran-template');
        el.style.display = 'block';

        Swal.fire({
            title: 'Menyiapkan Rekening Koran...',
            html: 'Mohon tunggu, dokumen PDF sedang dibuat.',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        const opt = {
            margin: [0.3, 0.3, 0.3, 0.3],
            filename: 'Rekening_Koran_<?= preg_replace('/[^A-Z0-9]/', '_', strtoupper($user['nama'] ?? 'Anggota')) ?>_<?= date('Ymd') ?>.pdf',
            image: { type: 'jpeg', quality: 1.0 },
            html2canvas: { scale: 2, useCORS: true, logging: false },
            jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
        };

        html2pdf().set(opt).from(el).save().then(() => {
            el.style.display = 'none';
            Swal.close();
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Rekening Koran telah berhasil diunduh.',
                confirmButtonColor: '#10b981'
            });
        });
    });
}
document.querySelectorAll('a[href*="/auth/logout"]').forEach(link => {
    link.addEventListener('click', function(e) {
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
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');
    
    if (sidebarToggle && sidebar) {
        if (localStorage.getItem('sidebarState') === 'collapsed' && window.innerWidth > 768) { sidebar.classList.add('collapsed'); } sidebarToggle.addEventListener('click', function(e) { e.stopPropagation(); sidebar.classList.toggle('collapsed'); if (window.innerWidth > 768) { localStorage.setItem('sidebarState', sidebar.classList.contains('collapsed') ? 'collapsed' : 'open'); } });
        
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768 && sidebar.classList.contains('collapsed')) {
                if (!sidebar.contains(e.target)) {
                    sidebar.classList.remove('collapsed');
                }
            }
        });
    }
});
</script>
</body>
</html>













