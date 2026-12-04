<?php

class User_model {
    private $table = 'users';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAnggotaById($id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id = :id AND role = "anggota"');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function getAdminById($id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id = :id AND role = "admin"');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function getAnggotaByNikOrNoAnggota($input) {
        // Normalisasi: buang spasi, strip, titik (mis. " 2026-10-09-001 " => "20261009001")
        $clean = preg_replace('/[\s\-\.]/', '', trim((string)$input));
        if ($clean === '') return false;

        $this->db->query('SELECT * FROM ' . $this->table . '
                          WHERE role = "anggota"
                            AND (nik = :nik
                                 OR no_anggota = :no_anggota
                                 OR REPLACE(no_anggota, "-", "") = :no_anggota_clean)
                          LIMIT 1');
        $this->db->bind('nik', $clean);
        $this->db->bind('no_anggota', $clean);
        $this->db->bind('no_anggota_clean', $clean);
        return $this->db->single();
    }

    public function getAdminByUsername($username) {
        $clean = trim((string)$username);
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE nik = :username AND role = "admin"');
        $this->db->bind('username', $clean);
        return $this->db->single();
    }

    public function checkAnggotaExists() {
        $this->db->query('SELECT COUNT(*) as count FROM ' . $this->table . ' WHERE role = "anggota"');
        $row = $this->db->single();
        return $row['count'] > 0;
    }

    public function registerAnggota($nik, $nama, $pin) {
        $this->db->query('INSERT INTO ' . $this->table . ' (nik, no_anggota, nama, pin, role) VALUES (:nik, :no_anggota, :nama, :pin, "anggota")');
        $this->db->bind('nik', $nik);
        $this->db->bind('no_anggota', $nik);
        $this->db->bind('nama', $nama);
        $this->db->bind('pin', $pin);
        return $this->db->execute();
    }

    public function countAnggota() {
        $this->db->query('SELECT COUNT(*) as count FROM ' . $this->table . ' WHERE role = "anggota"');
        return $this->db->single()['count'];
    }

    public function getTotalSaldoPokok() {
        $this->db->query('SELECT COALESCE(SUM(saldo_pokok), 0) as total FROM ' . $this->table . ' WHERE role = "anggota"');
        return $this->db->single()['total'];
    }

    public function getAllAnggota() {
        $this->db->query('SELECT id, no_anggota, nik, nama, saldo_pokok, created_at FROM ' . $this->table . ' WHERE role = "anggota" ORDER BY no_anggota ASC');
        return $this->db->resultSet();
    }

    public function getAllAnggotaWithRingkasan() {
        $this->db->query('
            SELECT u.id, u.no_anggota, u.nik, u.nama, u.saldo_pokok, u.created_at,
                   COALESCE((SELECT SUM(s.jumlah) FROM simpanan s WHERE s.user_id = u.id AND s.jenis = "wajib"), 0) AS saldo_wajib,
                   COALESCE((SELECT SUM(s.jumlah) FROM simpanan s WHERE s.user_id = u.id AND s.jenis = "sukarela"), 0) AS saldo_sukarela,
                   COALESCE((SELECT SUM(p.sisa_pinjaman) FROM pinjaman p WHERE p.user_id = u.id AND p.status = "belum_lunas"), 0) AS sisa_pinjaman,
                   (SELECT p.status FROM pinjaman p WHERE p.user_id = u.id ORDER BY p.id DESC LIMIT 1) AS status_pinjaman
            FROM ' . $this->table . ' u
            WHERE u.role = "anggota"
            ORDER BY u.no_anggota ASC
        ');
        return $this->db->resultSet();
    }

    public function deleteAnggota($id): bool {
        $this->db->query('DELETE FROM ' . $this->table . ' WHERE id = :id AND role = "anggota"');
        $this->db->bind('id', (int)$id, PDO::PARAM_INT);
        $this->db->execute();
        return $this->db->rowCount() > 0;
    }

    public function tambahAnggotaAdmin($nik, $no_anggota, $nama, $pin, $saldo_pokok) {
        $this->db->query('INSERT INTO ' . $this->table . ' (nik, no_anggota, nama, pin, saldo_pokok, role) VALUES (:nik, :no_anggota, :nama, :pin, :saldo_pokok, "anggota")');
        $this->db->bind('nik', $nik);
        $this->db->bind('no_anggota', $no_anggota);
        $this->db->bind('nama', $nama);
        $this->db->bind('pin', $pin);
        $this->db->bind('saldo_pokok', $saldo_pokok);
        return $this->db->execute();
    }

    public function getAnggotaByNik($nik) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE nik = :nik AND role = "anggota"');
        $this->db->bind('nik', $nik);
        return $this->db->single();
    }

    // Cek NIK di seluruh tabel users (semua role) untuk mencegah duplikasi
    public function getUserByNik($nik) {
        $this->db->query('SELECT id, nik, nama, no_anggota, role FROM ' . $this->table . ' WHERE nik = :nik LIMIT 1');
        $this->db->bind('nik', $nik);
        return $this->db->single();
    }

    // Cek apakah Nomor Anggota sudah dipakai
    public function getUserByNoAnggota($no_anggota) {
        $this->db->query('SELECT id, nik, nama, no_anggota FROM ' . $this->table . ' WHERE no_anggota = :no_anggota LIMIT 1');
        $this->db->bind('no_anggota', $no_anggota);
        return $this->db->single();
    }

    public function generateNoAnggota() {
        $prefix = date('Ymd');
        // Cari nomor anggota terakhir pada hari ini
        $this->db->query('SELECT no_anggota FROM ' . $this->table . ' WHERE no_anggota LIKE :prefix ORDER BY no_anggota DESC LIMIT 1');
        $this->db->bind('prefix', $prefix . '%');
        $last = $this->db->single();
        
        if($last) {
            // Karena format YYYYMMDDXXX, 8 karakter pertama adalah tanggal, sisanya adalah urutan
            $last_num = (int)substr($last['no_anggota'], 8);
            $next_num = $last_num + 1;
        } else {
            $next_num = 1;
        }
        
        return $prefix . str_pad($next_num, 3, '0', STR_PAD_LEFT);
    }

    public function updateAnggota($id, $nik, $nama) {
        $this->db->query('UPDATE ' . $this->table . ' SET nik = :nik, nama = :nama WHERE id = :id AND role = "anggota"');
        $this->db->bind('id', $id);
        $this->db->bind('nik', $nik);
        $this->db->bind('nama', $nama);
        return $this->db->execute();
    }

    public function updatePin($id, $hashed_pin, $role = 'anggota') {
        $this->db->query('UPDATE ' . $this->table . ' SET pin = :pin WHERE id = :id AND role = :role');
        $this->db->bind('id', (int)$id, PDO::PARAM_INT);
        $this->db->bind('pin', $hashed_pin);
        $this->db->bind('role', $role);
        return $this->db->execute();
    }
}
