<?php extract($data); ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Kasir - KASUR Admin</title>
    <link rel="icon" type="image/png" href="<?= BASEURL ?>/assets/images/logokasur.png">
    <link rel="stylesheet" href="<?= BASEURL ?>/assets/css/style.css?v=20">
    <link href='<?= BASEURL ?>/assets/vendor/boxicons/css/boxicons.min.css' rel='stylesheet'>
    <!-- Select2 for better search dropdown (optional, using datalist for now) -->
    <style>
        .transaction-card { background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px; border: 1px solid #f1f5f9; }
        .transaction-form .form-group { margin-bottom: 20px; }
        .transaction-form label { font-weight: 600; margin-bottom: 8px; display: block; color: #334155; }
        .transaction-form select, .transaction-form input { width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 1rem; }
        .transaction-form select:focus, .transaction-form input:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        #opsi_simpanan { display: none; }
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
                <li><a href="<?= BASEURL ?>/admin/transaksi" class="nav-link active" data-tooltip="Transaksi Kasir"><i class='bx bx-transfer'></i> <span class="nav-text">Transaksi Kasir</span></a></li>
                <li><a href="<?= BASEURL ?>/admin/pinjaman" class="nav-link" data-tooltip="Data Pinjaman"><i class='bx bx-money'></i> <span class="nav-text">Data Pinjaman<?php if (!empty($pending_pinjaman)): ?><span style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: #ef4444; color: #fff; font-size: 0.72rem; padding: 2px 7px; border-radius: 999px; font-weight: 700;"><?= (int)$pending_pinjaman ?></span><?php endif; ?></span></a></li>
                <li><a href="<?= BASEURL ?>/admin/laporan" class="nav-link" data-tooltip="Laporan Transaksi"><i class='bx bx-receipt'></i> <span class="nav-text">Laporan Transaksi</span></a></li>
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
            <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 12px;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <i class="bx bx-menu" id="sidebarToggle" style="font-size: 1.8rem; cursor: pointer; color: var(--text-color);"></i>
                    <div>
                        <h2 style="margin: 0;">Transaksi Kasir</h2>
                        <p class="text-muted" style="margin-top: 5px;">Input transaksi setoran simpanan, penarikan, dan cicilan pinjaman.</p>
                    </div>
                </div>
            </div>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success" style="background: #ecfdf5; color: #065f46; border-left: 4px solid #10b981; padding: 15px; border-radius: 6px; margin-bottom: 20px; display:flex; align-items:center; justify-content:space-between;">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <i class='bx bx-check-circle' style="font-size:1.5rem; color:#10b981;"></i>
                        <span style="font-weight: 500; font-size: 0.95rem;"><?= $_SESSION['success'] ?></span>
                    </div>
                    <button type="button" style="background:none; border:none; font-size:1.5rem; color:#065f46; cursor:pointer; opacity:0.7;" onclick="this.parentElement.style.display='none'"><i class='bx bx-x'></i></button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger" style="background: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444; padding: 15px; border-radius: 6px; margin-bottom: 20px; display:flex; align-items:center; justify-content:space-between;">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <i class='bx bx-error-circle' style="font-size:1.5rem; color:#ef4444;"></i>
                        <span style="font-weight: 500; font-size: 0.95rem;"><?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <button type="button" style="background:none; border:none; font-size:1.5rem; color:#991b1b; cursor:pointer; opacity:0.7;" onclick="this.parentElement.style.display='none'"><i class='bx bx-x'></i></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['receipt'])): $rc = $_SESSION['receipt']; unset($_SESSION['receipt']); ?>
                <div id="receiptBanner" style="background: #ffffff; border: 1px solid #a7f3d0; border-left: 4px solid #10b981; border-radius: 12px; padding: 18px 20px; margin-bottom: 20px; box-shadow: 0 4px 10px rgba(16,185,129,0.08);">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
                        <div>
                            <div style="font-size:0.75rem; font-weight:700; color:#059669; text-transform:uppercase; letter-spacing:0.05em;">Bukti Transaksi Sah &middot; <?= htmlspecialchars($rc['ref']) ?></div>
                            <div style="font-size:1.05rem; font-weight:700; color:#0f172a; margin-top:4px;"><?= htmlspecialchars($rc['jenis']) ?> &mdash; Rp <?= number_format($rc['nominal'], 0, ',', '.') ?></div>
                            <div style="font-size:0.85rem; color:#475569; margin-top:2px;">Anggota: <b><?= htmlspecialchars($rc['nama']) ?></b> (<?= htmlspecialchars($rc['no_anggota']) ?>) &middot; <?= htmlspecialchars($rc['waktu']) ?></div>
                        </div>
                        <button type="button" onclick="printReceipt(<?= htmlspecialchars(json_encode($rc), ENT_QUOTES, 'UTF-8') ?>)" class="btn btn-outline" style="width:auto; padding:8px 16px; border-color:#10b981; color:#059669; font-weight:600;">
                            <i class='bx bx-printer'></i> Cetak Struk
                        </button>
                    </div>
                </div>
            <?php endif; ?>

            <div class="transaction-card">
                <form action="<?= BASEURL ?>/admin/transaksi" method="POST" class="transaction-form" id="formTransaksi">
                    <?= csrf_field() ?>
                    
                    <div class="form-group">
                        <label for="jenis_transaksi">Pilih Jenis Transaksi</label>
                        <select name="jenis_transaksi" id="jenis_transaksi" required onchange="ubahForm()">
                            <option value="">-- Pilih Transaksi --</option>
                            <option value="setor">Setor Simpanan (Tabungan)</option>
                            <option value="tarik">Tarik Tunai (Simpanan Sukarela)</option>
                            <option value="bayar_pinjaman">Bayar Cicilan Pinjaman</option>
                        </select>
                    </div>

                    <div class="form-group" id="opsi_simpanan">
                        <label for="jenis_simpanan">Jenis Simpanan</label>
                        <select name="jenis_simpanan" id="jenis_simpanan">
                            <option value="wajib">Simpanan Wajib</option>
                            <option value="sukarela">Simpanan Sukarela</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="user_id">Anggota (Nasabah)</label>
                        <input list="anggota_list" id="anggota_input" placeholder="Cari NIK atau Nama..." required autocomplete="off">
                        <datalist id="anggota_list">
                            <?php foreach ($anggota as $a): ?>
                                <option value="<?= htmlspecialchars($a['nik'] . ' - ' . $a['nama'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-id="<?= (int)$a['id'] ?>"
                                    data-wajib="<?= (float)($a['saldo_wajib'] ?? 0) ?>"
                                    data-sukarela="<?= (float)($a['saldo_sukarela'] ?? 0) ?>"
                                    data-pinjaman="<?= (float)($a['sisa_pinjaman'] ?? 0) ?>"></option>
                            <?php endforeach; ?>
                        </datalist>
                        <input type="hidden" name="user_id" id="user_id" required>
                        <div id="memberInfoBox" style="display: none; margin-top: 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 14px; font-size: 0.85rem;">
                            <div style="display:flex; flex-wrap:wrap; gap:14px; justify-content:space-between; align-items:center;">
                                <span>Simpanan Wajib: <b id="infoWajib" style="color:#059669;">Rp 0</b></span>
                                <span>Simpanan Sukarela: <b id="infoSukarela" style="color:#7c3aed;">Rp 0</b></span>
                                <span>Sisa Pinjaman: <b id="infoPinjaman" style="color:#dc2626;">Rp 0</b></span>
                                <button type="button" id="btnQuickFill" style="display:none; background:#e0f2fe; color:#0284c7; border:1px solid #bae6fd; padding:4px 10px; border-radius:6px; font-size:0.78rem; font-weight:600; cursor:pointer;"></button>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="nominal">Nominal (Rp)</label>
                        <input type="text" name="nominal" id="nominal" placeholder="Contoh: Rp 50.000" required>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; height: 45px; font-size: 1.1rem; font-weight: 600; display:flex; align-items:center; justify-content:center; gap:8px;">
                        <i class='bx bx-save'></i> Proses Transaksi
                    </button>
                </form>
            </div>

            <!-- Tabel Riwayat Transaksi Terbaru -->
            <div class="transaction-card" style="margin-top: 30px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 style="margin: 0; font-size: 1.1rem; color: #1e293b; display: flex; align-items: center; gap: 8px;">
                        <i class='bx bx-history' style="color: #3b82f6;"></i> Transaksi Baru Saja Diproses
                    </h3>
                    <a href="<?= BASEURL ?>/admin/laporan" style="font-size: 0.85rem; color: #3b82f6; text-decoration: none; font-weight: 600;">Lihat Semua Laporan &rarr;</a>
                </div>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0; color: #475569; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;">
                                <th style="padding: 12px; text-align: left;">Waktu</th>
                                <th style="padding: 12px; text-align: left;">Anggota</th>
                                <th style="padding: 12px; text-align: left;">Keterangan</th>
                                <th style="padding: 12px; text-align: right;">Nominal</th>
                                <th style="padding: 12px; text-align: center;">Tipe</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($mutasi_terbaru)): ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 20px; color: #64748b;">Belum ada transaksi hari ini.</td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($mutasi_terbaru as $m): ?>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td style="padding: 12px; color: #64748b;"><?= date('H:i', strtotime($m['tanggal'])) ?><br><small><?= date('d/m/Y', strtotime($m['tanggal'])) ?></small></td>
                                    <td style="padding: 12px; font-weight: 600; color: #334155;"><?= htmlspecialchars($m['nama']) ?></td>
                                    <td style="padding: 12px; color: #475569;"><?= htmlspecialchars($m['keterangan']) ?></td>
                                    <td style="padding: 12px; text-align: right; font-weight: 700; color: <?= $m['tipe'] == 'masuk' ? '#059669' : '#dc2626' ?>;">
                                        <?= $m['tipe'] == 'masuk' ? '+' : '-' ?> Rp <?= number_format($m['jumlah'], 0, ',', '.') ?>
                                    </td>
                                    <td style="padding: 12px; text-align: center;">
                                        <?php if ($m['tipe'] == 'masuk'): ?>
                                            <span style="background: #dcfce7; color: #15803d; padding: 4px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">MASUK</span>
                                        <?php else: ?>
                                            <span style="background: #fee2e2; color: #b91c1c; padding: 4px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">KELUAR</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script src="<?= BASEURL ?>/assets/vendor/sweetalert2/dist/sweetalert2.all.min.js"></script>
    <script>
        function escapeHtml(str) {
            return String(str ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        }

        function ubahForm() {
            const jenis = document.getElementById('jenis_transaksi').value;
            const opsiSimpanan = document.getElementById('opsi_simpanan');
            const selectSimpanan = document.getElementById('jenis_simpanan');
            
            if (jenis === 'setor') {
                opsiSimpanan.style.display = 'block';
                selectSimpanan.required = true;
            } else {
                opsiSimpanan.style.display = 'none';
                selectSimpanan.required = false;
            }
            updateQuickFillButton();
        }

        let selectedMemberInfo = null;
        function updateQuickFillButton() {
            const btn = document.getElementById('btnQuickFill');
            const jenis = document.getElementById('jenis_transaksi').value;
            if (!btn || !selectedMemberInfo) return;
            if (jenis === 'bayar_pinjaman' && selectedMemberInfo.pinjaman > 0) {
                btn.style.display = 'inline-block';
                btn.textContent = 'Isi Sisa Tagihan';
                btn.dataset.amount = selectedMemberInfo.pinjaman;
            } else if (jenis === 'tarik' && selectedMemberInfo.sukarela > 0) {
                btn.style.display = 'inline-block';
                btn.textContent = 'Tarik Semua Sukarela';
                btn.dataset.amount = selectedMemberInfo.sukarela;
            } else {
                btn.style.display = 'none';
            }
        }

        document.getElementById('btnQuickFill').addEventListener('click', function() {
            const amt = parseInt(this.dataset.amount || '0', 10);
            if (amt > 0) {
                document.getElementById('nominal').value = formatRupiah(String(amt), 'Rp ');
            }
        });

        document.getElementById('anggota_input').addEventListener('input', function(e) {
            var input = e.target;
            var listId = input.getAttribute('list');
            var options = document.querySelectorAll('#' + listId + ' option');
            var hiddenInput = document.getElementById('user_id');
            var infoBox = document.getElementById('memberInfoBox');
            hiddenInput.value = '';
            selectedMemberInfo = null;
            infoBox.style.display = 'none';

            for (var i = 0; i < options.length; i++) {
                if (options[i].value === input.value) {
                    hiddenInput.value = options[i].getAttribute('data-id');
                    const wajib = parseFloat(options[i].getAttribute('data-wajib') || '0');
                    const sukarela = parseFloat(options[i].getAttribute('data-sukarela') || '0');
                    const pinjaman = parseFloat(options[i].getAttribute('data-pinjaman') || '0');
                    selectedMemberInfo = { wajib, sukarela, pinjaman };
                    document.getElementById('infoWajib').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(wajib);
                    document.getElementById('infoSukarela').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(sukarela);
                    document.getElementById('infoPinjaman').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(pinjaman);
                    infoBox.style.display = 'block';
                    updateQuickFillButton();
                    break;
                }
            }
        });

        function printReceipt(rc) {
            const w = window.open('', '_blank', 'width=420,height=600');
            if (!w) return;
            const nom = 'Rp ' + new Intl.NumberFormat('id-ID').format(rc.nominal || 0);
            const extra = rc.sisa_tagihan !== undefined
                ? `<tr><td>Sisa Pinjaman</td><td style="text-align:right;font-weight:700;">Rp ${new Intl.NumberFormat('id-ID').format(rc.sisa_tagihan)} (${escapeHtml(rc.status_pinjaman)})</td></tr>`
                : '';
            w.document.write(`<!DOCTYPE html><html><head><title>Struk ${escapeHtml(rc.ref)}</title>
                <style>body{font-family:monospace;padding:20px;max-width:340px;margin:auto;color:#111;}h2{margin:0;text-align:center;}p{text-align:center;font-size:12px;margin:4px 0 12px;}table{width:100%;font-size:13px;border-collapse:collapse;}td{padding:6px 0;}hr{border:none;border-top:1px dashed #666;margin:10px 0;}@media print{button{display:none;}}</style></head><body>
                <h2>KOPERASI KASUR</h2><p>Bukti Transaksi Kasir Resmi</p><hr>
                <table>
                    <tr><td>No. Ref</td><td style="text-align:right;">${escapeHtml(rc.ref)}</td></tr>
                    <tr><td>Waktu</td><td style="text-align:right;">${escapeHtml(rc.waktu)}</td></tr>
                    <tr><td>Anggota</td><td style="text-align:right;">${escapeHtml(rc.nama)}</td></tr>
                    <tr><td>No. Anggota</td><td style="text-align:right;">${escapeHtml(rc.no_anggota)}</td></tr>
                    <tr><td>Transaksi</td><td style="text-align:right;">${escapeHtml(rc.jenis)}</td></tr>
                    <tr><td><b>Nominal</b></td><td style="text-align:right;font-size:15px;"><b>${nom}</b></td></tr>
                    ${extra}
                </table><hr><p>Terima kasih atas kepercayaan Anda.</p>
                <button onclick="window.print()" style="width:100%;padding:10px;margin-top:10px;cursor:pointer;">Cetak / Simpan PDF</button>
                </body></html>`);
            w.document.close();
        }

        document.getElementById('formTransaksi').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            const userId = document.getElementById('user_id').value;
            const nominal = document.getElementById('nominal').value;
            const jenis = document.getElementById('jenis_transaksi');
            const jenisText = jenis.options[jenis.selectedIndex]?.text || '-';
            const anggotaInput = document.getElementById('anggota_input').value;

            if (userId === '') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Anggota Belum Dipilih',
                    text: 'Silakan pilih anggota dari daftar yang tersedia.',
                    confirmButtonColor: '#5bc0be'
                });
                return;
            }

            if (!nominal || nominal === 'Rp ') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Nominal Kosong',
                    text: 'Masukkan nominal transaksi terlebih dahulu.',
                    confirmButtonColor: '#5bc0be'
                });
                return;
            }

            Swal.fire({
                title: 'Konfirmasi Transaksi',
                html: `
                    <div style="text-align:left; font-size: 0.95rem; line-height: 2;">
                        <b>Jenis:</b> ${escapeHtml(jenisText)}<br>
                        <b>Anggota:</b> ${escapeHtml(anggotaInput)}<br>
                        <b>Nominal:</b> ${escapeHtml(nominal)}
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: '<i class="bx bx-check"></i> Ya, Proses Sekarang',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Double-submit prevention
                    const submitBtn = form.querySelector('button[type="submit"], button.btn-primary');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Memproses...';
                    }
                    Swal.fire({
                        title: 'Memproses Transaksi...',
                        html: 'Mohon tunggu sebentar.',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                    form.submit();
                }
            });
        });

        var inputNominal = document.getElementById('nominal');
        inputNominal.addEventListener('input', function(e) {
            this.value = formatRupiah(this.value, 'Rp ');
        });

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
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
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

        // Double-submit preventer: disable button after Swal confirm
        const transaksiForm = document.getElementById('formTransaksi');
        if (transaksiForm) {
            transaksiForm._submitted = false;
            transaksiForm.addEventListener('kasur:submit', function() {
                this._submitted = true;
            });
        }
    });
    </script>
</body>
</html>
