<header id="header">
    <section class="container">
        <div class="header-top">
            <div class="row">
                <div class="col-md-3">
                    <section id="logo">
                        <a href="{{ BASE_URL }}" title="{% lang global_logo_title = 'Công ty TMĐT G5' %}">
                            <img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/logo.png" alt="logo"/>
                        </a>
                    </section><!-- #logo -->
                </div>

                <div class="col-md-9">
                    <div class="row">
                        <div class="col-md-7">
                            <form class="form-search" method="post" action="{{ BASE_URL }}product/search">
                                <input name="kw" type="text" placeholder="{% lang global_search_product = 'Tìm sản phẩm' %} ..." class="form-control-search" value="{{ productSearchKeyword }}">
                                <button type="submit" name="submit"><!-- <img src="{{ PUBLIC_ASSETS_URL }}img/icon-search.png" alt=""> --></button>
                            </form>
                        </div>
                        <div class="col-md-5">
                            <div class="list-icon-shop">
                                <ul>
                                    <li>
                                        <a href="">
                                            <img src="{{ PUBLIC_ASSETS_URL }}img/cart.png" alt="">
                                            <p>Giỏ hàng</p>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ BASE_URL }}promotion" title="Tin khuyến mãi">
                                            <img src="{{ PUBLIC_ASSETS_URL }}img/gift.png" alt="Tin khuyến mãi">
                                            <p>Khuyến mãi</p>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="">
                                            <img src="{{ PUBLIC_ASSETS_URL }}img/order.png" alt="">
                                            <p>Giao hàng</p>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="">
                                            <img src="{{ PUBLIC_ASSETS_URL }}img/cod.png" alt="">
                                            <p>Cod</p>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- .row -->
        </div>
    </section>
</header><!-- #header -->