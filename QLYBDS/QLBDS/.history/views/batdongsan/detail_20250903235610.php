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
                            <div id="rnimginfo_<?php echo $property['id']; ?>">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-12">
                                        <div id="prodDetail-img">
                                            <div class="lSSlideOuter">
                                                <div class="lSSlideWrapper usingCss" style="transition-duration: 1500ms; transition-timing-function: ease;">
                                                    <ul id="image-gallery" class="gallery list-unstyled">
                                                        <?php foreach ($images as $image): ?>
                                                            <li data-thumb="<?php echo htmlspecialchars($image['image_path']); ?>">
                                                                <img src="<?php echo htmlspecialchars($image['image_path']); ?>" height="100%" width="100%" />
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                    <div class="lSAction"><a class="lSPrev"></a><a class="lSNext"></a></div>
                                                </div>
                                                <ul class="lSPager lSGallery" style="margin-top: 5px; transition-duration: 1500ms; width: 572.828px; transform: translate3d(0px, 0px, 0px);">
                                                    <?php foreach ($images as $image): ?>
                                                            <li style="width:100%;width:138.08203125px;margin-right:5px" class="">
                                                                <a href="#">
                                                                    <img src="<?php echo htmlspecialchars($image['image_path']); ?>" />
                                                                </a>
                                                            </li>
                                                        <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <link href="/css/lightslider.min.css" rel="stylesheet" type="text/css" />
                                <script src="/js/lightslider.min.js" type="text/javascript"></script>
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
                            <input id="hdSubpath<?php echo $property['id']; ?>" name="hdSubpath<?php echo $property['id']; ?>" type="hidden" value="<?php echo date('Ym'); ?>" />
                            <input id="hdProductId" name="hdProductId" type="hidden" value="<?php echo $property['id']; ?>" />
                            <input id="hdProductName" name="hdProductName" type="hidden" value="" />
                            <script type="text/javascript">
                                $(document).ready(function() {
                                    RNShowRdImg(<?php echo $property['id']; ?>, $("#hdProductName").val());
                                });
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>