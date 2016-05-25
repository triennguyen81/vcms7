<!-- <ul class="lv1">
    {% set previousLevel = 0 %} {# khởi tạo level để so sánh #}
    {% set openUl = 0 %} {# biến để track có bao nhiêu ul được mở #}
    {% set openLi = 0 %} {# biến để track có bao nhiêu li được mở #}
    {% for item in menuitems %}
        {# menu hiện tại ngang cấp với menu trước, đóng li #}
        {% if item.getLevel == previousLevel and openLi > 0 %}</li>
            {% set openLi = openLi-1 %}
        {% endif %}
        {# menu hiện tại không ngang cấp, không phải menu con => nhảy cấp #}
        {% if (item.getLevel < previousLevel) %}
            {% set jumpLevel = previousLevel-item.getLevel %} {# tính toán số cấp nhảy #}
            {% for i in 1..jumpLevel %}
        </li></ul></li>
                {% set openUl=openUl-1 %}
                {% set openLi=openLi-2 %}
            {% endfor %}
        {% endif %}
        {# menu hiện tại là menu con của menu trước, mở thêm ul #}
        {% if item.getLevel == previousLevel+1 %}
        {% set openUl = openUl+1 %}
        <ul class="lv{{ openUl+1 }}">
        {% endif %}
        <li{% if openUl == 0 %} class="col-md-3 col-sm-3 col-xs-6"{% endif %}><a href="{{ BASE_URL }}{{ item.getPath }}">{{ item.getTitle }}</a>
        {% set openLi = openLi+1 %}
        {% set previousLevel = item.getLevel %}
    {% endfor %}
    {% if openUl > 0 %}
        {% for j in 1..openUl %}
        </li></ul>
        {% set openLi=openLi-1 %}
        {% endfor %}
    {% endif %}
    {% if openLi %}{% for k in 1..openLi %}</li>{% endfor %}{% endif %}
</ul> --><!-- .lv1 -->
<nav id="max-menu-page" class="hidden-xs hidden-sm">
    <ul class="lv1">
        <li class="have-child"><a href="?p=sungglassesman">Nam</a>
            <div class="wrap-lv2"> 
                <div id="max-menu-cate">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="select-cate-left">
                                <ul class="select-left">
                                    <h4>Giới tính</h4>
                                    <li><a href="?p=sungglassesman">Nam</a></li>
                                    <li><a href="">Nữ</a></li>
                                    <li><a href="">Trẻ em Nam</a></li>
                                    <li><a href="">Trẻ em Nữ</a></li>
                                </ul>
                                <!--select-sex-->
                                <ul class="select-left">
                                    <h4>Đặc biệt</h4>
                                    <li><a href="">Bán chạy</a></li>
                                    <li><a href="">Virtual Try on</a></li>
                                    <li><a href="">Kính có sẵn </a></li>
                                    <li><a href="">Chống nắng</a></li>
                                </ul>
                                <!--select-special-->

                                <ul class="select-left">
                                    <h4>Thể loại</h4>
                                    <li><a href="">Kính mát</a></li>
                                    <li><a href="">Kính gọng</a></li>
                                    <li><a href="">Kính mát cận</a></li>
                                    <li><a href="">Kính viễn</a></li>
                                    <li><a href="">Kính thể thao</a></li>
                                </ul>
                                <!-- select-type-->         
                            </div>
                        </div> <!-- end col-md-3 -->

                        <div class="col-md-2">
                            <div class="select-cate-center">
                                <h4>HÌNH DÁNG GỌNG</h4>
                                <ul class="select-left select-center-top">
                                    <li><a href="">Pilot</a></li>
                                    <li><a href="">Hình vuông</a></li>
                                    <li><a href="">Hình chữ nhật</a></li>
                                    <li><a href="">Oversized</a></li>
                                    <li><a href="">Single Lens</a></li>
                                </ul>

                                <ul class="select-left select-center">
                                    <h4>KHOẢNG GIÁ</h4>
                                    <li><a href="">0 - 2.000.000đ</a></li>
                                    <li><a href="">2.000.000đ - 3.000.000đ</a></li>
                                    <li><a href="">3.000.000đ - 4.000.000đ</a></li>
                                    <li><a href="">> 4.000.000đ</a></li>
                                </ul>
                            </div>
                        </div> <!-- end col-md-2 -->

                        <div class="col-md-7">
                            <div class="select-cate-right">
                                <div class="menu-select">
                                    <ul>
                                        <li id="1" class="active"><a href="">THƯƠNG HIỆU NỔI TIẾNG</a></li>
                                        <li><a href="">A - D</a></li>
                                        <li><a href="">E - K</a></li>
                                        <li><a href="">L - P</a></li>
                                        <li><a href="">Q - Z</a></li>
                                    </ul>
                                </div>
                                <div class="detail-menu-select">
                                    <div id="1">
                                        <ul class="list">
                                            <li>
                                                <a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/partner-logo1.png" alt=""></a>
                                            </li>
                                            <li>
                                                <a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/partner-logo2.png" alt=""></a>
                                            </li>
                                            <li>
                                                <a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/partner-logo3.png" alt=""></a>
                                            </li>
                                            <li>
                                                <a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/partner-logo4.png" alt=""></a>
                                            </li>
                                            <li>
                                                <a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/partner-logo1.png" alt=""></a>
                                            </li>
                                            <li>
                                                <a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/partner-logo2.png" alt=""></a>
                                            </li>
                                            <li>
                                                <a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/partner-logo3.png" alt=""></a>
                                            </li>
                                            <li>
                                                <a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/partner-logo4.png" alt=""></a>
                                            </li>
                                        </ul>
                                    </div>
                                    <!-- <div id="2">
                                        <ul class="name-brand">
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                            <li><a href="">Adidas</a></li>
                                        </ul>
                                    </div> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- .wrap-lv2 -->
        </li>

        <li class="have-child"><a href="">Nữ</a>
            <!-- .wrap-lv2 -->
        </li>
        <li class="have-child"><a href="?p=sungglasses">Kính mát</a>
            <!-- .wrap-lv2 -->
        </li>
        <li class="have-child"><a href="?p=sungglassesman">Kính mát cận</a>
            <!-- .wrap-lv2 -->
        </li>
        <li class="have-child"><a href="?p=glasses">Kính gọng</a>
            <!-- .wrap-lv2 -->
        </li>
        <li class="have-child"><a href="?p=sungglassesman">Kính viễn</a>
            <!-- .wrap-lv2 -->
        </li>
        <li class="have-child"><a href="?p=lens">Kính áp tròng</a>
            <!-- .wrap-lv2 -->
        </li>

        <li class="have-child"><a href="?p=lenses">Tròng kính</a>
            <!-- .wrap-lv2 -->
        </li>
        <li class="have-child"><a href="?p=glasses-sport">Kính thể thao</a>
            <!-- .wrap-lv2 -->
        </li>
    </ul><!-- .lv1 -->
    <div class="clearfix"></div>
</nav><!-- #max-menu-page -->

<nav id="nav-menu-page" class="open-m-extend visible-xs visible-sm" data-fix-extend="#min-menu-page">
    <div class="lbl">Menu trang</div>
    <button class="btn btn-info btn-md"><i class="fa fa-navicon"></i></button>
</nav><!-- #nav menu page -->

<div class="m-extend-overlay close-m-extend"></div>

<nav id="min-menu-page" class="m-extend m-extend-fix-left">

    <div class="title">Menu trang</div>

    <ul class="lv1">
        <li class="active"><a href="?p=home">Trang Chủ</a></li>
        <li><a href="{{ BASE_URL }}gioi-thieu">Giới thiệu</a></li>
        <li class="have-child"><a href="?p=">Sản phẩm</a>
            <ul class="lv2"> 
                <li><a href="?p=sunglassman">Kính mát</a></li>
                <li><a href="?p=">Kính mát cận</a></li>
                <li><a href="?p=">Kính gọng</a></li>
                <li><a href="?p=">Kính viễn</a></li>
                <li><a href="?p=lens">Kính áp tròng</a></li>
                <li><a href="?p=lenses">Tròng kính</a></li>
                <li><a href="?p=glasses-sport">Kính thể thao</a></li>
            </ul><!-- .lv2 -->
        </li>
        <li class="have-child"><a href="{{ BASE_URL }}tin-tuc">Tin tức</a>
            <ul class="lv2"> 
                {% for cateNews in listCateNews %}
                <li><a href="{{ cateNews.getItemSlug }}">{{ cateNews.getTitle }}</a></li>
                {% endfor %}
            </ul><!-- .lv2 -->
        </li>

        <li><a href="{{ BASE_URL }}tuyen-dung">Tuyển dụng</a></li>
        
        <li><a href="{{ BASE_URL }}contact">Liên Hệ</a></li>
    </ul><!-- .lv1 -->

    <div class="exit close-m-extend" data-fix-extend="#min-menu-page">
        <i class="zmdi zmdi-close zmdi-hc-fw"></i>
    </div>
</nav><!-- #min-menu-page -->
