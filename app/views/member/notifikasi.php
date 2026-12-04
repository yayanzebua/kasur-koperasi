<?php extract($data); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - KASUR</title>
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
            <li><a href="<?= BASEURL ?>/member/riwayat" class="nav-link"><i class='bx bx-history'></i> <span class="nav-text">Riwayat Transaksi</span></a></li>
            <li><a href="<?= BASEURL ?>/member/notifikasi" class="nav-link active"><i class='bx bx-bell'></i> <span class="nav-text">Notifikasi <?php if(isset($unread_notif) && $unread_notif > 0): ?><span style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); background: #ef4444; color: white; font-size: 0.75rem; padding: 2px 7px; border-radius: 999px; font-weight: bold; animation: pulseBadge 2s infinite;"><?= $unread_notif ?></span><?php endif; ?></span></a></li>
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
                    <h2 style="margin: 0; font-size: 1.25rem; color: #0f172a; font-weight: 700; letter-spacing: -0.02em;">Notifikasi</h2>
                    <div style="font-size: 0.875rem; color: #64748b; margin-top: 2px;">Pemberitahuan terkait akun dan pinjaman Anda</div>
                </div>
            </div>
        </div>

        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
            <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; font-size: 1rem; color: #0f172a; font-weight: 600;">Daftar Notifikasi</h3>
            </div>
            <div style="padding: 20px 24px;">
                <?php if(!empty($notifikasi)): ?>
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                    <?php foreach($notifikasi as $n): ?>
                        <div style="display: flex; gap: 16px; padding: 16px; border-radius: 8px; border: 1px solid #e2e8f0; background: <?= $n['is_read'] ? '#ffffff' : '#f0f9ff' ?>;">
                            <div style="width: 48px; height: 48px; border-radius: 50%; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0;">
                                <i class='bx bx-bell'></i>
                            </div>
                            <div>
                                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 4px;"><?= date('d M Y, H:i', strtotime($n['tanggal'])) ?></div>
                                <?php 
                                    $nama_panggilan = $user['nama']; 
                                    $pesan_asli = strtolower($n['pesan']);
                                    $pesan_kreatif = "";

                                    if (strpos($pesan_asli, 'disetujui') !== false) {
                                        $pesan_kreatif = "🎉 <b>Kabar Gembira!</b> " . htmlspecialchars($n['pesan']) . " Dana segar tersebut sudah kami proses. Gunakan dana ini dengan bijak untuk kebutuhan Anda ya! Koperasi KASUR akan selalu hadir menjadi andalan finansial Anda.";
                                    } elseif (strpos($pesan_asli, 'ditolak') !== false) {
                                        $pesan_kreatif = "💡 <b>Informasi Pengajuan:</b> " . htmlspecialchars($n['pesan']) . " Jangan berkecil hati! Anda bisa mengajukan ulang di lain waktu. Pastikan Anda tidak memiliki tunggakan cicilan, atau silakan temui Admin kami di kantor untuk konsultasi lebih lanjut.";
                                    } elseif (strpos($pesan_asli, 'selamat datang') !== false) {
                                        $pesan_kreatif = "🥳 <b>Selamat Bergabung!</b> " . htmlspecialchars($n['pesan']) . " Kami sangat senang Anda menjadi bagian dari Koperasi KASUR. Mari wujudkan tujuan finansial Anda bersama kami.";
                                    } else {
                                        $pesan_kreatif = "✨ <b>Info KASUR:</b> " . htmlspecialchars($n['pesan']) . " Terima kasih telah mempercayakan perjalanan finansial Anda bersama Koperasi KASUR.";
                                    }
                                ?>
                                <div style="font-size: 0.95rem; color: #334155; font-weight: 400; line-height: 1.6; margin-top: 4px;">
                                    Halo <b><?= htmlspecialchars($nama_panggilan) ?></b>! <br>
                                    <?= $pesan_kreatif ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div style="padding: 48px 24px; text-align: center; color: #64748b;">
                        <i class='bx bx-bell-off' style="font-size: 3rem; margin-bottom: 16px; display: block; color: #cbd5e1;"></i>
                        <p style="font-size: 1rem; margin: 0;">Belum ada notifikasi saat ini.</p>
                    </div>
                <?php endif; ?>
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
                window.location.href = url;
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
