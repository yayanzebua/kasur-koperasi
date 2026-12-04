<?php extract($data); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simpanan - KASUR</title>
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
            <li><a href="<?= BASEURL ?>/member/simpanan" class="nav-link active"><i class='bx bx-wallet'></i> <span class="nav-text">Simpanan</span></a></li>
            <li><a href="<?= BASEURL ?>/member/pinjaman" class="nav-link"><i class='bx bx-credit-card-front'></i> <span class="nav-text">Pinjaman</span></a></li>
            <li><a href="<?= BASEURL ?>/member/riwayat" class="nav-link"><i class='bx bx-history'></i> <span class="nav-text">Riwayat Transaksi</span></a></li>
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
                    <h2 style="margin: 0; font-size: 1.25rem; color: #0f172a; font-weight: 700; letter-spacing: -0.02em;">Data Simpanan</h2>
                    <div style="font-size: 0.875rem; color: #64748b; margin-top: 2px;">Ringkasan saldo dan riwayat setoran simpanan Anda</div>
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 250px), 1fr)); gap: 20px; margin-bottom: 32px;">
            <!-- Simpanan Pokok -->
            <div style="background: linear-gradient(145deg, #f0f9ff 0%, #ffffff 100%); border: 1px solid #e0f2fe; border-radius: 16px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(14, 165, 233, 0.05); display: flex; flex-direction: column; justify-content: space-between; position: relative; overflow: hidden;">
                <i class='bx bx-archive' style="position: absolute; right: -15px; bottom: -15px; font-size: 8rem; color: #bae6fd; opacity: 0.35; z-index: 0; transform: rotate(-10deg);"></i>
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; position: relative; z-index: 1;">
                    <div>
                        <div style="font-size: 0.875rem; color: #0284c7; font-weight: 600; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">Simpanan Pokok</div>
                        <div style="font-size: 2.25rem; font-weight: 800; color: #0f172a; letter-spacing: -0.04em;">Rp <?= number_format($saldo_pokok, 0, ',', '.') ?></div>
                    </div>
                    <div style="background: #e0f2fe; padding: 12px; border-radius: 12px; color: #0284c7; border: 1px solid #bae6fd; box-shadow: 0 2px 4px rgba(2, 132, 199, 0.1);">
                        <i class='bx bx-archive' style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <div style="position: relative; z-index: 1;">
                    <div style="font-size: 0.875rem; color: #0284c7; display: flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.7); padding: 6px 12px; border-radius: 6px; border: 1px solid #e0f2fe; backdrop-filter: blur(4px); display: inline-flex;">
                        <i class='bx bx-info-circle'></i> Hanya disetor di awal
                    </div>
                </div>
            </div>

            <!-- Simpanan Wajib -->
            <div style="background: linear-gradient(145deg, #ecfdf5 0%, #ffffff 100%); border: 1px solid #d1fae5; border-radius: 16px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.05); display: flex; flex-direction: column; justify-content: space-between; position: relative; overflow: hidden;">
                <i class='bx bx-calendar-check' style="position: absolute; right: -15px; bottom: -15px; font-size: 8rem; color: #a7f3d0; opacity: 0.35; z-index: 0; transform: rotate(-10deg);"></i>
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; position: relative; z-index: 1;">
                    <div>
                        <div style="font-size: 0.875rem; color: #059669; font-weight: 600; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">Simpanan Wajib</div>
                        <div style="font-size: 2.25rem; font-weight: 800; color: #0f172a; letter-spacing: -0.04em;">Rp <?= number_format($saldo_wajib, 0, ',', '.') ?></div>
                    </div>
                    <div style="background: #d1fae5; padding: 12px; border-radius: 12px; color: #059669; border: 1px solid #a7f3d0; box-shadow: 0 2px 4px rgba(16, 185, 129, 0.1);">
                        <i class='bx bx-calendar-check' style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <div style="position: relative; z-index: 1;">
                    <div style="font-size: 0.875rem; color: #059669; display: flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.7); padding: 6px 12px; border-radius: 6px; border: 1px solid #d1fae5; backdrop-filter: blur(4px); display: inline-flex;">
                        <i class='bx bx-refresh'></i> Setoran rutin bulanan
                    </div>
                </div>
            </div>

            <!-- Simpanan Sukarela -->
            <div style="background: linear-gradient(145deg, #faf5ff 0%, #ffffff 100%); border: 1px solid #f3e8ff; border-radius: 16px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(168, 85, 247, 0.05); display: flex; flex-direction: column; justify-content: space-between; position: relative; overflow: hidden;">
                <i class='bx bx-wallet' style="position: absolute; right: -15px; bottom: -15px; font-size: 8rem; color: #e9d5ff; opacity: 0.35; z-index: 0; transform: rotate(-10deg);"></i>
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; position: relative; z-index: 1;">
                    <div>
                        <div style="font-size: 0.875rem; color: #9333ea; font-weight: 600; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">Simpanan Sukarela</div>
                        <div style="font-size: 2.25rem; font-weight: 800; color: #0f172a; letter-spacing: -0.04em;">Rp <?= number_format($saldo_sukarela, 0, ',', '.') ?></div>
                    </div>
                    <div style="background: #f3e8ff; padding: 12px; border-radius: 12px; color: #9333ea; border: 1px solid #e9d5ff; box-shadow: 0 2px 4px rgba(168, 85, 247, 0.1);">
                        <i class='bx bx-wallet' style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <div style="position: relative; z-index: 1;">
                    <div style="font-size: 0.875rem; color: #9333ea; display: flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.7); padding: 6px 12px; border-radius: 6px; border: 1px solid #f3e8ff; backdrop-filter: blur(4px); display: inline-flex;">
                        <i class='bx bx-transfer'></i> Bisa ditarik kapan saja
                    </div>
                </div>
            </div>
        </div>

        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
            <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; font-size: 1rem; color: #0f172a; font-weight: 600;">Riwayat Setoran</h3>
            </div>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                            <th style="padding: 14px 24px; font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; white-space: nowrap;">Tanggal</th>
                            <th style="padding: 14px 24px; font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; white-space: nowrap;">Jenis Simpanan</th>
                            <th style="padding: 14px 24px; font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; text-align: right; white-space: nowrap;">Jumlah Setoran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($history as $h): ?>
                        <tr style="border-bottom: 1px solid #e2e8f0; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='transparent'">
                            <td style="padding: 16px 24px; font-size: 0.875rem; color: #475569; white-space: nowrap;">
                                <?= date('d M Y', strtotime($h['tanggal'])) ?>
                                <div style="font-size: 0.75rem; color: #94a3b8;"><?= date('H:i', strtotime($h['tanggal'])) ?></div>
                            </td>
                            <td style="padding: 16px 24px; font-size: 0.875rem; color: #475569; font-weight: 500; white-space: nowrap;">
                                <?= ucfirst($h['jenis']) ?>
                            </td>
                            <td style="padding: 16px 24px; font-size: 0.875rem; color: #059669; font-weight: 600; text-align: right; white-space: nowrap;">
                                + Rp <?= number_format($h['jumlah'], 0, ',', '.') ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($history)): ?>
                        <tr>
                            <td colspan="3" style="padding: 32px 24px; text-align: center; color: #64748b; font-size: 0.875rem;">
                                <i class='bx bx-info-circle' style="font-size: 1.5rem; margin-bottom: 8px; display: block; color: #cbd5e1;"></i>
                                Belum ada riwayat setoran.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<script src="<?= BASEURL ?>/assets/vendor/sweetalert2/dist/sweetalert2.all.min.js"></script>
<script>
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













