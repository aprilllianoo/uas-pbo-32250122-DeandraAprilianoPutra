<?php
class Database {
    protected $connection;

    public function __construct() {
        $this->connection = new mysqli("localhost", "root", "", "db_laundry");
        if ($this->connection->connect_error) {
            die("Koneksi gagal: " . $this->connection->connect_error);
        }
    }

    // Ubah protected menjadi public
    public function query($sql) {
        $result = $this->connection->query($sql);
        if (!$result) {
            die("Query Error: " . $this->connection->error);
        }
        return $result;
    }

    // Ubah protected menjadi public
    public function escape($data) {
        return $this->connection->real_escape_string($data);
    }

    public function getConnection() {
        return $this->connection;
    }
}
?>