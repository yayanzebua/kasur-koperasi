<?php extract($data); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - KASUR</title>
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
            <div class="nav-scroll-indicator" id="navIndicator"></div>
            <li><a href="<?= BASEURL ?>/member/dashboard" class="nav-link active"><i class='bx bx-home-smile'></i> <span class="nav-text">Beranda</span></a></li>
            <li><a href="<?= BASEURL ?>/member/simpanan" class="nav-link"><i class='bx bx-wallet'></i> <span class="nav-text">Simpanan</span></a></li>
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

    <!-- Main Wrapper (Header + Content) -->
    <div class="main-content" style="background-color: #f8fafc; padding: 30px;">
        <!-- Top Header -->
        <div class="member-top-header" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 32px; flex-wrap: wrap; gap: 12px;">
            <div style="display: flex; align-items: center; gap: 16px;">
                <i class="bx bx-menu" id="sidebarToggle" style="font-size: 1.5rem; cursor: pointer; color: #475569; padding: 8px; background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 1px 2px rgba(0,0,0,0.02);"></i>
                <div>
                    <h2 style="margin: 0; font-size: 1.25rem; color: #0f172a; font-weight: 700; letter-spacing: -0.02em;">Dasbor Anggota</h2>
                    <div style="font-size: 0.875rem; color: #64748b; margin-top: 2px;">Selamat datang kembali, <?= htmlspecialchars($user['nama']) ?></div>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 12px; background: #fff; border: 1px solid #e2e8f0; padding: 6px 12px; border-radius: 8px; box-shadow: 0 1px 2px rgba(0,0,0,0.02);">
                <div style="width: 8px; height: 8px; background: #10b981; border-radius: 50%;"></div>
                <span style="color: #334155; font-weight: 600; font-size: 0.875rem;">Status: Aktif</span>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr)); gap: 20px; margin-bottom: 32px;">
            <!-- Saldo Card -->
            <div style="background: linear-gradient(145deg, #f0f9ff 0%, #ffffff 100%); border: 1px solid #e0f2fe; border-radius: 16px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(14, 165, 233, 0.05); display: flex; flex-direction: column; justify-content: space-between; position: relative; overflow: hidden;">
                <i class='bx bx-wallet' style="position: absolute; right: -15px; bottom: -15px; font-size: 8rem; color: #bae6fd; opacity: 0.35; z-index: 0; transform: rotate(-10deg);"></i>
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; position: relative; z-index: 1;">
                    <div>
                        <div style="font-size: 0.875rem; color: #0284c7; font-weight: 600; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">Total Saldo Simpanan</div>
                        <div style="font-size: 2.25rem; font-weight: 800; color: #0f172a; letter-spacing: -0.04em;">Rp <?= number_format($total_saldo, 0, ',', '.') ?></div>
                    </div>
                    <div style="background: #e0f2fe; padding: 12px; border-radius: 12px; color: #0284c7; border: 1px solid #bae6fd; box-shadow: 0 2px 4px rgba(2, 132, 199, 0.1);">
                        <i class='bx bx-wallet' style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <div style="position: relative; z-index: 1;">
                    <a href="<?= BASEURL ?>/member/simpanan" style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.875rem; font-weight: 600; color: #0284c7; text-decoration: none; background: rgba(255,255,255,0.7); padding: 6px 12px; border-radius: 6px; border: 1px solid #e0f2fe; backdrop-filter: blur(4px); transition: all 0.2s;" onmouseover="this.style.background='#e0f2fe';" onmouseout="this.style.background='rgba(255,255,255,0.7)';">
                        Lihat Rincian <i class='bx bx-right-arrow-alt'></i>
                    </a>
                </div>
            </div>

            <!-- Tagihan Card -->
            <div style="background: linear-gradient(145deg, #fff1f2 0%, #ffffff 100%); border: 1px solid #ffe4e6; border-radius: 16px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(225, 29, 72, 0.05); display: flex; flex-direction: column; justify-content: space-between; position: relative; overflow: hidden;">
                <i class='bx bx-credit-card-front' style="position: absolute; right: -15px; bottom: -15px; font-size: 8rem; color: #fecdd3; opacity: 0.35; z-index: 0; transform: rotate(-10deg);"></i>
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; position: relative; z-index: 1;">
                    <div>
                        <div style="font-size: 0.875rem; color: #e11d48; font-weight: 600; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">Tagihan Pinjaman Berjalan</div>
                        <div style="font-size: 2.25rem; font-weight: 800; color: <?= $sisa_pinjaman > 0 ? '#881337' : '#0f172a' ?>; letter-spacing: -0.04em;">
                            Rp <?= number_format($sisa_pinjaman, 0, ',', '.') ?>
                        </div>
                    </div>
                    <div style="background: <?= $sisa_pinjaman > 0 ? '#ffe4e6' : '#f1f5f9' ?>; padding: 12px; border-radius: 12px; color: <?= $sisa_pinjaman > 0 ? '#e11d48' : '#475569' ?>; border: 1px solid <?= $sisa_pinjaman > 0 ? '#fecdd3' : '#e2e8f0' ?>; box-shadow: 0 2px 4px rgba(225, 29, 72, 0.1);">
                        <i class='bx bx-credit-card' style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <div style="position: relative; z-index: 1;">
                    <a href="<?= BASEURL ?>/member/pinjaman" style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.875rem; font-weight: 600; color: #e11d48; text-decoration: none; background: rgba(255,255,255,0.7); padding: 6px 12px; border-radius: 6px; border: 1px solid #ffe4e6; backdrop-filter: blur(4px); transition: all 0.2s;" onmouseover="this.style.background='#ffe4e6';" onmouseout="this.style.background='rgba(255,255,255,0.7)';">
                        Kelola Pinjaman <i class='bx bx-right-arrow-alt'></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Transactions Ledger -->
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.03); overflow: hidden;">
            <div style="display:flex; justify-content:space-between; align-items:center; padding: 20px 24px; border-bottom: 1px solid #e2e8f0;">
                <h3 style="margin:0; font-size: 1rem; color: #0f172a; font-weight: 600;">Aktivitas Terakhir</h3>
                <a href="<?= BASEURL ?>/member/riwayat" style="color: #64748b; text-decoration: none; font-weight: 500; font-size: 0.875rem; display: flex; align-items: center; gap: 4px;" onmouseover="this.style.color='#0f172a';" onmouseout="this.style.color='#64748b';">
                    Semua Transaksi <i class='bx bx-chevron-right'></i>
                </a>
            </div>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; text-align: left;">
                            <th style="padding: 12px 24px; font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; white-space: nowrap;">Keterangan</th>
                            <th style="padding: 12px 24px; font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; white-space: nowrap;">Tanggal</th>
                            <th style="padding: 12px 24px; font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; text-align: right; white-space: nowrap;">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($mutasi as $m): ?>
                        <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" onmouseover="this.style.background='#f8fafc';" onmouseout="this.style.background='transparent';">
                            <td style="padding: 16px 24px; white-space: nowrap;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <?php 
                                        $style = getMutasiStyle($m['keterangan'], $m['tipe']);
                                    ?>
                                    <div style="width: 36px; height: 36px; border-radius: 8px; background: <?= $style['bg'] ?>; color: <?= $style['color'] ?>; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; box-shadow: 0 1px 2px rgba(0,0,0,0.02); flex-shrink: 0;">
                                        <i class='bx <?= $style['icon'] ?>'></i>
                                    </div>
                                    <div style="font-weight: 500; color: #1e293b; font-size: 0.875rem;"><?= htmlspecialchars($m['keterangan']) ?></div>
                                </div>
                            </td>
                            <td style="padding: 16px 24px; color: #64748b; font-size: 0.875rem; white-space: nowrap;">
                                <?= date('d M Y, H:i', strtotime($m['tanggal'])) ?>
                            </td>
                            <td style="padding: 16px 24px; text-align: right; font-weight: 600; font-size: 0.875rem; color: #0f172a; white-space: nowrap;">
                                <?php if($m['tipe'] == 'masuk'): ?>
                                    <span style="color: #059669;">+ Rp <?= number_format($m['jumlah'], 0, ',', '.') ?></span>
                                <?php else: ?>
                                    <span style="color: #dc2626;">- Rp <?= number_format($m['jumlah'], 0, ',', '.') ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($mutasi)): ?>
                        <tr>
                            <td colspan="3" style="text-align:center; padding: 48px 24px; color: #94a3b8;">
                                <div style="font-size: 0.875rem;">Belum ada aktivitas transaksi</div>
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
<script>
    // Sidebar Active Indicator Logic
    document.addEventListener('DOMContentLoaded', () => {
        const indicator = document.getElementById('navIndicator');
        const activeLink = document.querySelector('.nav-link.active');
        const navLinks = document.querySelectorAll('.nav-link');
        
        function moveIndicator(element) {
            if(!element || !indicator) return;
            const li = element.parentElement;
            indicator.style.top = `${li.offsetTop}px`;
            indicator.style.height = `${li.offsetHeight}px`;
        }

        setTimeout(() => {
            if (activeLink) moveIndicator(activeLink);
        }, 100);

        navLinks.forEach(link => {
            link.addEventListener('mouseenter', function() {
                moveIndicator(this);
            });
            link.addEventListener('mouseleave', function() {
                if (activeLink) moveIndicator(activeLink);
            });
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
                <p style="color: #64748b; font-size: 0.95rem;">Selamat datang kembali di Dasbor Anggota KASUR.</p>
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













