<?php
$base_url = '/QLBDS';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Bootstrap Core CSS -->
    <link href="<?php echo $base_url; ?>/public/css/admin/bootstrap.min.css" rel="stylesheet" />
    <!-- MetisMenu CSS -->
    <link href="<?php echo $base_url; ?>/public/css/admin/metisMenu.css" rel="stylesheet" />
    <!-- Custom CSS -->
    <link href="<?php echo $base_url; ?>/public/css/admin/sb-admin-2.css" rel="stylesheet" />
    <link href="<?php echo $base_url; ?>/public/css/admin/sbadmin2-sidebar-toggle.css" rel="stylesheet" />
    <link href="<?php echo $base_url; ?>/public/css/bootstrap-datepicker.css" rel="stylesheet" />
    <!-- Morris Charts CSS -->
    <link href="<?php echo $base_url; ?>/public/css/admin/morris.css" rel="stylesheet" />
    <link href="<?php echo $base_url; ?>/public/css/admin/select2.css" rel="stylesheet" />
    <!-- Custom Fonts -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />
    <link href="<?php echo $base_url; ?>/public/css/admin/font-awesome.min.css" rel="stylesheet" />

    <!--styles-->
    <link href="<?php echo $base_url; ?>/public/css/admin/styles.css" rel="stylesheet" />
    <link href="<?php echo $base_url; ?>/public/css/admin/responsive.css" rel="stylesheet" type="text/css" />
    <script src="<?php echo $base_url; ?>/public/js/admin/jquery.min.js"></script>
    <script src="<?php echo $base_url; ?>/public/js/admin/jquery.validate.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="<?php echo $base_url; ?>/public/js/admin/bootstrap.min.js"></script>
    <script src="<?php echo $base_url; ?>/public/js/admin/bootstrap-datepicker.js"></script>
    <script src="<?php echo $base_url; ?>/public/js/admin/select2.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAGEcBrBpCYbghcyI3vNfjMiJFAvOpHUsM&libraries=places" type="text/javascript"></script>

    <script src="<?php echo $base_url; ?>/public/js/admin/rnet-map.js" type="text/javascript"></script>
</head>
<body>
    <div id="wrapper" class="toggled">
        <!-- Navigation -->
        <nav class="navbar navbar-default navbar-static-top" role="navigation" style="margin-bottom: 0">
<div class="navbar-header">
    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
    </button>
    <a class="navbar-brand" href="/QLBDS/"><img src="/QLBDS/public/img/vntc.jpg" height="45" /></a>
</div>
<!-- /.navbar-header -->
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
            <li>
                <a href="#"><i class="fa fa-user fa-fw"></i> <?php echo htmlspecialchars($_SESSION['fullname'] ?? 'Nguyễn mạnh Tuân'); ?></a>
            </li>
            <li>
                <a href="/QLBDS/mb/update"><i class="fa fa-gear fa-fw"></i> Cập nhật tài khoản</a>
            </li>
            <li class="divider"></li>
            <li>
                <a href="/QLBDS/account/change_password"><i class="fa fa-qrcode"></i> Đổi mật khẩu</a>
            </li>
            <li class="divider"></li>
            <li>
                <a href="/QLBDS/account/logout"><i class="fa fa-sign-out fa-fw"></i> Thoát</a>
            </li>
        </ul>
        <!-- /.dropdown-user -->
    </li>
    <!-- /.dropdown -->
