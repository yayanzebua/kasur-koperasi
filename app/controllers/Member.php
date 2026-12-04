<?php

class Member extends Controller {

    public function __construct() {
        if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'anggota') {
            $this->redirect('auth/index');
        }

        // Cek apakah user masih ada di database
        $user = $this->model('User_model')->getAnggotaById($_SESSION['user_id']);
        if (!$user) {
            session_destroy();
            $this->redirect('auth/index');
        }
    }

    public function view($view, $data = []) {
        if (isset($_SESSION['user_id'])) {
            if (!isset($data['user'])) {
                $data['user'] = $this->model('User_model')->getAnggotaById($_SESSION['user_id']);
            }
            $data['unread_notif'] = $this->model('Notifikasi_model')->countUnreadByUser($_SESSION['user_id']);
        }
        parent::view($view, $data);
    }

    public function dashboard() {
        $user_id = $_SESSION['user_id'];
        $data = [];
        $data['user'] = $this->model('User_model')->getAnggotaById($user_id);

        $saldo_wajib = $this->model('Simpanan_model')->getSaldoByJenis($user_id, 'wajib');
        $saldo_sukarela = $this->model('Simpanan_model')->getSaldoByJenis($user_id, 'sukarela');
        $data['total_saldo'] = $data['user']['saldo_pokok'] + $saldo_wajib + $saldo_sukarela;

        $pinjaman = $this->model('Pinjaman_model')->getLatestByUserId($user_id);
        $data['sisa_pinjaman'] = ($pinjaman && $pinjaman['status'] == 'belum_lunas') ? $pinjaman['sisa_pinjaman'] : 0;

        $data['mutasi'] = $this->model('Mutasi_model')->getByUserId($user_id);

        $this->view('member/dashboard', $data);
    }

    public function simpanan() {
        $user_id = $_SESSION['user_id'];
        $data = [];
        $data['user'] = $this->model('User_model')->getAnggotaById($user_id);
        $data['saldo_pokok'] = $data['user']['saldo_pokok'];
        $data['saldo_wajib'] = $this->model('Simpanan_model')->getSaldoByJenis($user_id, 'wajib');
        $data['saldo_sukarela'] = $this->model('Simpanan_model')->getSaldoByJenis($user_id, 'sukarela');
        $data['history'] = $this->model('Simpanan_model')->getHistoryByUserId($user_id, 10);

        $this->view('member/simpanan', $data);
    }

    public function pinjaman() {
        $user_id = $_SESSION['user_id'];
        $data = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajukan_pinjaman'])) {
            if (!verify_csrf()) {
                $data['error_msg'] = "Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.";
            } else {
                $pinjaman = $this->model('Pinjaman_model')->getLatestByUserId($user_id);
                if (!$pinjaman || in_array($pinjaman['status'], ['lunas', 'ditolak'], true)) {
                    $nominal = floatval(preg_replace('/[^0-9]/', '', $_POST['nominal_pinjaman'] ?? ''));
                    $tenor = isset($_POST['tenor_bulan']) ? intval($_POST['tenor_bulan']) : 12;
                    if (!in_array($tenor, [3, 6, 12, 18, 24, 36], true)) {
                        $tenor = 12;
                    }
                    if ($nominal >= 100000) {
                        if ($this->model('Pinjaman_model')->ajukanPinjaman($user_id, $nominal, $tenor)) {
                            $data['success_msg'] = "Pengajuan pinjaman sebesar Rp " . number_format($nominal, 0, ',', '.') . " (Tenor: {$tenor} Bulan) berhasil dikirim dan menunggu persetujuan Admin.";
                        } else {
                            $data['error_msg'] = "Gagal mengajukan pinjaman.";
                        }
                    } else {
                        $data['error_msg'] = "Minimal pengajuan pinjaman adalah Rp 100.000";
                    }
                } else {
                    $data['error_msg'] = "Anda masih memiliki pinjaman aktif atau menunggu persetujuan.";
                }
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['jumlah_bayar'])) {
            if (!verify_csrf()) {
                $data['error_msg'] = "Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.";
            } else {
                $pinjaman = $this->model('Pinjaman_model')->getLatestByUserId($user_id);
                $bayar = floatval(preg_replace('/[^0-9]/', '', $_POST['jumlah_bayar'] ?? ''));
                if ($pinjaman && $pinjaman['status'] == 'belum_lunas') {
                    $minBayar = min(10000, floatval($pinjaman['sisa_pinjaman']));
                    if ($bayar < $minBayar) {
                        $data['error_msg'] = "Minimal pembayaran cicilan adalah Rp " . number_format($minBayar, 0, ',', '.') . ".";
                    } else {
                        $bayar = min($bayar, floatval($pinjaman['sisa_pinjaman']));
                        $saldo_sukarela = $this->model('Simpanan_model')->getSaldoByJenis($user_id, 'sukarela');
                        if ($saldo_sukarela >= $bayar) {
                            $sisa = $pinjaman['sisa_pinjaman'] - $bayar;
                            $status = $sisa <= 0 ? 'lunas' : 'belum_lunas';
                            $sisa = max(0, $sisa);

                            $db = new Database;
                            try {
                                $db->beginTransaction();

                                // Potong saldo sukarela anggota
                                $this->model('Simpanan_model')->catatSimpanan($user_id, 'sukarela', -$bayar);
                                $this->model('Pinjaman_model')->bayarCicilan($pinjaman['id'], $sisa, $status);
                                $this->model('Pinjaman_model')->catatAngsuran($pinjaman['id'], $bayar);
                                $this->model('Mutasi_model')->catatMutasi($user_id, 'keluar', $bayar, 'Pembayaran Cicilan Pinjaman #' . $pinjaman['id']);

                                $db->commit();
                                $data['success_msg'] = "Pembayaran Rp " . number_format($bayar, 0, ',', '.') . " berhasil (dipotong dari Simpanan Sukarela).";
                            } catch (Exception $e) {
                                $db->rollBack();
                                error_log('Member payment error: ' . $e->getMessage());
                                $data['error_msg'] = "Terjadi kesalahan sistem saat memproses pembayaran.";
                            }
                        } else {
                            $data['error_msg'] = "Saldo Simpanan Sukarela tidak cukup (Saldo: Rp " . number_format($saldo_sukarela, 0, ',', '.') . ").";
                        }
                    }
                }
            }
        }

        $data['pinjaman'] = $this->model('Pinjaman_model')->getLatestByUserId($user_id);
        $data['all_pinjaman'] = $this->model('Pinjaman_model')->getAllByUserId($user_id);

        $this->view('member/pinjaman', $data);
    }

    public function riwayat() {
        $user_id = $_SESSION['user_id'];
        $data = [];
        $data['user'] = $this->model('User_model')->getAnggotaById($user_id);
        $data['mutasi'] = $this->model('Mutasi_model')->getByUserId($user_id);

        $total_masuk = 0;
        $total_keluar = 0;
        foreach ($data['mutasi'] as $m) {
            if ($m['tipe'] === 'masuk') $total_masuk += $m['jumlah'];
            else $total_keluar += $m['jumlah'];
        }
        $data['total_masuk'] = $total_masuk;
        $data['total_keluar'] = $total_keluar;
        $data['saldo_akhir'] = $total_masuk - $total_keluar;

        $this->view('member/riwayat', $data);
    }

    /**
     * Cetak Rekening Koran — unduh mutasi pribadi sebagai PDF
     */
    public function rekeningKoran() {
        $this->riwayat();
    }

    public function profil() {
        $this->redirect('profil/index');
    }

    public function notifikasi() {
        $user_id = $_SESSION['user_id'];
        $data = [];

        $data['user'] = $this->model('User_model')->getAnggotaById($user_id);
        $data['notifikasi'] = $this->model('Notifikasi_model')->getNotifikasiByUser($user_id);

        // Tandai sudah dibaca
        $this->model('Notifikasi_model')->markAsRead($user_id);

        $this->view('member/notifikasi', $data);
    }
}
