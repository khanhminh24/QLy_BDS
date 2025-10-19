<?php
require_once __DIR__ . '/../config/database.php';

class TrangThai {
    private $db;
    private $table_name = "trangThai";

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>