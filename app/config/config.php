<?php

// Path root aplikasi (independen terhadap OS & lokasi folder hosting)
if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__, 2));
}

// Zona waktu standar Indonesia (WIB)
date_default_timezone_set('Asia/Jakarta');

// Deteksi lingkungan lokal vs production
$httpHost = $_SERVER['HTTP_HOST'] ?? 'localhost';
$hostOnly = strtolower(explode(':', $httpHost)[0]);
$isLocal  = in_array($hostOnly, ['localhost', '127.0.0.1', '::1'], true);
if (!defined('IS_LOCAL')) {
    define('IS_LOCAL', $isLocal);
}

// Pengaturan error reporting (sembunyikan detail error di server hosting/production)
if (IS_LOCAL) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
}

// Muat konfigurasi lokal/hosting jika tersedia (tidak di-commit ke GitHub)
$localConfig = __DIR__ . '/config.local.php';
if (file_exists($localConfig)) {
    require_once $localConfig;
}

// Deteksi BASEURL secara otomatis jika belum didefinisikan di config.local.php
if (!defined('BASEURL')) {
    $isHttps = (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443) ||
        (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https')
    );
    $scheme = $isHttps ? 'https' : 'http';
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $scriptDir = rtrim($scriptDir, '/');
    if ($scriptDir === '.' || $scriptDir === '/') {
        $scriptDir = '';
    }
    define('BASEURL', $scheme . '://' . $httpHost . $scriptDir);
}

// Konstanta Database (mendukung environment variable maupun config.local.php)
if (!defined('DB_HOST')) define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
if (!defined('DB_USER')) define('DB_USER', getenv('DB_USER') ?: 'root');
if (!defined('DB_PASS')) define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
if (!defined('DB_NAME')) define('DB_NAME', getenv('DB_NAME') ?: 'kasur-db');
