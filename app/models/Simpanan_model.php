<?php

class Simpanan_model {
    private $table = 'simpanan';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getSaldoByJenis($user_id, $jenis) {
        $this->db->query('SELECT SUM(jumlah) as total FROM ' . $this->table . ' WHERE user_id = :user_id AND jenis = :jenis');
        $this->db->bind('user_id', $user_id);
        $this->db->bind('jenis', $jenis);
        $row = $this->db->single();
        return $row['total'] ?: 0;
    }

    public function getHistoryByUserId($user_id, $limit = 10) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE user_id = :user_id ORDER BY tanggal DESC LIMIT :limit');
        $this->db->bind('user_id', $user_id);
        $this->db->bind('limit', max(1, (int)$limit), PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    public function getTotalSimpananAll() {
        $this->db->query('SELECT COALESCE(SUM(jumlah), 0) as total FROM ' . $this->table);
        return $this->db->single()['total'];
    }

    public function catatSimpanan($user_id, $jenis, $jumlah) {
        $this->db->query('INSERT INTO ' . $this->table . ' (user_id, jenis, jumlah) VALUES (:user_id, :jenis, :jumlah)');
        $this->db->bind('user_id', $user_id);
        $this->db->bind('jenis', $jenis);
        $this->db->bind('jumlah', $jumlah);
        return $this->db->execute();
    }
}
