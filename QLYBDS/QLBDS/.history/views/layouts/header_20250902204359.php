<?php
// Đảm bảo đường dẫn cơ sở đúng
$base_url = '/QLBDS';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Bất Động Sản</title>
    <link href="<?php echo $base_url; ?>/public/css/admin/bootstrap.min.css" rel="stylesheet" />
    <link href="<?php echo $base_url; ?>/public/css/admin/metisMenu.css" rel="stylesheet" />
    <link href="<?php echo $base_url; ?>/public/css/admin/sb-admin-2.css" rel="stylesheet" />
    <link href="<?php echo $base_url; ?>/public/css/admin/sbadmin2-sidebar-toggle.css" rel="stylesheet" />
    <link href="<?php echo $base_url; ?>/public/css/bootstrap-datepicker.css" rel="stylesheet" />
    <link href="<?php echo $base_url; ?>/public/css/admin/morris.css" rel="stylesheet" />
    <link href="<?php echo $base_url; ?>/public/css/admin/select2.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />
    <link href="<?php echo $base_url; ?>/public/css/admin/font-awesome.min.css" rel="stylesheet" />
    <link href="<?php echo $base_url; ?>/public/css/admin/styles.css" rel="stylesheet" />
    <link href="<?php echo $base_url; ?>/public/css/admin/responsive.css" rel="stylesheet" />
    <script src="<?php echo $base_url; ?>/public/js/admin/jquery.min.js"></script>
    <script src="<?php echo $base_url; ?>/public/js/admin/jquery.validate.min.js"></script>
    <script src="<?php echo $base_url; ?>/public/js/admin/bootstrap.min.js"></script>
    <script src="<?php echo $base_url; ?>/public/js/admin/bootstrap-datepicker.js"></script>
    <script src="<?php echo $base_url; ?>/public/js/admin/select2.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAGEcBrBpCYbghcyI3vNfjMiJFAvOpHUsM&libraries=places"></script>
    <script src="<?php echo $base_url; ?>/public/js/admin/rnet-map.js"></script>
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
                <a class="navbar-brand" href="<?php echo $base_url; ?>/"><img src="<?php echo $base_url; ?>/public/img/vntc.jpg" height="45" /></a>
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
                        <li><a href="#"><i class="fa fa-user fa-fw"></i> Nguyễn Mạnh Tuấn</a></li>
                        <li><a href="<?php echo $base_url; ?>/mb/update"><i class="fa fa-gear fa-fw"></i> Cập nhật tài khoản</a></li>
                        <li class="divider"></li>
                        <li><a href="<?php echo $base_url; ?>/account/changepwd"><i class="fa fa-qrcode"></i> Đổi mật khẩu</a></li>
                        <li class="divider"></li>
                        <li><a href="<?php echo $base_url; ?>/account/logout"><i class="fa fa-sign-out fa-fw"></i> Thoát</a></li>
                    </ul>
                </li>
            </ul>
            <div id="sidebar-wrapper">
                <div class="navbar-default sidebar" role="navigation">
                    <div class="sidebar-nav navbar-collapse">
                        <ul class="nav in" id="side-menu">
                            <li class="sidebar-search">
                                <div class="masked">
                                    <form action="<?php echo $base_url; ?>/admin/search" method="post">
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
                            <li><a href="<?php echo $base_url; ?>/admin"><i class="fa fa-dashboard fa-fw"></i> <span class="masked">Bảng điều khiển</span></a></li>
                            <li>
                                <a href="#"><i class="fa fa-cubes" aria-hidden="true"></i> <span class="masked">Bất động sản<span class="fa arrow"></span></span></a>
                                <ul class="nav nav-second-level">
                                    <li><a href="<?php echo $base_url; ?>/rd/list">Bất động sản</a></li>
                                    <li><a href="<?php echo $base_url; ?>/admin/add">Thêm Bất Động Sản</a></li>
                                    <li><a href="<?php echo $base_url; ?>/rd">Thông tin Chủ BĐS</a></li>
                                    <li><a href="<?php echo $base_url; ?>/st">Đường phố</a></li>
                                    <li><a href="<?php echo $base_url; ?>/hta">Hashtag</a></li>
                                    <li><a href="<?php echo $base_url; ?>/hc">Chăm sóc Bất động sản</a></li>
                                    <li><a href="<?php echo $base_url; ?>/admin/import">Nhập BĐS từ excel</a></li>
                                    <li><a href="<?php echo $base_url; ?>/rd/dels">Xóa nhiều bất động sản</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#"><i class="fa fa-map-o" aria-hidden="true"></i> <span class="masked">Dự án BĐS<span class="fa arrow"></span></span></a>
                                <ul class="nav nav-second-level">
                                    <li><a href="<?php echo $base_url; ?>/pro">Danh sách dự án</a></li>
                                    <li><a href="<?php echo $base_url; ?>/pro/create">Thêm mới dự án</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="#"><i class="fa fa-users" aria-hidden="true"></i> <span class="masked">Hệ thống<span class="fa arrow"></span></span></a>
                                <ul class="nav nav-second-level">
                                    <li><a href="<?php echo $base_url; ?>/mb">Danh sách thành viên</a></li>
                                    <li><a href="<?php echo $base_url; ?>/mb/list">Danh sách nhân viên</a></li>
                                    <li><a href="<?php echo $base_url; ?>/gr">Chi nhánh/ Phòng ban</a></li>
                                    <li><a href="<?php echo $base_url; ?>/mb/update">Cập nhật tài khoản</a></li>
                                    <li><a href="<?php echo $base_url; ?>/mb/oconfig">Cấu hình hệ thống</a></li>
                                    <li><a href="<?php echo $base_url; ?>/account/changepwd">Đổi mật khẩu</a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
        <div id="page-wrapper"></div>