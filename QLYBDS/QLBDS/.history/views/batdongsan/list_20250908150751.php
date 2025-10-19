<?php
// Khởi động session nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Các biến đã được truyền từ BatDongSanController::list
// $filter, $page, $properties, $total, $totalPages, $quanHuyenList, $trangThaiList, $phuTrachList, $isAdminOrManager, $base_url

// Đảm bảo các biến tồn tại, nếu không thì gán giá trị mặc định
$filter = isset($filter) ? $filter : $_GET;
$page = isset($page) ? (int)$page : (isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1);
$properties = isset($properties) ? $properties : [];
$total = isset($total) ? $total : 0;
$totalPages = isset($totalPages) ? $totalPages : 1;
$quanHuyenList = isset($quanHuyenList) ? $quanHuyenList : [];
$trangThaiList = isset($trangThaiList) ? $trangThaiList : [];
$phuTrachList = isset($phuTrachList) ? $phuTrachList : [];
$isAdminOrManager = isset($isAdminOrManager) ? $isAdminOrManager : (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'manager']));
$base_url = isset($base_url) ? $base_url : '/QLBDS';
?>
<style>
/* Giữ table bình thường cho tablet + desktop */
@media (min-width: 768px) {
  .property-table table {
    display: table;
  }
}

/* Mobile: hiển thị dạng thẻ */
@media (max-width: 767px) {
  .property-table table,
  .property-table thead,
  .property-table tbody,
  .property-table th,
  .property-table td,
  .property-table tr {
    display: block;
    width: 100%;
  }

  .property-table thead {
    display: none; /* ẩn header */
  }

  .property-table tr {
    margin-bottom: 15px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    padding: 12px;
  }

  .property-table td {
    border: none !important;
    padding: 6px 0;
    font-size: 14px;
  }

  .property-table td::before {
    content: attr(data-label);
    font-weight: bold;
    display: block;
    color: #444;
    margin-bottom: 2px;
  }

  .property-table .btn {
    margin: 3px 0;
    width: 100%;
  }
   .property-table td[data-label="Thao tác"] {
    display: flex !important;
    flex-direction: column !important;
    align-items: stretch !important;
    gap: 8px;
  }

  .property-table td[data-label="Thao tác"] .btn {
    width: 100% !important;
    font-size: 14px;
    padding: 10px;
  }
}
</style>

<div class="row">
    <div class="col-md-12">
        <h1 class="page-header">Thuê Nhanh Việt Nam</h1>
    </div>
