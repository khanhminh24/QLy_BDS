<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Đăng nhập</title>

  <!-- Bootstrap CSS -->
  <link href="/QLBDS/public/css/admin/bootstrap.min.css" rel="stylesheet" />
  <link href="/QLBDS/public/css/admin/font-awesome.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />

  <script src="/QLBDS/public/js/admin/jquery.min.js"></script>
  <script src="/QLBDS/public/js/admin/jquery.validate.min.js"></script>
  <script src="/QLBDS/public/js/admin/bootstrap.min.js"></script>

  <style>
    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #667eea, #764ba2);
      font-family: 'Segoe UI', sans-serif;
      padding: 10px;
    }
    .login-panel {
      width: 100%;
      max-width: 400px;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 10px 35px rgba(0,0,0,0.3);
      animation: fadeIn 0.8s ease-in-out;
    }
    .panel-heading {
      background: linear-gradient(135deg, #5f2c82, #49a09d);
      padding: 25px;
      text-align: center;
      color: #fff;
    }
    .panel-heading h3 {
      font-size: 24px;
      margin: 0;
      font-weight: 700;
    }
    .panel-body {
      background: #fff;
      padding: 30px 25px;
    }
    .form-group {
      margin-bottom: 20px;
      position: relative;
    }
    .form-group .fa {
      position: absolute;
      top: 50%;
      left: 12px;
      transform: translateY(-50%);
      color: #888;
    }
    .form-control {
      border-radius: 12px;
      padding: 12px 12px 12px 40px;
      border: 1px solid #ddd;
      transition: 0.3s;
      font-size: 15px;
    }
    .form-control:focus {
      border-color: #667eea;
      box-shadow: 0 0 8px rgba(102,126,234,0.5);
    }
    .btn-success {
      background: linear-gradient(135deg, #667eea, #764ba2);
      border: none;
      border-radius: 12px;
      padding: 12px;
      font-size: 16px;
      font-weight: bold;
      color: #fff;
      transition: transform 0.2s, box-shadow 0.3s;
    }
    .btn-success:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }
    .extra-links {
      margin-top: 15px;
      text-align: center;
      font-size: 14px;
    }
    .extra-links a {
      color: #667eea;
      text-decoration: none;
      margin: 0 5px;
      transition: 0.3s;
    }
    .extra-links a:hover {
      color: #764ba2;
      text-decoration: underline;
    }
    .alert {
      margin-bottom: 20px;
      padding: 10px;
      border-radius: 8px;
    }
    .alert-danger {
      background-color: #f8d7da;
      color: #721c24;
    }
    .alert-success {
      background-color: #d4edda;
      color: #155724;
    }
    input[type=checkbox] {
      width: 18px;
      height: 18px;
      transform: translateY(3px);
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }

    /* ✅ Responsive tối ưu cho màn hình nhỏ */
    @media (max-width: 400px) {
      .panel-heading h3 {
        font-size: 20px;
      }
      .btn-success {
        font-size: 14px;
        padding: 10px;
      }
      .form-control {
        font-size: 14px;
        padding: 10px 10px 10px 35px;
      }
      .extra-links a {
        display: block;
        margin: 5px 0;
      }
      .panel-body {
        padding: 20px 15px;
      }
}
  </style>
</head>
<body>
  <div class="login-panel panel panel-default">
    <div class="panel-heading">
      <h3 class="panel-title">🔒 Đăng nhập</h3>
    </div>
    <div class="panel-body">
      <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
      <?php elseif (isset($message)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
      <?php endif; ?>
      <form action="/QLBDS/account/login" id="adminForm" method="post" name="adminForm">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
        <div class="form-group">
          <i class="fa fa-user"></i>
          <input class="required form-control txt" id="UName" name="UName" placeholder="Email hoặc Tên đăng nhập" type="text" value="<?php echo isset($_COOKIE['remember_token']) ? htmlspecialchars($identifier ?? '') : ''; ?>" />
        </div>
        <div class="form-group">
          <i class="fa fa-lock"></i>
          <input class="required form-control txt" id="Pwd" name="Pwd" placeholder="Mật khẩu" type="password" />
        </div>
<div class="form-group">
  <label>
    <input id="ck" name="ck" type="checkbox" value="1" 
      <?php echo isset($_COOKIE['remember_token']) ? 'checked' : ''; ?> />
    Nhớ tài khoản
  </label>
</div>

<div class="form-group">
  <label>
    <input id="ck" name="ck" type="checkbox" value="1" 
      <?php echo isset($_COOKIE['remember_token']) ? 'checked' : ''; ?> />
    Nhớ tài khoản
  </label>
</div>

        <button class="btn btn-md btn-success btn-block" type="submit">Đăng nhập</button>
        <div class="extra-links">
          <a href="/QLBDS/account/forgot">Quên mật khẩu?</a> | 
          <a href="/QLBDS/account/register">Đăng ký</a> | 
          <a href="/QLBDS">Trang chủ</a>
        </div>
      </form>
    </div>
  </div>
  <script>
    $(document).ready(function() {
      $("#adminForm").validate({
        rules: {
          UName: { required: true },
          Pwd: { required: true }
        },
        messages: {
          UName: { required: "Vui lòng nhập email hoặc tên đăng nhập." },
          Pwd: { required: "Vui lòng nhập mật khẩu." }
        },
        errorPlacement: function(error, element) {
          error.appendTo(element.closest(".form-group"));
          error.addClass("text-danger");
        }
      });
    });
  </script>
</body>
</html>