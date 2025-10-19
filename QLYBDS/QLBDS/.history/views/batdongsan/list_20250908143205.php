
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
        border: 1px solid #ddd;
        padding: 0.5rem;
        background: #fff;
    }
    .table-responsive .table tbody td {
        display: block;
        text-align: left;
        padding: 0.25rem;
        border: none;
    }
    .table-responsive .table tbody td:before {
        content: attr(data-label);
        font-weight: bold;
        display: inline-block;
        width: 40%;
        vertical-align: top;
    }
    .table-responsive .table tbody td[data-label="Thao tác"] {
        text-align: center;
    }
    .form-group label {
        font-size: 1rem; /* Tăng kích thước chữ trên mobile */
    }
    .form-control, .input-group-addon {
        font-size: 1rem; /* Tăng kích thước input/select */
        padding: 0.5rem;
    }
    .btn {
        font-size: 1rem;
        padding: 0.5rem 1rem;
    }
    .pagination {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
    }
}
@media (min-width: 768px) {
    .form-group label {
        font-size: 0.9rem;
    }
    .form-control, .input-group-addon {
        font-size: 0.9rem;
    }
}
.mgb10 { margin-bottom: 1rem; }
.mgt5 { margin-top: 0.5rem; }
</style>

<div class="row">
    <div class="col-12">
        <h1 class="page-header">Thuê Nhanh Việt Nam</h1>
    </div>
