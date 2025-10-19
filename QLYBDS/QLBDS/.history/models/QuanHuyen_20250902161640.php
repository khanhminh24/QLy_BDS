<?php
require_once __DIR__ . '/../config/database.php';

class QuanHuyen {
    private $db;
    private $table_name = "quanHuyen";

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY tenQuan";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>