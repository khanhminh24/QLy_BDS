<?php
$base_url = '/QLBDS';
?>
<div class="row">
    <div class="col-md-12">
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
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-12">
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
                                                <td><span class="svl"><?php echo nl2br(htmlspecialchars($property['thongTin'])); ?></span></td>
                                            </tr>
                                        </table>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="bg-white mgt20">
                            <div id="prodDetail-img">
                                <ul id="image-gallery" class="gallery list-unstyled">
                                    <?php if (!empty($images)): ?>
                                        <?php foreach ($images as $image): ?>
                                            <li data-thumb="<?php echo htmlspecialchars($base_url . $image['duongDan']); ?>">
                                                <img src="<?php echo htmlspecialchars($base_url . $image['duongDan']); ?>" alt="Bất động sản" style="width:100%; height:auto;" />
                                            </li>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <li><img src="<?php echo $base_url; ?>/public/img/placeholder.jpg" alt="Không có ảnh" style="width:100%; height:auto;" /></li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                            <link href="<?php echo $base_url; ?>/public/css/lightslider.min.css" rel="stylesheet" type="text/css" />
                            <script src="<?php echo $base_url; ?>/public/js/lightslider.min.js" type="text/javascript"></script>
                            <script type="text/javascript">
                                $(document).ready(function() {
                                    $('#image-gallery').lightSlider({
                                        gallery: true,
                                        item: 1,
                                        thumbItem: 4,
                                        slideMargin: 0,
                                        speed: 1500,
                                        auto: true,
                                        loop: true,
                                        onSliderLoad: function() {
                                            $('#image-gallery').removeClass('cS-hidden');
                                        }
                                    });
                                });
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>