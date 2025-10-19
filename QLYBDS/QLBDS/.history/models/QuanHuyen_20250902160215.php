<?php
// require_once '../config/database.php';

class QuanHuyen {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM quanHuyen ORDER BY tenQuan");
        return $stmt->fetchAll();
    }
}
?>