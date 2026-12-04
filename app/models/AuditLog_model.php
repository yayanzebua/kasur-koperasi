<?php

/**
 * AuditLog_model - Model untuk sistem pencatatan aktivitas admin (Audit Trail)
 * Setiap aksi penting (tambah, edit, hapus, approve) dicatat ke tabel audit_logs
 */
class AuditLog_model {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    /**
     * Catat satu baris log aktivitas
     * @param int    $user_id    - ID user yang melakukan aksi
     * @param string $aksi       - Kode singkat aksi (e.g., "APPROVE_PINJAMAN", "DELETE_ANGGOTA")
     * @param string $deskripsi  - Narasi detail aksi yang dilakukan
     */
    public function catat(int $user_id, string $aksi, string $deskripsi): bool {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $this->db->query('INSERT INTO audit_logs (user_id, aksi, deskripsi, ip_address) VALUES (:user_id, :aksi, :deskripsi, :ip)');
        $this->db->bind('user_id', $user_id);
        $this->db->bind('aksi', $aksi);
        $this->db->bind('deskripsi', $deskripsi);
        $this->db->bind('ip', $ip);
        return $this->db->execute();
    }

    /**
     * Ambil semua log, join dengan nama user, diurutkan terbaru
     * @param int $limit - Batas jumlah log yang diambil
     */
    public function getAll(int $limit = 100): array {
        $this->db->query(
            'SELECT al.*, u.nama, u.no_anggota, u.role 
             FROM audit_logs al 
             LEFT JOIN users u ON al.user_id = u.id 
             ORDER BY al.created_at DESC 
             LIMIT :limit'
        );
        $this->db->bind('limit', $limit);
        return $this->db->resultSet() ?: [];
    }

    /**
     * Ambil log untuk user tertentu
     */
    public function getByUserId(int $user_id, int $limit = 50): array {
        $this->db->query(
            'SELECT * FROM audit_logs WHERE user_id = :user_id ORDER BY created_at DESC LIMIT :limit'
        );
        $this->db->bind('user_id', $user_id);
        $this->db->bind('limit', $limit);
        return $this->db->resultSet() ?: [];
    }
}
