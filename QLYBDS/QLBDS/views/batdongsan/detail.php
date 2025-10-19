<?php
$base_url = '/QLBDS';
$isAdminOrManager = isset($isAdminOrManager) ? $isAdminOrManager : (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'manager']));
$dienTich = isset($property['dienTich']) ? "- Diện tích: " . $property['dienTich']. "m\n" : '';
$soTang = isset($property['soTang']) ? "- " . $property['soTang']. " tầng \n" : "";
$matTien = isset($property['matTien']) ? "- Mặt tiền: " . $property['matTien'] . "m\n" : '';
$giaThue = isset($property['giaThue']) ? "- Giá thuê: " . $property['giaThue'] . " triệu/tháng\n" : '';
$hoaHong = isset($property['hoaHong']) ? "- Hoa hồng: " . $property['hoaHong'] . " %\n" : '';
$thongTin = isset($property['thongTin']) ? "- Thông tin: " . $property['thongTin'] . "\n" : '';
$thongtinAll = $dienTich . $soTang . $matTien . $giaThue . $hoaHong . $thongTin;
?>
<div class="row">
    <div class="col-xs-12 col-md-12">
        <h1 class="page-header">Chi tiết bất động sản</h1>
    </div>
</div>
<div class="panel panel-default">
    <div class="panel-heading clearfix">
        <h4 class="panel-title pull-left">Chi tiết bất động sản</h4>
        <div class="btn-group pull-right">
            <a href="javascript:history.back();" class="btn btn-warning btn-sm"><i class="fa fa-arrow-left"></i> Quay lại</a>
        </div>
    </div>
    <div class="panel-body">
        <ul class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#home">Thông tin bất động sản</a></li>
        </ul>
        <div class="tab-content">
            <div id="home" class="tab-pane fade in active">
                <div class="row mgt10">
                    <div class="col-xs-12 col-md-12">
                        <div class="row">
                            <div class="col-xs-12 col-md-12">
                                <ul class="list-group">
                                    <li class="list-group-item active">Nguồn bất động sản</li>
                                    <li class="list-group-item">
                                        <table class="table table-striped table-bordered table-hover">
                                            <tr>
                                                <td style="width:20%"><span class="lbl">Địa chỉ</span></td>
                                                <td><span class="svl"><?php echo htmlspecialchars($property['diaChi']); ?></span></td>
                                            </tr>
                                            <tr>
                                                <td><span class="lbl">Quận huyện</span></td>
                                                <td><span class="svl"><?php echo htmlspecialchars($property['tenQuan']); ?></span></td>
                                            </tr>
                                            <tr>
                                                <td><span class="lbl">Chủ nhà</span></td>
                                                <td><span class="svl"><?php echo htmlspecialchars($property['tenChuNha'] ?: 'Chưa có tên'); ?></span></td>
                                            </tr>
                                            <?php if ($isAdminOrManager): ?>
                                            <tr>
                                                <td><span class="lbl">Số điện thoại</span></td>
                                                <td><span class="svl"><?php echo htmlspecialchars($property['soDienThoai'] ?: 'Chưa có số điện thoại'); ?></span></td>
                                            </tr>
                                            <?php endif; ?>
                                            <tr>
                                                <td><span class="lbl">Hiển thị</span></td>
                                                <td>
                                                    <span>
                                                        <i class="fa fa-<?php echo $property['cheDoHienThi'] === 'public' ? 'unlock' : 'lock'; ?>" aria-hidden="true"></i>
                                                        <?php echo $property['cheDoHienThi'] === 'public' ? 'Công khai' : 'Riêng tư'; ?>
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><span class="lbl">Mô tả</span></td>
                                                <td><span class="svl"><?php echo nl2br(htmlspecialchars($thongtinAll)); ?></span></td>
                                            </tr>
                                        </table>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <?php if (!empty($images)): ?>
                        <div class="col-xs-12 col-sm-12 col-md-8">
                            <div class="bg-white mgt20">
                                <div id="prodDetail-img">
                                    <ul id="image-gallery" class="gallery list-unstyled">
                                        <?php foreach ($images as $image): ?>
                                            <li data-thumb="<?php echo htmlspecialchars($image['image_path']); ?>">
                                                <img src="<?php echo htmlspecialchars($image['image_path']); ?>" alt="Bất động sản" style="width:100%; height:auto; max-height:500px; object-fit:contain;" />
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <link href="<?php echo $base_url; ?>/public/css/lightslider.min.css" rel="stylesheet" type="text/css" />
                                <script src="<?php echo $base_url; ?>/public/js/lightslider.min.js" type="text/javascript"></script>
                                <style>
                                    #prodDetail-img { width: 100%; max-width: 100%; }
                                    #image-gallery { width: 100%; }
                                    #image-gallery img { max-width: 100%; height: auto; }
                                    .lSSlideOuter { overflow: hidden; }
                                    .lSGallery { 
                                        margin-top: 10px; 
                                        display: flex !important; 
                                        flex-wrap: nowrap; 
                                        overflow-x: auto; 
                                        -webkit-overflow-scrolling: touch; 
                                        padding-bottom: 10px; 
                                    }
                                    .lSGallery li { 
                                        flex: 0 0 auto; 
                                        max-width: 100px; 
                                        margin-right: 5px; 
                                    }
                                    .lSGallery li img { 
                                        width: 100%; 
                                        height: auto; 
                                        object-fit: cover; 
                                    }
                                    @media (max-width: 767px) {
                                        .lSGallery li { max-width: 80px; }
                                    }
                                    @media (max-width: 576px) {
                                        .lSGallery li { max-width: 60px; }
                                    }
                                </style>
                                <script type="text/javascript">
                                    $(document).ready(function() {
                                        $('#image-gallery').lightSlider({
                                            gallery: true,
                                            item: 1,
                                            slideMargin: 5,
                                            speed: 1500,
                                            auto: true,
                                            loop: true,
                                            adaptiveHeight: true,
                                            thumbItem: <?php echo count($images); ?>,
                                            onSliderLoad: function() {
                                                $('#image-gallery').removeClass('cS-hidden');
                                            }
                                        });
                                    });
                                </script>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>