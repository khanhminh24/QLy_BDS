<?php
require_once __DIR__ . '/../config/database.php';

class HinhAnhBatDongSan {
    private $db;
    private $table_name = "hinhAnhBatDongSan";

    public function __construct($db) {
        $this->db = $db;
    }

    public function getByBatDongSanId($batDongSanId) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE batDongSan_id = :batDongSanId ORDER BY id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':batDongSanId', $batDongSanId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create($batDongSanId, $filePath) {
        $query = "INSERT INTO " . $this->table_name . " (batDongSan_id, image_path) VALUES (:batDongSanId, :imagePath)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':batDongSanId', $batDongSanId, PDO::PARAM_INT);
        $stmt->bindParam(':imagePath', $filePath);
        return $stmt->execute();
    }
}
?>