<?php
// Khởi động session nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Đảm bảo các biến tồn tại
$user = isset($user) ? $user : [];
$errors = isset($errors) ? $errors : [];
$success = isset($success) ? $success : '';
$base_url = isset($base_url) ? $base_url : '/QLBDS';
?>

<div class="row">
    <div class="col-md-12">
        <h1 class="page-header">Thay đổi mật khẩu cho nhân viên: <?php echo htmlspecialchars($user['fullname']); ?></h1>
    </div>
</div>

<div class="panel panel-default">
    <div class="panel-heading">
        <h4 class="panel-title">Thay đổi mật khẩu</h4>
    </div>
    <div class="panel-body">
        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form method="post" id="changePasswordForm">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? bin2hex(random_bytes(32))); ?>">
            <div class="form-group">
                <label for="new_password">Mật khẩu mới</label>
                <input type="password" class="form-control" id="new_password" name="new_password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Xác nhận mật khẩu</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit" class="btn btn-success">Cập nhật mật khẩu</button>
            <a href="/QLBDS/users/list" class="btn btn-default">Quay lại</a>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#changePasswordForm").validate({
        rules: {
            new_password: {
                required: true,
                minlength: 6
            },
            confirm_password: {
                required: true,
                equalTo: "#new_password"
            }
        },
        messages: {
            new_password: {
                required: "Vui lòng nhập mật khẩu mới.",
                minlength: "Mật khẩu phải có ít nhất 6 ký tự."
            },
            confirm_password: {
                required: "Vui lòng xác nhận mật khẩu.",
                equalTo: "Mật khẩu xác nhận không khớp."
            }
        },
        errorPlacement: function(error, element) {
            error.appendTo(element.closest(".form-group"));
            error.addClass("text-danger");
        }
    });
});
</script>