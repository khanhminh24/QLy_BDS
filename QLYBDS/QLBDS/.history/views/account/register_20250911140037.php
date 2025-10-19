<?php
$base_url = '/QLBDS';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký</title>
    <link href="<?php echo $base_url; ?>/public/css/admin/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo $base_url; ?>/public/css/admin/font-awesome.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-4 col-md-offset-4">
                <div class="login-panel panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Đăng ký</h3>
                    </div>
                    <div class="panel-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <form method="post" action="/QLBDS/account/register">
                            <div class="form-group">
                                <input class="form-control" placeholder="Tên đăng nhập" name="username" type="text" required>
                            </div>
                            <div class="form-group">
                                <input class="form-control" placeholder="Email" name="email" type="email" required>
                            </div>
                            <div class="form-group">
                                <input class="form-control" placeholder="Họ và tên" name="fullname" type="text" required>
                            </div>
                            <div class="form-group">
                                <input class="form-control" placeholder="Mật khẩu" name="password" type="password" required>
                            </div>
                            <div class="form-group">
                                <input class="form-control" placeholder="Xác nhận mật khẩu" name="confirm_password" type="password" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Đăng ký</button>
                            <p class="text-center m-t-20"><a href="/QLBDS/account/login">Đã có tài khoản? Đăng nhập</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>