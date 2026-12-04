<?php
/**
 * Template Konfigurasi Hosting / Production
 * Salin file ini menjadi `config.local.php` di folder yang sama,
 * lalu isi sesuai kredensial database hosting Anda.
 * File `config.local.php` otomatis diabaikan oleh Git (.gitignore).
 */

// Opsional: isi jika ingin memaksa BASEURL tertentu (tanpa trailing slash)
// define('BASEURL', 'https://koperasi-anda.com');

// Kredensial Database Hosting
define('DB_HOST', 'localhost');
define('DB_USER', 'user_database_hosting');
define('DB_PASS', 'password_database_kuat');
define('DB_NAME', 'nama_database_hosting');
