<div align="center">

<img src="assets/images/logokasur.png" alt="Logo KASUR" width="130" />

# KASUR — Sistem Informasi Koperasi Simpan Pinjam

**Koperasi Aman Simpanan Untuk Rakyat**

Aplikasi web manajemen koperasi simpan pinjam modern berbasis **PHP Custom MVC** dan **MySQL** — dirancang dengan fokus pada keamanan transaksi, audit trail, pelaporan keuangan instan, serta tampilan antarmuka yang bersih dan responsif di desktop maupun mobile.

<p>
  <img src="https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.0+" />
  <img src="https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" />
  <img src="https://img.shields.io/badge/Architecture-Custom%20MVC-0D9488?style=for-the-badge" alt="Custom MVC" />
  <img src="https://img.shields.io/badge/UI-Mobile%20Responsive-10B981?style=for-the-badge" alt="Mobile Responsive" />
  <img src="https://img.shields.io/badge/Security-CSRF%20%2B%20Bcrypt%20%2B%20PDO-0F172A?style=for-the-badge" alt="Security Hardened" />
</p>

<p>
  <a href="#-tentang-sistem">Tentang</a> •
  <a href="#-preview-tampilan">Preview Tampilan</a> •
  <a href="#-akun-demo">Akun Demo</a> •
  <a href="#-fitur-unggulan">Fitur Unggulan</a> •
  <a href="#-keamanan-sistem">Keamanan</a> •
  <a href="#-instalasi-lokal">Instalasi</a> •
  <a href="#-deploy-ke-hosting">Deploy Hosting</a>
</p>

</div>

---

## 📌 Tentang Sistem

**KASUR** dibangun untuk mendigitalisasi operasional koperasi simpan pinjam secara menyeluruh tanpa ketergantungan framework berat maupun Composer. Sistem memisahkan secara tegas **Portal Anggota** dan **Portal Pengurus (Admin)**, lengkap dengan pencatatan mutasi otomatis, simulasi angsuran, ekspor laporan Excel (`.xlsx`) native bergambar kop surat, cetak Rekening Koran PDF, serta **Audit Trail** untuk setiap tindakan administratif.

---

## 📸 Preview Tampilan

### 🔐 Halaman Otentikasi (Login Anggota & Pengurus)
<table>
  <tr>
    <td align="center" width="50%">
      <img src="docs/screenshots/login-anggota.png" alt="Login Anggota KASUR" />
      <br /><sub><b>Portal Login Anggota</b> — Tema Teal + Animasi Interaktif</sub>
    </td>
    <td align="center" width="50%">
      <img src="docs/screenshots/login-admin.png" alt="Login Pengurus KASUR" />
      <br /><sub><b>Portal Login Pengurus (Admin)</b> — Tema Emerald</sub>
    </td>
  </tr>
</table>

### 📊 Dashboard Pengurus & Portal Anggota
<p align="center">
  <img src="docs/screenshots/admin-dashboard.png" alt="Dashboard Admin KASUR" width="100%" />
  <br /><sub><b>Dashboard Pengurus (Admin)</b> — KPI Real-Time, Grafik Arus Kas 6 Bulan, Aktivitas Terbaru & Aksi Cepat</sub>
</p>

<table>
  <tr>
    <td align="center" width="72%" valign="top">
      <img src="docs/screenshots/member-dashboard.png" alt="Dashboard Anggota Desktop" />
      <br /><sub><b>Dashboard Anggota (Desktop)</b> — Ringkasan Simpanan, Tagihan & Mutasi</sub>
    </td>
    <td align="center" width="28%" valign="top">
      <img src="docs/screenshots/mobile-dashboard.png" alt="Dashboard Anggota Mobile" />
      <br /><sub><b>Tampilan Mobile (390px)</b> — Responsif & Nyaman</sub>
    </td>
  </tr>
</table>

---

## 🧪 Akun Demo

Setelah mengimpor [`database/kasur-db.sql`](database/kasur-db.sql), Anda dapat langsung mencoba seluruh fitur sistem menggunakan akun demo berikut:

| Peran | URL Akses | Username / No. Anggota | Password / PIN | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| **Admin / Pengurus** | `/auth/adminLogin` | `kasuradmin2026` | `kasur2026` | Akses penuh manajemen anggota, kasir, persetujuan pinjaman, laporan, backup SQL & pengaturan AD/ART. |
| **Anggota (Nasabah)** | `/auth/index` | `20261204001` *(atau NIK `3201000000000001`)* | `123456` | Sudah memiliki data awal Simpanan Pokok, Wajib, Sukarela, mutasi, serta notifikasi demo. |

> [!WARNING]
> **Keamanan Produksi:** Jika Anda meng-hosting aplikasi ini untuk penggunaan nyata, **segera ganti password admin default** melalui menu **Profil Admin -> Keamanan Akun** dan hapus akun demo anggota bila tidak diperlukan.

---

## ✨ Fitur Unggulan

