<?php

class Pinjaman_model {
    private $table = 'pinjaman';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getLatestByUserId($user_id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE user_id = :user_id ORDER BY id DESC LIMIT 1');
        $this->db->bind('user_id', (int)$user_id, PDO::PARAM_INT);
        return $this->db->single();
    }

    public function getPinjamanById($id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE id = :id');
        $this->db->bind('id', (int)$id, PDO::PARAM_INT);
        return $this->db->single();
    }

    public function getAllByUserId($user_id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE user_id = :user_id ORDER BY tanggal DESC, id DESC');
        $this->db->bind('user_id', (int)$user_id, PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    public function ajukanPinjaman($user_id, $pokok_nominal, $tenor_bulan = 12, $bunga_persen = 0.0) {
        $tenor_bulan = max(1, intval($tenor_bulan));
        $bunga_persen = max(0.0, floatval($bunga_persen));
        $total_bunga = round($pokok_nominal * ($bunga_persen / 100) * $tenor_bulan);
        $total_tagihan = $pokok_nominal + $total_bunga;

        $this->db->query('INSERT INTO ' . $this->table . ' (user_id, total_pinjaman, sisa_pinjaman, tenor_bulan, bunga_persen, status)
                          VALUES (:user_id, :pokok, :sisa, :tenor, :bunga, "menunggu_persetujuan")');
        $this->db->bind('user_id', (int)$user_id, PDO::PARAM_INT);
        $this->db->bind('pokok', $pokok_nominal);
        $this->db->bind('sisa', $total_tagihan);
        $this->db->bind('tenor', $tenor_bulan, PDO::PARAM_INT);
        $this->db->bind('bunga', $bunga_persen);
        return $this->db->execute();
    }

    public function cancelPendingByMember($id, $user_id): bool {
        $this->db->query('DELETE FROM ' . $this->table . ' WHERE id = :id AND user_id = :user_id AND status = "menunggu_persetujuan"');
        $this->db->bind('id', (int)$id, PDO::PARAM_INT);
        $this->db->bind('user_id', (int)$user_id, PDO::PARAM_INT);
        $this->db->execute();
        return $this->db->rowCount() > 0;
    }

    public function bayarCicilan($id, $sisa, $status) {
        $this->db->query('UPDATE ' . $this->table . ' SET sisa_pinjaman = :sisa, status = :status WHERE id = :id');
        $this->db->bind('sisa', $sisa);
        $this->db->bind('status', $status);
        $this->db->bind('id', (int)$id, PDO::PARAM_INT);
        return $this->db->execute();
    }

    public function catatAngsuran($pinjaman_id, $bayar) {
        $this->db->query('INSERT INTO angsuran (pinjaman_id, jumlah_bayar) VALUES (:pinjaman_id, :bayar)');
        $this->db->bind('pinjaman_id', (int)$pinjaman_id, PDO::PARAM_INT);
        $this->db->bind('bayar', $bayar);
        return $this->db->execute();
    }

    public function getAngsuranByPinjamanIds(array $pinjamanIds): array {
        $ids = array_values(array_filter(array_map('intval', $pinjamanIds), fn($v) => $v > 0));
        if (empty($ids)) return [];
        $placeholders = implode(',', $ids);
        $rows = $this->db->rawQuery("SELECT * FROM angsuran WHERE pinjaman_id IN ($placeholders) ORDER BY tanggal DESC, id DESC");
        $grouped = [];
        foreach ($rows as $row) {
            $grouped[(int)$row['pinjaman_id']][] = $row;
        }
        return $grouped;
    }

    /** Total piutang aktif yang benar-benar belum lunas (bukan yang menunggu atau ditolak) */
    public function getTotalPiutang() {
        $this->db->query('SELECT COALESCE(SUM(sisa_pinjaman), 0) as total FROM ' . $this->table . ' WHERE status = "belum_lunas"');
        return $this->db->single()['total'];
    }

    public function countPending(): int {
        $this->db->query('SELECT COUNT(*) as total FROM ' . $this->table . ' WHERE status = "menunggu_persetujuan"');
        return (int)($this->db->single()['total'] ?? 0);
    }

    public function hasActiveOrPendingByUserId($user_id): bool {
        $this->db->query('SELECT COUNT(*) as total FROM ' . $this->table . ' WHERE user_id = :user_id AND status IN ("belum_lunas", "menunggu_persetujuan")');
        $this->db->bind('user_id', (int)$user_id, PDO::PARAM_INT);
        return ((int)($this->db->single()['total'] ?? 0)) > 0;
    }

    public function getAllWithUsers() {
        $this->db->query('SELECT p.*, u.nama, u.nik, u.no_anggota FROM ' . $this->table . ' p JOIN users u ON p.user_id = u.id ORDER BY CASE WHEN p.status = "menunggu_persetujuan" THEN 0 ELSE 1 END ASC, p.tanggal DESC');
        return $this->db->resultSet();
    }

    public function updateStatus($id, $status, $resetSisa = false) {
        if ($resetSisa) {
            $this->db->query('UPDATE ' . $this->table . ' SET status = :status, sisa_pinjaman = 0 WHERE id = :id');
        } else {
            $this->db->query('UPDATE ' . $this->table . ' SET status = :status WHERE id = :id');
        }
        $this->db->bind('status', $status);
        $this->db->bind('id', (int)$id, PDO::PARAM_INT);
        return $this->db->execute();
    }

    /** Update status + set tanggal jatuh tempo sekaligus */
    public function updateStatusWithJatuhTempo($id, $status, $jatuh_tempo) {
        $this->db->query('UPDATE ' . $this->table . ' SET status = :status, tanggal_jatuh_tempo = :jatuh_tempo WHERE id = :id');
        $this->db->bind('status', $status);
        $this->db->bind('jatuh_tempo', $jatuh_tempo);
        $this->db->bind('id', (int)$id, PDO::PARAM_INT);
        return $this->db->execute();
    }

    /**
     * Ambil pinjaman yang sudah atau akan jatuh tempo dalam 30 hari ke depan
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
