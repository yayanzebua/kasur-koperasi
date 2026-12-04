<?php extract($data); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjaman - KASUR</title>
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
            <li><a href="<?= BASEURL ?>/member/pinjaman" class="nav-link active"><i class='bx bx-credit-card-front'></i> <span class="nav-text">Pinjaman</span></a></li>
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
                    <h2 style="margin: 0; font-size: 1.25rem; color: #0f172a; font-weight: 700; letter-spacing: -0.02em;">Manajemen Pinjaman</h2>
                    <div style="font-size: 0.875rem; color: #64748b; margin-top: 2px;">Kelola tagihan dan pembayaran cicilan Anda</div>
                </div>
            </div>
        </div>

        <?php if(isset($success_msg)): ?>
            <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 16px 20px; border-radius: 8px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; font-size: 0.875rem; font-weight: 500;">
                <i class='bx bxs-check-circle' style="font-size: 1.25rem; color: #10b981;"></i>
                <?= htmlspecialchars($success_msg, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if(isset($error_msg)): ?>
            <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 16px 20px; border-radius: 8px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; font-size: 0.875rem; font-weight: 500;">
                <i class='bx bxs-error-circle' style="font-size: 1.25rem; color: #ef4444;"></i>
                <?= htmlspecialchars($error_msg, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if($pinjaman): ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr)); gap: 20px; margin-bottom: 32px;">
                <!-- Total Pinjaman Card -->
                <div style="background: linear-gradient(145deg, #f0f9ff 0%, #ffffff 100%); border: 1px solid #e0f2fe; border-radius: 16px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(14, 165, 233, 0.05); display: flex; flex-direction: column; justify-content: space-between; position: relative; overflow: hidden;">
                    <i class='bx bx-archive' style="position: absolute; right: -15px; bottom: -15px; font-size: 8rem; color: #bae6fd; opacity: 0.35; z-index: 0; transform: rotate(-10deg);"></i>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; position: relative; z-index: 1;">
                        <div>
                            <div style="font-size: 0.875rem; color: #0284c7; font-weight: 600; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">Total Pokok Pinjaman</div>
                            <div style="font-size: 2.25rem; font-weight: 800; color: #0f172a; letter-spacing: -0.04em;">Rp <?= number_format($pinjaman['total_pinjaman'], 0, ',', '.') ?></div>
                        </div>
                        <div style="background: #e0f2fe; padding: 12px; border-radius: 12px; color: #0284c7; border: 1px solid #bae6fd; box-shadow: 0 2px 4px rgba(2, 132, 199, 0.1);">
                            <i class='bx bx-archive' style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                    <div style="position: relative; z-index: 1;">
                        <div style="font-size: 0.875rem; color: #0284c7; display: flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.7); padding: 6px 12px; border-radius: 6px; border: 1px solid #e0f2fe; backdrop-filter: blur(4px); display: inline-flex;">
                            <i class='bx bx-calendar'></i> Disetujui: <?= date('d M Y', strtotime($pinjaman['tanggal'])) ?>
                        </div>
                    </div>
                </div>

                <!-- Sisa Tagihan Card -->
                <div style="background: linear-gradient(145deg, #fff1f2 0%, #ffffff 100%); border: 1px solid #ffe4e6; border-radius: 16px; padding: 24px; box-shadow: 0 4px 6px -1px rgba(225, 29, 72, 0.05); display: flex; flex-direction: column; justify-content: space-between; position: relative; overflow: hidden;">
                    <i class='bx bx-credit-card-front' style="position: absolute; right: -15px; bottom: -15px; font-size: 8rem; color: #fecdd3; opacity: 0.35; z-index: 0; transform: rotate(-10deg);"></i>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; position: relative; z-index: 1;">
                        <div>
                            <div style="font-size: 0.875rem; color: #e11d48; font-weight: 600; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">Sisa Tagihan Pinjaman</div>
                            <div style="font-size: 2.25rem; font-weight: 800; color: <?= $pinjaman['sisa_pinjaman'] > 0 ? '#881337' : '#059669' ?>; letter-spacing: -0.04em;">
                                Rp <?= number_format($pinjaman['sisa_pinjaman'], 0, ',', '.') ?>
                            </div>
                        </div>
                        <div style="background: <?= $pinjaman['sisa_pinjaman'] > 0 ? '#ffe4e6' : '#ecfdf5' ?>; padding: 12px; border-radius: 12px; color: <?= $pinjaman['sisa_pinjaman'] > 0 ? '#e11d48' : '#059669' ?>; border: 1px solid <?= $pinjaman['sisa_pinjaman'] > 0 ? '#fecdd3' : '#a7f3d0' ?>; box-shadow: 0 2px 4px rgba(225, 29, 72, 0.1);">
                            <i class='bx bx-credit-card' style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                    <div style="position: relative; z-index: 1;">
                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.7); padding: 6px 12px; border-radius: 6px; border: 1px solid #ffe4e6; backdrop-filter: blur(4px); align-self: flex-start;">
                                <?php if($pinjaman['status'] == 'lunas'): ?>
                                    <div style="width: 8px; height: 8px; background: #10b981; border-radius: 50%; box-shadow: 0 0 0 2px #d1fae5;"></div>
                                    <span style="color: #059669; font-weight: 600; font-size: 0.875rem; letter-spacing: 0.02em;">Status: Lunas</span>
                                <?php elseif($pinjaman['status'] == 'menunggu_persetujuan'): ?>
                                    <div style="width: 8px; height: 8px; background: #f59e0b; border-radius: 50%; box-shadow: 0 0 0 2px #fef3c7;"></div>
                                    <span style="color: #d97706; font-weight: 600; font-size: 0.875rem; letter-spacing: 0.02em;">Status: Menunggu Persetujuan</span>
                                    <form method="POST" id="form-batal-pinjaman" style="display:inline; margin-left: 8px;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="batalkan_pinjaman" value="1">
                                        <input type="hidden" name="pinjaman_id" value="<?= (int)$pinjaman['id'] ?>">
                                        <button type="button" onclick="confirmCancelLoan()" style="background:#fee2e2; color:#b91c1c; border:1px solid #fecaca; border-radius:6px; padding:2px 8px; font-size:0.75rem; font-weight:600; cursor:pointer;">Batalkan</button>
                                    </form>
                                <?php elseif($pinjaman['status'] == 'ditolak'): ?>
                                    <div style="width: 8px; height: 8px; background: #94a3b8; border-radius: 50%; box-shadow: 0 0 0 2px #e2e8f0;"></div>
                                    <span style="color: #475569; font-weight: 600; font-size: 0.875rem; letter-spacing: 0.02em;">Status: Ditolak</span>
                                <?php else: ?>
                                    <div style="width: 8px; height: 8px; background: #e11d48; border-radius: 50%; box-shadow: 0 0 0 2px #ffe4e6;"></div>
                                    <span style="color: #e11d48; font-weight: 600; font-size: 0.875rem; letter-spacing: 0.02em;">Status: Belum Lunas</span>
                                <?php endif; ?>
                            </div>
                            
                            <?php 
                            if($pinjaman['status'] == 'belum_lunas' && !empty($pinjaman['tanggal_jatuh_tempo'])): 
                                $sisa_hari = floor((strtotime($pinjaman['tanggal_jatuh_tempo']) - time()) / (60 * 60 * 24));
                                if($sisa_hari <= 30):
                            ?>
                            <div style="display: inline-flex; align-items: center; gap: 8px; background: <?= $sisa_hari < 0 ? '#fef2f2' : '#fffbeb' ?>; padding: 6px 12px; border-radius: 6px; border: 1px solid <?= $sisa_hari < 0 ? '#fecaca' : '#fde68a' ?>; align-self: flex-start;">
                                <i class='bx bx-alarm-exclamation' style="color: <?= $sisa_hari < 0 ? '#dc2626' : '#d97706' ?>; font-size: 1rem; <?= $sisa_hari <= 7 ? 'animation: pulse 1.5s infinite;' : '' ?>"></i>
                                <span style="color: <?= $sisa_hari < 0 ? '#dc2626' : '#d97706' ?>; font-weight: 600; font-size: 0.875rem;">
                                    Jatuh Tempo: <?= date('d M Y', strtotime($pinjaman['tanggal_jatuh_tempo'])) ?> 
                                    (<?= $sisa_hari < 0 ? 'Terlewat ' . abs($sisa_hari) . ' hari' : $sisa_hari . ' hari lagi' ?>)
                                </span>
                            </div>
                            <?php 
                                endif; 
                            endif; 
                            ?>
                        </div>
                    </div>
                </div>
            </div>

            <?php if($pinjaman['status'] == 'belum_lunas'): ?>
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.03); max-width: 500px; margin-bottom: 32px;">
                <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                    <h3 style="margin: 0; font-size: 1rem; color: #0f172a; font-weight: 600;">Pembayaran Cicilan</h3>
                    <span style="font-size:0.78rem; background:#faf5ff; color:#7e22ce; border:1px solid #e9d5ff; padding:4px 10px; border-radius:6px; font-weight:600;">
                        Saldo Sukarela: Rp <?= number_format($saldo_sukarela ?? 0, 0, ',', '.') ?>
                    </span>
                </div>
                <div style="padding: 24px;">
                    <form method="POST" id="form-pembayaran">
                        <?= csrf_field() ?>
                        <div style="margin-bottom: 20px;">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                                <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #475569;">Jumlah Pembayaran (Rp)</label>
                                <button type="button" onclick="fillFullPay(<?= (float)$pinjaman['sisa_pinjaman'] ?>, <?= (float)($saldo_sukarela ?? 0) ?>)" style="background:#f1f5f9; border:1px solid #cbd5e1; color:#334155; font-size:0.75rem; font-weight:600; padding:3px 9px; border-radius:6px; cursor:pointer;">Isi Maksimal</button>
                            </div>
                            <input type="text" name="jumlah_bayar" id="jumlah_bayar" value="" placeholder="Contoh: Rp <?= number_format(min(100000, $pinjaman['sisa_pinjaman']), 0, ',', '.') ?>" required 
                                style="width: 100%; box-sizing: border-box; padding: 10px 14px; font-size: 0.95rem; color: #0f172a; background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; transition: border-color 0.2s;"
                                onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#cbd5e1'">
                            <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 6px;">Dipotong otomatis dari Simpanan Sukarela &middot; Minimal Rp <?= number_format(min(10000, $pinjaman['sisa_pinjaman']), 0, ',', '.') ?></div>
                        </div>
                        <button type="button" onclick="confirmPayment()" 
                            style="width: 100%; padding: 12px; background: #0f172a; color: #fff; border: none; border-radius: 8px; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: background 0.2s; display: flex; justify-content: center; align-items: center; gap: 8px;"
                            onmouseover="this.style.background='#1e293b'" onmouseout="this.style.background='#0f172a'">
                            <i class='bx bx-check-shield'></i> Konfirmasi Pembayaran
                        </button>
                    </form>
                </div>
            </div>
            <?php endif; ?>

        <?php endif; ?>

        <!-- Bagian Pengajuan Pinjaman Baru -->
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.03); max-width: 500px; margin-top: 24px;">
            <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; background: #f0f9ff; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class='bx bx-money' style="font-size: 1.5rem; color: #0284c7;"></i>
                </div>
                <h3 style="margin: 0; font-size: 1.1rem; color: #0f172a; font-weight: 600;">Ajukan Pinjaman Baru</h3>
            </div>
            
            <?php if(!$pinjaman || in_array($pinjaman['status'], ['lunas', 'ditolak'])): ?>
            <?php
                $bungaRate = isset($bunga_persen) ? (float)$bunga_persen : 1.5;
                $maxPlafon = isset($max_pinjaman) ? (float)$max_pinjaman : 25000000;
            ?>
            <div style="padding: 24px;">
                <p style="margin: 0 0 16px 0; color: #64748b; font-size: 0.9rem; line-height: 1.5;">Anda tidak memiliki tagihan aktif. Ketentuan saat ini: Jasa <b><?= number_format($bungaRate, 1) ?>%/bulan</b> &middot; Plafon Maksimal <b>Rp <?= number_format($maxPlafon, 0, ',', '.') ?></b>.</p>
                <form method="POST" id="form-pengajuan">
                    <?= csrf_field() ?>
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #475569; margin-bottom: 8px;">Nominal Pinjaman Pokok (Rp)</label>
                        <input type="text" name="nominal_pinjaman" id="nominal_pinjaman" required placeholder="Contoh: Rp 1.000.000"
                            style="width: 100%; box-sizing: border-box; padding: 12px 14px; font-size: 1rem; color: #0f172a; background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; transition: border-color 0.2s;"
                            onfocus="this.style.borderColor='#0284c7'" onblur="this.style.borderColor='#cbd5e1'">
                        <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 6px;">Minimal Rp 100.000 &middot; Maksimal Rp <?= number_format($maxPlafon, 0, ',', '.') ?></div>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #475569; margin-bottom: 8px;">Jangka Waktu (Tenor)</label>
                        <select name="tenor_bulan" id="tenor_bulan" style="width: 100%; box-sizing: border-box; padding: 12px 14px; font-size: 0.95rem; color: #0f172a; background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; transition: border-color 0.2s; cursor: pointer;">
                            <option value="3">3 Bulan (Jangka Pendek)</option>
                            <option value="6">6 Bulan (Setengah Tahun)</option>
                            <option value="12" selected>12 Bulan (1 Tahun)</option>
                            <option value="18">18 Bulan (1.5 Tahun)</option>
                            <option value="24">24 Bulan (2 Tahun)</option>
                            <option value="36">36 Bulan (3 Tahun)</option>
                        </select>
                    </div>

                    <!-- Simulasi Cicilan Card -->
                    <div id="simulasiCard" style="display: none; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 14px 16px; margin-bottom: 20px;">
                        <div style="font-size: 0.75rem; font-weight: 700; color: #15803d; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">
                            <i class='bx bx-calculator' style="font-size: 1rem;"></i> Simulasi Rincian Pinjaman
                        </div>
                        <div style="font-size: 1.2rem; font-weight: 800; color: #166534;" id="estimasiCicilan">Rp 0 / bulan</div>
                        <div style="font-size: 0.78rem; color: #166534; margin-top: 6px; line-height: 1.5;" id="rincianJasaText"></div>
                        <div style="font-size: 0.74rem; color: #15803d; margin-top: 4px; opacity: 0.85;">*Angsuran dapat dibayar bertahap kapan saja melalui Simpanan Sukarela atau Kasir.</div>
                    </div>

                    <input type="hidden" name="ajukan_pinjaman" value="1">
                    <button type="button" onclick="confirmApply()" 
                        style="width: 100%; padding: 12px; background: #0284c7; color: #fff; border: none; border-radius: 8px; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: background 0.2s; display: flex; justify-content: center; align-items: center; gap: 8px;"
                        onmouseover="this.style.background='#0369a1'" onmouseout="this.style.background='#0284c7'">
                        <i class='bx bx-send'></i> Kirim Pengajuan
                    </button>
                </form>
            </div>
            <?php else: ?>
            <div style="padding: 24px;">
                <div style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 20px; text-align: center;">
                    <i class='bx bx-lock-alt' style="font-size: 2rem; color: #94a3b8; margin-bottom: 12px;"></i>
                    <p style="margin: 0; color: #64748b; font-size: 0.95rem; line-height: 1.5;">Anda masih memiliki pinjaman aktif atau pengajuan yang sedang menunggu persetujuan. Lunasi tagihan sebelumnya untuk dapat mengajukan pinjaman baru.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Riwayat Pinjaman Table -->
        <?php if(!empty($all_pinjaman)): ?>
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.03); margin-top: 32px; overflow: hidden;">
            <div style="padding: 20px 24px; border-bottom: 1px solid #e2e8f0; background: #f8fafc;">
                <h3 style="margin: 0; font-size: 1.1rem; color: #0f172a; font-weight: 600; display: flex; align-items: center; gap: 8px;">
                    <i class='bx bx-history' style="color: #64748b;"></i> Riwayat Pengajuan & Pinjaman
                </h3>
            </div>
            <div style="padding: 0;">
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
                        <thead>
                            <tr style="background: #f1f5f9; border-bottom: 2px solid #e2e8f0;">
                                <th style="padding: 16px 24px; color: #475569; font-weight: 600; border-bottom: 1px solid #cbd5e1;">No</th>
                                <th style="padding: 16px 24px; color: #475569; font-weight: 600; border-bottom: 1px solid #cbd5e1;">Tanggal</th>
                                <th style="padding: 16px 24px; color: #475569; font-weight: 600; border-bottom: 1px solid #cbd5e1;">Nominal Pinjaman</th>
                                <th style="padding: 16px 24px; color: #475569; font-weight: 600; border-bottom: 1px solid #cbd5e1;">Sisa Tagihan</th>
                                <th style="padding: 16px 24px; color: #475569; font-weight: 600; border-bottom: 1px solid #cbd5e1;">Status</th>
                                <th style="padding: 16px 24px; color: #475569; font-weight: 600; border-bottom: 1px solid #cbd5e1; text-align: center;">Riwayat Angsuran</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach($all_pinjaman as $p): $angList = $angsuran_map[$p['id']] ?? []; ?>
                            <tr style="border-bottom: 1px solid #e2e8f0; transition: background 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                                <td style="padding: 16px 24px; color: #64748b;"><?= $no++ ?></td>
                                <td style="padding: 16px 24px; color: #0f172a; font-weight: 500;"><?= date('d/m/Y H:i', strtotime($p['tanggal'])) ?></td>
                                <td style="padding: 16px 24px; color: #0f172a;">
                                    Rp <?= number_format($p['total_pinjaman'], 0, ',', '.') ?>
                                    <div style="font-size: 0.75rem; color: #64748b; font-weight: 500; display: flex; align-items: center; gap: 4px; margin-top: 2px;">
                                        <i class='bx bx-time-five' style="color: #0284c7;"></i> <?= !empty($p['tenor_bulan']) ? $p['tenor_bulan'] . ' Bln' : '12 Bln' ?> &middot; <?= number_format((float)($p['bunga_persen'] ?? 0), 1) ?>%/bln
                                    </div>
                                </td>
                                <td style="padding: 16px 24px; color: #e11d48; font-weight: 500;">Rp <?= number_format($p['sisa_pinjaman'], 0, ',', '.') ?></td>
                                <td style="padding: 16px 24px;">
                                    <?php if($p['status'] == 'lunas'): ?>
                                        <span style="display: inline-flex; align-items: center; padding: 4px 10px; background: #ecfdf5; color: #059669; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;"><i class='bx bx-check' style="margin-right: 4px;"></i> Lunas</span>
                                    <?php elseif($p['status'] == 'menunggu_persetujuan'): ?>
                                        <span style="display: inline-flex; align-items: center; padding: 4px 10px; background: #fef3c7; color: #d97706; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;"><i class='bx bx-time' style="margin-right: 4px;"></i> Menunggu</span>
                                    <?php elseif($p['status'] == 'ditolak'): ?>
                                        <span style="display: inline-flex; align-items: center; padding: 4px 10px; background: #f1f5f9; color: #475569; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;"><i class='bx bx-x' style="margin-right: 4px;"></i> Ditolak</span>
                                    <?php else: ?>
                                        <span style="display: inline-flex; align-items: center; padding: 4px 10px; background: #ffe4e6; color: #e11d48; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;"><i class='bx bx-loader-circle bx-spin' style="margin-right: 4px;"></i> Belum Lunas</span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding: 16px 24px; text-align: center;">
                                    <?php if (!empty($angList)): ?>
                                        <button type="button" onclick="showMemberAngsuran(<?= (int)$p['id'] ?>, <?= htmlspecialchars(json_encode($angList), ENT_QUOTES, 'UTF-8') ?>)" style="background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; padding:5px 10px; border-radius:6px; font-size:0.78rem; font-weight:600; cursor:pointer;">
                                            Lihat (<?= count($angList) ?>x)
                                        </button>
                                    <?php else: ?>
                                        <span style="color:#94a3b8; font-size:0.8rem;">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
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

