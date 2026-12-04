<?php

class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;

    private static $dbh = null;
    private $stmt;

    public function __construct() {
        $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->dbname . ';charset=utf8mb4';
        $options = [
            PDO::ATTR_PERSISTENT => false,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            if (self::$dbh === null) {
                self::$dbh = new PDO($dsn, $this->user, $this->pass, $options);
            }
        } catch (PDOException $e) {
            // Pada environment lokal dev, buat database otomatis jika belum ada
            if (defined('IS_LOCAL') && IS_LOCAL && strpos($e->getMessage(), '1049') !== false) {
                try {
                    $pdoInit = new PDO('mysql:host=' . $this->host . ';charset=utf8mb4', $this->user, $this->pass, $options);
                    $pdoInit->exec("CREATE DATABASE IF NOT EXISTS `" . str_replace('`', '', $this->dbname) . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
                    self::$dbh = new PDO($dsn, $this->user, $this->pass, $options);
                    return;
                } catch (PDOException $e2) {
                    error_log('Database Init Error: ' . $e2->getMessage());
                }
            } else {
                error_log('Database Connection Error: ' . $e->getMessage());
            }

            http_response_code(503);
            die('Layanan database sedang tidak tersedia. Silakan periksa konfigurasi database atau hubungi administrator.');
        }
    }

    public function query($query) {
        $this->stmt = self::$dbh->prepare($query);
    }

    public function bind($param, $value, $type = null) {
        if (is_null($type)) {
            switch (true) {
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
            }
        }
        $this->stmt->bindValue($param, $value, $type);
    }

    public function execute() {
        return $this->stmt->execute();
    }

    public function resultSet() {
        $this->execute();
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function single() {
        $this->execute();
        return $this->stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function rowCount() {
        return $this->stmt->rowCount();
    }

    public function lastInsertId() {
        return self::$dbh->lastInsertId();
    }

    public function beginTransaction() {
        return self::$dbh->beginTransaction();
    }

    public function commit() {
        return self::$dbh->commit();
    }

    public function rollBack() {
        return self::$dbh->rollBack();
    }

    public function quote($value): string {
        return self::$dbh->quote((string)$value);
    }

    /**
     * Eksekusi raw SQL query tanpa prepared statement (untuk kebutuhan SHOW TABLES, dll.)
     * Hanya untuk penggunaan internal yang aman (tidak dari user input)
     */
    public function rawQuery(string $sql): array {
        $result = self::$dbh->query($sql);
        return $result ? $result->fetchAll(PDO::FETCH_ASSOC) : [];
    }
}
