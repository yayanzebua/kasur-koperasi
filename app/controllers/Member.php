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
        $pengaturan = $this->model('Pengaturan_model');
        $bunga_persen = $pengaturan->getBungaPinjamanPersen();
        $max_pinjaman = $pengaturan->getMaxPinjaman();
        $pinjamanModel = $this->model('Pinjaman_model');

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajukan_pinjaman'])) {
            if (!verify_csrf()) {
                $data['error_msg'] = "Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.";
            } else {
                $pinjaman = $pinjamanModel->getLatestByUserId($user_id);
                if (!$pinjaman || in_array($pinjaman['status'], ['lunas', 'ditolak'], true)) {
                    $nominal = floatval(preg_replace('/[^0-9]/', '', $_POST['nominal_pinjaman'] ?? ''));
                    $tenor = isset($_POST['tenor_bulan']) ? intval($_POST['tenor_bulan']) : 12;
                    if (!in_array($tenor, [3, 6, 12, 18, 24, 36], true)) {
                        $tenor = 12;
                    }
                    if ($nominal < 100000) {
                        $data['error_msg'] = "Minimal pengajuan pinjaman adalah Rp 100.000.";
                    } elseif ($nominal > $max_pinjaman) {
                        $data['error_msg'] = "Maksimal pengajuan pinjaman sesuai AD/ART adalah Rp " . number_format($max_pinjaman, 0, ',', '.') . ".";
                    } else {
                        if ($pinjamanModel->ajukanPinjaman($user_id, $nominal, $tenor, $bunga_persen)) {
                            $totalBunga = round($nominal * ($bunga_persen / 100) * $tenor);
                            $totalTagihan = $nominal + $totalBunga;
                            $data['success_msg'] = "Pengajuan pinjaman pokok Rp " . number_format($nominal, 0, ',', '.') . " (Tenor {$tenor} bln, Jasa {$bunga_persen}%/bln, Total Tagihan Rp " . number_format($totalTagihan, 0, ',', '.') . ") berhasil dikirim dan menunggu persetujuan Pengurus.";
                        } else {
                            $data['error_msg'] = "Gagal mengajukan pinjaman.";
                        }
                    }
                } else {
                    $data['error_msg'] = "Anda masih memiliki pinjaman aktif atau menunggu persetujuan.";
                }
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['batalkan_pinjaman'])) {
            if (!verify_csrf()) {
                $data['error_msg'] = "Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.";
            } else {
                $pinjaman_id = intval($_POST['pinjaman_id'] ?? 0);
                if ($pinjamanModel->cancelPendingByMember($pinjaman_id, $user_id)) {
                    $data['success_msg'] = "Pengajuan pinjaman berhasil dibatalkan.";
                } else {
                    $data['error_msg'] = "Pengajuan tidak dapat dibatalkan (mungkin sudah diproses oleh Pengurus).";
                }
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['jumlah_bayar'])) {
            if (!verify_csrf()) {
                $data['error_msg'] = "Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.";
            } else {
                $pinjaman = $pinjamanModel->getLatestByUserId($user_id);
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

                                $this->model('Simpanan_model')->catatSimpanan($user_id, 'sukarela', -$bayar);
                                $pinjamanModel->bayarCicilan($pinjaman['id'], $sisa, $status);
                                $pinjamanModel->catatAngsuran($pinjaman['id'], $bayar);
                                $this->model('Mutasi_model')->catatMutasi($user_id, 'keluar', $bayar, 'Pembayaran Cicilan Pinjaman #' . $pinjaman['id']);

                                if ($status === 'lunas') {
                                    $this->model('Notifikasi_model')->addNotifikasi($user_id, 'Selamat! Pinjaman Anda (#' . $pinjaman['id'] . ') telah LUNAS. Terima kasih atas ketepatan pembayaran Anda.');
                                }

                                $db->commit();
                                $data['success_msg'] = "Pembayaran Rp " . number_format($bayar, 0, ',', '.') . " berhasil (dipotong dari Simpanan Sukarela)." . ($status === 'lunas' ? ' Pinjaman Anda kini LUNAS!' : '');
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

        $data['pinjaman'] = $pinjamanModel->getLatestByUserId($user_id);
        $data['all_pinjaman'] = $pinjamanModel->getAllByUserId($user_id);
        $data['angsuran_map'] = $pinjamanModel->getAngsuranByPinjamanIds(array_column($data['all_pinjaman'], 'id'));
        $data['saldo_sukarela'] = $this->model('Simpanan_model')->getSaldoByJenis($user_id, 'sukarela');
        $data['bunga_persen'] = $bunga_persen;
        $data['max_pinjaman'] = $max_pinjaman;

        $this->view('member/pinjaman', $data);
    }

    public function riwayat() {
        $user_id = $_SESSION['user_id'];
        $data = [];
        $user = $this->model('User_model')->getAnggotaById($user_id);
        $mutasi = $this->model('Mutasi_model')->getByUserId($user_id);
        $saldo_wajib = $this->model('Simpanan_model')->getSaldoByJenis($user_id, 'wajib');
        $saldo_sukarela = $this->model('Simpanan_model')->getSaldoByJenis($user_id, 'sukarela');

        $total_masuk = 0;
        $total_keluar = 0;
        $total_pencairan = 0;
        foreach ($mutasi as $m) {
            $ket = strtolower((string)$m['keterangan']);
            if ($m['tipe'] === 'masuk') {
                $total_masuk += (float)$m['jumlah'];
            } elseif (strpos($ket, 'pencairan pinjaman') !== false) {
                $total_pencairan += (float)$m['jumlah'];
            } else {
                $total_keluar += (float)$m['jumlah'];
            }
        }

        $data['user'] = $user;
        $data['mutasi'] = $mutasi;
        $data['total_masuk'] = $total_masuk;
        $data['total_keluar'] = $total_keluar;
        $data['total_pencairan'] = $total_pencairan;
        $data['saldo_akhir'] = (float)$user['saldo_pokok'] + (float)$saldo_wajib + (float)$saldo_sukarela;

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