var inputBayar = document.getElementById('jumlah_bayar');
    if (inputBayar) {
        inputBayar.addEventListener('input', function(e) {
            this.value = formatRupiah(this.value, 'Rp ');
        });
    }

    var inputPinjaman = document.getElementById('nominal_pinjaman');
    if (inputPinjaman) {
        inputPinjaman.addEventListener('input', function(e) {
            this.value = formatRupiah(this.value, 'Rp ');
        });
    }

    function escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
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

function confirmPayment() {
    Swal.fire({
        title: 'Konfirmasi Pembayaran?',
        text: 'Apakah Anda yakin ingin memproses pembayaran cicilan ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0f172a',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Ya, Bayar',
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
            document.getElementById('form-pembayaran').submit();
        }
    });
}

const BUNGA_PERSEN = <?= json_encode((float)($bunga_persen ?? 1.5)) ?>;
const MAX_PINJAMAN = <?= json_encode((float)($max_pinjaman ?? 25000000)) ?>;

function fillFullPay(sisaTagihan, saldoSukarela) {
    const maks = Math.min(sisaTagihan, saldoSukarela);
    if (maks <= 0) {
        Swal.fire({ icon: 'info', title: 'Saldo Sukarela Kosong', text: 'Silakan setor Simpanan Sukarela melalui kasir koperasi terlebih dahulu.', confirmButtonColor: '#5bc0be' });
        return;
    }
    const el = document.getElementById('jumlah_bayar');
    if (el) el.value = formatRupiah(String(Math.floor(maks)), 'Rp ');
}

