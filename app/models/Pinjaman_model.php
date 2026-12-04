<?php

class Pinjaman_model {
    private $table = 'pinjaman';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getLatestByUserId($user_id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE user_id = :user_id ORDER BY id DESC LIMIT 1');
        $this->db->bind('user_id', $user_id);
        return $this->db->single();
    }

    public function getPinjamanById($id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id = :id');
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function getAllByUserId($user_id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE user_id = :user_id ORDER BY tanggal DESC');
        $this->db->bind('user_id', $user_id);
        return $this->db->resultSet();
    }

    public function ajukanPinjaman($user_id, $nominal, $tenor_bulan = 12) {
        $tenor_bulan = max(1, intval($tenor_bulan));
        $this->db->query('INSERT INTO ' . $this->table . ' (user_id, total_pinjaman, sisa_pinjaman, tenor_bulan, status) VALUES (:user_id, :nominal, :sisa, :tenor, "menunggu_persetujuan")');
        $this->db->bind('user_id', $user_id);
        $this->db->bind('nominal', $nominal);
        $this->db->bind('sisa', $nominal);
        $this->db->bind('tenor', $tenor_bulan);
        return $this->db->execute();
    }

    public function bayarCicilan($id, $sisa, $status) {
        $this->db->query('UPDATE ' . $this->table . ' SET sisa_pinjaman = :sisa, status = :status WHERE id = :id');
        $this->db->bind('sisa', $sisa);
        $this->db->bind('status', $status);
        $this->db->bind('id', $id);
        return $this->db->execute();
    }

    public function catatAngsuran($pinjaman_id, $bayar) {
        $this->db->query('INSERT INTO angsuran (pinjaman_id, jumlah_bayar) VALUES (:pinjaman_id, :bayar)');
        $this->db->bind('pinjaman_id', $pinjaman_id);
        $this->db->bind('bayar', $bayar);
        return $this->db->execute();
    }

    public function getTotalPiutang() {
        $this->db->query('SELECT COALESCE(SUM(sisa_pinjaman), 0) as total FROM ' . $this->table);
        return $this->db->single()['total'];
    }

    public function getAllWithUsers() {
        $this->db->query('SELECT p.*, u.nama, u.nik FROM ' . $this->table . ' p JOIN users u ON p.user_id = u.id ORDER BY CASE WHEN p.status = "menunggu_persetujuan" THEN 0 ELSE 1 END ASC, p.tanggal DESC');
        return $this->db->resultSet();
    }

    public function updateStatus($id, $status) {
        $this->db->query('UPDATE ' . $this->table . ' SET status = :status WHERE id = :id');
        $this->db->bind('status', $status);
        $this->db->bind('id', $id);
        return $this->db->execute();
    }

    /** Update status + set tanggal jatuh tempo sekaligus */
    public function updateStatusWithJatuhTempo($id, $status, $jatuh_tempo) {
        $this->db->query('UPDATE ' . $this->table . ' SET status = :status, tanggal_jatuh_tempo = :jatuh_tempo WHERE id = :id');
        $this->db->bind('status', $status);
        $this->db->bind('jatuh_tempo', $jatuh_tempo);
        $this->db->bind('id', $id);
        return $this->db->execute();
    }

    /**
     * Ambil pinjaman yang sudah atau akan jatuh tempo dalam 30 hari ke depan
     * beserta data anggotanya (nama, no_anggota)
     */
    public function getPinjamanJatuhTempo(): array {
        $this->db->query(
            'SELECT p.*, u.nama, u.no_anggota,
                    DATEDIFF(p.tanggal_jatuh_tempo, CURDATE()) AS sisa_hari
             FROM ' . $this->table . ' p
             JOIN users u ON p.user_id = u.id
             WHERE p.status = "belum_lunas"
               AND p.tanggal_jatuh_tempo IS NOT NULL
               AND p.tanggal_jatuh_tempo <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
             ORDER BY p.tanggal_jatuh_tempo ASC
             LIMIT 20'
        );
        return $this->db->resultSet() ?: [];
    }
}
