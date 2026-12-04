<?php

class Profil extends Controller {

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('auth/index');
        }
    }

    public function index() {
        $user_id = $_SESSION['user_id'];
        $role = $_SESSION['role'] ?? 'anggota';
        $userModel = $this->model('User_model');
        $data = [];

        if ($role === 'admin') {
            $currentUser = $userModel->getAdminById($user_id);
        } else {
            $currentUser = $userModel->getAnggotaById($user_id);
        }

        if (!$currentUser) {
            session_destroy();
            $this->redirect('auth/index');
        }

        // Handle Ubah PIN / Password
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ubah_pin'])) {
            if (!verify_csrf()) {
                $_SESSION['error_title'] = 'Sesi Tidak Valid';
                $_SESSION['error'] = 'Token keamanan tidak valid. Silakan muat ulang halaman dan coba lagi.';
                $this->redirect('profil/index');
            }

            $pin_lama = (string)($_POST['pin_lama'] ?? '');
            $pin_baru = (string)($_POST['pin_baru'] ?? '');
            $pin_konfirmasi = (string)($_POST['pin_konfirmasi'] ?? '');

            if (!password_verify($pin_lama, $currentUser['pin'])) {
                $_SESSION['error_title'] = 'Verifikasi Gagal';
                $_SESSION['error'] = ($role === 'admin')
                    ? 'Password lama yang Anda masukkan salah.'
                    : 'PIN lama yang Anda masukkan salah.';
                $this->redirect('profil/index');
            }

            if ($role === 'admin') {
                if (strlen($pin_baru) < 8) {
                    $_SESSION['error_title'] = 'Password Terlalu Pendek';
                    $_SESSION['error'] = 'Password admin baru harus minimal <b>8 karakter</b>.';
                    $this->redirect('profil/index');
                }
            } else {
                if (!preg_match('/^\d{6}$/', $pin_baru)) {
                    $_SESSION['error_title'] = 'Format PIN Tidak Valid';
                    $_SESSION['error'] = 'PIN anggota baru harus terdiri dari <b>6 digit angka</b>.';
                    $this->redirect('profil/index');
                }
            }

            if ($pin_baru !== $pin_konfirmasi) {
                $_SESSION['error_title'] = 'Konfirmasi Tidak Cocok';
                $_SESSION['error'] = 'Konfirmasi ' . ($role === 'admin' ? 'password' : 'PIN') . ' baru tidak sesuai.';
                $this->redirect('profil/index');
            }

            $hashed = password_hash($pin_baru, PASSWORD_DEFAULT);
            if ($userModel->updatePin($user_id, $hashed, $role)) {
                if ($role === 'admin') {
                    $this->model('AuditLog_model')->catat($user_id, 'UBAH_PASSWORD_ADMIN', 'Admin memperbarui password keamanan akun.');
                }
                $_SESSION['success'] = ($role === 'admin' ? 'Password' : 'PIN') . ' berhasil diperbarui.';
            } else {
                $_SESSION['error_title'] = 'Gagal Memperbarui';
                $_SESSION['error'] = 'Terjadi kesalahan saat menyimpan perubahan.';
            }
            $this->redirect('profil/index');
        }

        // Simpan Pengaturan Koperasi (khusus admin)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_pengaturan'])) {
            if ($role !== 'admin') {
                $this->redirect('profil/index');
            }
            if (!verify_csrf()) {
                $_SESSION['error_title'] = 'Sesi Tidak Valid';
                $_SESSION['error'] = 'Token keamanan tidak valid. Silakan muat ulang halaman dan coba lagi.';
                $this->redirect('profil/index');
            }
            $nominal = (int)preg_replace('/[^0-9]/', '', $_POST['simpanan_pokok'] ?? '');
            if ($nominal < 10000 || $nominal > 100000000) {
                $_SESSION['error_title'] = 'Nominal Tidak Valid';
                $_SESSION['error'] = 'Simpanan Pokok harus antara <b>Rp 10.000</b> dan <b>Rp 100.000.000</b>.';
            } else {
                $this->model('Pengaturan_model')->set('simpanan_pokok', $nominal, $user_id);
                $this->model('AuditLog_model')->catat($user_id, 'UBAH_PENGATURAN', 'Mengubah Simpanan Pokok menjadi Rp ' . number_format($nominal, 0, ',', '.'));
                $_SESSION['success'] = 'Simpanan Pokok berhasil diubah menjadi Rp ' . number_format($nominal, 0, ',', '.') . '. Berlaku untuk anggota baru.';
            }
            $this->redirect('profil/index');
        }

        $data['user'] = $currentUser;
        if ($role === 'admin') {
            $data['pengaturan_pokok'] = $this->model('Pengaturan_model')->getDetail('simpanan_pokok');
        } else {
            $data['unread_notif'] = $this->model('Notifikasi_model')->countUnreadByUser($user_id);
        }

        $this->view('profil/index', $data);
    }
}
