<?php extract($data); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - KASUR</title>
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
            <?php if($user['role'] == 'admin'): ?>
                <li><a href="<?= BASEURL ?>/admin/dashboard" class="nav-link" data-tooltip="Dashboard"><i class='bx bx-grid-alt'></i> <span class="nav-text">Dashboard</span></a></li>
                <li><a href="<?= BASEURL ?>/admin/anggota" class="nav-link" data-tooltip="Data Anggota"><i class='bx bx-group'></i> <span class="nav-text">Data Anggota</span></a></li>
                <li><a href="<?= BASEURL ?>/admin/transaksi" class="nav-link" data-tooltip="Transaksi Kasir"><i class='bx bx-transfer'></i> <span class="nav-text">Transaksi Kasir</span></a></li>
                <li><a href="<?= BASEURL ?>/admin/pinjaman" class="nav-link" data-tooltip="Data Pinjaman"><i class='bx bx-money'></i> <span class="nav-text">Data Pinjaman<?php if (!empty($pending_pinjaman)): ?><span style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: #ef4444; color: #fff; font-size: 0.72rem; padding: 2px 7px; border-radius: 999px; font-weight: 700;"><?= (int)$pending_pinjaman ?></span><?php endif; ?></span></a></li>
                <li><a href="<?= BASEURL ?>/admin/laporan" class="nav-link" data-tooltip="Laporan Transaksi"><i class='bx bx-receipt'></i> <span class="nav-text">Laporan Transaksi</span></a></li>
                <li><a href="<?= BASEURL ?>/profil/index" class="nav-link active" data-tooltip="Profil Admin"><i class='bx bx-user-circle'></i> <span class="nav-text">Profil Admin</span></a></li>
            <?php else: ?>
                <li><a href="<?= BASEURL ?>/member/dashboard" class="nav-link" data-tooltip="Beranda"><i class='bx bx-home-smile'></i> <span class="nav-text">Beranda</span></a></li>
                <li><a href="<?= BASEURL ?>/member/simpanan" class="nav-link" data-tooltip="Simpanan"><i class='bx bx-wallet'></i> <span class="nav-text">Simpanan</span></a></li>
                <li><a href="<?= BASEURL ?>/member/pinjaman" class="nav-link" data-tooltip="Pinjaman"><i class='bx bx-credit-card-front'></i> <span class="nav-text">Pinjaman</span></a></li>
                <li><a href="<?= BASEURL ?>/member/riwayat" class="nav-link" data-tooltip="Riwayat Transaksi"><i class='bx bx-history'></i> <span class="nav-text">Riwayat Transaksi</span></a></li>
                <li><a href="<?= BASEURL ?>/member/notifikasi" class="nav-link" data-tooltip="Notifikasi"><i class='bx bx-bell'></i> <span class="nav-text">Notifikasi <?php if(isset($unread_notif) && $unread_notif > 0): ?><span style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); background: #ef4444; color: white; font-size: 0.75rem; padding: 2px 7px; border-radius: 999px; font-weight: bold; animation: pulseBadge 2s infinite;"><?= $unread_notif ?></span><?php endif; ?></span></a></li>
                <li><a href="<?= BASEURL ?>/profil/index" class="nav-link active" data-tooltip="Profil Saya"><i class='bx bx-user'></i> <span class="nav-text">Profil Saya</span></a></li>
            <?php endif; ?>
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
        <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
            <div style="display: flex; align-items: center; gap: 15px;">
                <i class="bx bx-menu" id="sidebarToggle" style="font-size: 1.8rem; cursor: pointer; color: var(--text-color);"></i>
                <h2 style="margin: 0;">Profil Pengguna</h2>
            </div>
        </div>

        <div class="card" style="width: 100%; padding: 0; overflow: hidden; border: 1px solid #e5e7eb; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);">
            <!-- Card Header with Gradient -->
            <div style="background: linear-gradient(135deg, var(--primary-color) 0%, #4bc0c0 100%); height: 120px; position: relative;">
                <!-- Decorative elements -->
                <div style="position: absolute; right: 0; top: 0; opacity: 0.1;">
                    <i class='bx bx-shape-polygon' style="font-size: 8rem;"></i>
                </div>
            </div>
            
            <div class="profil-card-body" style="padding: 0 30px 30px 30px;">
                <!-- Avatar overlapping the header -->
                <div class="profil-hero" style="display: flex; gap: 24px; align-items: flex-end; margin-top: -50px; margin-bottom: 30px; position: relative; z-index: 2; flex-wrap: wrap;">
                    <img src="<?= BASEURL ?>/assets/images/default-avatar.svg" alt="Avatar" style="width: 100px; height: 100px; border-radius: 50%; border: 4px solid #fff; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); background: #fff;">
                    <div style="padding-bottom: 5px;">
                        <h3 style="margin: 0 0 5px 0; font-size: 1.5rem; color: #111827; font-weight: 700;"><?= htmlspecialchars($user['nama']) ?></h3>
                        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                            <div style="color: #6b7280; font-family: monospace; font-size: 0.95rem;">
                                <i class='bx bx-id-card' style="vertical-align: middle;"></i> <?= htmlspecialchars($user['nik']) ?>
                            </div>
                            <span class="badge <?= $user['role'] == 'admin' ? 'badge-danger' : 'badge-success' ?>" style="font-size: 0.7rem; letter-spacing: 1px;">
                                <?= strtoupper($user['role']) ?>
                            </span>
                        </div>
                    </div>
                </div>

                <form method="POST" id="formUbahPin" autocomplete="off">
                    <?= csrf_field() ?>
                    <input type="hidden" name="ubah_pin" value="1">
                    <div style="background: #f9fafb; border-radius: 12px; padding: 20px; margin-bottom: 25px; border: 1px solid #f3f4f6;">
                        <h4 style="margin: 0 0 15px 0; font-size: 0.95rem; color: #374151; display: flex; align-items: center; gap: 8px;">
                            <i class='bx bx-lock-alt' style="color: var(--primary-color); font-size: 1.2rem;"></i> Keamanan Akun (Ubah <?= $user['role'] === 'admin' ? 'Password' : 'PIN' ?>)
                        </h4>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr)); gap: 16px;">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label" style="font-size: 0.85rem; font-weight: 600;"><?= $user['role'] === 'admin' ? 'Password Lama' : 'PIN Lama' ?></label>
                                <div class="password-input-container" style="margin-top: 6px;">
                                    <input type="password" name="pin_lama" id="pin_lama" class="form-control" required autocomplete="current-password" placeholder="Masukkan <?= $user['role'] === 'admin' ? 'password' : 'PIN' ?> saat ini" style="border-radius: 8px; padding: 10px 15px; font-size: 0.95rem; border: 1px solid #d1d5db;">
                                    <i class='bx bx-hide password-toggle-icon' title="Tampilkan"></i>
                                </div>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label" style="font-size: 0.85rem; font-weight: 600;"><?= $user['role'] === 'admin' ? 'Password Baru (Min. 8 karakter)' : 'PIN Baru (6 digit angka)' ?></label>
                                <div class="password-input-container" style="margin-top: 6px;">
                                    <input type="password" name="pin_baru" id="pin_baru" class="form-control" required autocomplete="new-password"
                                        <?= $user['role'] === 'admin' ? 'minlength="8"' : 'minlength="6" maxlength="6" pattern="\d{6}" inputmode="numeric"' ?>
                                        placeholder="<?= $user['role'] === 'admin' ? 'Minimal 8 karakter' : '6 digit angka' ?>" style="border-radius: 8px; padding: 10px 15px; font-size: 0.95rem; border: 1px solid #d1d5db;">
                                    <i class='bx bx-hide password-toggle-icon' title="Tampilkan"></i>
                                </div>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label" style="font-size: 0.85rem; font-weight: 600;">Konfirmasi <?= $user['role'] === 'admin' ? 'Password Baru' : 'PIN Baru' ?></label>
                                <div class="password-input-container" style="margin-top: 6px;">
                                    <input type="password" name="pin_konfirmasi" id="pin_konfirmasi" class="form-control" required autocomplete="new-password"
                                        <?= $user['role'] === 'admin' ? 'minlength="8"' : 'minlength="6" maxlength="6" pattern="\d{6}" inputmode="numeric"' ?>
                                        placeholder="Ulangi <?= $user['role'] === 'admin' ? 'password' : 'PIN' ?> baru" style="border-radius: 8px; padding: 10px 15px; font-size: 0.95rem; border: 1px solid #d1d5db;">
                                    <i class='bx bx-hide password-toggle-icon' title="Tampilkan"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; gap: 12px; align-items: center;">
                        <button type="submit" class="btn btn-primary" style="display: flex; align-items: center; justify-content: center; width: max-content; gap: 8px; padding: 10px 24px; font-weight: 600; font-size: 0.95rem; box-shadow: 0 4px 6px -1px rgba(91, 192, 190, 0.2);">
                            <i class='bx bx-save'></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($user['role'] == 'admin'): ?>
        <?php
            $nominalPokok = (int)($pengaturan_pokok['nilai'] ?? 100000);
            $bungaPersen = isset($pengaturan_bunga) ? (float)$pengaturan_bunga : 1.5;
            $maxPinjaman = isset($pengaturan_max_pinjaman) ? (int)$pengaturan_max_pinjaman : 25000000;
        ?>
        <!-- Pengaturan Koperasi -->
        <div class="card" id="pengaturanKoperasi" style="width: 100%; margin-top: 25px; padding: 0; overflow: hidden; border: 1px solid #e5e7eb; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);">
            <div style="padding: 20px 30px; border-bottom: 1px solid #f3f4f6; display: flex; align-items: center; gap: 14px;">
                <div style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, var(--primary-color) 0%, #4bc0c0 100%); display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(91,192,190,0.35);">
                    <i class='bx bx-cog' style="color: #fff; font-size: 1.4rem;"></i>
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 1.1rem; color: #111827; font-weight: 700;">Pengaturan Koperasi (AD/ART)</h3>
                    <p style="margin: 2px 0 0 0; font-size: 0.85rem; color: #6b7280;">Ketentuan simpanan pokok, jasa pinjaman, &amp; plafon pinjaman sesuai keputusan Rapat Anggota</p>
                </div>
            </div>

            <form method="POST" id="formPengaturan" autocomplete="off" style="padding: 25px 30px 30px 30px;">
                <?= csrf_field() ?>
                <input type="hidden" name="simpan_pengaturan" value="1">

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr)); gap: 20px; align-items: start;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" for="input_simpanan_pokok" style="font-size: 0.85rem; font-weight: 600; color: #374151;">Nominal Simpanan Pokok</label>
                        <div style="position: relative; margin-top: 8px;">
                            <span style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #6b7280; font-weight: 600; font-size: 0.95rem;">Rp</span>
                            <input type="text" name="simpanan_pokok" id="input_simpanan_pokok" class="form-control" inputmode="numeric" required
                                value="<?= number_format($nominalPokok, 0, ',', '.') ?>" data-original="<?= $nominalPokok ?>"
                                style="border-radius: 8px; padding: 10px 15px 10px 44px; font-size: 1rem; font-weight: 700; color: #111827; border: 1px solid #d1d5db;">
                        </div>
                        <small style="display: block; margin-top: 6px; color: #6b7280; font-size: 0.78rem;">Rp 10.000 &ndash; Rp 100.000.000 (untuk anggota baru)</small>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" for="input_bunga_pinjaman" style="font-size: 0.85rem; font-weight: 600; color: #374151;">Jasa / Bunga Pinjaman per Bulan</label>
                        <div style="position: relative; margin-top: 8px;">
                            <input type="number" name="bunga_pinjaman_persen" id="input_bunga_pinjaman" class="form-control" step="0.1" min="0" max="10" required
                                value="<?= htmlspecialchars((string)$bungaPersen) ?>"
                                style="border-radius: 8px; padding: 10px 40px 10px 15px; font-size: 1rem; font-weight: 700; color: #111827; border: 1px solid #d1d5db;">
                            <span style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #6b7280; font-weight: 700; font-size: 0.95rem;">%</span>
                        </div>
                        <small style="display: block; margin-top: 6px; color: #6b7280; font-size: 0.78rem;">0% (tanpa bunga) s/d 10% flat/bulan</small>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label" for="input_max_pinjaman" style="font-size: 0.85rem; font-weight: 600; color: #374151;">Batas Maksimal Pinjaman</label>
                        <div style="position: relative; margin-top: 8px;">
                            <span style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #6b7280; font-weight: 600; font-size: 0.95rem;">Rp</span>
                            <input type="text" name="max_pinjaman" id="input_max_pinjaman" class="form-control" inputmode="numeric" required
                                value="<?= number_format($maxPinjaman, 0, ',', '.') ?>"
                                style="border-radius: 8px; padding: 10px 15px 10px 44px; font-size: 1rem; font-weight: 700; color: #111827; border: 1px solid #d1d5db;">
                        </div>
                        <small style="display: block; margin-top: 6px; color: #6b7280; font-size: 0.78rem;">Rp 100.000 &ndash; Rp 500.000.000 per pengajuan</small>
                    </div>
                </div>

                <div style="background: #f0fdfa; border: 1px solid #ccfbf1; border-radius: 10px; padding: 14px 16px; font-size: 0.82rem; color: #115e59; line-height: 1.55; margin-top: 18px;">
                    <div style="display: flex; align-items: center; gap: 6px; font-weight: 700; margin-bottom: 4px;">
                        <i class='bx bx-info-circle' style="font-size: 1.05rem;"></i> Ketentuan Transparansi AD/ART
                    </div>
                    Simpanan Pokok berlaku untuk anggota baru. Perubahan Jasa Pinjaman &amp; Plafon Maksimal langsung berlaku untuk pengajuan pinjaman baru tanpa mengubah pinjaman yang sedang berjalan.
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-top: 22px; padding-top: 18px; border-top: 1px dashed #e5e7eb;">
                    <span style="font-size: 0.8rem; color: #9ca3af;">
                        <i class='bx bx-time-five' style="vertical-align: middle;"></i>
                        Terakhir diubah: <?= !empty($pengaturan_pokok['updated_at']) ? date('d/m/Y H:i', strtotime($pengaturan_pokok['updated_at'])) : '-' ?>
                        <?= !empty($pengaturan_pokok['updated_by_nama']) ? 'oleh ' . htmlspecialchars($pengaturan_pokok['updated_by_nama']) : '(nilai bawaan sistem)' ?>
                    </span>
                    <button type="submit" class="btn btn-primary" id="btnSimpanPengaturan" style="display: flex; align-items: center; gap: 8px; padding: 10px 24px; font-weight: 600; font-size: 0.95rem; box-shadow: 0 4px 6px -1px rgba(91, 192, 190, 0.2);">
                        <i class='bx bx-check-shield'></i> Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
        <?php endif; ?>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const formPin = document.getElementById('formUbahPin');
            if (formPin) {
                const isAdminRole = <?= $user['role'] === 'admin' ? 'true' : 'false' ?>;
                formPin.addEventListener('submit', function(e) {
                    const baru = document.getElementById('pin_baru').value;
                    const konf = document.getElementById('pin_konfirmasi').value;
                    if (!isAdminRole && !/^\d{6}$/.test(baru)) {
                        e.preventDefault();
                        Swal.fire({ icon: 'error', title: 'Format PIN Tidak Valid', text: 'PIN anggota harus 6 digit angka.', confirmButtonColor: '#5bc0be' });
                        return;
                    }
                    if (isAdminRole && baru.length < 8) {
                        e.preventDefault();
                        Swal.fire({ icon: 'error', title: 'Password Terlalu Pendek', text: 'Password admin minimal 8 karakter.', confirmButtonColor: '#5bc0be' });
                        return;
                    }
                    if (baru !== konf) {
                        e.preventDefault();
                        Swal.fire({ icon: 'error', title: 'Konfirmasi Tidak Cocok', text: 'Konfirmasi tidak sama dengan isian baru.', confirmButtonColor: '#5bc0be' });
                    }
                });
            }
            document.querySelectorAll('.password-toggle-icon').forEach(icon => {
                icon.addEventListener('click', function() {
                    const input = this.previousElementSibling;
                    if (input.type === 'password') {
                        input.type = 'text';
                        this.classList.remove('bx-hide');
                        this.classList.add('bx-show');
                        this.style.color = 'var(--primary-color)';
                    } else {
                        input.type = 'password';
                        this.classList.remove('bx-show');
                        this.classList.add('bx-hide');
                        this.style.color = '';
                    }
                });
            });
        });
    </script>

