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

    public function getImages($bdsId) {
    $sql = "SELECT id, image_path FROM hinhanhbatdongsan WHERE batDongSan_id = :bdsId";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':bdsId', (int)$bdsId, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getImageById($imageId) {
    $sql = "SELECT id, image_path FROM hinhAnhBatDongSan WHERE id = :imageId";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':imageId', (int)$imageId, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

public function addImage($bdsId, $imagePath) {
    $sql = "INSERT INTO hinhAnhBatDongSan (batDongSan_id, image_path) VALUES (:bdsId, :imagePath)";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':bdsId', (int)$bdsId, PDO::PARAM_INT);
    $stmt->bindValue(':imagePath', $imagePath, PDO::PARAM_STR);
    return $stmt->execute();
}

public function deleteImage($imageId) {
    $sql = "DELETE FROM hinhAnhBatDongSan WHERE id = :imageId";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':imageId', (int)$imageId, PDO::PARAM_INT);
    return $stmt->execute();
}

public function getFiltered($filter = [], $page = 1, $perPage = 50) {
    try {
        // Chuẩn hóa các tham số
        $page = max(1, (int)$page); // Đảm bảo page là số nguyên >= 1
        $perPage = max(1, (int)$perPage); // Đảm bảo perPage là số nguyên >= 1
        $offset = ($page - 1) * $perPage;

        // Xây dựng câu truy vấn cơ bản
        $sql = "SELECT bds.*, qh.tenQuan, tt.tenTrangThai
                FROM batDongSan bds
                LEFT JOIN quanHuyen qh ON bds.quanHuyen_id = qh.id
                LEFT JOIN trangThai tt ON bds.trangThai_id = tt.id
                WHERE 1=1";
        $params = [];

        // Xử lý các bộ lọc
        if (!empty($filter['keyword'])) {
            $sql .= " AND (bds.diaChi LIKE :keyword1 OR bds.tenChuNha LIKE :keyword2 OR bds.soDienThoai LIKE :keyword3)";
            $params[':keyword1'] = '%' . $filter['keyword'] . '%';
            $params[':keyword2'] = '%' . $filter['keyword'] . '%';
            $params[':keyword3'] = '%' . $filter['keyword'] . '%';
        }
        if (!empty($filter['staId']) && is_numeric($filter['staId'])) {
            $sql .= " AND bds.trangThai_id = :staId";
            $params[':staId'] = (int)$filter['staId'];
        }
        if (!empty($filter['districtId']) && is_numeric($filter['districtId'])) {
            $sql .= " AND bds.quanHuyen_id = :districtId";
            $params[':districtId'] = (int)$filter['districtId'];
        }
        if (!empty($filter['mina']) && is_numeric($filter['mina'])) {
            $sql .= " AND bds.dienTich >= :mina";
            $params[':mina'] = (float)$filter['mina'];
        }
        if (!empty($filter['maxa']) && is_numeric($filter['maxa'])) {
            $sql .= " AND bds.dienTich <= :maxa";
            $params[':maxa'] = (float)$filter['maxa'];
        }
        if (!empty($filter['minp']) && is_numeric($filter['minp'])) {
            $sql .= " AND bds.giaThue >= :minp";
            $params[':minp'] = (float)$filter['minp'];
        }
        if (!empty($filter['maxp']) && is_numeric($filter['maxp'])) {
            $sql .= " AND bds.giaThue <= :maxp";
            $params[':maxp'] = (float)$filter['maxp'];
        }
        if (!empty($filter['nfo']) && is_numeric($filter['nfo'])) {
            $sql .= " AND bds.soTang >= :nfo";
            $params[':nfo'] = (int)$filter['nfo'];
        }
        if (!empty($filter['nfo2']) && is_numeric($filter['nfo2'])) {
            $sql .= " AND bds.soTang <= :nfo2";
            $params[':nfo2'] = (int)$filter['nfo2'];
        }
        if (!empty($filter['wb']) && is_numeric($filter['wb'])) {
            $sql .= " AND bds.matTien >= :wb";
            $params[':wb'] = (float)$filter['wb'];
        }
        if (!empty($filter['wb2']) && is_numeric($filter['wb2'])) {
            $sql .= " AND bds.matTien <= :wb2";
            $params[':wb2'] = (float)$filter['wb2'];
        }
        if (!empty($filter['ato'])) {
            $sql .= " AND bds.nguonHang = :ato";
            $params[':ato'] = $filter['ato'];
        }

        // Đếm tổng số bản ghi
        $countSql = "SELECT COUNT(*) 
                     FROM batDongSan bds
                     LEFT JOIN quanHuyen qh ON bds.quanHuyen_id = qh.id
                     LEFT JOIN trangThai tt ON bds.trangThai_id = tt.id
                     WHERE 1=1";
        $countParams = [];

        // Sao chép các điều kiện lọc cho countSql
        if (!empty($filter['keyword'])) {
            $countSql .= " AND (bds.diaChi LIKE :c_keyword1 OR bds.tenChuNha LIKE :c_keyword2 OR bds.soDienThoai LIKE :c_keyword3)";
            $countParams[':c_keyword1'] = '%' . $filter['keyword'] . '%';
            $countParams[':c_keyword2'] = '%' . $filter['keyword'] . '%';
            $countParams[':c_keyword3'] = '%' . $filter['keyword'] . '%';
        }
        if (!empty($filter['staId']) && is_numeric($filter['staId'])) {
            $countSql .= " AND bds.trangThai_id = :c_staId";
            $countParams[':c_staId'] = (int)$filter['staId'];
        }
        if (!empty($filter['districtId']) && is_numeric($filter['districtId'])) {
            $countSql .= " AND bds.quanHuyen_id = :c_districtId";
            $countParams[':c_districtId'] = (int)$filter['districtId'];
        }
        if (!empty($filter['mina']) && is_numeric($filter['mina'])) {
            $countSql .= " AND bds.dienTich >= :c_mina";
            $countParams[':c_mina'] = (float)$filter['mina'];
        }
        if (!empty($filter['maxa']) && is_numeric($filter['maxa'])) {
            $countSql .= " AND bds.dienTich <= :c_maxa";
            $countParams[':c_maxa'] = (float)$filter['maxa'];
        }
        if (!empty($filter['minp']) && is_numeric($filter['minp'])) {
            $countSql .= " AND bds.giaThue >= :c_minp";
            $countParams[':c_minp'] = (float)$filter['minp'];
        }
        if (!empty($filter['maxp']) && is_numeric($filter['maxp'])) {
            $countSql .= " AND bds.giaThue <= :c_maxp";
            $countParams[':c_maxp'] = (float)$filter['maxp'];
        }
        if (!empty($filter['nfo']) && is_numeric($filter['nfo'])) {
            $countSql .= " AND bds.soTang >= :c_nfo";
            $countParams[':c_nfo'] = (int)$filter['nfo'];
        }
        if (!empty($filter['nfo2']) && is_numeric($filter['nfo2'])) {
            $countSql .= " AND bds.soTang <= :c_nfo2";
            $countParams[':c_nfo2'] = (int)$filter['nfo2'];
        }
        if (!empty($filter['wb']) && is_numeric($filter['wb'])) {
            $countSql .= " AND bds.matTien >= :c_wb";
            $countParams[':c_wb'] = (float)$filter['wb'];
        }
        if (!empty($filter['wb2']) && is_numeric($filter['wb2'])) {
            $countSql .= " AND bds.matTien <= :c_wb2";
            $countParams[':c_wb2'] = (float)$filter['wb2'];
        }
        if (!empty($filter['ato'])) {
            $countSql .= " AND bds.nguonHang = :c_ato";
            $countParams[':c_ato'] = $filter['ato'];
        }

        // Thực thi truy vấn đếm
        $countStmt = $this->db->prepare($countSql);
        foreach ($countParams as $key => $value) {
            $countStmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $countStmt->execute();
        $total = (int)$countStmt->fetchColumn();

        // Thêm phân trang
        $sql .= " ORDER BY bds.ngayTao DESC LIMIT :perPage OFFSET :offset";
        $params[':perPage'] = (int)$perPage;
        $params[':offset'] = (int)$offset;

        // Chuẩn bị và thực thi truy vấn chính
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'data' => $data,
            'total' => $total
        ];
    } catch (PDOException $e) {
        error_log("SQL Error in getFiltered: " . $e->getMessage() . "\nSQL: " . $sql . "\nParams: " . json_encode($params));
        throw $e; // Ném lại lỗi để debug
    }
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
    $sql = "UPDATE batDongSan SET 
            diaChi = :diaChi,
            quanHuyen_id = :quanHuyen_id,
            tenChuNha = :tenChuNha,
            soDienThoai = :soDienThoai,
            dienTich = :dienTich,
            soTang = :soTang,
            matTien = :matTien,
            giaThue = :giaThue,
            hoaHong = :hoaHong,
            thongTin = :thongTin,
            trangThai_id = :trangThai_id,
            cheDoHienThi = :cheDoHienThi,
            capNhat = :capNhat
            WHERE id = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
    $stmt->bindValue(':diaChi', $data['diaChi'], PDO::PARAM_STR);
    $stmt->bindValue(':quanHuyen_id', (int)$data['quanHuyen_id'], PDO::PARAM_INT);
    $stmt->bindValue(':tenChuNha', $data['tenChuNha'] ?: null, PDO::PARAM_STR);
    $stmt->bindValue(':soDienThoai', $data['soDienThoai'] ?: null, PDO::PARAM_STR);
    $stmt->bindValue(':dienTich', (float)$data['dienTich'], PDO::PARAM_STR);
    $stmt->bindValue(':soTang', (int)$data['soTang'], PDO::PARAM_INT);
    $stmt->bindValue(':matTien', (float)$data['matTien'], PDO::PARAM_STR);
    $stmt->bindValue(':giaThue', (float)$data['giaThue'], PDO::PARAM_STR);
    $stmt->bindValue(':hoaHong', $data['hoaHong'] ? (float)$data['hoaHong'] : null, PDO::PARAM_STR);
    $stmt->bindValue(':thongTin', $data['thongTin'] ?: null, PDO::PARAM_STR);
    $stmt->bindValue(':trangThai_id', (int)$data['trangThai_id'], PDO::PARAM_INT);
    $stmt->bindValue(':cheDoHienThi', $data['cheDoHienThi'], PDO::PARAM_STR);
    $stmt->bindValue(':capNhat', $data['capNhat'], PDO::PARAM_STR);
    return $stmt->execute();
}

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM batDongSan WHERE id = :id");
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>