<?php
// require_once '../config/database.php';

class BatDongSan {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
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
        $stmt = $this->db->prepare("INSERT INTO batDongSan (
            diaChi, quanHuyen_id, tenChuNha, soDienThoai, dienTich, soTang, matTien, 
            giaThue, hoaHong, thongTin, trangThai_id, cheDoHienThi, nguonHang
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['diaChi'], $data['quanHuyen_id'], $data['tenChuNha'], $data['soDienThoai'],
            $data['dienTich'], $data['soTang'], $data['matTien'], $data['giaThue'], 
            $data['hoaHong'], $data['thongTin'], $data['trangThai_id'], $data['cheDoHienThi'], 
            'Admin'
        ]);
    }
}
?>