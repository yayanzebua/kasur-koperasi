<?php

class Auth extends Controller {

    private function checkThrottle(string $bucket): ?string {
        $key = 'login_throttle_' . $bucket;
        $info = $_SESSION[$key] ?? ['count' => 0, 'lock_until' => 0];
        if (!empty($info['lock_until']) && time() < $info['lock_until']) {
            $sisa = $info['lock_until'] - time();
            return "Terlalu banyak percobaan login gagal. Silakan tunggu {$sisa} detik sebelum mencoba lagi.";
        }
        if (!empty($info['lock_until']) && time() >= $info['lock_until']) {
            unset($_SESSION[$key]);
        }
        return null;
    }

    private function recordFailure(string $bucket): void {
        $key = 'login_throttle_' . $bucket;
        $info = $_SESSION[$key] ?? ['count' => 0, 'lock_until' => 0];
        $info['count']++;
        if ($info['count'] >= 5) {
            $info['lock_until'] = time() + 120; // Kunci 2 menit
            $info['count'] = 0;
        }
        $_SESSION[$key] = $info;
    }

    private function clearFailures(string $bucket): void {
        unset($_SESSION['login_throttle_' . $bucket]);
    }

    public function index() {
        if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'anggota') {
            $this->redirect('member/dashboard');
        } elseif (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'admin') {
            $this->redirect('admin/dashboard');
        }

        $data = [];
        $userModel = $this->model('User_model');
        $data['is_first_user'] = !$userModel->checkAnggotaExists();
        $data['isTransition'] = isset($_GET['transition']) && $_GET['transition'] === '1';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf()) {
                $data['error'] = "Sesi formulir tidak valid atau kedaluwarsa. Silakan muat ulang halaman.";
            } elseif (isset($_POST['register'])) {
                if (!$data['is_first_user']) {
                    $data['error'] = "Pendaftaran mandiri ditutup. Hubungi Pengurus Koperasi untuk mendaftarkan anggota baru.";
                } else {
                    $nik = preg_replace('/[^A-Za-z0-9\-]/', '', trim($_POST['no_anggota'] ?? ''));
                    $nama = strtoupper(trim(preg_replace('/\s+/', ' ', preg_replace("/[^A-Za-z\s.,'\-]/", '', $_POST['nama_lengkap'] ?? ''))));
                    $pin_raw = (string)($_POST['pin'] ?? '');

                    if ($nik === '' || strlen($nik) < 4) {
                        $data['error'] = "Nomor Anggota / NIK tidak valid!";
                    } elseif ($nama === '') {
                        $data['error'] = "Nama lengkap hanya boleh berisi huruf!";
                    } elseif (!preg_match('/^\d{6}$/', $pin_raw)) {
                        $data['error'] = "PIN harus terdiri dari 6 digit angka!";
                    } elseif ($userModel->getAnggotaByNikOrNoAnggota($nik)) {
                        $data['error'] = "Nomor Anggota sudah terdaftar!";
                    } else {
                        $pin = password_hash($pin_raw, PASSWORD_DEFAULT);
                        if ($userModel->registerAnggota($nik, $nama, $pin)) {
                            $data['success'] = "Registrasi berhasil! Silakan login.";
                            $data['is_first_user'] = false;
                        } else {
                            $data['error'] = "Gagal mendaftar!";
                        }
                    }
                }
            } else {
                $lockMsg = $this->checkThrottle('member');
                if ($lockMsg !== null) {
                    $data['error'] = $lockMsg;
                } else {
                    $input_id = trim((string)($_POST['no_anggota'] ?? ''));
                    $pin = (string)($_POST['pin'] ?? '');

                    $user = $userModel->getAnggotaByNikOrNoAnggota($input_id);

                    if ($user && password_verify($pin, $user['pin'])) {
                        $this->clearFailures('member');
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['role'] = 'anggota';
                        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                        $this->redirect('member/dashboard?login=success');
                    } else {
                        $this->recordFailure('member');
                        $data['error'] = "Nomor Anggota / NIK atau PIN Salah!";
                    }
                }
            }
        }

        $this->view('auth/login', $data);
    }

    public function adminLogin() {
        if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'admin') {
            $this->redirect('admin/dashboard');
        }

        $data = [];
        $data['isTransition'] = isset($_GET['transition']) && $_GET['transition'] === '1';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verify_csrf()) {
                $data['error'] = "Sesi formulir tidak valid atau kedaluwarsa. Silakan muat ulang halaman.";
            } else {
                $lockMsg = $this->checkThrottle('admin');
                if ($lockMsg !== null) {
                    $data['error'] = $lockMsg;
                } else {
                    $username = trim((string)($_POST['username'] ?? ''));
                    $pin = (string)($_POST['pin'] ?? '');

                    $admin = $this->model('User_model')->getAdminByUsername($username);

                    if ($admin && password_verify($pin, $admin['pin'])) {
                        $this->clearFailures('admin');
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = $admin['id'];
                        $_SESSION['role'] = 'admin';
                        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                        $this->redirect('admin/dashboard?login=success');
                    } else {
                        $this->recordFailure('admin');
                        $data['error'] = "Username atau Password Salah!";
                    }
                }
            }
        }

        $this->view('auth/admin_login', $data);
    }

    public function logout() {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
        $this->redirect('auth/index?logout=success');
    }
}
