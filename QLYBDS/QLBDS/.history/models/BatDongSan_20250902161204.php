<?php
require_once __DIR__ . '/../config/database.php';

class BatDongSan {
    private $db;
    private $table_name = "batDongSan";

    public function __construct($db) {
        $this->db = $db;
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT b.*, q.tenQuan, t.tenTrangThai 
                                    FROM batDongSan b 
                                    JOIN quanHuyen q ON b.quanHuyen_id = q.id 
                                    JOIN trangThai t ON b.trangThai_id = t.id 
                                    WHERE b.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table_name . " (
            diaChi, quanHuyen_id, tenChuNha, soDienThoai, dienTich, soTang, matTien, 
            giaThue, hoaHong, thongTin, trangThai_id, cheDoHienThi, nguonHang
        ) VALUES (:diaChi, :quanHuyen_id, :tenChuNha, :soDienThoai, :dienTich, :soTang, :matTien, 
                 :giaThue, :hoaHong, :thongTin, :trangThai_id, :cheDoHienThi, :nguonHang)";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':diaChi', $data['diaChi']);
        $stmt->bindParam(':quanHuyen_id', $data['quanHuyen_id']);
        $stmt->bindParam(':tenChuNha', $data['tenChuNha']);
        $stmt->bindParam(':soDienThoai', $data['soDienThoai']);
        $stmt->bindParam(':dienTich', $data['dienTich']);
        $stmt->bindParam(':soTang', $data['soTang']);
        $stmt->bindParam(':matTien', $data['matTien']);
        $stmt->bindParam(':giaThue', $data['giaThue']);
        $stmt->bindParam(':hoaHong', $data['hoaHong']);
        $stmt->bindParam(':thongTin', $data['thongTin']);
        $stmt->bindParam(':trangThai_id', $data['trangThai_id']);
        $stmt->bindParam(':cheDoHienThi', $data['cheDoHienThi']);
        $stmt->bindParam(':nguonHang', $data['nguonHang']);

        if ($stmt->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }
}
?>