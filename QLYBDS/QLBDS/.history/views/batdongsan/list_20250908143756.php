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
/* CSS tùy chỉnh cho responsive */
@media (max-width: 767px) {
    .table-responsive .table {
        display: block;
        width: 100%;
    }
    .table-responsive .table thead {
        display: none; /* Ẩn tiêu đề bảng trên mobile */
    }
    .table-responsive .table tbody tr {
        display: block;
        margin-bottom: 1rem;
        border: 1px solid #dee2e6;
        padding: 0.5rem;
        background: #fff;
        border-radius: 0.25rem;
    }
    .table-responsive .table tbody td {
        display: block;
        text-align: left;
        padding: 0.25rem 0.5rem;
        border: none;
    }
    .table-responsive .table tbody td:before {
        content: attr(data-label);
        font-weight: bold;
        display: inline-block;
        width: 40%;
        vertical-align: top;
        color: #555;
    }
    .table-responsive .table tbody td[data-label="Thao tác"] {
        text-align: center;
    }
    .table-responsive .table tbody td[data-label="Thao tác"] .btn {
        width: 48%;
        margin: 0.25rem;
    }
    .mgt5 { margin-top: 0.5rem; }
    .text-info, .text-danger, .text-success, .fw-bold {
        font-size: 1rem; /* Tăng kích thước chữ trên mobile */
    }
}
@media (min-width: 768px) and (max-width: 991px) {
    .table-responsive .table th, .table-responsive .table td {
        font-size: 0.85rem; /* Thu nhỏ font trên tablet */
        padding: 0.5rem;
    }
}
@media (min-width: 992px) {
    .table-responsive .table th, .table-responsive .table td {
        font-size: 0.9rem;
        padding: 0.75rem;
    }
}
.mgb10 { margin-bottom: 1rem; }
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
                <div class="table-responsive">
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
                                    <tr class="css1">
                                        <td><?php echo $stt++; ?></td>
                                        <td>
                                            <a href="/QLBDS/rd/details/<?php echo htmlspecialchars($property['id']); ?>">
                                                <span class="bold" style="color:#404040"><?php echo htmlspecialchars($property['diaChi']); ?></span>
                                            </a>
                                            <div class="mgt5">Trạng thái: <span class="red"><?php echo htmlspecialchars($property['tenTrangThai']); ?></span></div>
                                            <div class="mgt5">Quận huyện: <?php echo htmlspecialchars($property['tenQuan']); ?></div>
                                            <div class="mgt5 text-nowrap">Hoa hồng: <span class="green"><?php echo htmlspecialchars($property['hoaHong']); ?> %</span></div>
                                        </td>
                                        <td>
                                            <div class="mgt5 text-nowrap">Diện tích: <span><?php echo htmlspecialchars($property['dienTich']); ?> m2</span></div>
                                            <div class="mgt5 text-nowrap">Số tầng: <span><?php echo htmlspecialchars($property['soTang']); ?> (tầng)</span></div>
                                            <div class="mgt5 text-nowrap">Mặt tiền: <span><?php echo htmlspecialchars($property['matTien']); ?> m</span></div>
                                            <div class="mgt5">Giá chào thuê: <span><?php echo htmlspecialchars($property['giaThue']); ?> triệu/tháng</span></div>
                                        </td>
                                        <td>
                                            <div class="mgt5 text-nowrap">Nguồn hàng: <span class="bold"><?php echo htmlspecialchars($property['nguonHang']); ?></span></div>
                                            <div class="mgt5 text-nowrap">Ngày tạo: <?php echo date('d/m/Y', strtotime($property['ngayTao'])); ?></div>
                                            <div class="mgt5 text-nowrap">Ngày làm nguồn: <span class="green"><?php echo date('d/m/Y', strtotime($property['ngayTao'])); ?></span></div>
                                            <div class="mgt5 text-nowrap">Cập nhật: <?php echo date('d/m/Y', strtotime($property['capNhat'])); ?></div>
                                        </td>
                                        <td>
                                            <?php echo htmlspecialchars($property['id']); ?>
                                            <span>
                                                <i class="fa fa-<?php echo $property['cheDoHienThi'] === 'public' ? 'unlock' : 'lock'; ?>" aria-hidden="true"></i>
                                            </span>
                                        </td>
                                        <?php if ($isAdmin): ?>
                                            <td>
                                                <a href="/QLBDS/admin/edit?id=<?php echo htmlspecialchars($property['id']); ?>" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></a>
                                                <a href="/QLBDS/admin/delete?id=<?php echo htmlspecialchars($property['id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa?');"><i class="fa fa-trash"></i></a>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="<?php echo $isAdminOrManager ? 6 : 5; ?>">Không có dữ liệu</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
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