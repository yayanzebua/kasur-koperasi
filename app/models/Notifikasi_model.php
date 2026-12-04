<?php

class Notifikasi_model {
    private $table = 'notifikasi';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function addNotifikasi($user_id, $pesan) {
        $this->db->query('INSERT INTO ' . $this->table . ' (user_id, pesan) VALUES (:user_id, :pesan)');
        $this->db->bind('user_id', $user_id);
        $this->db->bind('pesan', $pesan);
        return $this->db->execute();
    }

    public function getNotifikasiByUser($user_id) {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE user_id = :user_id ORDER BY tanggal DESC');
        $this->db->bind('user_id', $user_id);
        return $this->db->resultSet();
    }
    
    public function countUnreadByUser($user_id) {
        $this->db->query('SELECT COUNT(*) as count FROM ' . $this->table . ' WHERE user_id = :user_id AND is_read = 0');
        $this->db->bind('user_id', $user_id);
        return $this->db->single()['count'];
    }

    public function markAsRead($user_id) {
        $this->db->query('UPDATE ' . $this->table . ' SET is_read = 1 WHERE user_id = :user_id');
        $this->db->bind('user_id', $user_id);
        return $this->db->execute();
    }
}
