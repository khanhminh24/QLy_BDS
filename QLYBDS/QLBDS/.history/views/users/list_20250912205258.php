<?php
// Khởi động session nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Đảm bảo các biến tồn tại
$users = isset($users) ? $users : [];
$total = isset($total) ? $total : 0;
$totalPages = isset($totalPages) ? $totalPages : 1;
$page = isset($page) ? (int)$page : (isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1);
$base_url = isset($base_url) ? $base_url : '/QLBDS';
$isAdmin = isset($isAdmin) ? $isAdmin : (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
?>

<!-- Hiển thị thông báo flash -->
<?php if (isset($_SESSION['flash_success'])): ?>
    <div class="alert alert-success">
        <?php 
            echo htmlspecialchars($_SESSION['flash_success']); 
            unset($_SESSION['flash_success']); 
        ?>
    </div>
<?php endif; ?>
<?php if (isset($_SESSION['flash_error'])): ?>
    <div class="alert alert-danger">
        <?php 
            echo htmlspecialchars($_SESSION['flash_error']); 
            unset($_SESSION['flash_error']); 
        ?>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-12">
        <h1 class="page-header">Quản lý nhân viên</h1>
    </div>
</div>

<div class="panel panel-default">
    <div class="panel-heading clearfix">
        <h4 class="panel-title pull-left">Danh sách nhân viên</h4>
        <div class="btn-group pull-right">
            <a href="javascript:history.back();" class="btn btn-warning btn-sm"><i class="fa fa-arrow-left"></i> Quay lại</a>
            <?php if ($isAdmin): ?>
                <a href="/QLBDS/account/register" class="btn btn-success btn-sm"><i class="fa fa-plus"></i> Thêm mới</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="panel-body">
        <!-- TABLE CHO DESKTOP -->
        <div class="table-responsive hidden-xs">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Email</th>
                        <th>Họ tên</th>
                        <th>Vai trò</th>
                        <?php if ($isAdmin): ?>
                            <th>Thao tác</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php $stt = ($page - 1) * 50 + 1; ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $stt++; ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                                <td><?php echo htmlspecialchars($user['role']); ?></td>
                                <?php if ($isAdmin): ?>
                                    <td>
                                        <a href="/QLBDS/users/change_password/<?php echo htmlspecialchars($user['id']); ?>" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> Sửa</a>
                                        <button class="btn btn-danger btn-sm delete-user" data-id="<?php echo htmlspecialchars($user['id']); ?>" data-fullname="<?php echo htmlspecialchars($user['fullname']); ?>"><i class="fa fa-trash"></i> Xóa</button>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="<?php echo $isAdmin ? 5 : 4; ?>">Không có dữ liệu</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- CARD VIEW CHO MOBILE -->
        <div class="visible-xs">
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $user): ?>
                    <div class="panel panel-info" style="margin-bottom: 15px;">
                        <div class="panel-heading">
                            <strong><?php echo htmlspecialchars($user['fullname']); ?></strong>
                        </div>
                        <div class="panel-body">
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                            <p><strong>Vai trò:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
                            <?php if ($isAdmin): ?>
                                <div class="btn-group btn-group-justified" style="margin-top:10px;">
                                    <a href="/QLBDS/users/change_password/<?php echo htmlspecialchars($user['id']); ?>" class="btn btn-primary"><i class="fa fa-edit"></i> Sửa</a>
                                    <button class="btn btn-danger delete-user" data-id="<?php echo htmlspecialchars($user['id']); ?>" data-fullname="<?php echo htmlspecialchars($user['fullname']); ?>"><i class="fa fa-trash"></i> Xóa</button>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-warning">Không có dữ liệu</div>
            <?php endif; ?>
        </div>

        <!-- Phân trang -->
        <div class="row">
            <div class="col-md-12 text-center">
                <ul class="pagination">
                    <?php if ($page > 1): ?>
                        <li><a href="/QLBDS/users/list?page=<?php echo $page - 1; ?>" aria-label="Previous"><span aria-hidden="true">«</span></a></li>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li <?php echo $i == $page ? 'class="active"' : ''; ?>><a href="/QLBDS/users/list?page=<?php echo $i; ?>"><?php echo $i; ?></a></li>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <li><a href="/QLBDS/users/list?page=<?php echo $page + 1; ?>" aria-label="Next"><span aria-hidden="true">»</span></a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript xử lý xóa nhân viên -->
<script>
$(document).ready(function() {
    $('.delete-user').on('click', function() {
        var userId = $(this).data('id');
        var fullname = $(this).data('fullname');
        if (confirm('Bạn có chắc muốn xóa nhân viên "' + fullname + '"?')) {
            $.ajax({
                url: '/QLBDS/users/delete',
                type: 'POST',
                data: { id: userId },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        location.reload();
                    } else {
                        alert(response.message);
                    }
                },
                error: function() {
                    alert('Lỗi khi xóa nhân viên. Vui lòng thử lại.');
                }
            });
        }
    });
});
</script>