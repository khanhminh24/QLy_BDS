<?php
// require_once '../config/database.php';

class TrangThai {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM trangThai");
        return $stmt->fetchAll();
    }
}
?>