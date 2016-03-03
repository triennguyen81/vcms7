<header id="header">
    <section id="top-bar">
    <div class="container">
        <div class="row ">
            <div class="col-md-8 col-sm-12 wrap-menu-page">
                <nav id="max-menu-page" class="hidden-xs hidden-sm">
                    <ul class="lv1">
                        <li class="active"><a href="?p=home">Trang chủ</a></li>
                        <li>|</li>
                        <li><a href="{{ REQUEST.r('article/detail/2') }}">Giới thiệu</a></li>
                        <li><a href="{{ REQUEST.r('article/category/6') }}">Tin tức</a></li>
                            <li>|</li>
                            <li><a href="?p=register">Đăng ký</a></li>
                            <li>|</li>
                            <li><a href="?p=login">Đăng nhập</a></li>
                        <li>|</li>
                        <li><a href="?p=contact">Liên hệ</a></li>
                        <li>|</li>
                    </ul><!-- .lv1 -->
                </nav><!-- #max-menu-page -->

                
                <nav id="nav-menu-page" class="visible-sm visible-xs">
                    <div class="but" data-toggle="offcanvas" data-target="#min-menu-page" data-canvas="body">
                        <i class="fa fa-navicon"></i> Menu trang   
                    </div>
                </nav><!-- #nav-menu-page -->  

                <nav id="min-menu-page" class="navmenu navmenu-fixed-left offcanvas">
                    <ul class="lv1">
                        <li class="active"><a href="?p=home">Trang chủ</a></li>
                        <li><a href="?p=article">Giới thiệu</a></li>
                        <li><a href="?p=news">Tin tức</a></li>
                        <li><a href="?p=register">Đăng ký</a></li>
                        <li><a href="?p=login">Đăng nhập</a></li>
                        <li><a href="?p=contact">Liên hệ</a></li>
                    </ul><!-- .lv1 -->

                    <div class="min-user">
                        <i class="fa fa-user"></i> Tài khoản: <span>kytosai@gmail.com</span>
                    </div><!-- .min-user -->
                    <ul class="lv1">
                        <li><a href="?p=profile"><i class="fa fa-info-circle"></i>Thông tin tài khoản</a></li>
                        <li><a href="?p=list-order"><i class="fa fa-list"></i>Danh sách đơn hàng</a></li>
                        <li><a href="#"><i class="fa fa-sign-out"></i> Thoát</a></li>
                    </ul><!-- .lv1 -->
                </nav><!-- #min-menu-cate -->
            </div><!-- .wrap-menu-page -->

            <div class="col-md-4 wrap-menu-user hidden-xs hidden-sm">
                <div id="nav-user" class="">
                    <div class="user"><i class="fa fa-user"></i> Tài khoản: <span>kytosai@gmail.com</span></div>
                    <nav id="max-menu-user">
                        <ul>
                            <li><a href="?p=profile"><i class="fa fa-info-circle"></i>Thông tin tài khoản</a></li>
                            <li><a href="?p=list-order"><i class="fa fa-list"></i>Danh sách đơn hàng</a></li>
                            <li><a href="#"><i class="fa fa-sign-out"></i> Thoát</a></li>
                        </ul>
                    </nav><!-- #max-menu-user -->
                </div><!-- #nav-user -->
            </div>
        </div><!-- .row -->
    </div><!-- .container -->
    </section><!-- #top-bar -->

    <section id="banner">
        <div class="container">
            <div class="row">
                <div class="col-md-2 col-lg-2">
                    <a id="logo" href="?p=home"><img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/logo.png" alt=""/></a>
                </div>

                <div class="col-md-4 col-lg-5 wrap-search">
                    <form id="search">
                        <div class="wrap-txt">
                            <input class="txt" type="text" placeholder="Nhập sản phẩm bạn cần mua......"/>
                        </div>
                        <button class="but" type="submit"><i class="fa fa-search"></i></button>
                        <div class="clearfix"></div>
                    </form><!-- #search -->
                </div>

                <div class="col-md-6 col-lg-5 wrap-cart">
                    <div class="hotline">
                        0909 811 161 -  0938 891 544
                    </div><!-- .hotline -->

                    <div id="min-cart">
                        <a href="?p=cart" class="text">
                            Giỏ hàng <i class="fa fa-shopping-cart"></i>
                        </a><!-- .text -->
                        <div class="number">5</div>

                        <div id="list-min-cart">
                            <header class="title">Giỏ hàng</header>
                            <main>
                                <div class="item">
                                    <a class="delete" href=""><i class="fa fa-remove"></i></a>
                                    <a class="img" href="?p=product-detail">
                                        <img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/product/01.jpg" alt=""/>
                                    </a>

                                    <div class="info">
                                        <h3 class="title"><a href="?p=product-detail">Nullam euismod cursus enim, vitae pretium augue tincidunt sed</a></h3>
                                        <div class="price">Giá: <span class="fm-price">690000</span></div>
                                        <div class="quantity">Số lượng: <span>1</span></div>
                                    </div>
                                    <div class="clearfix"></div>
                                </div><!-- .item -->

                                <div class="item">
                                    <a class="delete" href=""><i class="fa fa-remove"></i></a>
                                    <a class="img" href="?p=product-detail">
                                        <img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/product/02.jpg" alt=""/>
                                    </a>

                                    <div class="info">
                                        <h3 class="title"><a href="?p=product-detail">Nullam euismod cursus enim</a></h3>
                                        <div class="price">Giá: <span class="fm-price">96000</span></div>
                                        <div class="quantity">Số lượng: <span>2</span></div>
                                    </div>
                                    <div class="clearfix"></div>
                                </div><!-- .item -->
                            </main>
                            <footer>
                                <div class="pull-left">
                                    <div class="total-price">Tổng: <span class="fm-price">699600</span></div>
                                </div>
                                <div class="pull-right">
                                    <a href="?p=cart" class="btn-primary btn">Thanh toán</a>
                                </div>
                                <div class="clearfix"></div>
                            </footer>
                        </div><!-- #list-min-cart -->
                    </div><!-- #min-cart -->
                </div><!-- .wrap-cart -->
            </div><!--- .row -->
        </div><!-- .container -->
    </section><!-- #banner -->
</header><!-- #header -->