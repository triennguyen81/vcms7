<!--ham su dung
- {{ PUBLIC_ASSETS_URL }}
- {{ BASE_URL }}
-->

<aside id="header">
    <section class="container">
        <div class="header">
            <div class="row row-0">
                <div class="col-md-5">
                    <ul class="social">
                        <li>
                            <a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/icon-fb.png"></a>
                        </li>
                        <li>
                            <a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/icon-tw.png"></a>
                        </li>
                        <li>
                            <a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/icon-gg.png"></a>
                        </li>
                    </ul>
                    <div class="hotline">
                        <img src="{{ PUBLIC_ASSETS_URL }}img/icon-phone.png" alt="">
                        <h4>{{ LANG.t('home_hotline',' <span>(+84)</span> 234 24 81 ') | raw }}</h4>
                    </div>
                </div>
                <div class="col-md-2">
                    <section id="logo">
                        <a href="{{ BASE_URL }}"><img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/logo.png" alt=""/></a>
                    </section><!-- #logo -->
                </div>
                <div class="col-md-5">
                    <ul class="list-icon-service">
                        <li>
                            <img src="{{ PUBLIC_ASSETS_URL }}img/gh.png">
                            <p>{{ LANG.t('home_icon_1',' Giao hàng <br>nhanh chóng ') | raw }}</p>
                        </li>
                        <li>
                            <img src="{{ PUBLIC_ASSETS_URL }}img/xx.png">
                            <p>{{ LANG.t('home_icon_2',' Xuất xứ <br>rõ ràng ') | raw }}</p>
                        </li>
                        <li>
                            <img src="{{ PUBLIC_ASSETS_URL }}img/at.png">
                            <p>{{ LANG.t('home_icon_3',' An toàn<br>chất lượng ') | raw }}</p>
                        </li>
                        <li>
                            <img src="{{ PUBLIC_ASSETS_URL }}img/vc.png">
                            <p>{{ LANG.t('home_icon_4',' Dịch vụ <br>Chuyên Nghiệp ') | raw }}</p>
                        </li>
                    </ul>
                </div>
                <!-- .wrap-menu-page -->
            </div><!-- .row-0 -->
        </div>  
    </section> 
    <div class="main-menu">
        <section class="container">
            <div class="header-bot">
            <div class="row">
                <div class="col-md-2">
                    <div class="icon-cart">
                        <a href="{{ BASE_URL }}cart">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/icon-cart.png">
                            <p>Giỏ hàng <span>({{ CART|length }})</span></p>
                        </a>
                    </div>
                </div>
                <div class="col-md-8">
                    <section id="menu-page">
                        {{ MENU.render('main') }}
                    </section><!-- #menu-page -->
                </div>
                <div class="col-md-2">
                    <form class="form-search" method="post" action="{{ BASE_URL }}product/search">
                        <input name="kw" type="text" placeholder="{% lang global_search_product = 'Tìm sản phẩm' %} ..." class="form-control-search" value="{{ productSearchKeyword }}">
                        <button type="submit" name="submit"><i class="fa fa-search"></i></button>
                    </form>
                </div>
            </div>
        </div>
        </section>
    </div> 
</aside><!-- #header -->


