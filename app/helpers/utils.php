<?php

if (!function_exists('e')) {
    function e($str): string {
        return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string {
        return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('verify_csrf')) {
    function verify_csrf(?string $token = null): bool {
        $submitted = $token ?? ($_POST['csrf_token'] ?? '');
        $stored = $_SESSION['csrf_token'] ?? '';
        if ($stored === '' || !is_string($submitted) || $submitted === '') {
            return false;
        }
        return hash_equals($stored, $submitted);
    }
}

if (!function_exists('tebakJenisKelamin')) {
    function tebakJenisKelamin($nama) {
        $nama = strtolower(trim((string)$nama));
        $pola_perempuan = ['siti', 'sri', 'nur', 'ayu', 'putri', 'dewi', 'indah', 'sari', 'wati', 'ani', 'ria', 'yanti', 'tina', 'nina', 'dian', 'rini', 'eka', 'dwi', 'tri', 'ratna', 'susanti', 'kusuma', 'lestari', 'astuti', 'rahayu', 'wahyuni', 'fitria', 'nita', 'lia', 'maya'];
        foreach ($pola_perempuan as $pola) {
            if (strpos($nama, $pola) !== false) {
                return 'perempuan';
            }
        }
        return 'laki-laki';
    }
}

if (!function_exists('getMutasiStyle')) {
    function getMutasiStyle($keterangan, $tipe) {
        $ket = strtolower((string)$keterangan);
        if (strpos($ket, 'cicilan') !== false || strpos($ket, 'pinjaman') !== false || strpos($ket, 'angsuran') !== false) {
            if ($tipe == 'masuk') {
                return ['bg' => '#ecfdf5', 'color' => '#059669', 'icon' => 'bx-credit-card'];
            }
            return ['bg' => '#fff1f2', 'color' => '#e11d48', 'icon' => 'bx-credit-card-front'];
        }
        if (strpos($ket, 'pokok') !== false) {
            return ['bg' => '#e0e7ff', 'color' => '#4f46e5', 'icon' => 'bx-wallet'];
        } elseif (strpos($ket, 'wajib') !== false) {
            return ['bg' => '#dcfce7', 'color' => '#16a34a', 'icon' => 'bx-coin-stack'];
        } elseif (strpos($ket, 'sukarela') !== false) {
            return ['bg' => '#fef9c3', 'color' => '#ca8a04', 'icon' => 'bx-gift'];
        } elseif ($tipe == 'kredit' || strpos(strtolower((string)$tipe), 'masuk') !== false) {
            return ['bg' => '#ecfdf5', 'color' => '#059669', 'icon' => 'bx-down-arrow-circle'];
        } elseif ($tipe == 'debit' || strpos(strtolower((string)$tipe), 'keluar') !== false) {
            return ['bg' => '#fee2e2', 'color' => '#dc2626', 'icon' => 'bx-up-arrow-circle'];
        }
        return ['bg' => '#f3f4f6', 'color' => '#6b7280', 'icon' => 'bx-money'];
    }
}

if (!function_exists('formatTglIndo')) {
    function formatTglIndo($dateStr, $withTime = false) {
        if (!$dateStr) return '-';
        $time = strtotime($dateStr);
        if (!$time) return $dateStr;
        $bulanIndo = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];
        $d = date('d', $time);
        $m = (int)date('n', $time);
        $y = date('Y', $time);
        $hasil = $d . ' ' . ($bulanIndo[$m] ?? date('M', $time)) . ' ' . $y;
        if ($withTime) {
            $hasil .= ' ' . date('H:i:s', $time);
        }
        return $hasil;
    }
}