</div>
<div class="panel panel-default">
    <div class="panel-heading clearfix">
        <h4 class="panel-title float-left">Kho hàng Thuê Nhanh</h4>
        <div class="btn-group float-right">
            <a href="javascript:history.back();" class="btn btn-warning btn-sm"><i class="fa fa-arrow-left"></i> Quay lại</a>
        </div>
    </div>
    <div class="panel-body">
        <form method="get" id="adminForm" name="adminForm">
            <input type="hidden" name="action" value="list">
            <div class="row mb-3">
                <div class="col-12 col-md-8">
                    <div class="row">
                        <div class="col-12 mb-2">
                            <div class="form-group">
                                <input class="form-control form-control-sm" id="Filter_Keyword" name="keyword" placeholder="Từ khóa" type="text" value="<?php echo htmlspecialchars($filter['keyword'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <div class="form-group">
                                <select class="form-control form-control-sm" id="Filter_StaId" name="staId">
                                    <option value="">- Trạng thái -</option>
                                    <?php foreach ($trangThaiList as $trangThai): ?>
                                        <option value="<?php echo htmlspecialchars($trangThai['id']); ?>" <?php echo ($filter['staId'] ?? '') == $trangThai['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($trangThai['tenTrangThai']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-2">
                            <div class="form-group">
                                <select class="form-control form-control-sm" id="Filter_DistrictId" name="districtId">
                                    <option value="">- Quận/Huyện -</option>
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
                <div class="col-12 col-md-4 mb-2">
                    <div class="form-group">
                        <select class="form-control form-control-sm" id="Filter_Ato" name="ato">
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
            <div class="row mb-3">
                <div class="col-12 col-md-6">
                    <div class="row">
                        <div class="col-6 col-md-3 mb-2">
                            <div class="form-group">
                                <label>Diện tích từ</label>
                                <div class="input-group">
                                    <input class="form-control form-control-sm" id="Filter_Mina" name="mina" type="number" step="0.1" value="<?php echo htmlspecialchars($filter['mina'] ?? '0'); ?>">
                                    <span class="input-group-addon">m²</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3 mb-2">
                            <div class="form-group">
                                <label>Đến</label>
                                <div class="input-group">
                                    <input class="form-control form-control-sm" id="Filter_Maxa" name="maxa" type="number" step="0.1" value="<?php echo htmlspecialchars($filter['maxa'] ?? '0'); ?>">
                                    <span class="input-group-addon">m²</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3 mb-2">
                            <div class="form-group">
                                <label>Khoảng giá từ</label>
                                <div class="input-group">
                                    <input class="form-control form-control-sm" id="Filter_Minp" name="minp" type="number" step="0.1" value="<?php echo htmlspecialchars($filter['minp'] ?? '0'); ?>">
                                    <span class="input-group-addon">đ</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3 mb-2">
                            <div class="form-group">
                                <label>Đến</label>
                                <div class="input-group">
                                    <input class="form-control form-control-sm" id="Filter_Maxp" name="maxp" type="number" step="0.1" value="<?php echo htmlspecialchars($filter['maxp'] ?? '0'); ?>">
                                    <span class="input-group-addon">đ</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="row">
                        <div class="col-6 col-md-6 mb-2">
                            <div class="form-group">
                                <label>Số tầng từ</label>
                                <div class="input-group">
                                    <input class="form-control form-control-sm" id="Filter_Nfo" name="nfo" type="number" step="1" value="<?php echo htmlspecialchars($filter['nfo'] ?? '0'); ?>">
                                    <span class="input-group-addon">tầng</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-6 mb-2">
                            <div class="form-group">
                                <label>Đến</label>
                                <div class="input-group">
                                    <input class="form-control form-control-sm" id="Filter_Nfo2" name="nfo2" type="number" step="1" value="<?php echo htmlspecialchars($filter['nfo2'] ?? '0'); ?>">
                                    <span class="input-group-addon">tầng</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-6 mb-2">
                            <div class="form-group">
                                <label>Mặt tiền từ</label>
                                <div class="input-group">
                                    <input class="form-control form-control-sm" id="Filter_Wb" name="wb" type="number" step="0.1" value="<?php echo htmlspecialchars($filter['wb'] ?? '0'); ?>">
                                    <span class="input-group-addon">m</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-6 mb-2">
                            <div class="form-group">
                                <label>Đến</label>
                                <div class="input-group">
                                    <input class="form-control form-control-sm" id="Filter_Wb2" name="wb2" type="number" step="0.1" value="<?php echo htmlspecialchars($filter['wb2'] ?? '0'); ?>">
                                    <span class="input-group-addon">m</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-12 col-md-4 mb-2">
                    <button class="btn btn-success btn-sm btn-block" type="submit"><i class="fa fa-search"></i> Lọc</button>
                </div>
                <?php if ($isAdminOrManager): ?>
                    <div class="col-12 col-md-4 mb-2">
                        <a href="/QLBDS/rd/screate" class="btn btn-success btn-sm btn-block"><i class="fa fa-plus"></i> Thêm mới</a>
                    </div>
                <?php endif; ?>
            </div>
        </form>
        <div class="row">
            <div class="col-12">
                <div class="mgb10"><span>Tổng: </span><span class="text-info"><?php echo $total; ?> bất động sản</span></div>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width: 5%;">STT</th>
                                <th style="width: 25%;">Thông tin địa chỉ</th>
                                <th style="width: 25%;">Thông tin bất động sản</th>
                                <th style="width: 25%;">Người phụ trách</th>
                                <th style="width: 5%;">#</th>
                                <?php if ($isAdminOrManager): ?>
                                    <th style="width: 15%;">Thao tác</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($properties)): ?>
                                <?php $stt = ($page - 1) * 50 + 1; ?>
                                <?php foreach ($properties as $index => $property): ?>
                                    <tr>
                                        <td data-label="STT" style="white-space: nowrap;"><?php echo $stt++; ?></td>
                                        <td data-label="Thông tin địa chỉ">
                                            <a href="/QLBDS/rd/details/<?php echo htmlspecialchars($property['id']); ?>">
                                                <span class="fw-bold" style="color:#404040"><?php echo htmlspecialchars($property['diaChi']); ?></span>
                                            </a>
                                            <div class="mgt5">Trạng thái: <span class="text-danger"><?php echo htmlspecialchars($property['tenTrangThai']); ?></span></div>
                                            <div class="mgt5">Quận huyện: <?php echo htmlspecialchars($property['tenQuan']); ?></div>
                                            <div class="mgt5">Hoa hồng: <span class="text-success"><?php echo htmlspecialchars($property['hoaHong']); ?>%</span></div>
                                        </td>
                                        <td data-label="Thông tin bất động sản">
                                            <div class="mgt5">Diện tích: <span><?php echo htmlspecialchars($property['dienTich']); ?> m²</span></div>
                                            <div class="mgt5">Số tầng: <span><?php echo htmlspecialchars($property['soTang']); ?> tầng</span></div>
                                            <div class="mgt5">Mặt tiền: <span><?php echo htmlspecialchars($property['matTien']); ?> m</span></div>
                                            <div class="mgt5">Giá thuê: <span><?php echo htmlspecialchars($property['giaThue']); ?> triệu/tháng</span></div>
                                        </td>
                                        <td data-label="Người phụ trách">
                                            <div class="mgt5">Nguồn hàng: <span class="fw-bold"><?php echo htmlspecialchars($property['nguonHang']); ?></span></div>
                                            <div class="mgt5 d-none d-md-block">Ngày tạo: <?php echo date('d/m/Y', strtotime($property['ngayTao'])); ?></div>
                                            <div class="mgt5 d-none d-md-block">Ngày làm nguồn: <span class="text-success"><?php echo date('d/m/Y', strtotime($property['ngayTao'])); ?></span></div>
                                            <div class="mgt5 d-none d-md-block">Cập nhật: <?php echo date('d/m/Y', strtotime($property['capNhat'])); ?></div>
                                        </td>
                                        <td data-label="#" style="white-space: nowrap;">
                                            <?php echo htmlspecialchars($property['id']); ?>
                                            <span>
                                                <i class="fa fa-<?php echo $property['cheDoHienThi'] === 'public' ? 'unlock' : 'lock'; ?>" aria-hidden="true"></i>
                                            </span>
                                        </td>
                                        <?php if ($isAdminOrManager): ?>
                                            <td data-label="Thao tác">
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
            <div class="col-12 text-center">
                <ul class="pagination pagination-sm">
                    <?php if ($page > 1): ?>
                        <li class="page-item"><a class="page-link" href="/QLBDS/rd/list?page=<?php echo $page - 1; ?>&<?php echo http_build_query($filter); ?>" aria-label="Previous">&laquo;</a></li>
                    <?php endif; ?>
                    <?php
                    $startPage = max(1, $page - 2);
                    $endPage = min($totalPages, $page + 2);
                    for ($i = $startPage; $i <= $endPage; $i++): ?>
                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                            <a class="page-link" href="/QLBDS/rd/list?page=<?php echo $i; ?>&<?php echo http_build_query($filter); ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <li class="page-item"><a class="page-link" href="/QLBDS/rd/list?page=<?php echo $page + 1; ?>&<?php echo http_build_query($filter); ?>" aria-label="Next">&raquo;</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="mgb10"><span class="text-success">Ghi chú: Để thêm bất động sản mới, bạn phải vào danh sách chủ nhà</span> <a href="/QLBDS/chu-nha/list">Danh sách chủ nhà</a></div>
            </div>
        </div>
    </div>
</div>
```