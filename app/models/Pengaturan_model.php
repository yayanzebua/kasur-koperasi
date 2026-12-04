<?php

/**
 * Pengaturan Koperasi (key-value).
 * Menyimpan konfigurasi yang ditetapkan AD/ART / RAT, mis. nominal Simpanan Pokok.
 */
class Pengaturan_model {
    private $table = 'pengaturan';
    private $db;
    private static $tableChecked = false;

    // Nilai bawaan bila belum ada di database
    private $defaults = [
        'simpanan_pokok' => ['nilai' => '100000', 'keterangan' => 'Nominal Simpanan Pokok sesuai AD/ART'],
    ];

    public function __construct() {
        $this->db = new Database;
        if (!self::$tableChecked) {
            $this->ensureTable();
            self::$tableChecked = true;
        }
    }

    // Pastikan tabel tersedia (aman dijalankan berulang)
    private function ensureTable() {
        $this->db->query('CREATE TABLE IF NOT EXISTS ' . $this->table . ' (
            kunci VARCHAR(50) NOT NULL PRIMARY KEY,
            nilai VARCHAR(255) NOT NULL,
            keterangan VARCHAR(255) DEFAULT NULL,
            updated_by INT(11) DEFAULT NULL,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci');
        $this->db->execute();

        foreach ($this->defaults as $kunci => $d) {
            $this->db->query('INSERT IGNORE INTO ' . $this->table . ' (kunci, nilai, keterangan) VALUES (:kunci, :nilai, :ket)');
            $this->db->bind('kunci', $kunci);
            $this->db->bind('nilai', $d['nilai']);
            $this->db->bind('ket', $d['keterangan']);
            $this->db->execute();
        }
    }

    public function get($kunci, $default = null) {
        $this->db->query('SELECT nilai FROM ' . $this->table . ' WHERE kunci = :kunci');
        $this->db->bind('kunci', $kunci);
        $row = $this->db->single();
        if ($row) return $row['nilai'];
        return $default ?? ($this->defaults[$kunci]['nilai'] ?? null);
    }

    public function getDetail($kunci) {
        $this->db->query('SELECT p.*, u.nama AS updated_by_nama FROM ' . $this->table . ' p
                          LEFT JOIN users u ON u.id = p.updated_by WHERE p.kunci = :kunci');
        $this->db->bind('kunci', $kunci);
        return $this->db->single();
    }

    public function set($kunci, $nilai, $user_id = null) {
        $this->db->query('INSERT INTO ' . $this->table . ' (kunci, nilai, updated_by) VALUES (:kunci, :nilai, :uid)
                          ON DUPLICATE KEY UPDATE nilai = VALUES(nilai), updated_by = VALUES(updated_by)');
        $this->db->bind('kunci', $kunci);
        $this->db->bind('nilai', (string)$nilai);
        $this->db->bind('uid', $user_id);
        return $this->db->execute();
    }

    public function getSimpananPokok() {
        return (float)$this->get('simpanan_pokok');
    }
}
