<?php
$base_url = '/QLBDS';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>401 - Không có quyền truy cập</title>
    <link href="<?php echo $base_url; ?>/public/css/admin/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo $base_url; ?>/public/css/admin/font-awesome.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>401 - Không có quyền truy cập</h1>
                <p>Bạn không có quyền thực hiện hành động này. Vui lòng liên hệ quản trị viên.</p>
                <a href="/QLBDS/rd/list" class="btn btn-primary">Quay lại danh sách</a>
            </div>
        </div>
    </div>
</body>
</html>