function confirmCancelLoan() {
    Swal.fire({
        title: 'Batalkan Pengajuan?',
        text: 'Pengajuan pinjaman yang masih menunggu persetujuan akan dibatalkan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Ya, Batalkan',
        cancelButtonText: 'Kembali'
    }).then((r) => {
        if (r.isConfirmed) {
            document.getElementById('form-batal-pinjaman').submit();
        }
    });
}

function showMemberAngsuran(pinjamanId, list) {
    let rows = '';
    list.forEach((a, i) => {
        const nom = new Intl.NumberFormat('id-ID').format(a.jumlah_bayar || 0);
        rows += `<tr style="border-bottom:1px solid #f1f5f9;">
            <td style="padding:8px;text-align:center;">${i + 1}</td>
            <td style="padding:8px;">${escapeHtml(a.tanggal)}</td>
            <td style="padding:8px;text-align:right;font-weight:700;color:#059669;">Rp ${nom}</td>
        </tr>`;
    });
    Swal.fire({
        title: 'Riwayat Angsuran #' + pinjamanId,
        html: `<div style="max-height:260px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:8px;">
                 <table style="width:100%;border-collapse:collapse;font-size:0.85rem;">
                   <thead><tr style="background:#f8fafc;color:#475569;"><th style="padding:8px;">No</th><th style="padding:8px;text-align:left;">Waktu</th><th style="padding:8px;text-align:right;">Dibayar</th></tr></thead>
                   <tbody>${rows}</tbody>
                 </table>
               </div>`,
        confirmButtonColor: '#5bc0be',
        confirmButtonText: 'Tutup'
    });
}

