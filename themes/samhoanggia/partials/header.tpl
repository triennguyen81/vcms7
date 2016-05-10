<aside id="header">
    <section class="container">
        <div class="header-top">
            <div class="row">
                <div class="col-md-4">
                    <section id="logo">
                        <a href="?p=home"><img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/logo.png" alt=""/></a>
                    </section><!-- #logo -->
                </div>

                <div class="col-md-4 col-md-offset-4">
                    <div class="head-top-right">
                        <div class="hotline">
                            <h5> {{ LANG.t('home_hotline',' Hotline:') }}<span> {{ LANG.t('home_hotline_number',' 0913609199') }}</span></h5>
                        </div>
                        <div class="register">
                            <ul>
                                <li><a class="btn" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-unlock" aria-hidden="true"></i> Đăng nhập</a></li>
                                <li><a class="btn" data-toggle="modal" data-target=".bs-example-modal-lg1"><i class="fa fa-lock" aria-hidden="true"></i> Đăng ký</a></li>
                            </ul>
                            <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                    <!-- <div class="modal-header"> -->
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span><img src="{{ PUBLIC_ASSETS_URL }}img/btn-close.png" alt=""></span></button>
                                    <!-- </div> -->
                                        <div class="row">
                                            <div class="col-md-8">
                                                <ul id="menu-register">
                                                    <li class="active"><a href="#contentHome">Đăng ký</a></li>
                                                    <li><a href="#contentGuestbook">Đăng nhập</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="content" id="contentHome">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="main-left">
                                                        <p>*thông tin bắt buộc</p>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Email*</label>
                                                            <div class="col-sm-8">
                                                              <input type="text" class="form-control" placeholder="">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Mật khẩu*</label>
                                                            <div class="col-sm-8">
                                                              <input type="text" class="form-control" placeholder="">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="col-sm-4"></div>
                                                            <div class="col-sm-8 forgot-pass">
                                                                <a href="">Quên mật khẩu?</a>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label"></label>
                                                            <div class="col-sm-8">
                                                                <button type="submit" class="btn btn-default">Đăng ký</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="login-diff">
                                                        <div class="title">
                                                            <h4>Đăng nhập bằng</h4>
                                                        </div>
                                                        <ul>
                                                            <li>
                                                                <a href=""><i class="fa fa-facebook" aria-hidden="true"></i> <span>Facebook</span></a>
                                                            </li>
                                                            <li>
                                                                <a href=""><i class="fa fa-facebook" aria-hidden="true"></i> <span>Facebook</span></a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="content" id="contentGuestbook">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="main-left">
                                                        <p>*thông tin bắt buộc</p>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Tên</label>
                                                            <div class="col-sm-8">
                                                              <input type="text" class="form-control" placeholder="">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Email*</label>
                                                            <div class="col-sm-8">
                                                              <input type="text" class="form-control" placeholder="">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Mật khẩu*</label>
                                                            <div class="col-sm-8">
                                                              <input type="text" class="form-control" placeholder="">
                                                              <p>Ít nhất 6 ký tự gồm  những chữ cái và số</p>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Nhập lại mật khẩu*</label>
                                                            <div class="col-sm-8">
                                                              <input type="text" class="form-control" placeholder="">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Ngày tháng năm sinh</label>
                                                            <div class="col-sm-8">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <select class="form-control">
                                                                            <option>Ngày</option>
                                                                            <option>2</option>
                                                                            <option>3</option>
                                                                            <option>4</option>
                                                                            <option>5</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <select class="form-control">
                                                                            <option>Tháng</option>
                                                                            <option>2</option>
                                                                            <option>3</option>
                                                                            <option>4</option>
                                                                            <option>5</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <select class="form-control">
                                                                            <option>Năm</option>
                                                                            <option>2</option>
                                                                            <option>3</option>
                                                                            <option>4</option>
                                                                            <option>5</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Giới tính</label>
                                                            <div class="col-sm-8">
                                                                <select class="form-control">
                                                                    <option></option>
                                                                    <option>Nam</option>
                                                                    <option>Nữ</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="col-sm-4"></div>
                                                            <div class="col-sm-8 forgot-pass">
                                                                <p>Toi đã đọc và đồng ý với điều khoản sử dụng của sâm hoàng gia</p>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label"></label>
                                                            <div class="col-sm-8">
                                                                <button type="submit" class="btn btn-default">Gửi</button>
                                                                <div class="checkbox">
                                                                    <label>
                                                                      <input type="checkbox"> Nhận các  thông tin khuyến mãi qua email*
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="login-diff">
                                                        <div class="title">
                                                            <h4>Đăng nhập bằng</h4>
                                                        </div>
                                                        <ul>
                                                            <li>
                                                                <a href=""><i class="fa fa-facebook" aria-hidden="true"></i> <span>Facebook</span></a>
                                                            </li>
                                                            <li>
                                                                <a href=""><i class="fa fa-facebook" aria-hidden="true"></i> <span>Facebook</span></a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade bs-example-modal-lg1" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel">
                                <div class="modal-dialog modal-lg">
                                
                                    <div class="modal-content">
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span><img src="{{ PUBLIC_ASSETS_URL }}img/btn-close.png" alt=""></span></button>
                                        <div class="row">
                                            <div class="col-md-8">
                                                <ul id="menu-register-id">
                                                    <li class="active"><a href="#contentHome1">Đăng ký</a></li>
                                                    <li><a href="#contentGuestbook1">Đăng nhập</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="content" id="contentHome1">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="main-left">
                                                        <p>*thông tin bắt buộc</p>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Email*</label>
                                                            <div class="col-sm-8">
                                                              <input type="text" class="form-control" placeholder="">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Mật khẩu*</label>
                                                            <div class="col-sm-8">
                                                              <input type="text" class="form-control" placeholder="">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="col-sm-4"></div>
                                                            <div class="col-sm-8 forgot-pass">
                                                                <a href="">Quên mật khẩu?</a>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label"></label>
                                                            <div class="col-sm-8">
                                                                <button type="submit" class="btn btn-default">Đăng ký</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="login-diff">
                                                        <div class="title">
                                                            <h4>Đăng nhập bằng</h4>
                                                        </div>
                                                        <ul>
                                                            <li>
                                                                <a href=""><i class="fa fa-facebook" aria-hidden="true"></i> <span>Facebook</span></a>
                                                            </li>
                                                            <li>
                                                                <a href=""><i class="fa fa-facebook" aria-hidden="true"></i> <span>Facebook</span></a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="content" id="contentGuestbook1">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="main-left">
                                                        <p>*thông tin bắt buộc</p>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Tên</label>
                                                            <div class="col-sm-8">
                                                              <input type="text" class="form-control" placeholder="">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Email*</label>
                                                            <div class="col-sm-8">
                                                              <input type="text" class="form-control" placeholder="">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Mật khẩu*</label>
                                                            <div class="col-sm-8">
                                                              <input type="text" class="form-control" placeholder="">
                                                              <p>Ít nhất 6 ký tự gồm  những chữ cái và số</p>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Nhập lại mật khẩu*</label>
                                                            <div class="col-sm-8">
                                                              <input type="text" class="form-control" placeholder="">
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Ngày tháng năm sinh</label>
                                                            <div class="col-sm-8">
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <select class="form-control">
                                                                            <option>Ngày</option>
                                                                            <option>2</option>
                                                                            <option>3</option>
                                                                            <option>4</option>
                                                                            <option>5</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <select class="form-control">
                                                                            <option>Tháng</option>
                                                                            <option>2</option>
                                                                            <option>3</option>
                                                                            <option>4</option>
                                                                            <option>5</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <select class="form-control">
                                                                            <option>Năm</option>
                                                                            <option>2</option>
                                                                            <option>3</option>
                                                                            <option>4</option>
                                                                            <option>5</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label">Giới tính</label>
                                                            <div class="col-sm-8">
                                                                <select class="form-control">
                                                                    <option></option>
                                                                    <option>Nam</option>
                                                                    <option>Nữ</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="col-sm-4"></div>
                                                            <div class="col-sm-8 forgot-pass">
                                                                <p>Tôi đã đọc và đồng ý với điều khoản sử dụng của sâm hoàng gia</p>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="col-sm-4 control-label"></label>
                                                            <div class="col-sm-8">
                                                                <button type="submit" class="btn btn-default">Gửi</button>
                                                                <div class="checkbox">
                                                                    <label>
                                                                      <input type="checkbox"> Nhận các  thông tin khuyến mãi qua email*
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="login-diff">
                                                        <div class="title">
                                                            <h4>Đăng nhập bằng</h4>
                                                        </div>
                                                        <ul>
                                                            <li>
                                                                <a href=""><i class="fa fa-facebook" aria-hidden="true"></i> <span>Facebook</span></a>
                                                            </li>
                                                            <li>
                                                                <a href=""><i class="fa fa-facebook" aria-hidden="true"></i> <span>Facebook</span></a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-search">
                        <input type="text" placeholder="Tìm kiếm sản phẩm..." class="form-control-search">
                        <button type="submit" name="submit"><i class="fa fa-search"></i></button>
                    </div>
                </div>
            </div><!-- .row-0 -->
        </div>  
    </section>  
