<?php
// Khởi động session nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Đảm bảo các biến tồn tại
$filter = isset($filter) ? $filter : $_GET;
$users = isset($users) ? $users : [];
$total = isset($total) ? $total : 0;
$totalPages = isset($totalPages) ? $totalPages : 1;
$page = isset($page) ? (int)$page : (isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1);
$isAdmin = isset($isAdmin) ? $isAdmin : (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
$base_url = isset($base_url) ? $base_url : '/QLBDS';
?>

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
                <a href="/QLBDS/admin/user/add" class="btn btn-success btn-sm"><i class="fa fa-plus"></i> Thêm mới</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="panel-body">
        <form method="get" id="adminForm" name="adminForm">
            <input type="hidden" name="action" value="list">
            <div class="row" style="margin-bottom:10px;">
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-5 col-xs-12">
                            <div class="form-group">
                                <input class="form-control input-sm" id="Filter_Keyword" name="keyword" placeholder="Tìm theo email hoặc họ tên" type="text" value="<?php echo htmlspecialchars($filter['keyword'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="col-md-7 col-xs-12">
                            <div class="row">
                                <div class="col-md-6 col-xs-6">
                                    <div class="form-group">
                                        <select class="form-control input-sm" id="Filter_Role" name="role">
                                            <option value="">- Vai trò -</option>
                                            <option value="manager" <?php echo ($filter['role'] ?? '') == 'manager' ? 'selected' : ''; ?>>Manager</option>
                                            <option value="user" <?php echo ($filter['role'] ?? '') == 'user' ? 'selected' : ''; ?>>User</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xs-6">
                                    <div class="form-group">
                                        <button class="btn btn-success btn-sm" type="submit"><i class="fa fa-search"></i> Lọc</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <div class="row">
            <div class="col-md-12">
                <div class="mgb10"><span>Tổng: </span><span class="text-info"><?php echo $total; ?> nhân viên</span></div>
                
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
                                        <td><span class="label label-info"><?php echo htmlspecialchars($user['role']); ?></span></td>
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
                <div class="visible-xs" style="overflow-x: hidden;">
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <div class="panel panel-info" style="margin-bottom: 15px; max-width: 100%;">
                                <div class="panel-heading" style="word-wrap: break-word; overflow: hidden;">
                                    <strong><?php echo htmlspecialchars($user['fullname']); ?></strong>
                                </div>
                                <div class="panel-body" style="word-wrap: break-word; overflow-x: hidden;">
                                    <p style="margin-bottom: 5px;"><strong>Email:</strong> <span style="word-break: break-all;"><?php echo htmlspecialchars($user['email']); ?></span></p>
                                    <p style="margin-bottom: 5px;"><strong>Vai trò:</strong> <span class="label label-info"><?php echo htmlspecialchars($user['role']); ?></span></p>
                                    <?php if ($isAdmin): ?>
                                        <div class="btn-group btn-group-justified" style="margin-top: 10px;">
                                            <a href="/QLBDS/users/change_password/<?php echo htmlspecialchars($user['id']); ?>" class="btn btn-primary" style="font-size: 14px; padding: 6px 12px;"><i class="fa fa-edit"></i> Sửa</a>
                                            <a href="/QLBDS/users/delete/<?php echo htmlspecialchars($user['id']); ?>" class="btn btn-danger" style="font-size: 14px; padding: 6px 12px;" onclick="return confirm('Bạn có chắc muốn xóa nhân viên \"<?php echo htmlspecialchars($user['fullname']); ?>\"?');"><i class="fa fa-trash"></i> Xóa</a>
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

        <!-- Phân trang -->
        <div class="row">
            <div class="col-md-12 text-center">
                <ul class="pagination">
                    <?php if ($page > 1): ?>
                        <li><a href="/QLBDS/users/list?page=<?php echo $page - 1; ?>&<?php echo http_build_query($filter); ?>" aria-label="Previous"><span aria-hidden="true">«</span></a></li>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li <?php echo $i == $page ? 'class="active"' : ''; ?>><a href="/QLBDS/users/list?page=<?php echo $i; ?>&<?php echo http_build_query($filter); ?>"><?php echo $i; ?></a></li>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <li><a href="/QLBDS/users/list?page=<?php echo $page + 1; ?>&<?php echo http_build_query($filter); ?>" aria-label="Next"><span aria-hidden="true">»</span></a></li>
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