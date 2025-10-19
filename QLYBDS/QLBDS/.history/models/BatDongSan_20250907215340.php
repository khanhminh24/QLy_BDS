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

    public function getFiltered($filter = [], $page = 1, $perPage = 50) {
        $query = "SELECT b.*, q.tenQuan, t.tenTrangThai 
                  FROM batDongSan b 
                  LEFT JOIN quanHuyen q ON b.quanHuyen_id = q.id 
                  LEFT JOIN trangThai t ON b.trangThai_id = t.id 
                  WHERE 1=1";
        $params = [];

        if (!empty($filter['keyword'])) {
            $query .= " AND b.diaChi LIKE :keyword";
            $params['keyword'] = '%' . $filter['keyword'] . '%';
        }
        if (!empty($filter['staId'])) {
            $query .= " AND b.trangThai_id = :staId";
            $params['staId'] = $filter['staId'];
        }
        if (!empty($filter['districtId'])) {
            $query .= " AND b.quanHuyen_id = :districtId";
            $params['districtId'] = $filter['districtId'];
        }
        if (!empty($filter['ato'])) {
            $query .= " AND b.nguonHang = :ato";
            $params['ato'] = $filter['ato'];
        }
        if (!empty($filter['mina']) && $filter['mina'] > 0) {
            $query .= " AND b.dienTich >= :mina";
            $params['mina'] = $filter['mina'];
        }
        if (!empty($filter['maxa']) && $filter['maxa'] > 0) {
            $query .= " AND b.dienTich <= :maxa";
            $params['maxa'] = $filter['maxa'];
        }
        if (!empty($filter['minp']) && $filter['minp'] > 0) {
            $query .= " AND b.giaThue >= :minp";
            $params['minp'] = $filter['minp'];
        }
        if (!empty($filter['maxp']) && $filter['maxp'] > 0) {
            $query .= " AND b.giaThue <= :maxp";
            $params['maxp'] = $filter['maxp'];
        }
        if (!empty($filter['nfo']) && $filter['nfo'] > 0) {
            $query .= " AND b.soTang >= :nfo";
            $params['nfo'] = $filter['nfo'];
        }
        if (!empty($filter['nfo2']) && $filter['nfo2'] > 0) {
            $query .= " AND b.soTang <= :nfo2";
            $params['nfo2'] = $filter['nfo2'];
        }
        if (!empty($filter['wb']) && $filter['wb'] > 0) {
            $query .= " AND b.matTien >= :wb";
            $params['wb'] = $filter['wb'];
        }
        if (!empty($filter['wb2']) && $filter['wb2'] > 0) {
            $query .= " AND b.matTien <= :wb2";
            $params['wb2'] = $filter['wb2'];
        }

        $query .= " ORDER BY b.ngayTao DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        $total = $stmt->rowCount();

        $query .= " LIMIT :offset, :perPage";
        $stmt = $this->db->prepare($query);
        $params['offset'] = ($page - 1) * $perPage;
        $params['perPage'] = $perPage;
        $stmt->bindParam(':offset', $params['offset'], PDO::PARAM_INT);
        $stmt->bindParam(':perPage', $params['perPage'], PDO::PARAM_INT);
        $stmt->execute($params);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return ['data' => $data, 'total' => $total];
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

    public function update($id, $data) {
        $query = "UPDATE batDongSan SET diaChi = :diaChi, quanHuyen_id = :quanHuyen_id, tenChuNha = :tenChuNha, soDienThoai = :soDienThoai, dienTich = :dienTich, soTang = :soTang, matTien = :matTien, giaThue = :giaThue, hoaHong = :hoaHong, thongTin = :thongTin, trangThai_id = :trangThai_id, cheDoHienThi = :cheDoHienThi, nguonHang = :nguonHang WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM batDongSan WHERE id = :id");
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>