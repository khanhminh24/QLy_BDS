<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Đảm bảo các biến tồn tại
$errors = isset($errors) ? $errors : [];
$formData = isset($formData) ? $formData : [];
$quanHuyenList = isset($quanHuyenList) ? $quanHuyenList : [];
$trangThaiList = isset($trangThaiList) ? $trangThaiList : [];
$base_url = isset($base_url) ? $base_url : '/QLBDS';
?>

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
        <?php if (isset($errors['general'])): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($errors['general']); ?></div>
        <?php endif; ?>
        <form action="/QLBDS/rd/screate" method="POST" enctype="multipart/form-data" class="form-horizontal">
            <div class="form-group <?php echo isset($errors['diaChi']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Địa chỉ <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <input type="text" name="diaChi" class="form-control" value="<?php echo htmlspecialchars($formData['diaChi'] ?? ''); ?>" required>
                    <?php if (isset($errors['diaChi'])): ?>
                        <span class="text-danger help-block"><?php echo $errors['diaChi']; ?></span>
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
                        <span class="text-danger help-block"><?php echo $errors['quanHuyen']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['tenChuNha']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Tên Chủ Nhà</label>
                <div class="col-sm-9">
                    <input type="text" name="tenChuNha" class="form-control" value="<?php echo htmlspecialchars($formData['tenChuNha'] ?? ''); ?>">
                    <?php if (isset($errors['tenChuNha'])): ?>
                        <span class="text-danger help-block"><?php echo $errors['tenChuNha']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['sdtChuNha']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Số Điện Thoại</label>
                <div class="col-sm-9">
                    <input type="tel" name="sdtChuNha" class="form-control" value="<?php echo htmlspecialchars($formData['sdtChuNha'] ?? ''); ?>" placeholder="VD: 0912345678 hoặc +84912345678">
                    <?php if (isset($errors['sdtChuNha'])): ?>
                        <span class="text-danger help-block"><?php echo $errors['sdtChuNha']; ?></span>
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
                        <span class="text-danger help-block"><?php echo $errors['dienTich']; ?></span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-group <?php echo isset($errors['soTang']) ? 'has-error' : ''; ?>">
                <label class="col-sm-3 control-label">Số Tầng <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <input type="number" name="soTang" class="form-control" min="1" value="<?php echo htmlspecialchars($formData['soTang'] ?? ''); ?>" required>
                    <?php if (isset($errors['soTang'])): ?>
                        <span class="text-danger help-block"><?php echo $errors['soTang']; ?></span>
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
                        <span class="text-danger help-block"><?php echo $errors['matTien']; ?></span>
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
                        <span class="text-danger help-block"><?php echo $errors['giaThue']; ?></span>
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
                        <span class="text-danger help-block"><?php echo $errors['hoaHong']; ?></span>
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
                                <?php echo (isset($formData['trangThai']) && $formData['trangThai'] == ($trangThai['tenTrangThai'] === 'Còn hàng' ? 'con_hang' : 'het_hang')) ? 'checked' : ($trangThai['tenTrangThai'] === 'Còn hàng' && !isset($formData['trangThai']) ? 'checked' : ''); ?>>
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