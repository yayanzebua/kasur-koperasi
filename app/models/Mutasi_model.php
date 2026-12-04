<?php

class Mutasi_model {
    private $table = 'mutasi';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getByUserId($user_id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE user_id = :user_id ORDER BY tanggal DESC');
        $this->db->bind('user_id', $user_id);
        return $this->db->resultSet();
    }

    public function catatMutasi($user_id, $tipe, $jumlah, $keterangan) {
        $this->db->query('INSERT INTO ' . $this->table . ' (user_id, tipe, jumlah, keterangan) VALUES (:user_id, :tipe, :jumlah, :keterangan)');
        $this->db->bind('user_id', $user_id);
        $this->db->bind('tipe', $tipe);
        $this->db->bind('jumlah', $jumlah);
        $this->db->bind('keterangan', $keterangan);
        return $this->db->execute();
    }

    public function getAllRecentWithUsers($limit = 5) {
        $this->db->query('SELECT m.*, u.nama FROM ' . $this->table . ' m JOIN users u ON m.user_id = u.id ORDER BY m.tanggal DESC LIMIT :limit');
        $this->db->bind('limit', max(1, (int)$limit), PDO::PARAM_INT);
        return $this->db->resultSet();
    }

    public function getAllWithUsers() {
        $this->db->query('SELECT m.*, u.nama, u.nik FROM ' . $this->table . ' m JOIN users u ON m.user_id = u.id ORDER BY m.tanggal DESC');
        return $this->db->resultSet();
    }

    public function getCashflowSummary(): array {
        $this->db->query('
            SELECT
                COALESCE(SUM(CASE WHEN tipe = "masuk" THEN jumlah ELSE 0 END), 0) AS total_masuk,
                COALESCE(SUM(CASE WHEN tipe = "keluar" THEN jumlah ELSE 0 END), 0) AS total_keluar
            FROM ' . $this->table
        );
        $row = $this->db->single();
        $masuk = (float)($row['total_masuk'] ?? 0);
        $keluar = (float)($row['total_keluar'] ?? 0);
        return [
            'total_masuk'  => $masuk,
            'total_keluar' => $keluar,
            'saldo_bersih' => $masuk - $keluar,
        ];
    }

    public function getCashflow6Bulan() {
        $this->db->query("
            SELECT 
                DATE_FORMAT(tanggal, '%Y-%m') as bulan,
                tipe,
                SUM(jumlah) as total
            FROM {$this->table}
            WHERE tanggal >= DATE_SUB(LAST_DAY(NOW()), INTERVAL 6 MONTH)
            GROUP BY bulan, tipe
            ORDER BY bulan ASC
        ");
        $results = $this->db->resultSet();
        
        $months = [];
        $masuk = [];
        $keluar = [];
        
        // Generate last 6 months list
        for ($i = 5; $i >= 0; $i--) {
            $month = date('Y-m', strtotime("-$i months"));
            $months[$month] = date('M', strtotime("-$i months"));
            $masuk[$month] = 0;
            $keluar[$month] = 0;
        }

        foreach ($results as $r) {
            $m = $r['bulan'];
            if (isset($masuk[$m])) {
                if ($r['tipe'] == 'masuk') {
                    $masuk[$m] = (float)$r['total'];
                } else {
                    $keluar[$m] = (float)$r['total'];
                }
            }
        }

        return [
            'labels' => array_values($months),
            'masuk' => array_values($masuk),
            'keluar' => array_values($keluar)
        ];
    }
}