function updateSimulasiPinjaman() {
    const inputNominal = document.getElementById('nominal_pinjaman');
    const selectTenor = document.getElementById('tenor_bulan');
    const simulasiCard = document.getElementById('simulasiCard');
    const estimasiEl = document.getElementById('estimasiCicilan');
    const rincianEl = document.getElementById('rincianJasaText');
    if (!inputNominal || !selectTenor || !simulasiCard) return;

    const nominalRaw = inputNominal.value.replace(/[^0-9]/g, '');
    const nominal = parseFloat(nominalRaw);
    const tenor = parseInt(selectTenor.value, 10);

    if (nominal >= 100000 && tenor > 0) {
        const totalBunga = Math.round(nominal * (BUNGA_PERSEN / 100) * tenor);
        const totalTagihan = nominal + totalBunga;
        const cicilan = Math.ceil(totalTagihan / tenor);
        const fmt = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);
        estimasiEl.innerText = fmt(cicilan) + ' / bulan';
        if (rincianEl) {
            rincianEl.innerHTML = `Pokok: <b>${fmt(nominal)}</b> + Jasa (${BUNGA_PERSEN}% &times; ${tenor} bln): <b>${fmt(totalBunga)}</b> = Total Tagihan: <b>${fmt(totalTagihan)}</b>`;
        }
        simulasiCard.style.display = 'block';
    } else {
        simulasiCard.style.display = 'none';
    }
}