</ul>
            <!-- /.navbar-top-links -->
    <div id="sidebar-wrapper">
        <div class="navbar-default sidebar" role="navigation">
            <div class="sidebar-nav navbar-collapse">
                <ul class="nav in" id="side-menu">
                    <li class="sidebar-search">
                        <div class="masked">
                            <form action="/QLBDS/admin/search" method="post">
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
                    <!-- <li>
                        <a href="/QLBDS/admin" class="active"><i class="fa fa-dashboard fa-fw"></i> <span class="masked">Bảng điều khiển</span></a>
                    </li> -->

                    <!-- <li>
                        <a href="/rs"><i class="fa fa-tty fa-fw"></i> <span class="masked">Quản lý danh bạ</span></a>
                    </li> -->
                    <li>
                        <a href="#"><i class="fa fa-cubes" aria-hidden="true"></i> <span class="masked">Bất động sản<span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li>
                                <a href="/QLBDS/rd/list">Bất động sản</a>
                            </li>
                            <li>
                                <a href="/QLBDS/rd/screate">Thêm Bất Động Sản</a>
                            </li>
                            <!-- <li>
                                <a href="/QLBDS/rd">Thông tin Chủ BĐS</a>
                            </li>
                            <li>
                                <a href="/QLBDS/st">Đường phố</a>
                            </li>
                            <li>
                                <a href="/QLBDS/hta">Hashtag</a>
                            </li>
                            <li>
                                <a href="/QLBDS/hc">Chăm sóc Bất động sản</a>
                            </li>
                            <li>
                                <a href="/QLBDS/admin/import">Nhập BĐS từ excel</a>
                            </li>
                            <li>
                                <a href="/QLBDS/rd/dels">Xóa nhiều bất động sản</a>
                            </li> -->
                        </ul>
                    </li>
                    
                    <!-- <li>
                        <a href="#"><i class="fa fa-shopping-basket" aria-hidden="true"></i> <span class="masked">Khách hàng<span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li>
                                <a href="/dm/list">Cần mua - thuê BĐS</a>
                            </li>
                            <li>
                                <a href="/dm">Thông tin Khách hàng</a>
                            </li>
                            <li>
                                <a href="/hc/list">Chăm sóc Khách hàng</a>
                            </li>
                            <li>
                                <a href="/rv">Danh sách đã xem</a>
                            </li>
                            <li>
                                <a href="/rpt/opp">Nhận định thị trường</a>
                            </li>
                            <li>
                                <a href="/dm/dels">Xóa nhiều nhu cầu KH</a>
                            </li>
                        </ul>
                    </li> -->

                    <!-- <li>
                        <a href="#"><i class="fa fa-calendar" aria-hidden="true"></i> <span class="masked">Báo cáo công việc<span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li>
                                <a href="/rt">Báo cáo công việc</a>
                            </li>
                            <li>
                                <a href="/rt/create">Gửi báo cáo</a>
                            </li>
                            <li>
                                <a href="/rt/list">Lịch hẹn</a>
                            </li>
                            <li>
                                <a href="/rpt/daily">Báo cáo tổng hợp</a>
                            </li>
                        </ul>
                    </li> -->
                    <!-- <li>
                        <a href="#"><i class="fa fa-map-o" aria-hidden="true"></i> <span class="masked">Dự án BĐS<span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li>
                                <a href="/QLBDS/pro">Danh sách dự án</a>
                            </li>
                            <li>
                                <a href="/QLBDS/pro/create">Thêm mới dự án</a>
                            </li>
                        </ul>
                    </li> -->
                    <!-- <li>
                        <a href="#"><i class="fa fa-money" aria-hidden="true"></i> <span class="masked">Giao dịch<span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li>
                                <a href="/tran">Thu</a>
                            </li>
                            <li>
                                <a href="/tran/list">Chi</a>
                            </li>
                            <li>
                                <a href="/sa">Lương - Hoa hồng</a>
                            </li>
                            <li>
                                <a href="/tran/frm1">Thống kê doanh thu</a>
                            </li>
                            <li>
                                <a href="/tran/frm2">Thống kê chi phí</a>
                            </li>
                        </ul>
                    </li> -->
                    <!-- <li>
                        <a href="#"><i class="fa fa-briefcase" aria-hidden="true"></i> <span class="masked">Quản lý hợp đồng<span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li>
                                <a href="/ct">Danh sách hợp đồng</a>
                            </li>
                            <li>
                                <a href="/ct/frm1">BC tổng hợp theo nhân viên</a>
                            </li>
                            <li>
                                <a href="/ct/frm2">BC tổng hợp theo năm</a>
                            </li>
                        </ul>
                    </li> -->
                    <!-- <li>
                        <a href="#"><i class="fa fa-folder" aria-hidden="true"></i> <span class="masked">Tài liệu<span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li>
                                <a href="/doc/list1">Văn bản nội bộ</a>
                            </li>
                            <li>
                                <a href="/doc/list2">Đào tạo</a>
                            </li>
                            <li>
                                <a href="/doc/list3">Form mẫu</a>
                            </li>
                            <li>
                                <a href="/doc/list4">Hình ảnh hoạt động</a>
                            </li>
                            <li>
                                <a href="/doc">Quản lý văn bản, tài liệu</a>
                            </li>
                            <li>
                                <a href="/doc/create">Thêm mới văn bản, tài liệu</a>
                            </li>
                        </ul>
                    </li> -->
                    <li>
                        <a href="#"><i class="fa fa-users" aria-hidden="true"></i> <span class="masked">Hệ thống<span class="fa arrow"></span></span></a>
                        <ul class="nav nav-second-level">
                            <li>
                                <a href="/QLBDS/mb">Danh sách thành viên</a>
                            </li>
                            <li>
                                <a href="/QLBDS/users/list">Danh sách nhân viên</a>
                            </li>
                            <li>
                                <a href="/QLBDS/admin/user/add">Thêm tài khoản cho nhân viên</a>
                            </li>
                            <li>
                                <a href="/QLBDS/gr">Chi nhánh/ Phòng ban</a>
                            </li>
                            <li>
                                <a href="/QLBDS/mb/update">Cập nhật tài khoản</a>
                            </li>
                            <li>
                                <a href="/QLBDS/mb/oconfig">Cấu hình hệ thống</a>
                            </li>
                            <li>
                                <a href="/QLBDS/account/change_password">Đổi mật khẩu</a>
                            </li>
                        </ul>
                    </li>

                </ul>
            </div>
            <!-- /.sidebar-collapse -->
        </div>
    </div>

            <!-- /.navbar-static-side -->
        </nav>
        <div id="page-wrapper">