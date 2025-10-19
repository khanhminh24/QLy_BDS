<?php
$errors = [];
$fields = ['diaChi', 'quanHuyen', 'tenChuNha', 'sdtChuNha', 'dienTich', 'soTang', 'matTien', 'giaThue', 'hoaHong', 'thongTin', 'trangThai', 'cheDoHienThi'];
$formData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and store form data
    foreach ($fields as $field) {
        $formData[$field] = isset($_POST[$field]) ? htmlspecialchars(trim($_POST[$field])) : '';
    }

    // Validate fields
    if (empty($_POST['diaChi'])) {
        $errors['diaChi'] = 'Vui lòng nhập địa chỉ';
    } elseif (strlen($_POST['diaChi']) < 5) {
        $errors['diaChi'] = 'Địa chỉ phải có ít nhất 5 ký tự';
    }

    if (empty($_POST['quanHuyen'])) {
        $errors['quanHuyen'] = 'Vui lòng chọn quận/huyện';
    }

    if (!empty($_POST['tenChuNha']) && strlen($_POST['tenChuNha']) > 100) {
        $errors['tenChuNha'] = 'Tên chủ nhà không được vượt quá 100 ký tự';
    }

    if (!empty($_POST['sdtChuNha']) && !preg_match('/^(\+84|0)\d{9,10}$/', $_POST['sdtChuNha'])) {
        $errors['sdtChuNha'] = 'Số điện thoại không hợp lệ (0912345678 hoặc +84912345678)';
    }

    if (empty($_POST['dienTich'])) {
        $errors['dienTich'] = 'Vui lòng nhập diện tích';
    } elseif (!is_numeric($_POST['dienTich']) || $_POST['dienTich'] < 1) {
        $errors['dienTich'] = 'Diện tích phải là số và lớn hơn 0';
    }

    if (empty($_POST['soTang'])) {
        $errors['soTang'] = 'Vui lòng nhập số tầng';
    } elseif (!ctype_digit($_POST['soTang']) || $_POST['soTang'] < 1) {
        $errors['soTang'] = 'Số tầng phải là số nguyên và >= 1';
    }

    if (empty($_POST['matTien'])) {
        $errors['matTien'] = 'Vui lòng nhập mặt tiền';
    } elseif (!is_numeric($_POST['matTien']) || $_POST['matTien'] < 0.5) {
        $errors['matTien'] = 'Mặt tiền phải là số và >= 0.5m';
    }

    if (empty($_POST['giaThue'])) {
        $errors['giaThue'] = 'Vui lòng nhập giá thuê';
    } elseif (!is_numeric($_POST['giaThue']) || $_POST['giaThue'] < 0.1) {
        $errors['giaThue'] = 'Giá thuê phải là số và > 0';
    }

    if (!empty($_POST['hoaHong']) && (!is_numeric($_POST['hoaHong']) || $_POST['hoaHong'] < 0 || $_POST['hoaHong'] > 100)) {
        $errors['hoaHong'] = 'Hoa hồng phải là số từ 0 đến 100';
    }

    if (empty($_POST['trangThai'])) {
        $errors['trangThai'] = 'Vui lòng chọn trạng thái';
    }

    if (empty($_POST['cheDoHienThi'])) {
        $errors['cheDoHienThi'] = 'Vui lòng chọn chế độ hiển thị';
    }

    if (!empty($_FILES['images']['name'][0])) {
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $max_size = 5 * 1024 * 1024; // 5MB
        foreach ($_FILES['images']['name'] as $key => $name) {
            if ($name) {
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                if (!in_array($ext, $allowed_extensions)) {
                    $errors['images'] = 'Chỉ cho phép ảnh JPG, JPEG, PNG, GIF';
                    break;
                }
                if ($_FILES['images']['size'][$key] > $max_size) {
                    $errors['images'] = 'Mỗi ảnh không được vượt quá 5MB';
                    break;
                }
            }
        }
    }

    // If no errors, proceed with form processing
    if (empty($errors)) {
        // Add your processing logic here (e.g., save to database)
        // For example: header('Location: success.php'); exit;
    }
}
?>

<style>
    .has-error .form-control {
        border-color: #a94442;
    }
    .text-danger.help-block {
        color: #a94442;
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }
    .input-group .text-danger.help-block {
        margin-top: 5px;
    }
</style>

<div class="row">
    <div class="col-md-12">
        <h1 class="page-header">Thêm Bất Động Sản</h1>
    </div>
