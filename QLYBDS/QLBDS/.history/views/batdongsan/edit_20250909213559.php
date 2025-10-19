<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra quyền truy cập
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'manager'])) {
    header('Location: /QLBDS/rd/list');
    exit;
}

// Đảm bảo các biến tồn tại
$errors = isset($errors) ? $errors : [];
$formData = isset($formData) ? $formData : [];
$quanHuyenList = isset($quanHuyenList) ? $quanHuyenList : [];
$trangThaiList = isset($trangThaiList) ? $trangThaiList : [];
$images = isset($images) ? $images : []; // Danh sách ảnh hiện tại
$base_url = isset($base_url) ? $base_url : '/QLBDS';
$bdsId = isset($bdsId) ? (int)$bdsId : 0;

// if ($bdsId <= 0) {
//     header('Location: /QLBDS/rd/list');
//     exit;
// }
?>

<style>
/* CSS responsive */
@media (max-width: 767px) {
    .form-horizontal .form-group {
        margin-bottom: 1rem;
    }
    .form-horizontal .control-label {
        font-size: 1rem;
        margin-bottom: 0.5rem;
        text-align: left;
    }
    .form-horizontal .col-sm-9 {
        padding-left: 15px;
    }
    .form-horizontal .form-control,
    .form-horizontal .input-group-addon {
        font-size: 1rem;
        padding: 0.5rem;
    }
    .form-horizontal .btn {
        font-size: 1rem;
        padding: 0.5rem 1rem;
        width: 100%;
    }
    .image-preview img {
        max-width: 100%;
        margin-bottom: 0.5rem;
    }
}
@media (min-width: 768px) {
    .form-horizontal .control-label {
        font-size: 0.9rem;
    }
    .form-horizontal .form-control,
    .form-horizontal .input-group-addon {
        font-size: 0.9rem;
    }
    .image-preview img {
        max-width: 150px;
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
    }
}
.image-preview {
    margin-top: 1rem;
}
.image-container {
    position: relative;
    display: inline-block;
}
.delete-btn {
    position: absolute;
    top: 5px;
    right: 5px;
    background: red;
    color: white;
    border: none;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    line-height: 24px;
    text-align: center;
    cursor: pointer;
    font-size: 0.8rem;
}
.alert {
    margin-bottom: 1rem;
}
</style>

<div class="row">
    <div class="col-12">
        <h1 class="page-header">Chỉnh Sửa Bất Động Sản #<?php echo htmlspecialchars($bdsId); ?></h1>
    </div>
