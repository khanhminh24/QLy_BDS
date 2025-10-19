<?php
$base_url = '/QLBDS';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu</title>
    <link href="<?php echo $base_url; ?>/public/css/admin/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo $base_url; ?>/public/css/admin/font-awesome.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="row">
    <div class="col-md-12">
        <h1 class="page-header">Đổi mật khẩu</h1>
    </div>
</div>

<div class="panel panel-default">
    <div class="panel-heading clearfix">
        <h4 class="panel-title pull-left">Đổi mật khẩu</h4>
        <div class="btn-group pull-right">
            <a href="/QLBDS/rd/list" class="btn btn-warning btn-sm">
                <i class="fa fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </div>
    <div class="panel-body">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $e) echo htmlspecialchars($e) . "<br>"; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <form action="/QLBDS/account/change_password" method="POST" class="form-horizontal">
            <div class="form-group">
                <label class="col-sm-3 control-label">Mật khẩu hiện tại</label>
                <div class="col-sm-9">
                    <input type="password" name="current_password" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Mật khẩu mới</label>
                <div class="col-sm-9">
                    <input type="password" name="new_password" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-3 control-label">Xác nhận mật khẩu mới</label>
                <div class="col-sm-9">
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <div class="col-sm-offset-3 col-sm-9">
                    <button type="submit" class="btn btn-primary">Đổi mật khẩu</button>
                </div>
            </div>
        </form>
    </div>
</div>

        </div>
    </div>
</body>
</html>