<?php
// Khởi động session nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Đảm bảo các biến tồn tại
$users = $users ?? [];
$total = $total ?? 0;
$totalPages = $totalPages ?? 1;
$page = $page ?? (isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1);
$base_url = $base_url ?? '/QLBDS';
$isAdmin = $isAdmin ?? (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
?>

<!-- Flash messages -->
<?php if (isset($_SESSION['flash_success'])): ?>
    <div class="alert alert-success">
        <?php echo htmlspecialchars($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?>
    </div>
<?php endif; ?>
<?php if (isset($_SESSION['flash_error'])): ?>
    <div class="alert alert-danger">
        <?php echo htmlspecialchars($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-12">
        <h1 class="page-header">Quản lý nhân viên</h1>
    </div>
</div>

<div class="card shadow-sm rounded-lg mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Danh sách nhân viên</h4>
        <div class="btn-group">
            <a href="javascript:history.back();" class="btn btn-warning btn-sm">
                <i class="fa fa-arrow-left"></i> Quay lại
            </a>
            <?php if ($isAdmin): ?>
                <a href="/QLBDS/admin/user/add" class="btn btn-success btn-sm">
                    <i class="fa fa-plus"></i> Thêm mới
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="card-body">
        <!-- TABLE VIEW cho màn hình >= md -->
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle">
                <thead class="thead-light">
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
                                <td>
                                    <span class="badge badge-<?php echo $user['role'] === 'admin' ? 'danger' : ($user['role'] === 'manager' ? 'info' : 'secondary'); ?>">
                                        <?php echo htmlspecialchars($user['role']); ?>
                                    </span>
                                </td>
                                <?php if ($isAdmin): ?>
                                    <td>
                                        <a href="/QLBDS/users/change_password/<?php echo $user['id']; ?>" class="btn btn-primary btn-sm">
                                            <i class="fa fa-edit"></i> Sửa
                                        </a>
                                        <button class="btn btn-danger btn-sm delete-user" data-id="<?php echo $user['id']; ?>" data-fullname="<?php echo htmlspecialchars($user['fullname']); ?>">
                                            <i class="fa fa-trash"></i> Xóa
                                        </button>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="<?php echo $isAdmin ? 5 : 4; ?>" class="text-center">Không có dữ liệu</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- CARD VIEW cho mobile -->
        <div class="d-md-none">
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $user): ?>
                    <div class="card mb-3 border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title mb-2"><?php echo htmlspecialchars($user['fullname']); ?></h5>
                            <p class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                            <p class="mb-1"><strong>Vai trò:</strong> 
                                <span class="badge badge-<?php echo $user['role'] === 'admin' ? 'danger' : ($user['role'] === 'manager' ? 'info' : 'secondary'); ?>">
                                    <?php echo htmlspecialchars($user['role']); ?>
                                </span>
                            </p>
                            <?php if ($isAdmin): ?>
                                <div class="mt-3 d-flex gap-2">
                                    <a href="/QLBDS/users/change_password/<?php echo $user['id']; ?>" class="btn btn-primary btn-sm flex-fill">
                                        <i class="fa fa-edit"></i> Sửa
                                    </a>
                                    <button class="btn btn-danger btn-sm flex-fill delete-user" data-id="<?php echo $user['id']; ?>" data-fullname="<?php echo htmlspecialchars($user['fullname']); ?>">
                                        <i class="fa fa-trash"></i> Xóa
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-warning">Không có dữ liệu</div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            <ul class="pagination">
                <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="/QLBDS/users/list?page=<?php echo $page - 1; ?>">«</a>
                    </li>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                        <a class="page-link" href="/QLBDS/users/list?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                    <li class="page-item">
                        <a class="page-link" href="/QLBDS/users/list?page=<?php echo $page + 1; ?>">»</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<!-- JS xóa nhân viên -->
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
                    alert(response.message);
                    if (response.success) location.reload();
                },
                error: function() {
                    alert('Lỗi khi xóa nhân viên. Vui lòng thử lại.');
                }
            });
        }
    });
});
</script>