<?php if ($user['role'] == 'admin'): ?>
<script>
    (function () {
        const input = document.getElementById('input_simpanan_pokok');
        const inputMax = document.getElementById('input_max_pinjaman');
        const inputBunga = document.getElementById('input_bunga_pinjaman');
        const form = document.getElementById('formPengaturan');
        if (!input || !form) return;

        const toNumber = v => parseInt(String(v).replace(/\D/g, ''), 10) || 0;
        const fmt = n => n.toLocaleString('id-ID');

        [input, inputMax].forEach(el => {
            if (!el) return;
            el.addEventListener('input', function () {
                const n = toNumber(this.value);
                this.value = n ? fmt(n) : '';
            });
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const baru = toNumber(input.value);
            const maxBaru = inputMax ? toNumber(inputMax.value) : 25000000;
            const bungaBaru = inputBunga ? parseFloat(inputBunga.value) : 1.5;

            if (baru < 10000 || baru > 100000000) {
                Swal.fire({ icon: 'error', title: 'Nominal Tidak Valid', html: 'Simpanan Pokok harus antara <b>Rp 10.000</b> dan <b>Rp 100.000.000</b>.', confirmButtonColor: '#5bc0be', confirmButtonText: 'Mengerti' });
                return;
            }
            if (isNaN(bungaBaru) || bungaBaru < 0 || bungaBaru > 10) {
                Swal.fire({ icon: 'error', title: 'Jasa Tidak Valid', html: 'Jasa pinjaman per bulan harus antara <b>0%</b> dan <b>10%</b>.', confirmButtonColor: '#5bc0be', confirmButtonText: 'Mengerti' });
                return;
            }
            if (maxBaru < 100000 || maxBaru > 500000000) {
                Swal.fire({ icon: 'error', title: 'Plafon Tidak Valid', html: 'Batas maksimal pinjaman harus antara <b>Rp 100.000</b> dan <b>Rp 500.000.000</b>.', confirmButtonColor: '#5bc0be', confirmButtonText: 'Mengerti' });
                return;
            }

            Swal.fire({
                icon: 'warning',
                title: 'Simpan Pengaturan AD/ART?',
                html: '<div style="font-size:0.9rem;color:#374151;line-height:1.8;text-align:left;background:#f8fafc;padding:12px;border-radius:8px;border:1px solid #e2e8f0;">' +
                      '<b>Simpanan Pokok:</b> Rp ' + fmt(baru) + '<br>' +
                      '<b>Jasa Pinjaman:</b> ' + bungaBaru + '% / bulan<br>' +
                      '<b>Plafon Maksimal:</b> Rp ' + fmt(maxBaru) +
                      '</div>',
                showCancelButton: true,
                confirmButtonColor: '#5bc0be',
                cancelButtonColor: '#9ca3af',
                confirmButtonText: 'Ya, Simpan',
                cancelButtonText: 'Batal'
            }).then(r => { if (r.isConfirmed) form.submit(); });
        });
    })();
</script>
<?php endif; ?>

<?php if (isset($_SESSION['success'])): ?>
<script>
    Swal.fire({ icon: 'success', title: 'Berhasil', text: <?= json_encode($_SESSION['success'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>, timer: 3500, showConfirmButton: false, toast: true, position: 'top-end' });
</script>
<?php unset($_SESSION['success']); endif; ?>
<?php if (isset($_SESSION['error'])): ?>
<script>
    Swal.fire({ icon: 'error', title: <?= json_encode($_SESSION['error_title'] ?? 'Gagal Menyimpan', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>, html: <?= json_encode($_SESSION['error'], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>, confirmButtonColor: '#5bc0be', confirmButtonText: 'Mengerti' });
</script>
<?php unset($_SESSION['error'], $_SESSION['error_title']); endif; ?>
</body>
</html>












