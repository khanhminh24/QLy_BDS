<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Bất Động Sản</title>
    <link href="/QLBDS/public/css/admin/bootstrap.min.css" rel="stylesheet" />
    <link href="/QLBDS/public/css/admin/metisMenu.css" rel="stylesheet" />
    <link href="/QLBDS/public/css/admin/sb-admin-2.css" rel="stylesheet" />
    <link href="/QLBDS/public/css/admin/sbadmin2-sidebar-toggle.css" rel="stylesheet" />
    <link href="/QLBDS/public/css/bootstrap-datepicker.css" rel="stylesheet" />
    <link href="/QLBDS/public/css/admin/morris.css" rel="stylesheet" />
    <link href="/QLBDS/public/css/admin/select2.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />
    <link href="/QLBDS/public/css/admin/font-awesome.min.css" rel="stylesheet" />
    <link href="/QLBDS/public/css/admin/styles.css" rel="stylesheet" />
    <link href="/QLBDS/public/css/admin/responsive.css" rel="stylesheet" />
    <script src="/QLBDS/public/js/admin/jquery.min.js"></script>
    <script src="/QLBDS/public/js/admin/jquery.validate.min.js"></script>
    <script src="/QLBDS/public/js/admin/bootstrap.min.js"></script>
    <script src="/QLBDS/public/js/admin/bootstrap-datepicker.js"></script>
    <script src="/QLBDS/public/js/admin/select2.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAGEcBrBpCYbghcyI3vNfjMiJFAvOpHUsM&libraries=places"></script>
    <script src="/QLBDS/public/js/admin/rnet-map.js"></script>
</head>
<body>
    <div id="wrapper" class="toggled">
        <nav class="navbar navbar-default navbar-static-top" role="navigation" style="margin-bottom: 0">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="/"><img src="/img/vntc.jpg" height="45" /></a>
            </div>
            <ul class="nav navbar-top-links navbar-right">
                <li>
                    <button id="menu-toggle" type="button" data-toggle="button" class="btn btn-default btn-xs">
                        <i class="fa fa-exchange fa-fw"></i>
                    </button>
                </li>
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="fa fa-user fa-fw"></i> <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-messages">
                        <li><a href="#"><i class="fa fa-user fa-fw"></i> Nguyễn mạnh Tuấn</a></li>
                        <li><a href="/mb/update"><i class="fa fa-gear fa-fw"></i> Cập nhật tài khoản</a></li>
                        <li class="divider"></li>
                        <li><a href="/account/changepwd"><i class="fa fa-qrcode"></i> Đổi mật khẩu</a></li>
                        <li class="divider"></li>
                        <li><a href="/account/logout"><i class="fa fa-sign-out fa-fw"></i> Thoát</a></li>
                    </ul>
                </li>
            </ul>
            <div id="sidebar-wrapper">
                <div class="navbar-default sidebar" role="navigation">
                    <div class="sidebar-nav navbar-collapse">
                        <ul class="nav in" id="side-menu">
                            <li class="sidebar-search">
                                <div class="masked">
                                    <form action="/admin/search" method="post">
                                        <div class="input-group custom-search-form">
                                            <input type="text" id="txtKw" name="txtKw" class="form-control" placeholder="Search...">
                                            <span class="input-group-btn">
                                                <button class="btn btn-default" type="submit">
                                                    <i class="fa fa-search"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </form>
                                </div>
                            </li>
                            <li><a href="/admin"><i class="fa fa-dashboard fa-fw"></i> <span class="masked">Bảng điều khiển</span></a></li>
                            <li>
                                <a href="#"><i class="fa fa-cubes" aria-hidden="true"></i> <span class="masked">Bất động sản<span class="fa arrow"></span></span></a>
                                <ul class="nav nav-second-level">
                                    <li><a href="/rd/list">Bất động sản</a></li>
                                    <li><a href="/admin/add">Thêm Bất Động Sản</a></li>
                                    <li><a href="/rd">Thông tin Chủ BĐS</a></li>
                                    <li><a href="/st">Đường phố</a></li>
                                    <li><a href="/hta">Hashtag</a></li>
                                    <li><a href="/hc">Chăm sóc Bất động sản</a></li>
                                    <li><a href="/admin/import">Nhập BĐS từ excel</a></li>
                                    <li><a href="/rd/dels">Xóa nhiều bất động sản</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#"><i class="fa fa-map-o" aria-hidden="true"></i> <span class="masked">Dự án BĐS<span class="fa arrow"></span></span></a>
                                <ul class="nav nav-second-level">
                                    <li><a href="/pro">Danh sách dự án</a></li>
                                    <li><a href="/pro/create">Thêm mới dự án</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#"><i class="fa fa-users" aria-hidden="true"></i> <span class="masked">Hệ thống<span class="fa arrow"></span></span></a>
                                <ul class="nav nav-second-level">
                                    <li><a href="/mb">Danh sách thành viên</a></li>
                                    <li><a href="/mb/list">Danh sách nhân viên</a></li>
                                    <li><a href="/gr">Chi nhánh/ Phòng ban</a></li>
                                    <li><a href="/mb/update">Cập nhật tài khoản</a></li>
                                    <li><a href="/mb/oconfig">Cấu hình hệ thống</a></li>
                                    <li><a href="/account/changepwd">Đổi mật khẩu</a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
        <div id="page-wrapper">
            <!-- <?php echo $content; // Placeholder for view content ?> -->
        </div>
    </div>
    <script src="/QLBDS/public/js/admin/metisMenu.min.js"></script>
    <script src="/QLBDS/public/js/admin/raphael.min.js"></script>
    <script src="/QLBDS/public/js/admin/sb-admin-2.js"></script>
    <script src="/QLBDS/public/js/admin/rnet.js"></script>
</body>
</html>