</aside><!-- #header -->
<div class="header-bot">
    <section class="container">
        <div class="header-menu">
            <div class="row row-0">
                <div class="col-md-11">
                    <section id="menu-page">
                        <?php require_once('menu-page.php');?>
                    </section><!-- #menu-page -->
                </div>
                <div class="col-md-1">
                    <div class="icon-cart" id="click-icon-cart">
                            <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                            <span>(3)</span>
                        <div class="content-icon-cart">
                            <div class="title">
                                <h4>Giỏ hàng của bạn</h4>
                                <img src="{{ PUBLIC_ASSETS_URL }}img/bor-title-icon-cart.png" alt="">
                            </div>
                            <div class="list-item-icon-cart">
                                <div class="item-icon-cart">
                                    <a href=""><img src="img/img-item-icon-cart.png" alt=""></a>
                                    <div class="content-item-icon-cart">
                                        <a href="">
                                            <h5>CÁC LOẠI  Nhân Sâm Tươi</h5>
                                        </a>
                                        <h3>1 x 3 500 000 VND</h3>
                                    </div>
                                    <div class="button-remove">
                                        <button>x</button>
                                    </div>
                                </div>
                                <div class="item-icon-cart">
                                    <a href=""><img src="img/img-item-icon-cart.png" alt=""></a>
                                    <div class="content-item-icon-cart">
                                        <a href="">
                                            <h5>CÁC LOẠI  Nhân Sâm Tươi</h5>
                                        </a>
                                        <h3>1 x 3 500 000 VND</h3>
                                    </div>
                                    <div class="button-remove">
                                        <button>x</button>
                                    </div>
                                </div>
                                <div class="item-icon-cart">
                                    <a href=""><img src="img/img-item-icon-cart.png" alt=""></a>
                                    <div class="content-item-icon-cart">
                                        <a href="">
                                            <h5>CÁC LOẠI  Nhân Sâm Tươi</h5>
                                        </a>
                                        <h3>1 x 3 500 000 VND</h3>
                                    </div>
                                    <div class="button-remove">
                                        <button>x</button>
                                    </div>
                                </div>
                            </div>
                            <div class="total-icon-cart">
                                <div class="pull-left">
                                    <h4>Tổng giá</h4>
                                </div>
                                <div class="pull-right">
                                    <h3>10.500 000 VND</h3>
                                </div>
                            </div>

                            <div class="button-click-icon-cart">
                                <div class="button">
                                    <a href="">Kiểm tra</a>
                                </div>
                                <div class="button">
                                    <a href="">Mua tiếp</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

