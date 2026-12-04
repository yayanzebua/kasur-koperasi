<?php

class Admin extends Controller {
    
    public function __construct() {
        if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
            $this->redirect('auth/adminLogin');
        }
        $admin = $this->model('User_model')->getAdminById($_SESSION['user_id']);
        if (!$admin) {
            session_destroy();
            $this->redirect('auth/adminLogin');
        }
    }

    /** Helper: catat audit trail untuk aksi admin */
    private function auditLog(string $aksi, string $deskripsi): void {
        $this->model('AuditLog_model')->catat($_SESSION['user_id'], $aksi, $deskripsi);
    }

    public function view($view, $data = []) {
        if (!isset($data['pending_pinjaman'])) {
            $data['pending_pinjaman'] = $this->model('Pinjaman_model')->countPending();
        }
        parent::view($view, $data);
    }

    public function dashboard() {
        $data = [];
        $data['total_anggota'] = $this->model('User_model')->countAnggota();

        $total_pokok = $this->model('User_model')->getTotalSaldoPokok();
        $total_simpanan_lain = $this->model('Simpanan_model')->getTotalSimpananAll();
        $data['total_kas'] = $total_pokok + $total_simpanan_lain;

        $data['total_piutang'] = $this->model('Pinjaman_model')->getTotalPiutang();
        $data['cashflow_summary'] = $this->model('Mutasi_model')->getCashflowSummary();
        $data['mutasi'] = $this->model('Mutasi_model')->getAllRecentWithUsers(5);
        
        // Jatuh tempo: pinjaman belum lunas yang sudah lewat tanggal jatuh tempo
        $data['jatuh_tempo'] = $this->model('Pinjaman_model')->getPinjamanJatuhTempo();
        
        // Audit log terbaru
        $data['audit_logs'] = $this->model('AuditLog_model')->getAll(10);
        
        // Chart Data (Arus Kas 6 Bulan Terakhir)
        $data['chart_data'] = $this->model('Mutasi_model')->getCashflow6Bulan();
        
        $this->view('admin/dashboard', $data);
    }

    public function anggota() {
        $data = [];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_anggota'])) {
            if (!verify_csrf()) {
                $_SESSION['error_title'] = 'Sesi Tidak Valid';
                $_SESSION['error'] = 'Token keamanan tidak valid. Silakan muat ulang halaman dan coba lagi.';
                $this->redirect('admin/anggota');
            }
            $userModel = $this->model('User_model');
            $nik = preg_replace('/\D/', '', $_POST['nik'] ?? '');
            $nama = strtoupper(trim(preg_replace('/\s+/', ' ', preg_replace("/[^A-Za-z\s.,'\-]/", '', $_POST['nama'] ?? ''))));
            $pin_raw = $_POST['pin'] ?? '';
            // Simpanan Pokok selalu diambil dari Pengaturan Koperasi (AD/ART), bukan dari input form
            $saldo_pokok = $this->model('Pengaturan_model')->getSimpananPokok();

            // 1. Validasi format NIK
            if (!preg_match('/^\d{16}$/', $nik)) {
                $_SESSION['error_title'] = 'NIK Tidak Valid';
                $_SESSION['error'] = 'NIK harus terdiri dari <b>16 digit angka</b> sesuai KTP.';
                $this->redirect('admin/anggota');
            }

            // Validasi Nama & PIN
            if ($nama === '') {
                $_SESSION['error_title'] = 'Nama Tidak Valid';
                $_SESSION['error'] = 'Nama lengkap hanya boleh berisi <b>huruf</b> sesuai KTP.';
                $this->redirect('admin/anggota');
            }
            if (!preg_match('/^\d{6}$/', $pin_raw)) {
                $_SESSION['error_title'] = 'PIN Tidak Valid';
                $_SESSION['error'] = 'PIN harus terdiri dari <b>6 digit angka</b>.';
                $this->redirect('admin/anggota');
            }

            // 2. Cek duplikasi NIK (seluruh role)
            $existing = $userModel->getUserByNik($nik);
            if ($existing) {
                $info = ($existing['role'] === 'anggota')
                    ? 'sudah terdaftar atas nama <b>' . htmlspecialchars($existing['nama']) . '</b>'
                      . (!empty($existing['no_anggota']) ? ' (No. Anggota <b>' . htmlspecialchars($existing['no_anggota']) . '</b>)' : '')
                    : 'sudah digunakan oleh akun lain di sistem';
                $_SESSION['error_title'] = 'NIK Sudah Terdaftar';
                $_SESSION['error'] = 'Gagal menyimpan karena NIK <b>' . htmlspecialchars($nik) . '</b> ' . $info . '.';
                $this->redirect('admin/anggota');
            }

            // 3. Generate & cek duplikasi Nomor Anggota
            $no_anggota = $userModel->generateNoAnggota();
            if ($userModel->getUserByNoAnggota($no_anggota)) {
                $_SESSION['error_title'] = 'Nomor Anggota Sudah Digunakan';
                $_SESSION['error'] = 'Gagal menyimpan karena Nomor Anggota <b>' . htmlspecialchars($no_anggota) . '</b> sudah dipakai. Silakan coba lagi.';
                $this->redirect('admin/anggota');
            }

            // 4. Simpan anggota + catat mutasi simpanan pokok awal + notifikasi dalam 1 transaksi
            $db = new Database;
            try {
                $db->beginTransaction();
                $userModel->tambahAnggotaAdmin($nik, $no_anggota, $nama, password_hash($pin_raw, PASSWORD_DEFAULT), $saldo_pokok);
                $new_member = $userModel->getAnggotaByNik($nik);
                if ($new_member) {
                    if ($saldo_pokok > 0) {
                        $this->model('Mutasi_model')->catatMutasi($new_member['id'], 'masuk', $saldo_pokok, 'Setor Simpanan Pokok Awal');
                    }
                    $pesan_welcome = "Selamat datang! Akun keanggotaan Koperasi Anda telah berhasil dibuat. Simpanan Pokok awal Anda tercatat sebesar Rp " . number_format($saldo_pokok, 0, ',', '.') . ".";
                    $this->model('Notifikasi_model')->addNotifikasi($new_member['id'], $pesan_welcome);
                    $this->auditLog('TAMBAH_ANGGOTA', 'Menambahkan anggota baru ' . $nama . ' (No. Anggota: ' . $no_anggota . ', Simpanan Pokok: Rp ' . number_format($saldo_pokok, 0, ',', '.') . ')');
                }
                $db->commit();
            } catch (PDOException $e) {
                $db->rollBack();
                if ($e->getCode() == 23000) {
                    $msg = $e->getMessage();
                    if (stripos($msg, 'no_anggota') !== false) {
                        $_SESSION['error_title'] = 'Nomor Anggota Sudah Digunakan';
                        $_SESSION['error'] = 'Gagal menyimpan karena Nomor Anggota sudah dipakai. Silakan coba lagi.';
                    } else {
                        $_SESSION['error_title'] = 'NIK Sudah Terdaftar';
                        $_SESSION['error'] = 'Gagal menyimpan karena NIK <b>' . htmlspecialchars($nik) . '</b> sudah terdaftar.';
                    }
                } else {
                    error_log('Tambah anggota error: ' . $e->getMessage());
                    $_SESSION['error_title'] = 'Gagal Menyimpan';
                    $_SESSION['error'] = 'Terjadi kesalahan pada database. Silakan coba lagi.';
                }
                $this->redirect('admin/anggota');
            }

            $_SESSION['success'] = "Anggota baru berhasil ditambahkan dengan No. Anggota " . $no_anggota . ".";
            $this->redirect('admin/anggota');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_anggota'])) {
            if (!verify_csrf()) {
                $_SESSION['error_title'] = 'Sesi Tidak Valid';
                $_SESSION['error'] = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
                $this->redirect('admin/anggota');
            }
            $userModel = $this->model('User_model');
            $id = intval($_POST['user_id'] ?? 0);
            $nik = preg_replace('/\D/', '', $_POST['nik'] ?? '');
            $nama = strtoupper(trim(preg_replace('/\s+/', ' ', preg_replace("/[^A-Za-z\s.,'\-]/", '', $_POST['nama'] ?? ''))));

            if (!preg_match('/^\d{16}$/', $nik) || $nama === '') {
                $_SESSION['error_title'] = 'Data Tidak Valid';
                $_SESSION['error'] = 'Pastikan NIK 16 digit dan Nama valid.';
            } else {
                try {
                    $userModel->updateAnggota($id, $nik, $nama);
                    $this->auditLog('EDIT_ANGGOTA', 'Memperbarui data anggota ID ' . $id . ' (' . $nama . ')');
                    $_SESSION['success'] = "Data anggota berhasil diperbarui!";
                } catch (PDOException $e) {
                    $_SESSION['error_title'] = 'Gagal Memperbarui';
                    $_SESSION['error'] = 'NIK mungkin sudah dipakai anggota lain.';
                }
            }
            $this->redirect('admin/anggota');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_pin'])) {
            if (!verify_csrf()) {
                $_SESSION['error_title'] = 'Sesi Tidak Valid';
                $_SESSION['error'] = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
                $this->redirect('admin/anggota');
            }
            $userModel = $this->model('User_model');
            $id = intval($_POST['user_id'] ?? 0);
            $targetUser = $userModel->getAnggotaById($id);
            if ($targetUser) {
                $new_pin = '123456';
                $userModel->updatePin($id, password_hash($new_pin, PASSWORD_DEFAULT), 'anggota');
                $this->auditLog('RESET_PIN', 'Mereset PIN anggota ID ' . $id . ' (' . $targetUser['nama'] . ')');
                $_SESSION['success'] = "PIN berhasil direset menjadi 123456.";
            } else {
                $_SESSION['error_title'] = 'Anggota Tidak Ditemukan';
                $_SESSION['error'] = 'Data anggota tidak valid.';
            }
            $this->redirect('admin/anggota');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_anggota'])) {
            if (!verify_csrf()) {
                $_SESSION['error_title'] = 'Sesi Tidak Valid';
                $_SESSION['error'] = 'Token keamanan tidak valid. Silakan muat ulang halaman.';
                $this->redirect('admin/anggota');
            }
            $userModel = $this->model('User_model');
            $id = intval($_POST['user_id'] ?? 0);
            $targetUser = $userModel->getAnggotaById($id);
            if (!$targetUser) {
                $_SESSION['error_title'] = 'Anggota Tidak Ditemukan';
                $_SESSION['error'] = 'Data anggota tidak ditemukan.';
                $this->redirect('admin/anggota');
            }
            if ($this->model('Pinjaman_model')->hasActiveOrPendingByUserId($id)) {
                $_SESSION['error_title'] = 'Tidak Dapat Menghapus Anggota';
                $_SESSION['error'] = 'Anggota <b>' . htmlspecialchars($targetUser['nama']) . '</b> masih memiliki pinjaman aktif atau pengajuan pinjaman yang belum diselesaikan.';
                $this->redirect('admin/anggota');
            }

            $saldoWajib = $this->model('Simpanan_model')->getSaldoByJenis($id, 'wajib');
            $saldoSukarela = $this->model('Simpanan_model')->getSaldoByJenis($id, 'sukarela');
            $totalSimpanan = floatval($targetUser['saldo_pokok']) + floatval($saldoWajib) + floatval($saldoSukarela);

            $db = new Database;
            try {
                $db->beginTransaction();
                $userModel->deleteAnggota($id);
                $this->auditLog(
                    'HAPUS_ANGGOTA',
                    'Menutup & menghapus akun anggota ' . $targetUser['nama'] . ' (No. Anggota: ' . ($targetUser['no_anggota'] ?? '-') . ', Total Simpanan Akhir: Rp ' . number_format($totalSimpanan, 0, ',', '.') . ')'
                );
                $db->commit();
                $_SESSION['success'] = 'Akun anggota ' . $targetUser['nama'] . ' berhasil ditutup dan dihapus dari sistem.';
            } catch (Exception $e) {
                $db->rollBack();
                error_log('Hapus anggota error: ' . $e->getMessage());
                $_SESSION['error_title'] = 'Gagal Menghapus';
                $_SESSION['error'] = 'Terjadi kesalahan saat menghapus data anggota.';
            }
            $this->redirect('admin/anggota');
        }

        $data['anggota'] = $this->model('User_model')->getAllAnggotaWithRingkasan();
        $data['simpanan_pokok'] = $this->model('Pengaturan_model')->getSimpananPokok();
        
        $this->view('admin/anggota', $data);
    }

    public function pinjaman() {
        $data = [];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && isset($_POST['pinjaman_id'])) {
            if (!verify_csrf()) {
                $data['error_msg'] = "Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.";
            } else {
                $pinjaman_id = intval($_POST['pinjaman_id']);
                $action = $_POST['action'];

                $db = new Database;
                if ($action === 'approve') {
                    try {
                        $db->beginTransaction();
                        $pinjaman = $this->model('Pinjaman_model')->getPinjamanById($pinjaman_id);
                        if ($pinjaman && $pinjaman['status'] === 'menunggu_persetujuan') {
                            $tenor = !empty($pinjaman['tenor_bulan']) ? intval($pinjaman['tenor_bulan']) : 12;
                            $jatuh_tempo = date('Y-m-d', strtotime("+{$tenor} months"));
                            $this->model('Pinjaman_model')->updateStatusWithJatuhTempo($pinjaman_id, 'belum_lunas', $jatuh_tempo);

                            $pesan = "Pinjaman Anda sebesar Rp " . number_format($pinjaman['total_pinjaman'], 0, ',', '.') . " (Tenor {$tenor} bln) telah disetujui. Jatuh tempo: " . date('d/m/Y', strtotime($jatuh_tempo)) . ".";
                            $this->model('Notifikasi_model')->addNotifikasi($pinjaman['user_id'], $pesan);
                            $this->model('Mutasi_model')->catatMutasi($pinjaman['user_id'], 'keluar', $pinjaman['total_pinjaman'], 'Pencairan Pinjaman #' . $pinjaman_id);
                            $this->auditLog('APPROVE_PINJAMAN', 'Menyetujui pinjaman ID #' . $pinjaman_id . ' (Rp ' . number_format($pinjaman['total_pinjaman'], 0, ',', '.') . ', Tenor: ' . $tenor . ' bln) untuk User ID ' . $pinjaman['user_id']);
                            $db->commit();
                            $data['success_msg'] = "Pinjaman berhasil disetujui. Dana dicairkan dan notifikasi telah dikirim ke anggota.";
                        } else {
                            $db->rollBack();
                            $data['error_msg'] = "Pengajuan pinjaman tidak ditemukan atau sudah diproses sebelumnya.";
                        }
                    } catch (Exception $e) {
                        $db->rollBack();
                        error_log('Approve pinjaman error: ' . $e->getMessage());
                        $data['error_msg'] = "Gagal memproses persetujuan pinjaman. Silakan coba lagi.";
                    }
                } elseif ($action === 'reject') {
                    try {
                        $db->beginTransaction();
                        $pinjaman = $this->model('Pinjaman_model')->getPinjamanById($pinjaman_id);
                        if ($pinjaman && $pinjaman['status'] === 'menunggu_persetujuan') {
                            $alasan = trim(strip_tags((string)($_POST['alasan_tolak'] ?? '')));
                            $this->model('Pinjaman_model')->updateStatus($pinjaman_id, 'ditolak', true);
                            $pesan = "Maaf, pengajuan pinjaman Anda sebesar Rp " . number_format($pinjaman['total_pinjaman'], 0, ',', '.') . " telah ditolak oleh Admin.";
                            if ($alasan !== '') {
                                $pesan .= " Alasan: " . $alasan;
                            }
                            $this->model('Notifikasi_model')->addNotifikasi($pinjaman['user_id'], $pesan);
                            $this->auditLog('REJECT_PINJAMAN', 'Menolak pinjaman ID #' . $pinjaman_id . ' (Rp ' . number_format($pinjaman['total_pinjaman'], 0, ',', '.') . ') untuk User ID ' . $pinjaman['user_id'] . ($alasan !== '' ? ' | Alasan: ' . $alasan : ''));
                            $db->commit();
                            $data['success_msg'] = "Pinjaman berhasil ditolak dan notifikasi telah dikirim ke anggota.";
                        } else {
                            $db->rollBack();
                            $data['error_msg'] = "Pengajuan pinjaman tidak ditemukan atau sudah diproses sebelumnya.";
                        }
                    } catch (Exception $e) {
                        $db->rollBack();
                        error_log('Reject pinjaman error: ' . $e->getMessage());
                        $data['error_msg'] = "Gagal memproses penolakan pinjaman.";
                    }
                }
            }
        }

        $pinjamanModel = $this->model('Pinjaman_model');
        $data['pinjaman'] = $pinjamanModel->getAllWithUsers();
        $data['angsuran_map'] = $pinjamanModel->getAngsuranByPinjamanIds(array_column($data['pinjaman'], 'id'));

        $this->view('admin/pinjaman', $data);
    }

    public function laporan() {
        $data = [];
        $mutasi = $this->model('Mutasi_model')->getAllWithUsers();
        
        $total_masuk = 0;
        $total_keluar = 0;
        foreach($mutasi as $m) {
            if ($m['tipe'] == 'masuk') {
                $total_masuk += $m['jumlah'];
            } else {
                $total_keluar += $m['jumlah'];
            }
        }
        
        $data['mutasi'] = $mutasi;
        $data['total_masuk'] = $total_masuk;
        $data['total_keluar'] = $total_keluar;
        $data['saldo_bersih'] = $total_masuk - $total_keluar;
        $data['chart_data'] = $this->model('Mutasi_model')->getCashflow6Bulan();
        $data['total_kas'] = $this->model('User_model')->getTotalSaldoPokok() + $this->model('Simpanan_model')->getTotalSimpananAll();
        $data['total_piutang'] = $this->model('Pinjaman_model')->getTotalPiutang();

        $this->view('admin/laporan', $data);
    }

    public function transaksi() {
        $data = [];
        $data['anggota'] = $this->model('User_model')->getAllAnggotaWithRingkasan();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf()) {
                $_SESSION['error'] = "Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.";
                $this->redirect('admin/transaksi');
                return;
            }
            $jenis_transaksi = $_POST['jenis_transaksi'] ?? '';
            if (!in_array($jenis_transaksi, ['setor', 'tarik', 'bayar_pinjaman'], true)) {
                $_SESSION['error'] = "Jenis transaksi tidak valid.";
                $this->redirect('admin/transaksi');
                return;
            }
            $user_id = intval($_POST['user_id'] ?? 0);
            $nominal = floatval(preg_replace('/[^0-9]/', '', $_POST['nominal'] ?? ''));

            if ($nominal <= 0) {
                $_SESSION['error'] = "Nominal harus lebih dari 0.";
                $this->redirect('admin/transaksi');
                return;
            }

            $user = $this->model('User_model')->getAnggotaById($user_id);
            if (!$user) {
                $_SESSION['error'] = "Anggota tidak ditemukan.";
                $this->redirect('admin/transaksi');
                return;
            }

            $db = new Database;
            try {
                $db->beginTransaction();

                if ($jenis_transaksi === 'setor') {
                    $jenis_simpanan = $_POST['jenis_simpanan'] ?? '';
                    if (!in_array($jenis_simpanan, ['wajib', 'sukarela'], true)) {
                        throw new Exception("Jenis simpanan tidak valid.");
                    }
                    $this->model('Simpanan_model')->catatSimpanan($user_id, $jenis_simpanan, $nominal);
                    $this->model('Mutasi_model')->catatMutasi($user_id, 'masuk', $nominal, "Setor Tunai Simpanan " . ucfirst($jenis_simpanan));
                    $this->auditLog('SETOR_SIMPANAN', 'Setor Simpanan ' . ucfirst($jenis_simpanan) . ' Rp ' . number_format($nominal,0,',','.') . ' untuk User ID ' . $user_id . ' (' . ($user['nama'] ?? '-') . ')');
                    $_SESSION['success'] = "Berhasil mencatat setoran Simpanan " . ucfirst($jenis_simpanan) . " sebesar Rp " . number_format($nominal, 0, ',', '.');
                    $_SESSION['receipt'] = [
                        'ref' => 'TRX-' . date('YmdHis'),
                        'jenis' => 'Setor Simpanan ' . ucfirst($jenis_simpanan),
                        'nama' => $user['nama'],
                        'no_anggota' => $user['no_anggota'] ?? $user['nik'],
                        'nominal' => $nominal,
                        'waktu' => date('d/m/Y H:i:s') . ' WIB',
                    ];
                
                } elseif ($jenis_transaksi == 'tarik') {
                    $saldo_sukarela = $this->model('Simpanan_model')->getSaldoByJenis($user_id, 'sukarela');
                    if ($saldo_sukarela >= $nominal) {
                        $this->model('Simpanan_model')->catatSimpanan($user_id, 'sukarela', -$nominal);
                        $this->model('Mutasi_model')->catatMutasi($user_id, 'keluar', $nominal, "Tarik Tunai Simpanan Sukarela");
                        $this->auditLog('TARIK_TUNAI', 'Penarikan Tunai Sukarela Rp ' . number_format($nominal,0,',','.') . ' untuk User ID ' . $user_id . ' (' . ($user['nama'] ?? '-') . ')');
                        $_SESSION['success'] = "Berhasil memproses penarikan tunai sebesar Rp " . number_format($nominal, 0, ',', '.');
                        $_SESSION['receipt'] = [
                            'ref' => 'TRX-' . date('YmdHis'),
                            'jenis' => 'Tarik Tunai Simpanan Sukarela',
                            'nama' => $user['nama'],
                            'no_anggota' => $user['no_anggota'] ?? $user['nik'],
                            'nominal' => $nominal,
                            'waktu' => date('d/m/Y H:i:s') . ' WIB',
                        ];
                    } else {
                        throw new Exception("Saldo Simpanan Sukarela tidak mencukupi. (Saldo: Rp " . number_format($saldo_sukarela, 0, ',', '.') . ")");
                    }
                
                } elseif ($jenis_transaksi == 'bayar_pinjaman') {
                    $pinjaman = $this->model('Pinjaman_model')->getLatestByUserId($user_id);
                    if ($pinjaman && $pinjaman['status'] == 'belum_lunas') {
                        $bayar = min($nominal, $pinjaman['sisa_pinjaman']); 
                        $sisa = max(0, $pinjaman['sisa_pinjaman'] - $bayar);
                        $status = $sisa <= 0 ? 'lunas' : 'belum_lunas';
                        
                        $this->model('Pinjaman_model')->bayarCicilan($pinjaman['id'], $sisa, $status);
                        $this->model('Pinjaman_model')->catatAngsuran($pinjaman['id'], $bayar);
                        $this->model('Mutasi_model')->catatMutasi($user_id, 'masuk', $bayar, 'Setor Tunai Pembayaran Cicilan Pinjaman #' . $pinjaman['id']);
                        $this->auditLog('BAYAR_CICILAN', 'Bayar Cicilan Pinjaman #' . $pinjaman['id'] . ' Rp ' . number_format($bayar,0,',','.') . ' untuk User ID ' . $user_id . ' (' . ($user['nama'] ?? '-') . '). Status: ' . $status);
                        
                        if ($status === 'lunas') {
                            $this->model('Notifikasi_model')->addNotifikasi($user_id, 'Selamat! Pinjaman Anda (#' . $pinjaman['id'] . ') telah LUNAS. Terima kasih telah menjadi anggota aktif KASUR.');
                        }
                        $_SESSION['success'] = "Pembayaran pinjaman tunai sebesar Rp " . number_format($bayar, 0, ',', '.') . " berhasil dicatat. Status: <b>" . strtoupper($status) . "</b>";
                        $_SESSION['receipt'] = [
                            'ref' => 'TRX-' . date('YmdHis'),
                            'jenis' => 'Setor Tunai Angsuran Pinjaman #' . $pinjaman['id'],
                            'nama' => $user['nama'],
                            'no_anggota' => $user['no_anggota'] ?? $user['nik'],
                            'nominal' => $bayar,
                            'sisa_tagihan' => $sisa,
                            'status_pinjaman' => strtoupper($status),
                            'waktu' => date('d/m/Y H:i:s') . ' WIB',
                        ];
                    } else {
                        throw new Exception("Anggota ini tidak memiliki pinjaman aktif.");
                    }
                }
                
                $db->commit();
            } catch (Exception $e) {
                $db->rollBack();
                $_SESSION['error'] = $e->getMessage();
            }
            $this->redirect('admin/transaksi');
            return;
        }

        // Ambil 10 transaksi mutasi terbaru untuk riwayat kasir
        $data['mutasi_terbaru'] = $this->model('Mutasi_model')->getAllRecentWithUsers(10);

        $this->view('admin/transaksi', $data);
    }

    /**
     * Backup Database — menghasilkan SQL dump seluruh database
     * Hanya bisa diakses oleh admin yang sudah login
     */
    public function backupDatabase() {
        // Catat ke audit trail
        $this->auditLog('BACKUP_DATABASE', 'Melakukan backup database koperasi ke file SQL');

        $dbName = DB_NAME;
        $host   = DB_HOST;
        $user   = DB_USER;
        $pass   = DB_PASS;
        
        $filename = 'KASUR_Backup_' . date('Ymd_His') . '.sql';

        $db = new Database;
        $tables = $db->rawQuery("SHOW TABLES");
        
        $sql = "-- ============================================================\n";
        $sql .= "-- KASUR (Koperasi Aman Simpanan Untuk Rakyat)\n";
        $sql .= "-- Database Backup — Generated: " . date('d F Y, H:i:s') . " WIB\n";
        $sql .= "-- Database: {$dbName}\n";
        $sql .= "-- ============================================================\n\n";
        $sql .= "SET NAMES utf8mb4;\n";
        $sql .= "SET FOREIGN_KEY_CHECKS = 0;\n\n";

        foreach ($tables as $row) {
            $tableName = array_values($row)[0];

            // CREATE TABLE statement
            $createRes = $db->rawQuery("SHOW CREATE TABLE `{$tableName}`");
            if ($createRes) {
                $createStmt = array_values($createRes[0])[1];
                $sql .= "-- Table: `{$tableName}`\n";
                $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                $sql .= $createStmt . ";\n\n";
            }

            // INSERT data
            $rows = $db->rawQuery("SELECT * FROM `{$tableName}`");
            if (!empty($rows)) {
                $cols = '`' . implode('`, `', array_keys($rows[0])) . '`';
                $sql .= "INSERT INTO `{$tableName}` ({$cols}) VALUES\n";
                $values = [];
                foreach ($rows as $dataRow) {
                    $escaped = array_map(function($v) use ($db) {
                        return $v === null ? 'NULL' : $db->quote($v);
                    }, array_values($dataRow));
                    $values[] = '(' . implode(', ', $escaped) . ')';
                }
                $sql .= implode(",\n", $values) . ";\n\n";
            }
        }
        $sql .= "SET FOREIGN_KEY_CHECKS = 1;\n";

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($sql));
        header('Cache-Control: no-store, no-cache');
        if (ob_get_level() > 0) {
            ob_end_clean();
        }
        echo $sql;
        exit;
    }

    public function exportExcel() {
        // Load XlsxWriter
        require_once APP_ROOT . '/app/core/XlsxWriter.php';

        // Fetch data
        $mutasi = $this->model('Mutasi_model')->getAllWithUsers();
        $total_masuk = 0;
        $total_keluar = 0;
        foreach ($mutasi as $m) {
            if ($m['tipe'] == 'masuk') $total_masuk += $m['jumlah'];
            else                        $total_keluar += $m['jumlah'];
        }
        $saldo_bersih = $total_masuk - $total_keluar;

        $xlsx = new XlsxWriter();

        // ── Define Styles ──────────────────────────────────────────────────────
        $borderAll = ['left'=>'thin','right'=>'thin','top'=>'thin','bottom'=>'thin','diagonal'=>''];

        // Kop / Letterhead styles
        $sKopTitle = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>18,'bold'=>true,'color'=>'1A6B63'],
            'alignment'=>['horizontal'=>'center','vertical'=>'center','wrapText'=>false]]);
        $sKopSub   = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>10,'color'=>'555555'],
            'alignment'=>['horizontal'=>'center','vertical'=>'center']]);
        $sKopLine  = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>9,'color'=>'777777'],
            'alignment'=>['horizontal'=>'center','vertical'=>'center']]);
        $sDateLabel= $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>10,'bold'=>true,'color'=>'374151'],
            'alignment'=>['horizontal'=>'left']]);
        $sDateVal  = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>10,'color'=>'374151'],
            'alignment'=>['horizontal'=>'left']]);

        // Summary card styles
        $sSumLabel = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>9,'bold'=>true,'color'=>'FFFFFF'],
            'fill'=>['patternType'=>'solid','fgColor'=>'1A6B63'],
            'alignment'=>['horizontal'=>'center','vertical'=>'center'],
            'border'=>$borderAll]);
        $sSumMasuk = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>11,'bold'=>true,'color'=>'065F46'],
            'fill'=>['patternType'=>'solid','fgColor'=>'D1FAE5'],
            'alignment'=>['horizontal'=>'center','vertical'=>'center'],
            'border'=>$borderAll]);
        $sSumKeluar= $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>11,'bold'=>true,'color'=>'991B1B'],
            'fill'=>['patternType'=>'solid','fgColor'=>'FEE2E2'],
            'alignment'=>['horizontal'=>'center','vertical'=>'center'],
            'border'=>$borderAll]);
        $sSumSaldo = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>11,'bold'=>true,'color'=>'1E3A5F'],
            'fill'=>['patternType'=>'solid','fgColor'=>'DBEAFE'],
            'alignment'=>['horizontal'=>'center','vertical'=>'center'],
            'border'=>$borderAll]);

        // Table header
        $sHeader   = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>10,'bold'=>true,'color'=>'FFFFFF'],
            'fill'=>['patternType'=>'solid','fgColor'=>'1A6B63'],
            'alignment'=>['horizontal'=>'center','vertical'=>'center','wrapText'=>false],
            'border'=>$borderAll]);

        // Table rows
        $sRowLight = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>10,'color'=>'111827'],
            'fill'=>['patternType'=>'solid','fgColor'=>'FFFFFF'],
            'alignment'=>['vertical'=>'center'],
            'border'=>$borderAll]);
        $sRowGray  = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>10,'color'=>'111827'],
            'fill'=>['patternType'=>'solid','fgColor'=>'F9FAFB'],
            'alignment'=>['vertical'=>'center'],
            'border'=>$borderAll]);

        $sCenter   = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>10,'color'=>'374151'],
            'fill'=>['patternType'=>'solid','fgColor'=>'FFFFFF'],
            'alignment'=>['horizontal'=>'center','vertical'=>'center'],
            'border'=>$borderAll]);
        $sCenterG  = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>10,'color'=>'374151'],
            'fill'=>['patternType'=>'solid','fgColor'=>'F9FAFB'],
            'alignment'=>['horizontal'=>'center','vertical'=>'center'],
            'border'=>$borderAll]);

        $sMasukVal = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>10,'bold'=>true,'color'=>'065F46'],
            'fill'=>['patternType'=>'solid','fgColor'=>'ECFDF5'],
            'alignment'=>['horizontal'=>'right','vertical'=>'center'],
            'border'=>$borderAll,
            'numFmt'=>'#,##0']);
        $sKeluarVal= $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>10,'bold'=>true,'color'=>'991B1B'],
            'fill'=>['patternType'=>'solid','fgColor'=>'FFF1F2'],
            'alignment'=>['horizontal'=>'right','vertical'=>'center'],
            'border'=>$borderAll,
            'numFmt'=>'#,##0']);
        $sMasukValG = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>10,'bold'=>true,'color'=>'065F46'],
            'fill'=>['patternType'=>'solid','fgColor'=>'D1FAE5'],
            'alignment'=>['horizontal'=>'right','vertical'=>'center'],
            'border'=>$borderAll,
            'numFmt'=>'#,##0']);
        $sKeluarValG= $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>10,'bold'=>true,'color'=>'991B1B'],
            'fill'=>['patternType'=>'solid','fgColor'=>'FEE2E2'],
            'alignment'=>['horizontal'=>'right','vertical'=>'center'],
            'border'=>$borderAll,
            'numFmt'=>'#,##0']);

        $sTotalLabel = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>10,'bold'=>true,'color'=>'FFFFFF'],
            'fill'=>['patternType'=>'solid','fgColor'=>'374151'],
            'alignment'=>['horizontal'=>'right','vertical'=>'center'],
            'border'=>$borderAll]);
        $sTotalMasuk = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>10,'bold'=>true,'color'=>'065F46'],
            'fill'=>['patternType'=>'solid','fgColor'=>'065F46'],
            'alignment'=>['horizontal'=>'right','vertical'=>'center'],
            'border'=>$borderAll,
            'numFmt'=>'#,##0']);
        $sTotalKeluar= $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>10,'bold'=>true,'color'=>'FFFFFF'],
            'fill'=>['patternType'=>'solid','fgColor'=>'991B1B'],
            'alignment'=>['horizontal'=>'right','vertical'=>'center'],
            'border'=>$borderAll,
            'numFmt'=>'#,##0']);

        $sBadgeMasuk = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>9,'bold'=>true,'color'=>'065F46'],
            'fill'=>['patternType'=>'solid','fgColor'=>'D1FAE5'],
            'alignment'=>['horizontal'=>'center','vertical'=>'center'],
            'border'=>$borderAll]);
        $sBadgeKeluar= $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>9,'bold'=>true,'color'=>'991B1B'],
            'fill'=>['patternType'=>'solid','fgColor'=>'FEE2E2'],
            'alignment'=>['horizontal'=>'center','vertical'=>'center'],
            'border'=>$borderAll]);
        $sBadgeMasukG= $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>9,'bold'=>true,'color'=>'065F46'],
            'fill'=>['patternType'=>'solid','fgColor'=>'A7F3D0'],
            'alignment'=>['horizontal'=>'center','vertical'=>'center'],
            'border'=>$borderAll]);
        $sBadgeKeluarG=$xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>9,'bold'=>true,'color'=>'991B1B'],
            'fill'=>['patternType'=>'solid','fgColor'=>'FECACA'],
            'alignment'=>['horizontal'=>'center','vertical'=>'center'],
            'border'=>$borderAll]);

        // ── Create Sheet ───────────────────────────────────────────────────────
        $s = $xlsx->addSheet('Laporan Arus Kas');

        // Tambahkan Logo Kasur (path relatif ke APP_ROOT agar aman di semua hosting)
        $logoPath = APP_ROOT . '/assets/images/logokasur.png';
        if (file_exists($logoPath)) {
            // Add image at Row 0, Col 0 (Left side) with width 65px and height 65px
            $xlsx->addImage($s, 0, 0, $logoPath, 65, 65, 10, 5);
            
            // Add image at Row 0, Col 6 (Right side)
            // Column 6 width is 20 (~145px), so we offset it by 70px to align it to the right
            $xlsx->addImage($s, 0, 6, $logoPath, 65, 65, 70, 5);
        }

        // Column widths  (A=0 … F=5)
        $xlsx->setColumnWidth($s, 0, 16);  // No. / ID Transaksi
        $xlsx->setColumnWidth($s, 1, 22);  // Tanggal
        $xlsx->setColumnWidth($s, 2, 28);  // Nama Anggota
        $xlsx->setColumnWidth($s, 3, 10);  // NIK (col D)
        $xlsx->setColumnWidth($s, 4, 38);  // Keterangan
        $xlsx->setColumnWidth($s, 5, 14);  // Status
        $xlsx->setColumnWidth($s, 6, 20);  // Nominal

        // COLS: A B C D E F G  (0-6)

        // ── ROW 0: Logo / Nama Koperasi (merged A1:G1) ────────────────────────
        $xlsx->setRowHeight($s, 0, 80);
        $xlsx->writeCell($s, 0, 0, 'KASUR (Koperasi Aman Simpanan Untuk Rakyat)', $sKopTitle);
        $xlsx->mergeCells($s, 0, 0, 0, 6);

        // ── ROW 1: Separator line ─────────────────────────────────────────────
        $xlsx->setRowHeight($s, 1, 6);
        $sLineXf = $xlsx->addStyle(['fill'=>['patternType'=>'solid','fgColor'=>'1A6B63']]);
        for ($c = 0; $c <= 6; $c++) {
            $xlsx->writeCell($s, 1, $c, '', $sLineXf);
        }

        // ── ROW 2: Judul Laporan ──────────────────────────────────────────────
        $xlsx->setRowHeight($s, 2, 30);
        $sDocTitle = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>14,'bold'=>true,'color'=>'111827'],
            'fill'=>['patternType'=>'solid','fgColor'=>'F0FDFA'],
            'alignment'=>['horizontal'=>'center','vertical'=>'center']]);
        $xlsx->writeCell($s, 2, 0, 'LAPORAN ARUS KAS KOPERASI', $sDocTitle);
        $xlsx->mergeCells($s, 2, 0, 2, 6);

        // ── ROW 3: Sub-judul ──────────────────────────────────────────────────
        $xlsx->setRowHeight($s, 3, 18);
        $xlsx->writeCell($s, 3, 0, 'Rekapitulasi Transaksi Simpan Pinjam Seluruh Anggota', $sKopLine);
        $xlsx->mergeCells($s, 3, 0, 3, 6);

        // ── ROW 4: Tanggal Cetak & Total Rekap (info) ─────────────────────────
        $xlsx->setRowHeight($s, 4, 18);
        $xlsx->writeCell($s, 4, 0, 'Tanggal Cetak :', $sDateLabel);
        $xlsx->writeCell($s, 4, 1, date('d F Y, H:i') . ' WIB', $sDateVal);
        $xlsx->mergeCells($s, 4, 1, 4, 3);
        $xlsx->writeCell($s, 4, 4, 'Total Record :', $sDateLabel);
        $xlsx->writeCell($s, 4, 5, count($mutasi) . ' transaksi', $sDateVal);
        $xlsx->mergeCells($s, 4, 5, 4, 6);

        // ── ROW 5: blank spacer ───────────────────────────────────────────────
        $xlsx->setRowHeight($s, 5, 8);

        // ── ROWS 6-7: Summary Cards ────────────────────────────────────────────
        $xlsx->setRowHeight($s, 6, 18);
        $xlsx->setRowHeight($s, 7, 24);

        // Labels
        $xlsx->writeCell($s, 6, 0, 'TOTAL PEMASUKAN',  $sSumLabel); $xlsx->mergeCells($s, 6, 0, 6, 2);
        $xlsx->writeCell($s, 6, 3, 'TOTAL PENGELUARAN',$sSumLabel); $xlsx->mergeCells($s, 6, 3, 6, 4);
        $xlsx->writeCell($s, 6, 5, 'SALDO BERSIH',     $sSumLabel); $xlsx->mergeCells($s, 6, 5, 6, 6);
        // Values
        $xlsx->writeCell($s, 7, 0, 'Rp ' . number_format($total_masuk,  0, ',', '.'), $sSumMasuk);  $xlsx->mergeCells($s, 7, 0, 7, 2);
        $xlsx->writeCell($s, 7, 3, 'Rp ' . number_format($total_keluar, 0, ',', '.'), $sSumKeluar); $xlsx->mergeCells($s, 7, 3, 7, 4);
        $xlsx->writeCell($s, 7, 5, 'Rp ' . number_format($saldo_bersih, 0, ',', '.'), $sSumSaldo);  $xlsx->mergeCells($s, 7, 5, 7, 6);

        // ── ROW 8: blank spacer ──────────────────────────────────────────────
        $xlsx->setRowHeight($s, 8, 10);

        // ── ROW 9: Table Header ──────────────────────────────────────────────
        $xlsx->setRowHeight($s, 9, 22);
        $headers = ['No.', 'ID Transaksi', 'Tanggal & Waktu', 'Nama Anggota', 'Keterangan / Uraian', 'Status Mutasi', 'Nominal (Rp)'];
        foreach ($headers as $ci => $hdr) {
            $xlsx->writeCell($s, 9, $ci, $hdr, $sHeader);
        }

        // ── DATA ROWS ─────────────────────────────────────────────────────────
        $rowIdx = 10;
        foreach ($mutasi as $no => $m) {
            $isEven   = ($no % 2 === 0);
            $xlsx->setRowHeight($s, $rowIdx, 18);

            $baseRow  = $isEven ? $sRowLight : $sRowGray;
            $baseCenter = $isEven ? $sCenter  : $sCenterG;

            // No.
            $xlsx->writeCell($s, $rowIdx, 0, $no + 1, $baseCenter);
            // ID Transaksi
            $xlsx->writeCell($s, $rowIdx, 1, '#TRX-' . sprintf('%05d', $m['id']), $baseCenter);
            // Tanggal
            $xlsx->writeCell($s, $rowIdx, 2, date('d/m/Y H:i', strtotime($m['tanggal'])), $baseCenter);
            // Nama
            $xlsx->writeCell($s, $rowIdx, 3, $m['nama'], $baseRow);
            // Keterangan
            $xlsx->writeCell($s, $rowIdx, 4, $m['keterangan'], $baseRow);
            // Status
            if ($m['tipe'] === 'masuk') {
                $xlsx->writeCell($s, $rowIdx, 5, '✓ Kredit', $isEven ? $sBadgeMasuk : $sBadgeMasukG);
            } else {
                $xlsx->writeCell($s, $rowIdx, 5, '✗ Debit', $isEven ? $sBadgeKeluar : $sBadgeKeluarG);
            }
            // Nominal
            if ($m['tipe'] === 'masuk') {
                $xlsx->writeCell($s, $rowIdx, 6, (float)$m['jumlah'], $isEven ? $sMasukVal : $sMasukValG, 'n');
            } else {
                $xlsx->writeCell($s, $rowIdx, 6, (float)$m['jumlah'], $isEven ? $sKeluarVal : $sKeluarValG, 'n');
            }

            $rowIdx++;
        }

        // ── TOTAL ROW ─────────────────────────────────────────────────────────
        $xlsx->setRowHeight($s, $rowIdx, 22);
        $xlsx->writeCell($s, $rowIdx, 0, 'TOTAL', $sTotalLabel);
        $xlsx->mergeCells($s, $rowIdx, 0, $rowIdx, 4);
        $xlsx->writeCell($s, $rowIdx, 5, 'SALDO BERSIH', $sTotalLabel);
        $sTotalSaldo = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>11,'bold'=>true,'color'=>'FFFFFF'],
            'fill'=>['patternType'=>'solid','fgColor'=>'1A6B63'],
            'alignment'=>['horizontal'=>'right','vertical'=>'center'],
            'border'=>$borderAll, 'numFmt'=>'#,##0']);
        $xlsx->writeCell($s, $rowIdx, 6, (float)$saldo_bersih, $sTotalSaldo, 'n');

        // ── FOOTER ─────────────────────────────────────────────────────────────
        $rowIdx += 2;
        $xlsx->setRowHeight($s, $rowIdx, 15);
        $sFooter = $xlsx->addStyle(['font'=>['name'=>'Calibri','sz'=>8,'italic'=>true,'color'=>'9CA3AF'],
            'alignment'=>['horizontal'=>'center']]);
        $xlsx->writeCell($s, $rowIdx, 0, 'Dokumen ini dibuat secara otomatis oleh Sistem Informasi KASUR — ' . date('d F Y, H:i') . ' WIB', $sFooter);
        $xlsx->mergeCells($s, $rowIdx, 0, $rowIdx, 6);

        // ── OUTPUT ─────────────────────────────────────────────────────────────
        $filename = 'Laporan_Arus_Kas_KASUR_' . date('Ymd_His') . '.xlsx';
        $xlsx->output($filename);
    }
}