<aside id="header-mobile">
    <section class="container">
        <div class="header">
            <div class="row row-0">
                <div class="col-md-4">
                    <section id="logo">
                        <a href="{{ BASE_URL }}"><img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/logo.png" alt=""/></a>
                    </section><!-- #logo -->
                </div>
                <div class="col-md-8">
                    <div class="hotline">
                        <img src="{{ PUBLIC_ASSETS_URL }}img/icon-phone.png" alt="">
                        <h4><span>(+84)</span> 234 24 81</h4>
                    </div>
                    <div class="icon-cart">
                        <a href="">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/icon-cart-mobile.png">
                            <p><span>({{ CART|length }})</span></p>
                        </a>
                    </div>
                    <div class="icon-search">
                        <div id="btn-search"><i class="fa fa-search" aria-hidden="true"></i></div>
                        <form class="form-search" method="post" action="{{ BASE_URL }}product/search">
                        <input name="kw" type="text" placeholder="{% lang global_search_product = 'Tìm sản phẩm' %} ..." class="form-control-search" value="{{ productSearchKeyword }}">
                        <button type="submit" name="submit"><i class="fa fa-search"></i></button>
                    </form>
                    </div>
                    <ul class="list-icon-service">
                        <li>
                            <img src="{{ PUBLIC_ASSETS_URL }}img/gh.png">
                            <p>{{ LANG.t('home_icon_1',' Giao hàng <br>nhanh chóng ') | raw }}</p>
                        </li>
                        <li>
                            <img src="{{ PUBLIC_ASSETS_URL }}img/xx.png">
                            <p>{{ LANG.t('home_icon_2',' Xuất xứ <br>rõ ràng ') | raw }}</p>
                        </li>
                        <li>
                            <img src="{{ PUBLIC_ASSETS_URL }}img/at.png">
                            <p>{{ LANG.t('home_icon_3',' An toàn<br>chất lượng ') | raw }}</p>
                        </li>
                        <li>
                            <img src="{{ PUBLIC_ASSETS_URL }}img/vc.png">
                            <p>{{ LANG.t('home_icon_4',' Dịch vụ <br>Chuyên Nghiệp ') | raw }}</p>
                        </li>
                    </ul>
                </div>
                <!-- .wrap-menu-page -->
            </div><!-- .row-0 -->
        </div>  
    </section> 
    <div class="header-bot">
        <section class="container">
            <div class="row">
                <div class="col-md-2">
                    
                </div>
                <div class="col-md-8">
                    <section id="menu-page">
                        {{ MENU.render('main','Menu/menu-mobile') }}
                    </section><!-- #menu-page -->
                    <div class="sidebar-mobi">
                        {% include 'partials/sidebar.tpl' %}
                    </div>
                </div>
                <div class="col-md-2">
                    
                </div>
            </div>
        </section>
    </div> 
</aside><!-- #header-->


<aside id="header-tablet">
    <section class="container">
        <div class="header">
            <div class="row row-0">
                <div class="col-md-4">
                    <section id="logo">
                        <a href="{{ BASE_URL }}"><img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/logo.png" alt=""/></a>
                    </section><!-- #logo -->
                </div>
                <div class="col-md-8">
                    <div class="top">
                        <ul class="social">
                            <li>
                                <a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/icon-fb.png"></a>
                            </li>
                            <li>
                                <a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/icon-tw.png"></a>
                            </li>
                            <li>
                                <a href=""><img src="{{ PUBLIC_ASSETS_URL }}img/icon-gg.png"></a>
                            </li>
                        </ul>
                        <div class="hotline">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/icon-phone.png" alt="">
                            <h4><span>(+84)</span> 234 24 81</h4>
                        </div>
                    </div>   
                    <ul class="list-icon-service">
                        <li>
                            <img src="{{ PUBLIC_ASSETS_URL }}img/gh.png">
                            <p>{{ LANG.t('home_icon_1',' Giao hàng <br>nhanh chóng ') | raw }}</p>
                        </li>
                        <li>
                            <img src="{{ PUBLIC_ASSETS_URL }}img/xx.png">
                            <p>{{ LANG.t('home_icon_2',' Xuất xứ <br>rõ ràng ') | raw }}</p>
                        </li>
                        <li>
                            <img src="{{ PUBLIC_ASSETS_URL }}img/at.png">
                            <p>{{ LANG.t('home_icon_3',' An toàn<br>chất lượng ') | raw }}</p>
                        </li>
                        <li>
                            <img src="{{ PUBLIC_ASSETS_URL }}img/vc.png">
                            <p>{{ LANG.t('home_icon_4',' Dịch vụ <br>Chuyên Nghiệp ') | raw }}</p>
                        </li>
                        <li>
                            <div class="icon-cart">
                                <a href="">
                                    <img src="{{ PUBLIC_ASSETS_URL }}img/icon-cart-mobile.png">
                                    <p><span>({{ CART|length }})</span></p>
                                </a>
                            </div>
                        </li>
                        <div class="icon-search">
                            <div id="btn-search"><i class="fa fa-search" aria-hidden="true"></i></div>
                            <form class="form-search" method="post" action="{{ BASE_URL }}product/search">
                                <input name="kw" type="text" placeholder="{% lang global_search_product = 'Tìm sản phẩm' %} ..." class="form-control-search" value="{{ productSearchKeyword }}">
                                <button type="submit" name="submit"><i class="fa fa-search"></i></button>
                            </form>
                        </div>
                    </ul>
                </div>
                <!-- .wrap-menu-page -->
            </div><!-- .row-0 -->
        </div>  
    </section>  
    <div class="header-bot">
        <section class="container">
            <div class="row">
                <div class="col-md-8">
                    <section id="menu-page">
                        {{ MENU.render('main','Menu/menu-tablet') }}
                    </section><!-- #menu-page -->
                </div>
            </div>
        </section>
    </div>
</aside><!-- #header-->