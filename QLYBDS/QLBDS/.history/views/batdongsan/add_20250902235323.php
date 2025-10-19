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
    .form-error {
        border: 2px solid #e74c3c !important;
        box-shadow: 0 0 5px rgba(231, 76, 60, 0.3);
    }
    .error-message {
        color: #e74c3c;
        font-size: 14px;
        margin-top: 6px;
        display: block;
        font-weight: 500;
    }
    .input-group .error-message {
        margin-top: 6px;
    }
    .form-horizontal .form-group {
        margin-bottom: 20px;
        display: flex;
        align-items: flex-start;
    }
    .form-horizontal .control-label {
        padding-top: 8px;
        font-weight: 600;
        color: #333;
        width: 25%;
        text-align: right;
        margin-right: 15px;
    }
    .form-horizontal .col-sm-9 {
        width: 75%;
        padding-left: 10px;
    }
    .form-control {
        width: 100%;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
    }
    .input-group {
        display: flex;
        align-items: stretch;
    }
    .input-group-addon {
        background-color: #f8f9fa;
        border: 1px solid #ccc;
        border-radius: 0 4px 4px 0;
        padding: 8px;
        font-size: 14px;
        color: #555;
    }
    .btn-primary {
        background-color: #007bff;
        border: none;
        color: #fff;
        padding: 8px 16px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
    }
    .btn-primary:hover {
        background-color: #0056b3;
    }
    .btn-warning {
        background-color: #ffc107;
        border: none;
        color: #212529;
        padding: 8px 16px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
    }
    .btn-warning:hover {
        background-color: #e0a800;
    }
    .panel {
        border: 1px solid #dee2e6;
        border-radius: 6px;
        background-color: #fff;
    }
    .panel-heading {
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
        padding: 12px 15px;
        border-radius: 6px 6px 0 0;
    }
    .panel-body {
        padding: 20px;
    }
    .page-header {
        border-bottom: 1px solid #dee2e6;
        margin-bottom: 25px;
        padding-bottom: 10px;
    }
    .radio-inline {
        margin-right: 20px;
        font-size: 14px;
    }
    .row, .col-md-12, .panel-default, .panel-title, .btn-group, .pull-left, .pull-right {
        /* Reset Bootstrap classes to ensure no interference */
        all: unset;
    }
    .row {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
    }
    .col-md-12 {
        width: 100%;
    }
    .panel-default {
        border: 1px solid #dee2e6;
        border-radius: 6px;
        background-color: #fff;
    }
    .panel-title {
        font-size: 18px;
        font-weight: 600;
        color: #333;
    }
    .btn-group {
        display: inline-block;
    }
    .pull-left {
        float: left;
    }
    .pull-right {
        float: right;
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
            <div class="form-group">
                <label class="col-sm-3 control-label">Địa chỉ <span style="color: #e74c3c">*</span></label>
                <div class="col-sm-9">
                    <input type="text" name="diaChi" class="form-control <?php echo isset($errors['diaChi']) ? 'form-error' : ''; ?>" value="<?php echo isset($formData['diaChi']) ? $formData['diaChi'] : ''; ?>">
                    <?php if (isset($errors['diaChi'])): ?>
                        <span class="error-message"><?php echo $errors['diaChi']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Quận/Huyện <span style="color: #e74c3c">*</span></label>
                <div class="col-sm-9">
                    <select name="quanHuyen" class="form-control <?php echo isset($errors['quanHuyen']) ? 'form-error' : ''; ?>">
                        <option value="">-- Chọn Quận/Huyện --</option>
                        <?php foreach ($controller->getAllQuan() as $quan): ?>
                            <option value="<?php echo $quan['id']; ?>" <?php echo (isset($formData['quanHuyen']) && $formData['quanHuyen'] == $quan['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($quan['tenQuan']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['quanHuyen'])): ?>
                        <span class="error-message"><?php echo $errors['quanHuyen']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Tên Chủ Nhà</label>
                <div class="col-sm-9">
                    <input type="text" name="tenChuNha" class="form-control <?php echo isset($errors['tenChuNha']) ? 'form-error' : ''; ?>" value="<?php echo isset($formData['tenChuNha']) ? $formData['tenChuNha'] : ''; ?>">
                    <?php if (isset($errors['tenChuNha'])): ?>
                        <span class="error-message"><?php echo $errors['tenChuNha']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Số Điện Thoại</label>
                <div class="col-sm-9">
                    <input type="tel" name="sdtChuNha" class="form-control <?php echo isset($errors['sdtChuNha']) ? 'form-error' : ''; ?>" value="<?php echo isset($formData['sdtChuNha']) ? $formData['sdtChuNha'] : ''; ?>" placeholder="VD: 0912345678 hoặc +84912345678">
                    <?php if (isset($errors['sdtChuNha'])): ?>
                        <span class="error-message"><?php echo $errors['sdtChuNha']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Diện Tích (m²) <span style="color: #e74c3c">*</span></label>
                <div class="col-sm-9">
                    <div class="input-group">
                        <input type="number" name="dienTich" class="form-control <?php echo isset($errors['dienTich']) ? 'form-error' : ''; ?>" min="1" step="0.1" value="<?php echo isset($formData['dienTich']) ? $formData['dienTich'] : ''; ?>">
                        <span class="input-group-addon">m²</span>
                    </div>
                    <?php if (isset($errors['dienTich'])): ?>
                        <span class="error-message"><?php echo $errors['dienTich']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Số Tầng <span style="color: #e74c3c">*</span></label>
                <div class="col-sm-9">
                    <input type="number" name="soTang" class="form-control <?php echo isset($errors['soTang']) ? 'form-error' : ''; ?>" min="1" value="<?php echo isset($formData['soTang']) ? $formData['soTang'] : ''; ?>">
                    <?php if (isset($errors['soTang'])): ?>
                        <span class="error-message"><?php echo $errors['soTang']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Mặt Tiền (m) <span style="color: #e74c3c">*</span></label>
                <div class="col-sm-9">
                    <div class="input-group">
                        <input type="number" name="matTien" class="form-control <?php echo isset($errors['matTien']) ? 'form-error' : ''; ?>" min="0.5" step="0.1" value="<?php echo isset($formData['matTien']) ? $formData['matTien'] : ''; ?>">
                        <span class="input-group-addon">m</span>
                    </div>
                    <?php if (isset($errors['matTien'])): ?>
                        <span class="error-message"><?php echo $errors['matTien']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Giá Thuê (Triệu) <span style="color: #e74c3c">*</span></label>
                <div class="col-sm-9">
                    <div class="input-group">
                        <input type="number" name="giaThue" class="form-control <?php echo isset($errors['giaThue']) ? 'form-error' : ''; ?>" min="0.1" step="0.1" value="<?php echo isset($formData['giaThue']) ? $formData['giaThue'] : ''; ?>">
                        <span class="input-group-addon">Triệu</span>
                    </div>
                    <?php if (isset($errors['giaThue'])): ?>
                        <span class="error-message"><?php echo $errors['giaThue']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Hoa Hồng (%)</label>
                <div class="col-sm-9">
                    <div class="input-group">
                        <input type="number" name="hoaHong" class="form-control <?php echo isset($errors['hoaHong']) ? 'form-error' : ''; ?>" min="0" max="100" step="0.1" value="<?php echo isset($formData['hoaHong']) ? $formData['hoaHong'] : ''; ?>">
                        <span class="input-group-addon">%</span>
                    </div>
                    <?php if (isset($errors['hoaHong'])): ?>
                        <span class="error-message"><?php echo $errors['hoaHong']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Thông Tin</label>
                <div class="col-sm-9">
                    <textarea name="thongTin" class="form-control"><?php echo isset($formData['thongTin']) ? $formData['thongTin'] : ''; ?></textarea>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Trạng Thái <span style="color: #e74c3c">*</span></label>
                <div class="col-sm-9">
                    <?php foreach ($controller->getAllTrangThai() as $trangThai): ?>
                        <label class="radio-inline">
                            <input type="radio" name="trangThai" value="<?php echo $trangThai['tenTrangThai'] === 'Còn hàng' ? 'con_hang' : 'het_hang'; ?>" <?php echo (isset($formData['trangThai']) && $formData['trangThai'] == ($trangThai['tenTrangThai'] === 'Còn hàng' ? 'con_hang' : 'het_hang')) ? 'checked' : ($trangThai['tenTrangThai'] === 'Còn hàng' && !isset($formData['trangThai']) ? 'checked' : ''); ?>>
                            <?php echo htmlspecialchars($trangThai['tenTrangThai']); ?>
                        </label>
                    <?php endforeach; ?>
                    <?php if (isset($errors['trangThai'])): ?>
                        <span class="error-message"><?php echo $errors['trangThai']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Chế Độ Hiển Thị <span style="color: #e74c3c">*</span></label>
                <div class="col-sm-9">
                    <label class="radio-inline">
                        <input type="radio" name="cheDoHienThi" value="public" <?php echo (isset($formData['cheDoHienThi']) && $formData['cheDoHienThi'] == 'public') ? 'checked' : (!isset($formData['cheDoHienThi']) ? 'checked' : ''); ?>> Công khai
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="cheDoHienThi" value="private" <?php echo (isset($formData['cheDoHienThi']) && $formData['cheDoHienThi'] == 'private') ? 'checked' : ''; ?>> Riêng tư
                    </label>
                    <?php if (isset($errors['cheDoHienThi'])): ?>
                        <span class="error-message"><?php echo $errors['cheDoHienThi']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Ảnh Bất Động Sản</label>
                <div class="col-sm-9">
                    <input type="file" name="images[]" class="form-control <?php echo isset($errors['images']) ? 'form-error' : ''; ?>" multiple accept="image/*">
                    <?php if (isset($errors['images'])): ?>
                        <span class="error-message"><?php echo $errors['images']; ?></span>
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