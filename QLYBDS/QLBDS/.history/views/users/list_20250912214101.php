```php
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

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách nhân viên</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .table-container {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
        }
        .table-responsive {
            overflow-x: auto;
        }
        .table th, .table td {
            vertical-align: middle;
            padding: 12px;
        }
        .table th {
            background-color: #f1f3f5;
            font-weight: 600;
        }
        .table tbody tr:hover {
            background-color: #f8f9fa;
        }
        .btn-sm {
            padding: 6px 12px;
            font-size: 14px;
        }
        .card-user {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            margin-bottom: 15px;
            transition: transform 0.2s;
        }
        .card-user:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .card-user .card-body {
            padding: 15px;
        }
        .pagination {
            justify-content: center;
            margin-top: 20px;
        }
        .pagination .page-link {
            border-radius: 4px;
            margin: 0 3px;
        }
        .pagination .page-item.active .page-link {
            background-color: #007bff;
            border-color: #007bff;
        }
        @media (max-width: 767.98px) {
            .table-container {
                padding: 10px;
            }
            .table th, .table td {
                font-size: 14px;
                padding: 8px;
            }
            .btn-sm {
                font-size: 12px;
                padding: 5px 10px;
            }
        }
        @media (max-width: 575.98px) {
            .table {
                display: none;
            }
            .card-view {
                display: block;
            }
        }
        @media (min-width: 576px) {
            .card-view {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Hiển thị thông báo flash -->
    <?php if (isset($_SESSION['flash_success'])): ?>
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php 
                    echo htmlspecialchars($_SESSION['flash_success']); 
                    unset($_SESSION['flash_success']); 
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['flash_error'])): ?>
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php 
                    echo htmlspecialchars($_SESSION['flash_error']); 
                    unset($_SESSION['flash_error']); 
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>

    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="page-header">Quản lý nhân viên</h1>
            </div>
        </div>

        <div class="table-container">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Danh sách nhân viên</h4>
                <div class="btn-group">
                    <a href="javascript:history.back();" class="btn btn-warning btn-sm"><i class="fas fa-arrow-left"></i> Quay lại</a>
                    <?php if ($isAdmin): ?>
                        <a href="/QLBDS/admin/user/add" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Thêm mới</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Table View -->
            <div class="table-responsive">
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
                                            <a href="/QLBDS/users/change_password/<?php echo htmlspecialchars($user['id']); ?>" class="btn btn-primary btn-sm me-1"><i class="fas fa-edit"></i> Sửa</a>
                                            <button class="btn btn-danger btn-sm delete-user" data-id="<?php echo htmlspecialchars($user['id']); ?>" data-fullname="<?php echo htmlspecialchars($user['fullname']); ?>"><i class="fas fa-trash"></i> Xóa</button>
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

            <!-- Card View for Mobile -->
            <div class="card-view">
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $user): ?>
                        <div class="card card-user">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($user['fullname']); ?></h5>
                                <p class="card-text"><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                                <p class="card-text"><strong>Vai trò:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
                                <?php if ($isAdmin): ?>
                                    <div class="d-flex gap-2">
                                        <a href="/QLBDS/users/change_password/<?php echo htmlspecialchars($user['id']); ?>" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i> Sửa</a>
                                        <button class="btn btn-danger btn-sm delete-user" data-id="<?php echo htmlspecialchars($user['id']); ?>" data-fullname="<?php echo htmlspecialchars($user['fullname']); ?>"><i class="fas fa-trash"></i> Xóa</button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-warning text-center">Không có dữ liệu</div>
                <?php endif; ?>
            </div>

            <!-- Phân trang -->
            <div class="row">
                <div class="col-12">
                    <ul class="pagination">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="/QLBDS/users/list?page=<?php echo $page - 1; ?>" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                <a class="page-link" href="/QLBDS/users/list?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        <?php if ($page < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="/QLBDS/users/list?page=<?php echo $page + 1; ?>" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS and jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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
</body>
</html>
```