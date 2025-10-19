<?php
// require_once '../config/database.php';

class HinhAnhBatDongSan {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getByBatDongSanId($batDongSanId) {
        $stmt = $this->db->prepare("SELECT * FROM hinhAnhBatDongSan WHERE batDongSan_id = ?");
        $stmt->execute([$batDongSanId]);
        return $stmt->fetchAll();
    }

    public function create($batDongSanId, $imagePath) {
        $stmt = $this->db->prepare("INSERT INTO hinhAnhBatDongSan (batDongSan_id, image_path) VALUES (?, ?)");
        return $stmt->execute([$batDongSanId, $imagePath]);
    }
}
?>