</div>
<div class="panel panel-default">
    <div class="panel-heading clearfix">
        <h4 class="panel-title pull-left">Kho hàng Thuê Nhanh</h4>
        <div class="btn-group pull-right">
            <a href="javascript:history.back();" class="btn btn-warning btn-sm"><i class="fa fa-arrow-left"></i> Quay lại</a>
        </div>
    </div>
    <div class="panel-body">
        <form method="get" id="adminForm" name="adminForm">
            <input type="hidden" name="action" value="list">
            <div class="row" style="margin-bottom:10px;">
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-5 col-xs-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <input class="form-control input-sm" id="Filter_Keyword" name="keyword" placeholder="Từ khóa" type="text" value="<?php echo htmlspecialchars($filter['keyword'] ?? ''); ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7 col-xs-12">
                            <div class="row">
                                <div class="col-md-6 col-xs-6">
                                    <div class="form-group">
                                        <select class="form-control input-sm" id="Filter_StaId" name="staId">
                                            <option value="">- Trạng thái -</option>
                                            <?php foreach ($trangThaiList as $trangThai): ?>
                                                <option value="<?php echo htmlspecialchars($trangThai['id']); ?>" <?php echo ($filter['staId'] ?? '') == $trangThai['id'] ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($trangThai['tenTrangThai']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xs-6">
                                    <div class="form-group">
                                        <select class="form-control input-sm" id="Filter_DistrictId" name="districtId">
                                            <option value="">- Q/H -</option>
                                            <?php foreach ($quanHuyenList as $quanHuyen): ?>
                                                <option value="<?php echo htmlspecialchars($quanHuyen['id']); ?>" <?php echo ($filter['districtId'] ?? '') == $quanHuyen['id'] ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($quanHuyen['tenQuan']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="row">
                        <div class="col-md-6 col-xs-6">
                            <div class="form-group">
                                <select class="form-control input-sm" id="Filter_Ato" name="ato">
                                    <option value="">- Phụ trách -</option>
                                    <?php foreach ($phuTrachList as $phuTrach): ?>
                                        <option value="<?php echo htmlspecialchars($phuTrach); ?>" <?php echo ($filter['ato'] ?? '') == $phuTrach ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($phuTrach); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-3 col-xs-6">
                            <div class="form-group">
                                <label>Diện tích từ</label>
                                <div class="input-group">
                                    <input class="number form-control input-sm" id="Filter_Mina" name="mina" type="text" value="<?php echo htmlspecialchars($filter['mina'] ?? '0'); ?>">
                                    <span class="input-group-addon">m2</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-xs-6">
                            <div class="form-group">
                                <label>Đến</label>
                                <div class="input-group">
                                    <input class="number form-control input-sm" id="Filter_Maxa" name="maxa" type="text" value="<?php echo htmlspecialchars($filter['maxa'] ?? '0'); ?>">
                                    <span class="input-group-addon">m2</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-xs-6">
                            <div class="form-group">
                                <label>Khoảng giá từ</label>
                                <div class="input-group">
                                    <input class="number form-control input-sm" id="Filter_Minp" name="minp" type="text" value="<?php echo htmlspecialchars($filter['minp'] ?? '0'); ?>">
                                    <span class="input-group-addon" id="Show_Filter_Minp">(đ)</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-xs-6">
                            <div class="form-group">
                                <label>Đến</label>
                                <div class="input-group">
                                    <input class="number form-control input-sm" id="Filter_Maxp" name="maxp" type="text" value="<?php echo htmlspecialchars($filter['maxp'] ?? '0'); ?>">
                                    <span class="input-group-addon" id="Show_Filter_Maxp">(đ)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6 col-xs-6">
                                    <div class="form-group">
                                        <label>Số tầng</label>
                                        <div class="input-group">
                                            <input class="number form-control input-sm" id="Filter_Nfo" name="nfo" type="text" value="<?php echo htmlspecialchars($filter['nfo'] ?? '0'); ?>">
                                            <span class="input-group-addon">(tầng)</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xs-6">
                                    <div class="form-group">
                                        <label>Đến</label>
                                        <div class="input-group">
                                            <input class="number form-control input-sm" id="Filter_Nfo2" name="nfo2" type="text" value="<?php echo htmlspecialchars($filter['nfo2'] ?? '0'); ?>">
                                            <span class="input-group-addon">(tầng)</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6 col-xs-6">
                                    <div class="form-group">
                                        <label>Mặt tiền</label>
                                        <div class="input-group">
                                            <input class="number form-control input-sm" id="Filter_Wb" name="wb" type="text" value="<?php echo htmlspecialchars($filter['wb'] ?? '0'); ?>">
                                            <span class="input-group-addon">(m)</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xs-6">
                                    <div class="form-group">
                                        <label>Đến</label>
                                        <div class="input-group">
                                            <input class="number form-control input-sm" id="Filter_Wb2" name="wb2" type="text" value="<?php echo htmlspecialchars($filter['wb2'] ?? '0'); ?>">
                                            <span class="input-group-addon">(m)</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 col-xs-4">
                    <div class="form-group">
                        <button class="btn btn-success btn-sm" type="submit"><i class="fa fa-search"></i> Lọc</button>
                    </div>
                </div>
                <?php if ($isAdminOrManager): ?>
                <div class="col-md-4 col-xs-4">
                    <div class="form-group">
                        <a href="/QLBDS/rd/screate" class="btn btn-success btn-sm pull-left"><i class="fa fa-plus"></i> Thêm mới</a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </form>
        <div class="row">
            <div class="col-md-12">
                <div class="mgb10"><span>Tổng: </span><span class="text-info"><?php echo $total; ?> bất động sản</span></div>
<div class="table-responsive hidden-xs">
    <!-- TABLE CHO DESKTOP -->
    <table class="table table-striped table-bordered table-hover">
        <thead>
            <tr>
                <th>STT</th>
                <th>Thông tin địa chỉ</th>
                <th class="text-nowrap">Thông tin bất động sản</th>
                <th>Người phụ trách</th>
                <th>#</th>
                <?php if ($isAdmin): ?>
                    <th>Thao tác</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($properties)): ?>
                <?php $stt = ($page - 1) * 50 + 1; ?>
                <?php foreach ($properties as $index => $property): ?>
                    <tr>
                        <td><?php echo $stt++; ?></td>
                        <td>
                            <a href="/QLBDS/rd/details/<?php echo htmlspecialchars($property['id']); ?>">
                                <span class="bold text-primary"><?php echo htmlspecialchars($property['diaChi']); ?></span>
                            </a>
                            <div>Trạng thái: <span class="label label-info"><?php echo htmlspecialchars($property['tenTrangThai']); ?></span></div>
                            <div>Quận huyện: <?php echo htmlspecialchars($property['tenQuan']); ?></div>
                            <div>Hoa hồng: <span class="text-success"><?php echo htmlspecialchars($property['hoaHong']); ?> %</span></div>
                        </td>
                        <td>
                            Diện tích: <?php echo htmlspecialchars($property['dienTich']); ?> m2<br>
                            Số tầng: <?php echo htmlspecialchars($property['soTang']); ?><br>
                            Mặt tiền: <?php echo htmlspecialchars($property['matTien']); ?> m<br>
                            Giá thuê: <?php echo htmlspecialchars($property['giaThue']); ?> triệu/tháng
                        </td>
                        <td>
                            Nguồn: <?php echo htmlspecialchars($property['nguonHang']); ?><br>
                            Ngày tạo: <?php echo date('d/m/Y', strtotime($property['ngayTao'])); ?><br>
                            Cập nhật: <?php echo date('d/m/Y', strtotime($property['capNhat'])); ?>
                        </td>
                        <td><?php echo htmlspecialchars($property['id']); ?></td>
                        <?php if ($isAdmin): ?>
                            <td>
                                <a href="/QLBDS/admin/edit?id=<?php echo $property['id']; ?>" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></a>
                                <a href="/QLBDS/admin/delete?id=<?php echo $property['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa?');"><i class="fa fa-trash"></i></a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="<?php echo $isAdmin ? 6 : 5; ?>">Không có dữ liệu</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- CARD VIEW CHO MOBILE -->
<div class="visible-xs">
    <?php if (!empty($properties)): ?>
        <?php foreach ($properties as $property): ?>
            <div class="panel panel-info" style="margin-bottom: 15px;">
                <div class="panel-heading">
                    <a href="/QLBDS/rd/details/<?php echo htmlspecialchars($property['id']); ?>" 
                       class="text-white">
                        <strong><?php echo htmlspecialchars($property['diaChi']); ?></strong>
                    </a>
                </div>
                <div class="panel-body">
                    <p><strong>Trạng thái:</strong> 
                        <span class="label label-info"><?php echo htmlspecialchars($property['tenTrangThai']); ?></span>
                    </p>
                    <p><strong>Quận huyện:</strong> <?php echo htmlspecialchars($property['tenQuan']); ?></p>
                    <p><strong>Hoa hồng:</strong> <span class="text-success"><?php echo htmlspecialchars($property['hoaHong']); ?>%</span></p>
                    
                    <?php if ($isAdmin): ?>
                        <div class="btn-group btn-group-justified" style="margin-top:10px;">
                            <a href="/QLBDS/admin/edit?id=<?php echo $property['id']; ?>" class="btn btn-primary">
                                <i class="fa fa-edit"></i> Sửa
                            </a>
                            <a href="/QLBDS/admin/delete?id=<?php echo $property['id']; ?>" class="btn btn-danger" onclick="return confirm('Xóa bất động sản này?');">
                                <i class="fa fa-trash"></i> Xóa
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="alert alert-warning">Không có dữ liệu</div>
    <?php endif; ?>
</div>

            </div>
        </div>
        <div class="row">
            <div class="col-md-12 text-center">
                <ul class="pagination">
                    <?php if ($page > 1): ?>
                        <li><a href="/QLBDS/rd/list?page=<?php echo $page - 1; ?>&<?php echo http_build_query($filter); ?>" aria-label="Previous"><span aria-hidden="true">«</span></a></li>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li <?php echo $i == $page ? 'class="active"' : ''; ?>><a href="/QLBDS/rd/list?page=<?php echo $i; ?>&<?php echo http_build_query($filter); ?>"><?php echo $i; ?></a></li>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <li><a href="/QLBDS/rd/list?page=<?php echo $page + 1; ?>&<?php echo http_build_query($filter); ?>" aria-label="Next"><span aria-hidden="true">»</span></a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="mgb10"><span class="green">Ghi chú: Để thêm bất động sản mới, bạn phải vào danh sách chủ nhà</span> <a href="/QLBDS/chu-nha/list">Danh sách chủ nhà</a></div>
            </div>
        </div>
    </div>
</div>