</div>
<div class="panel panel-default">
    <div class="panel-heading clearfix">
        <h4 class="panel-title pull-left">Thêm bất động sản</h4>
        <div class="btn-group pull-right">
            <a href="javascript:history.back();" class="btn btn-warning btn-sm"><i class="fa fa-arrow-left"></i> Quay lại</a>
        </div>
    </div>
    <div class="panel-body">
        <form action="index.php?action=add" method="POST" enctype="multipart/form-data" class="form-horizontal" novalidate>
            <div class="form-group <?php echo isset($errors['diaChi']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Địa chỉ <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <input type="text" name="diaChi" class="form-control" value="<?php echo isset($formData['diaChi']) ? $formData['diaChi'] : ''; ?>">
                    <?php if (isset($errors['diaChi'])): ?>
                        <span class="text-danger help-block"><?php echo $errors['diaChi']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['quanHuyen']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Quận/Huyện <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <select name="quanHuyen" class="form-control">
                        <option value="">-- Chọn Quận/Huyện --</option>
                        <?php foreach ($controller->getAllQuan() as $quan): ?>
                            <option value="<?php echo $quan['id']; ?>" <?php echo (isset($formData['quanHuyen']) && $formData['quanHuyen'] == $quan['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($quan['tenQuan']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['quanHuyen'])): ?>
                        <span class="text-danger help-block"><?php echo $errors['quanHuyen']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['tenChuNha']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Tên Chủ Nhà</label>
                <div class="col-sm-9">
                    <input type="text" name="tenChuNha" class="form-control" value="<?php echo isset($formData['tenChuNha']) ? $formData['tenChuNha'] : ''; ?>">
                    <?php if (isset($errors['tenChuNha'])): ?>
                        <span class="text-danger help-block"><?php echo $errors['tenChuNha']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['sdtChuNha']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Số Điện Thoại</label>
                <div class="col-sm-9">
                    <input type="tel" name="sdtChuNha" class="form-control" value="<?php echo isset($formData['sdtChuNha']) ? $formData['sdtChuNha'] : ''; ?>" placeholder="VD: 0912345678 hoặc +84912345678">
                    <?php if (isset($errors['sdtChuNha'])): ?>
                        <span class="text-danger help-block"><?php echo $errors['sdtChuNha']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['dienTich']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Diện Tích (m²) <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <div class="input-group">
                        <input type="number" name="dienTich" class="form-control" min="1" step="0.1" value="<?php echo isset($formData['dienTich']) ? $formData['dienTich'] : ''; ?>">
                        <span class="input-group-addon">m²</span>
                    </div>
                    <?php if (isset($errors['dienTich'])): ?>
                        <span class="text-danger help-block"><?php echo $errors['dienTich']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['soTang']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Số Tầng <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <input type="number" name="soTang" class="form-control" min="1" value="<?php echo isset($formData['soTang']) ? $formData['soTang'] : ''; ?>">
                    <?php if (isset($errors['soTang'])): ?>
                        <span class="text-danger help-block"><?php echo $errors['soTang']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['matTien']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Mặt Tiền (m) <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <div class="input-group">
                        <input type="number" name="matTien" class="form-control" min="0.5" step="0.1" value="<?php echo isset($formData['matTien']) ? $formData['matTien'] : ''; ?>">
                        <span class="input-group-addon">m</span>
                    </div>
                    <?php if (isset($errors['matTien'])): ?>
                        <span class="text-danger help-block"><?php echo $errors['matTien']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['giaThue']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Giá Thuê (Triệu) <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <div class="input-group">
                        <input type="number" name="giaThue" class="form-control" min="0.1" step="0.1" value="<?php echo isset($formData['giaThue']) ? $formData['giaThue'] : ''; ?>">
                        <span class="input-group-addon">Triệu</span>
                    </div>
                    <?php if (isset($errors['giaThue'])): ?>
                        <span class="text-danger help-block"><?php echo $errors['giaThue']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['hoaHong']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Hoa Hồng (%)</label>
                <div class="col-sm-9">
                    <div class="input-group">
                        <input type="number" name="hoaHong" class="form-control" min="0" max="100" step="0.1" value="<?php echo isset($formData['hoaHong']) ? $formData['hoaHong'] : ''; ?>">
                        <span class="input-group-addon">%</span>
                    </div>
                    <?php if (isset($errors['hoaHong'])): ?>
                        <span class="text-danger help-block"><?php echo $errors['hoaHong']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Thông Tin</label>
                <div class="col-sm-9">
                    <textarea name="thongTin" class="form-control" rows="4"><?php echo isset($formData['thongTin']) ? $formData['thongTin'] : ''; ?></textarea>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['trangThai']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Trạng Thái <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <?php foreach ($controller->getAllTrangThai() as $trangThai): ?>
                        <label class="radio-inline">
                            <input type="radio" name="trangThai" value="<?php echo $trangThai['tenTrangThai'] === 'Còn hàng' ? 'con_hang' : 'het_hang'; ?>" <?php echo (isset($formData['trangThai']) && $formData['trangThai'] == ($trangThai['tenTrangThai'] === 'Còn hàng' ? 'con_hang' : 'het_hang')) ? 'checked' : ($trangThai['tenTrangThai'] === 'Còn hàng' && !isset($formData['trangThai']) ? 'checked' : ''); ?>>
                            <?php echo htmlspecialchars($trangThai['tenTrangThai']); ?>
                        </label>
                    <?php endforeach; ?>
                    <?php if (isset($errors['trangThai'])): ?>
                        <span class="text-danger help-block"><?php echo $errors['trangThai']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['cheDoHienThi']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Chế Độ Hiển Thị <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <label class="radio-inline">
                        <input type="radio" name="cheDoHienThi" value="public" <?php echo (isset($formData['cheDoHienThi']) && $formData['cheDoHienThi'] == 'public') ? 'checked' : (!isset($formData['cheDoHienThi']) ? 'checked' : ''); ?>> Công khai
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="cheDoHienThi" value="private" <?php echo (isset($formData['cheDoHienThi']) && $formData['cheDoHienThi'] == 'private') ? 'checked' : ''; ?>> Riêng tư
                    </label>
                    <?php if (isset($errors['cheDoHienThi'])): ?>
                        <span class="text-danger help-block"><?php echo $errors['cheDoHienThi']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['images']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Ảnh Bất Động Sản</label>
                <div class="col-sm-9">
                    <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                    <?php if (isset($errors['images'])): ?>
                        <span class="text-danger help-block"><?php echo $errors['images']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <div class="col-sm-offset-3 col-sm-9">
                    <button type="submit" class="btn btn-primary">Lưu</button>
                </div>
            </div>
        </form>
    </div>
</div>