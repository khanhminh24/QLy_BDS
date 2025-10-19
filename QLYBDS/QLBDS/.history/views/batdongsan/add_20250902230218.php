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
        <form action="index.php?action=add" method="POST" enctype="multipart/form-data" class="form-horizontal">
            <div class="form-group">
                <label class="col-sm-3 control-label">Địa chỉ <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <input type="text" name="diaChi" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Quận/Huyện <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <select name="quanHuyen" class="form-control" required>
                        <option value="">-- Chọn Quận/Huyện --</option>
                        <?php foreach ($controller->getAllQuan() as $quan): ?>
                            <option value="<?php echo $quan['id']; ?>"><?php echo htmlspecialchars($quan['tenQuan']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Tên Chủ Nhà</label>
                <div class="col-sm-9">
                    <input type="text" name="tenChuNha" class="form-control">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Số Điện Thoại</label>
                <div class="col-sm-9">
                    <input type="tel" name="sdtChuNha" class="form-control" pattern="^(\+84|0)\d{9,10}$" placeholder="VD: 0912345678 hoặc +84912345678">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Diện Tích (m²) <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <div class="input-group">
                        <input type="number" name="dienTich" class="form-control" min="1" step="0.1" required>
                        <span class="input-group-addon">m²</span>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Số Tầng <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <input type="number" name="soTang" class="form-control" min="1" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Mặt Tiền (m) <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <div class="input-group">
                        <input type="number" name="matTien" class="form-control" min="0.5" step="0.1" required>
                        <span class="input-group-addon">m</span>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Giá Thuê (Triệu) <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <div class="input-group">
                        <input type="number" name="giaThue" class="form-control" min="0.1" step="0.1" required>
                        <span class="input-group-addon">Triệu</span>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Hoa Hồng (%)</label>
                <div class="col-sm-9">
                    <div class="input-group">
                        <input type="number" name="hoaHong" class="form-control" min="0" max="100" step="0.1">
                        <span class="input-group-addon">%</span>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Thông Tin</label>
                <div class="col-sm-9">
                    <textarea name="thongTin" class="form-control" rows="4"></textarea>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Trạng Thái <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <?php foreach ($controller->getAllTrangThai() as $trangThai): ?>
                        <label class="radio-inline">
                            <input type="radio" name="trangThai" value="<?php echo $trangThai['tenTrangThai'] === 'Còn hàng' ? 'con_hang' : 'het_hang'; ?>" <?php echo $trangThai['tenTrangThai'] === 'Còn hàng' ? 'checked' : ''; ?>>
                            <?php echo htmlspecialchars($trangThai['tenTrangThai']); ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Chế Độ Hiển Thị <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                    <label class="radio-inline">
                        <input type="radio" name="cheDoHienThi" value="public" checked> Công khai
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="cheDoHienThi" value="private"> Riêng tư
                    </label>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Ảnh Bất Động Sản</label>
                <div class="col-sm-9">
                    <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                </div>
            </div>
            <div class="form-group">
                <div class="col-sm-offset-3 col-sm-9">
                    <button type="submit" class="btn btn-primary">Lưu</button>
                </div>
            </div>
        </form>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
        <script>
            $(document).ready(function () {
                $.validator.setDefaults({
                    debug: false, // Disable debug mode to prevent alerts
                    onsubmit: true, // Validate on submit
                    onfocusout: function(element) { $(element).valid(); }, // Validate on focus out
                    onkeyup: function(element) { $(element).valid(); }, // Validate on keyup
                    onclick: function(element) { $(element).valid(); } // Validate on click for radios/checkboxes
                });

                $.validator.addMethod("filesize", function (value, element, param) {
                    let isValid = true;
                    if (element.files.length > 0) {
                        for (let i = 0; i < element.files.length; i++) {
                            if (element.files[i].size > param) {
                                isValid = false;
                                break;
                            }
                        }
                    }
                    return isValid;
                }, "File vượt quá dung lượng cho phép.");

                $("form").validate({
                    rules: {
                        diaChi: { required: true, minlength: 5 },
                        quanHuyen: { required: true },
                        tenChuNha: { maxlength: 100 },
                        sdtChuNha: { pattern: /^(\+84|0)\d{9,10}$/ },
                        dienTich: { required: true, number: true, min: 1 },
                        soTang: { required: true, digits: true, min: 1 },
                        matTien: { required: true, number: true, min: 0.5 },
                        giaThue: { required: true, number: true, min: 0.1 },
                        hoaHong: { number: true, min: 0, max: 100 },
                        trangThai: { required: true },
                        cheDoHienThi: { required: true },
                        "images[]": { extension: "jpg|jpeg|png|gif", filesize: 5 * 1024 * 1024 }
                    },
                    messages: {
                        diaChi: { required: "Vui lòng nhập địa chỉ", minlength: "Địa chỉ phải có ít nhất 5 ký tự" },
                        quanHuyen: { required: "Vui lòng chọn quận/huyện" },
                        sdtChuNha: { pattern: "Số điện thoại không hợp lệ (0912345678 hoặc +84912345678)" },
                        dienTich: { required: "Vui lòng nhập diện tích", number: "Diện tích phải là số", min: "Diện tích phải lớn hơn 0" },
                        soTang: { required: "Vui lòng nhập số tầng", digits: "Số tầng phải là số nguyên", min: "Số tầng phải >= 1" },
                        matTien: { required: "Vui lòng nhập mặt tiền", number: "Mặt tiền phải là số", min: "Mặt tiền phải >= 0.5m" },
                        giaThue: { required: "Vui lòng nhập giá thuê", number: "Giá thuê phải là số", min: "Giá thuê phải > 0" },
                        hoaHong: { number: "Hoa hồng phải là số", min: "Không được nhỏ hơn 0%", max: "Không được lớn hơn 100%" },
                        trangThai: { required: "Vui lòng chọn trạng thái" },
                        cheDoHienThi: { required: "Vui lòng chọn chế độ hiển thị" },
                        "images[]": { extension: "Chỉ cho phép ảnh JPG, JPEG, PNG, GIF", filesize: "Mỗi ảnh không được vượt quá 5MB" }
                    },
                    errorElement: "span",
                    errorClass: "text-danger help-block",
                    highlight: function (element) {
                        $(element).closest(".form-group").addClass("has-error");
                    },
                    unhighlight: function (element) {
                        $(element).closest(".form-group").removeClass("has-error");
                    },
                    errorPlacement: function (error, element) {
                        if (element.parent(".input-group").length) {
                            error.insertAfter(element.parent());
                        } else if (element.is(":radio") || element.is(":checkbox")) {
                            error.appendTo(element.closest(".col-sm-9"));
                        } else {
                            error.insertAfter(element);
                        }
                    },
                    showErrors: function (errorMap, errorList) {
                        // Clear previous errors
                        this.currentElements.each(function() {
                            $(this).closest(".form-group").find("span.text-danger").remove();
                        });
                        // Display new errors
                        for (var i = 0; i < errorList.length; i++) {
                            var error = errorList[i];
                            var $element = $(error.element);
                            var $error = $("<span>").addClass("text-danger help-block").text(error.message);
                            if ($element.parent(".input-group").length) {
                                $error.insertAfter($element.parent());
                            } else if ($element.is(":radio") || $element.is(":checkbox")) {
                                $error.appendTo($element.closest(".col-sm-9"));
                            } else {
                                $error.insertAfter($element);
                            }
                            $element.closest(".form-group").addClass("has-error");
                        }
                    },
                    invalidHandler: function (event, validator) {
                        // Prevent default alert behavior
                        event.preventDefault();
                    }
                });
            });
        </script>
    </div>
</div>