</div>
<div class="panel panel-default">
    <div class="panel-heading clearfix">
        <h4 class="panel-title float-left">Chỉnh sửa bất động sản</h4>
        <div class="btn-group float-right">
            <a href="/QLBDS/rd/list" class="btn btn-warning btn-sm"><i class="fa fa-arrow-left"></i> Quay lại</a>
        </div>
    </div>
    <div class="panel-body">
        <?php if (isset($errors['general'])): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($errors['general']); ?></div>
        <?php endif; ?>
        <form action="/QLBDS/rd/edit/<?php echo $bdsId; ?>" method="POST" enctype="multipart/form-data" class="form-horizontal">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($bdsId); ?>">
            <div class="form-group <?php echo isset($errors['diaChi']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Địa chỉ <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <input type="text" name="diaChi" class="form-control" value="<?php echo htmlspecialchars($formData['diaChi'] ?? ''); ?>" required>
                    <?php if (isset($errors['diaChi'])): ?>
                        <span class="text-danger help-block"><?php echo htmlspecialchars($errors['diaChi']); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['quanHuyen']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Quận/Huyện <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <select name="quanHuyen" class="form-control" required>
                        <option value="">-- Chọn Quận/Huyện --</option>
                        <?php foreach ($quanHuyenList as $quan): ?>
                            <option value="<?php echo htmlspecialchars($quan['id']); ?>" <?php echo (isset($formData['quanHuyen']) && $formData['quanHuyen'] == $quan['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($quan['tenQuan']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['quanHuyen'])): ?>
                        <span class="text-danger help-block"><?php echo htmlspecialchars($errors['quanHuyen']); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['tenChuNha']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Tên Chủ Nhà</label>
                <div class="col-sm-9">
                    <input type="text" name="tenChuNha" class="form-control" value="<?php echo htmlspecialchars($formData['tenChuNha'] ?? ''); ?>">
                    <?php if (isset($errors['tenChuNha'])): ?>
                        <span class="text-danger help-block"><?php echo htmlspecialchars($errors['tenChuNha']); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['sdtChuNha']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Số Điện Thoại</label>
                <div class="col-sm-9">
                    <input type="tel" name="sdtChuNha" class="form-control" value="<?php echo htmlspecialchars($formData['sdtChuNha'] ?? ''); ?>" placeholder="VD: 0912345678 hoặc +84912345678">
                    <?php if (isset($errors['sdtChuNha'])): ?>
                        <span class="text-danger help-block"><?php echo htmlspecialchars($errors['sdtChuNha']); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['dienTich']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Diện Tích (m²) <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <div class="input-group">
                        <input type="number" name="dienTich" class="form-control" min="1" step="0.1" value="<?php echo htmlspecialchars($formData['dienTich'] ?? ''); ?>" required>
                        <span class="input-group-addon">m²</span>
                    </div>
                    <?php if (isset($errors['dienTich'])): ?>
                        <span class="text-danger help-block"><?php echo htmlspecialchars($errors['dienTich']); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['soTang']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Số Tầng <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <input type="number" name="soTang" class="form-control" min="1" value="<?php echo htmlspecialchars($formData['soTang'] ?? ''); ?>" required>
                    <?php if (isset($errors['soTang'])): ?>
                        <span class="text-danger help-block"><?php echo htmlspecialchars($errors['soTang']); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['matTien']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Mặt Tiền (m) <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <div class="input-group">
                        <input type="number" name="matTien" class="form-control" min="0.5" step="0.1" value="<?php echo htmlspecialchars($formData['matTien'] ?? ''); ?>" required>
                        <span class="input-group-addon">m</span>
                    </div>
                    <?php if (isset($errors['matTien'])): ?>
                        <span class="text-danger help-block"><?php echo htmlspecialchars($errors['matTien']); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['giaThue']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Giá Thuê (Triệu) <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <div class="input-group">
                        <input type="number" name="giaThue" class="form-control" min="0.1" step="0.1" value="<?php echo htmlspecialchars($formData['giaThue'] ?? ''); ?>" required>
                        <span class="input-group-addon">Triệu</span>
                    </div>
                    <?php if (isset($errors['giaThue'])): ?>
                        <span class="text-danger help-block"><?php echo htmlspecialchars($errors['giaThue']); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['hoaHong']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Hoa Hồng (%)</label>
                <div class="col-sm-9">
                    <div class="input-group">
                        <input type="number" name="hoaHong" class="form-control" min="0" max="100" step="0.1" value="<?php echo htmlspecialchars($formData['hoaHong'] ?? ''); ?>">
                        <span class="input-group-addon">%</span>
                    </div>
                    <?php if (isset($errors['hoaHong'])): ?>
                        <span class="text-danger help-block"><?php echo htmlspecialchars($errors['hoaHong']); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Thông Tin</label>
                <div class="col-sm-9">
                    <textarea name="thongTin" class="form-control" rows="4"><?php echo htmlspecialchars($formData['thongTin'] ?? ''); ?></textarea>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['trangThai']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Trạng Thái <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <?php foreach ($trangThaiList as $trangThai): ?>
                        <label class="radio-inline">
                            <input type="radio" name="trangThai" value="<?php echo htmlspecialchars($trangThai['tenTrangThai'] === 'Còn hàng' ? 'con_hang' : 'het_hang'); ?>" 
                                <?php echo (isset($formData['trangThai']) && $formData['trangThai'] == ($trangThai['tenTrangThai'] === 'Còn hàng' ? 'con_hang' : 'het_hang')) ? 'checked' : ''; ?>>
                            <?php echo htmlspecialchars($trangThai['tenTrangThai']); ?>
                        </label>
                    <?php endforeach; ?>
                    <?php if (isset($errors['trangThai'])): ?>
                        <span class="text-danger help-block"><?php echo htmlspecialchars($errors['trangThai']); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['cheDoHienThi']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Chế Độ Hiển Thị <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <label class="radio-inline">
                        <input type="radio" name="cheDoHienThi" value="public" <?php echo (isset($formData['cheDoHienThi']) && $formData['cheDoHienThi'] == 'public') ? 'checked' : ''; ?>> Công khai
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="cheDoHienThi" value="private" <?php echo (isset($formData['cheDoHienThi']) && $formData['cheDoHienThi'] == 'private') ? 'checked' : ''; ?>> Riêng tư
                    </label>
                    <?php if (isset($errors['cheDoHienThi'])): ?>
                        <span class="text-danger help-block"><?php echo htmlspecialchars($errors['cheDoHienThi']); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Ảnh Hiện Tại</label>
                <div class="col-sm-9">
                    <div class="image-preview">
                        <?php if (!empty($images)): ?>
                            <?php foreach ($images as $image): ?>
                                <div class="image-container">
                                    <img src="<?php echo htmlspecialchars($base_url . '/uploads/' . $image['image_path']); ?>" alt="Ảnh bất động sản">
                                    <button type="button" class="delete-btn" onclick="deleteImage(<?php echo htmlspecialchars($image['id']); ?>, this)">X</button>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>Chưa có ảnh nào.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['images']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Thêm Ảnh Mới</label>
                <div class="col-sm-9">
                    <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                    <p class="help-block">Chọn nhiều ảnh để thêm (ảnh cũ sẽ được giữ lại).</p>
                    <?php if (isset($errors['images'])): ?>
                        <span class="text-danger help-block"><?php echo htmlspecialchars($errors['images']); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group">
                <div class="col-sm-offset-3 col-sm-9">
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function deleteImage(imageId, button) {
    if (confirm('Bạn có chắc muốn xóa ảnh này?')) {
        fetch('/QLBDS/rd/deleteImage', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'imageId=' + encodeURIComponent(imageId)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                button.parentElement.remove();
                alert('Xóa ảnh thành công!');
            } else {
                alert('Xóa ảnh thất bại: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra khi xóa ảnh.');
        });
    }
}
</script>