if (inputPinjaman) {
    inputPinjaman.addEventListener('input', updateSimulasiPinjaman);
}
const selectTenorEl = document.getElementById('tenor_bulan');
if (selectTenorEl) {
    selectTenorEl.addEventListener('change', updateSimulasiPinjaman);
}

function confirmApply() {
    const inputNominal = document.getElementById('nominal_pinjaman');
    const selectTenor = document.getElementById('tenor_bulan');
    const nominalVal = inputNominal ? inputNominal.value : '';
    const nominalNum = parseFloat(nominalVal.replace(/[^0-9]/g, ''));
    const tenorVal = selectTenor ? selectTenor.value : '12';
    const tenorInt = parseInt(tenorVal, 10) || 12;

    if (!nominalNum || nominalNum < 100000) {
        Swal.fire({
            icon: 'warning',
            title: 'Nominal Tidak Cukup',
            text: 'Minimal nominal pengajuan pinjaman adalah Rp 100.000.',
            confirmButtonColor: '#0284c7'
        });
        return;
    }

    if (nominalNum > MAX_PINJAMAN) {
        Swal.fire({
            icon: 'warning',
            title: 'Melebihi Plafon Pinjaman',
            text: 'Maksimal pengajuan pinjaman adalah Rp ' + new Intl.NumberFormat('id-ID').format(MAX_PINJAMAN) + '.',
            confirmButtonColor: '#0284c7'
        });
        return;
    }

    const totalBunga = Math.round(nominalNum * (BUNGA_PERSEN / 100) * tenorInt);
    const totalTagihan = nominalNum + totalBunga;
    const cicilanEst = Math.ceil(totalTagihan / tenorInt);
    const fmt = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);

    Swal.fire({
        title: 'Konfirmasi Pengajuan Pinjaman',
        html: `
            <div style="text-align: left; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 18px; margin-top: 10px; font-size: 0.9rem; line-height: 1.7;">
                <div><strong>Pokok Pinjaman:</strong> <span style="color: #0284c7; font-weight: 700;">${escapeHtml(nominalVal)}</span></div>
                <div><strong>Tenor &amp; Jasa:</strong> ${tenorInt} Bulan (${BUNGA_PERSEN}%/bln = ${fmt(totalBunga)})</div>
                <div><strong>Total Tagihan:</strong> <span style="color: #0f172a; font-weight: 700;">${fmt(totalTagihan)}</span></div>
                <div><strong>Estimasi Cicilan:</strong> <span style="color: #16a34a; font-weight: 700;">${fmt(cicilanEst)} / bln</span></div>
            </div>
            <p style="margin-top: 14px; font-size: 0.85rem; color: #64748b;">Pengajuan ini akan dikirim ke pengurus koperasi untuk ditinjau.</p>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0284c7',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Ya, Ajukan Sekarang',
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
            document.getElementById('form-pengajuan').submit();
        }
    });
}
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