<table>
<tr>
<td width="50%" valign="top">

### 🛡️ Portal Pengurus (Admin)
- **Dashboard Analitik Real-Time**: Ringkasan anggota aktif, total aset kas simpanan, total piutang beredar, grafik arus kas 6 bulan terakhir, komposisi aset, peringatan pinjaman jatuh tempo, dan log aktivitas admin.
- **Manajemen Anggota**: Pendaftaran anggota dengan auto-generate Nomor Anggota (`YYYYMMDDXXX`), validasi NIK 16 digit unik, kartu detail anggota interaktif (rincian simpanan & pinjaman), edit data, reset PIN, serta penutupan/hapus akun anggota yang aman (terblokir jika masih ada pinjaman aktif).
- **Transaksi Kasir Terpadu**: Proses Setor Simpanan (Wajib/Sukarela), Tarik Tunai Sukarela, dan Setor Angsuran Pinjaman dalam satu transaksi database (`PDO Transaction`), dilengkapi info saldo & sisa pinjaman anggota real-time serta **Cetak Struk Bukti Transaksi**.
- **Manajemen Pinjaman**: Persetujuan/penolakan pengajuan pinjaman (dengan alasan penolakan ke notifikasi anggota), badge pengajuan baru di sidebar, perhitungan otomatis tanggal jatuh tempo, dan riwayat angsuran per pinjaman.
- **Laporan Arus Kas & Ekspor**: Filter berdasarkan rentang tanggal & jenis mutasi (masuk/keluar), grafik interaktif, unduh **PDF**, dan ekspor **Excel (`.xlsx`)** berformat lengkap dengan kop & logo koperasi.
- **Pengaturan AD/ART & Backup**: Pengaturan dinamis nominal Simpanan Pokok, Jasa/Bunga Pinjaman (`%`/bulan), dan Plafon Maksimal Pinjaman, serta fitur **Backup Database (`.sql`)** langsung dari dashboard.

</td>
<td width="50%" valign="top">

### 👤 Portal Anggota (Nasabah)
- **Beranda Anggota**: Informasi cepat total saldo simpanan, sisa tagihan pinjaman berjalan, dan riwayat aktivitas mutasi terakhir.
- **Rincian Simpanan**: Pemantauan terpisah antara **Simpanan Pokok**, **Simpanan Wajib**, dan **Simpanan Sukarela** beserta riwayat setoran terbaru.
- **Pengajuan & Pembayaran Pinjaman**:
  - Simulasi cicilan real-time lengkap dengan rincian Pokok, Jasa Koperasi (`%`/bulan), Total Tagihan, dan Plafon Maksimal sesuai AD/ART.
  - Pembayaran cicilan langsung memotong saldo **Simpanan Sukarela** secara atomik (dengan info saldo langsung di form).
  - Fitur **Batalkan Pengajuan** selama status masih menunggu persetujuan, indikator jatuh tempo, dan **Riwayat Angsuran** per pinjaman.
- **Riwayat Mutasi, Struk, & Rekening Koran**: Ringkasan saldo simpanan aktual, preview **Bukti / Struk Mutasi**, serta tombol **Download Rekening Koran (PDF)** siap cetak.
- **Notifikasi & Keamanan Akun**: Notifikasi otomatis saat registrasi, persetujuan/penolakan pinjaman, atau pelunasan, serta fitur ubah PIN 6 digit mandiri.

</td>
</tr>
</table>

---

## 🔐 Keamanan Sistem

Sistem telah melalui *security hardening* untuk lingkungan produksi:

