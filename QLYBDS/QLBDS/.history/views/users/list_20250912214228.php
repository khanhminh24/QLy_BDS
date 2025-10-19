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
  <div class="col-12">
    <h1 class="page-header mb-4">Quản lý nhân viên</h1>
  </div>
</div>

<!-- Flash messages -->
<?php if (isset($_SESSION['flash_success'])): ?>
  <div class="alert alert-success shadow-sm rounded">
    <?php echo htmlspecialchars($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?>
  </div>
<?php endif; ?>
<?php if (isset($_SESSION['flash_error'])): ?>
  <div class="alert alert-danger shadow-sm rounded">
    <?php echo htmlspecialchars($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?>
  </div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-3 mb-4">
  <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
    <h4 class="mb-0 fw-bold">Danh sách nhân viên</h4>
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
    <!-- Desktop: bảng -->
    <div class="table-responsive d-none d-lg-block">
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>STT</th>
            <th>Email</th>
            <th>Họ tên</th>
            <th>Vai trò</th>
            <?php if ($isAdmin): ?><th>Thao tác</th><?php endif; ?>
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
                  <span class="badge bg-primary"><?php echo htmlspecialchars($user['role']); ?></span>
                </td>
                <?php if ($isAdmin): ?>
                  <td>
                    <a href="/QLBDS/users/change_password/<?php echo htmlspecialchars($user['id']); ?>" class="btn btn-outline-primary btn-sm">
                      <i class="fa fa-edit"></i> Sửa
                    </a>
                    <button class="btn btn-outline-danger btn-sm delete-user"
                      data-id="<?php echo htmlspecialchars($user['id']); ?>"
                      data-fullname="<?php echo htmlspecialchars($user['fullname']); ?>">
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

    <!-- Mobile & Tablet: card grid -->
    <div class="row row-cols-1 row-cols-md-2 g-3 d-lg-none">
      <?php if (!empty($users)): ?>
        <?php foreach ($users as $user): ?>
          <div class="col">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body">
                <h5 class="card-title mb-2 fw-bold"><?php echo htmlspecialchars($user['fullname']); ?></h5>
                <p class="mb-1"><i class="fa fa-envelope text-secondary"></i> <?php echo htmlspecialchars($user['email']); ?></p>
                <p class="mb-1"><i class="fa fa-user-tag text-secondary"></i> 
                  <span class="badge bg-primary"><?php echo htmlspecialchars($user['role']); ?></span>
                </p>
                <?php if ($isAdmin): ?>
                  <div class="d-flex gap-2 mt-3">
                    <a href="/QLBDS/users/change_password/<?php echo htmlspecialchars($user['id']); ?>" class="btn btn-sm btn-outline-primary flex-fill">
                      <i class="fa fa-edit"></i> Sửa
                    </a>
                    <button class="btn btn-sm btn-outline-danger flex-fill delete-user"
                      data-id="<?php echo htmlspecialchars($user['id']); ?>"
                      data-fullname="<?php echo htmlspecialchars($user['fullname']); ?>">
                      <i class="fa fa-trash"></i> Xóa
                    </button>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col">
          <div class="alert alert-warning mb-0">Không có dữ liệu</div>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Pagination -->
  <div class="card-footer bg-white border-0">
    <nav>
      <ul class="pagination justify-content-center mb-0">
        <?php if ($page > 1): ?>
          <li class="page-item"><a class="page-link" href="/QLBDS/users/list?page=<?php echo $page - 1; ?>">«</a></li>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
            <a class="page-link" href="/QLBDS/users/list?page=<?php echo $i; ?>"><?php echo $i; ?></a>
          </li>
        <?php endfor; ?>
        <?php if ($page < $totalPages): ?>
          <li class="page-item"><a class="page-link" href="/QLBDS/users/list?page=<?php echo $page + 1; ?>">»</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</div>

<script>
$(function() {
  $('.delete-user').on('click', function() {
    var userId = $(this).data('id');
    var fullname = $(this).data('fullname');
    if (confirm('Bạn có chắc muốn xóa nhân viên "' + fullname + '"?')) {
      $.ajax({
        url: '/QLBDS/users/delete',
        type: 'POST',
        data: { id: userId },
        dataType: 'json',
        success: function(res) {
          alert(res.message);
          if (res.success) location.reload();
        },
        error: function() {
          alert('Lỗi khi xóa nhân viên. Vui lòng thử lại.');
        }
      });
    }
  });
});
</script>