| Lapisan Keamanan | Implementasi |
| :--- | :--- |
| **Database & SQL Injection** | 100% menggunakan **PDO Prepared Statements** (`ATTR_EMULATE_PREPARES = false`) termasuk binding parameter `LIMIT` bertipe integer. |
| **Autentikasi & Password** | Hashing PIN/password menggunakan `password_hash()` (**Bcrypt**) dan `password_verify()`. |
| **Proteksi CSRF** | Token acak `random_bytes(32)` terverifikasi dengan `hash_equals()` pada seluruh form `POST` (login, transaksi, pinjaman, anggota, profil, pengaturan). |
| **Session Hardening** | `session_regenerate_id(true)` setelah login, `use_strict_mode`, cookie `HttpOnly`, `SameSite=Lax`, dan `Secure` otomatis saat HTTPS aktif. |
| **Brute-Force Throttle** | Pembatasan 5 kali percobaan login gagal dengan *cooldown* otomatis. |
| **Proteksi XSS** | Output escaping (`htmlspecialchars` / `escapeHtml`) pada render HTML dan modal dialog dinamis. |
| **Akses Direktori & File** | Proteksi `.htaccess` memblokir akses HTTP langsung ke folder `app/`, `database/`, `.git`, `.env`, file `.sql`, `.log`, dan menambahkan header keamanan (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`). |

---

## 🛠️ Arsitektur & Tech Stack

| Komponen | Teknologi / Library |
| :--- | :--- |
| **Backend** | PHP 8.0+ (Arsitektur Custom MVC tanpa Composer) |
| **Database** | MySQL / MariaDB (`InnoDB`, Foreign Key Cascade) |
| **Excel Export Engine** | `XlsxWriter` (Native PHP `ZipArchive` + OpenXML + Embedded Logo) |
| **Visualisasi Data** | `Chart.js` (Line Area Cashflow & Doughnut Asset Composition) |
| **Tabel & Filter** | `Simple-DataTables` + `Flatpickr` (Range Datepicker Lokal `id`) |
| **PDF Generator** | `html2pdf.js` (Rekening Koran & Laporan Arus Kas) |
| **UI, Ikon & Animasi** | Custom Responsive CSS, `Boxicons`, `Bootstrap Icons`, `Outfit` Font, `SweetAlert2`, `Lottie Player` |

---

## 📂 Struktur Direktori

```text
kasur/
├── app/
│   ├── config/
│   │   ├── config.php            # Auto-detect BASEURL, timezone WIB, & loader env/local config
│   │   └── config.example.php    # Template konfigurasi database untuk hosting
│   ├── controllers/              # Auth, Admin, Member, Profil
│   ├── core/                     # App (Router), Controller, Database (PDO), XlsxWriter
│   ├── helpers/                  # Helper format tanggal, gaya mutasi, CSRF, & escaping
│   ├── models/                   # User, Simpanan, Pinjaman, Mutasi, Notifikasi, Pengaturan, AuditLog
│   ├── views/                    # Tampilan Auth, Admin, Member, dan Profil
│   ├── .htaccess                 # Blokir akses HTTP langsung ke app/
│   └── init.php                  # Bootstrap aplikasi
├── assets/
│   ├── css/style.css             # Stylesheet utama & responsive breakpoints
│   ├── images/                   # Logo, background, dan avatar default
│   ├── js/                       # Lottie player & preloaded animation data
│   └── vendor/                   # Aset lokal offline-ready (Font, Icons, Chart.js, Swal2, dll.)
├── database/
│   ├── .htaccess                 # Blokir akses HTTP langsung ke database/
│   └── kasur-db.sql              # Schema lengkap 8 tabel + seed awal
├── .gitignore                    # Mengabaikan config.local.php, .env, & file backup
├── .htaccess                     # Front-controller rewrite & security headers
├── index.php                     # Entry point & session initialization
└── README.md
```

---

## 💻 Instalasi Lokal (XAMPP / Laragon)

### Prasyarat
- PHP `>= 8.0` dengan ekstensi **`pdo_mysql`** dan **`zip`** aktif
- MySQL `>= 5.7` atau MariaDB `>= 10.4`
- Apache dengan **`mod_rewrite`** aktif

### Langkah Instalasi
1. **Clone repository** ke direktori web server (misalnya `C:\xampp\htdocs\kasur`):
   ```bash
   git clone https://github.com/yayanzebua/kasur-koperasi.git kasur
   cd kasur
   ```
2. **Import Database**:
   - Buka **phpMyAdmin** (`http://localhost/phpmyadmin`).
   - Buat database baru bernama `kasur-db`.
   - Import file [`database/kasur-db.sql`](database/kasur-db.sql).
3. **Jalankan Aplikasi**:
   - Akses `http://localhost/kasur` melalui browser.
   - `BASEURL` dan koneksi lokal (`127.0.0.1`, user `root`, tanpa password) sudah otomatis terkonfigurasi.

---

## 🚀 Deploy ke Hosting (cPanel / Shared Hosting / VPS)

1. **Upload File Proyek** ke direktori `public_html/` (atau subdomain/subfolder target).
2. **Buat Database & Import Schema**:
   - Buat database MySQL dan user database melalui panel hosting Anda, lalu berikan hak akses `ALL PRIVILEGES`.
   - Import [`database/kasur-db.sql`](database/kasur-db.sql) lewat phpMyAdmin hosting.
3. **Konfigurasi Kredensial Hosting**:
   - Salin `app/config/config.example.php` menjadi **`app/config/config.local.php`**.
   - Sesuaikan kredensial database hosting Anda:
     ```php
     <?php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'user_db_hosting');
     define('DB_PASS', 'password_db_kuat');
     define('DB_NAME', 'nama_db_hosting');
     ```
   - `BASEURL` akan terdeteksi otomatis sesuai domain & protokol HTTPS Anda.
4. **Checklist Keamanan Pasca-Deploy**:
   - Login ke `/auth/adminLogin` menggunakan akun seed awal (`kasuradmin2026` / `kasur2026`).
   - Buka menu **Profil Admin** lalu **segera ganti password default** dengan password yang kuat.
   - Pastikan sertifikat **SSL / HTTPS** aktif pada domain Anda.

---

<div align="center">

Dikembangkan dengan dedikasi oleh **Yayan Zebua**

&copy; 2026 KASUR — Koperasi Aman Simpanan Untuk Rakyat

</div>
