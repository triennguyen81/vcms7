{% extends 'layout.tpl' %}
{% block body %}
<section id="main-home">
    <section class="container">
        <div class="banner-home">
            <div class="row">
               
                <div class="col-md-8">
                    <div class="banner-left">
                         {% for banner in bannerImg %}
                         {% if banner.getData('order')==1 %}
                        <a href="">
                            <img src="{{ banner.getImageThumbUrl(765,384) }}" alt="">
                        </a>
                        <div class="content-banner">
                            <h3>{{ banner.getData('title') }}</h3>
                            <p>{{ banner.getData('description') }}</p>
                        </div>
                        {% endif %}
                        {% endfor %}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="banner-right">
                        {% for banner in bannerImg %}
                         {% if banner.getData('order')==2 %}
                        <div class="banner-right-top banner-right-bottom">
                            <a href="">
                                <img src="{{ banner.getImageUrl }}" alt="">
                            </a>
                        </div>
                        {% endif %}
                        {% if banner.getData('order')==3 %}
                        <div class="banner-right-bot banner-right-bottom">
                            <a href="">
                                <img src="{{ banner.getImageUrl }}" alt="">
                            </a>
                        </div>
                        {% endif %}
                        {% endfor %}
                    </div>

                </div>
                
            </div>
        </div><!-- end banner -->

        <div class="promotion-home">
            <div class="item-pro">
                <a href="">
                    <img src="{{ PUBLIC_ASSETS_URL }}img/promotion1.png" alt="">
                    <h5>{% lang home_promotion_try='THỬ KÍNH <br> ONLINE' %}</h5>
                </a>
            </div>
            <div class="item-pro">
                <a href="{{ BASE_URL }}payonegiveone" target="_bank">
                    <img src="{{ PUBLIC_ASSETS_URL }}img/promotion2.png" alt="">
                    <h5>{% lang home_promotion_payonegiveone='MUA 1 <br> TẶNG 1' %}</h5>
                </div>
            </a>
            <div class="item-pro">
                <a href="{{ BASE_URL }}warranty" target="_bank">
                    <img src="{{ PUBLIC_ASSETS_URL }}img/promotion3.png" alt="">
                    <h5>{% lang home_promotion_warranty='BẢO HÀNG <br> 2 NĂM' %}</h5>
                </a>
            </div>
            <div class="item-pro">
                <a href="{{ BASE_URL }}authenticity" target="_bank">
                    <img src="{{ PUBLIC_ASSETS_URL }}img/promotion4.png" alt="">
                    <h5>{% lang home_promotion_authenticity='GIẤY CHỨNG <br> ĐẢM BẢO' %}</h5>
                </a>
            </div>
            <div class="item-pro">
                <a href="{{ BASE_URL }}shipping" target="_bank">
                    <img src="{{ PUBLIC_ASSETS_URL }}img/promotion5.png" alt="">
                    <h5>{% lang home_promotion_shipping='VẬN CHUYỂN <br> TOÀN QUỐC' %}</h5>
                </a>
            </div>
            <div class="item-pro">
                <a href="{{ BASE_URL }}service" target="_bank">
                    <img src="{{ PUBLIC_ASSETS_URL }}img/promotion6.png" alt="">
                    <h5>{% lang home_promotion_service='DỊCH VỤ <br> TỐT NHẤT' %}</h5>
                </a>
            </div>
        </div> <!-- end promotion -->

        <div class="list-top-design">
            <div class="row">
                <div class="col-md-6 col-md-offset-3">
                    <div class="title-cate">
                        <h3>{% lang home_all_design_hot='những thiết kế nổi bật' %}</h3>
                    </div>
                    <div class="list-cate-more">
                        <div class="pull-left">
                            <a href=""> {% lang home_all_sunglasses='Tất cả các thương hiệu Kính mát' %} <i class="fa fa-angle-right"></i></a>
                        </div>
                        <div class="pull-right">
                            <a href="">{% lang home_all_frameglasses='Tất cả các thương hiệu kính gọng' %} <i class="fa fa-angle-right"></i></a>
                        </div>
                    </div>
                    
                </div>
            </div>
            <div class="list-item" id="item-top-design">
                <div class="row">
                    <div class="col-md-4">
                        <div class="image-item">
                            <a href="">
                                <img src="{{ PUBLIC_ASSETS_URL }}img/img-item.png" alt="">
                            </a>
                        </div>
                        <div class="content-item">
                            <div class="title">
                                <a href="" class="pull-left"><h4>Smith</h4></a>
                                <p class="pull-right">Giá từ :<span> 1.200.000đ</span></p>
                            </div>
                            <ul class="item-see-more">
                                <li><a href="">KÍNH MÁT <i class="fa fa-angle-right"></i></a></li>
                                <li><a href="">MẮT KÍNH <i class="fa fa-angle-right"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="image-item">
                            <a href="">
                                <img src="{{ PUBLIC_ASSETS_URL }}img/img-item1.png" alt="">
                            </a>
                        </div>
                        <div class="content-item">
                            <div class="title">
                                <a href="" class="pull-left"><h4>Smith</h4></a>
                                <p class="pull-right">Giá từ :<span> 1.200.000đ</span></p>
                            </div>
                            <ul class="item-see-more">
                                <li><a href="">KÍNH MÁT <i class="fa fa-angle-right"></i></a></li>
                                <li><a href="">MẮT KÍNH <i class="fa fa-angle-right"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="image-item">
                            <a href="">
                                <img src="{{ PUBLIC_ASSETS_URL }}img/img-item2.png" alt="">
                            </a>
                        </div>
                        <div class="content-item">
                            <div class="title">
                                <a href="" class="pull-left"><h4>Smith</h4></a>
                                <p class="pull-right">Giá từ :<span> 1.200.000đ</span></p>
                            </div>
                            <ul class="item-see-more">
                                <li><a href="">KÍNH MÁT <i class="fa fa-angle-right"></i></a></li>
                                <li><a href="">MẮT KÍNH <i class="fa fa-angle-right"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="image-item">
                            <a href="">
                                <img src="{{ PUBLIC_ASSETS_URL }}img/img-item.png" alt="">
                            </a>
                        </div>
                        <div class="content-item">
                            <div class="title">
                                <a href="" class="pull-left"><h4>Smith</h4></a>
                                <p class="pull-right">Giá từ :<span> 1.200.000đ</span></p>
                            </div>
                            <ul class="item-see-more">
                                <li><a href="">KÍNH MÁT <i class="fa fa-angle-right"></i></a></li>
                                <li><a href="">MẮT KÍNH <i class="fa fa-angle-right"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="image-item">
                            <a href="">
                                <img src="{{ PUBLIC_ASSETS_URL }}img/img-item1.png" alt="">
                            </a>
                        </div>
                        <div class="content-item">
                            <div class="title">
                                <a href="" class="pull-left"><h4>Smith</h4></a>
                                <p class="pull-right">Giá từ :<span> 1.200.000đ</span></p>
                            </div>
                            <ul class="item-see-more">
                                <li><a href="">KÍNH MÁT <i class="fa fa-angle-right"></i></a></li>
                                <li><a href="">MẮT KÍNH <i class="fa fa-angle-right"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="image-item">
                            <a href="">
                                <img src="{{ PUBLIC_ASSETS_URL }}img/img-item2.png" alt="">
                            </a>
                        </div>
                        <div class="content-item">
                            <div class="title">
                                <a href="" class="pull-left"><h4>Smith</h4></a>
                                <p class="pull-right">Giá từ :<span> 1.200.000đ</span></p>
                            </div>
                            <ul class="item-see-more">
                                <li><a href="">KÍNH MÁT <i class="fa fa-angle-right"></i></a></li>
                                <li><a href="">MẮT KÍNH <i class="fa fa-angle-right"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="image-item">
                            <a href="">
                                <img src="{{ PUBLIC_ASSETS_URL }}img/img-item.png" alt="">
                            </a>
                        </div>
                        <div class="content-item">
                            <div class="title">
                                <a href="" class="pull-left"><h4>Smith</h4></a>
                                <p class="pull-right">Giá từ :<span> 1.200.000đ</span></p>
                            </div>
                            <ul class="item-see-more">
                                <li><a href="">KÍNH MÁT <i class="fa fa-angle-right"></i></a></li>
                                <li><a href="">MẮT KÍNH <i class="fa fa-angle-right"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="image-item">
                            <a href="">
                                <img src="{{ PUBLIC_ASSETS_URL }}img/img-item1.png" alt="">
                            </a>
                        </div>
                        <div class="content-item">
                            <div class="title">
                                <a href="" class="pull-left"><h4>Smith</h4></a>
                                <p class="pull-right">Giá từ :<span> 1.200.000đ</span></p>
                            </div>
                            <ul class="item-see-more">
                                <li><a href="">KÍNH MÁT <i class="fa fa-angle-right"></i></a></li>
                                <li><a href="">MẮT KÍNH <i class="fa fa-angle-right"></i></a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="image-item">
                            <a href="">
                                <img src="{{ PUBLIC_ASSETS_URL }}img/img-item2.png" alt="">
                            </a>
                        </div>
                        <div class="content-item">
                            <div class="title">
                                <a href="" class="pull-left"><h4>Smith</h4></a>
                                <p class="pull-right">Giá từ :<span> 1.200.000đ</span></p>
                            </div>
                            <ul class="item-see-more">
                                <li><a href="">KÍNH MÁT <i class="fa fa-angle-right"></i></a></li>
                                <li><a href="">MẮT KÍNH <i class="fa fa-angle-right"></i></a></li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </div><!-- end top design -->

        <div class="product-home">
            <div class="col-md-8 col-md-offset-2">
                <div class="title-cate">
                    <h3>{% lang home_product_pay_hot='SẢN PHẨM Bán chạy nhất' %}</h3>
                    <p>{% lang home_title_shipping='Miễn phí vận chuyển & GIÁ TỐT NHẤT BẢO HÀNH CHO TẤT CẢ SẢN PHẨM' %}</p>
                </div>
            </div>

            <div class="list-product">
                <div class="owl-carousel owl-theme" id="1">
                    <div class="item-pro-home">
                        <a href="">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/product-home1.png" alt="">
                            <h5>Gucci</h5>
                            <p>Gucci GG 3500/S WNQ/02</p>
                            <div class="price">
                                <h4>2. 300.000đ</h4>
                            </div>
                        </a>
                    </div>
                    <div class="item-pro-home">
                        <a href="">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/product-home2.png" alt="">
                            <h5>Gucci</h5>
                            <p>Gucci GG 3500/S WNQ/02</p>
                            <div class="price">
                                <h4>2. 300.000đ</h4>
                            </div>
                        </a>
                    </div>
                    <div class="item-pro-home">
                        <a href="">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/product-home3.png" alt="">
                            <h5>Gucci</h5>
                            <p>Gucci GG 3500/S WNQ/02</p>
                            <div class="price">
                                <h4>2. 300.000đ</h4>
                            </div>
                        </a>
                    </div>
                    <div class="item-pro-home">
                        <a href="">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/product-home4.png" alt="">
                            <h5>Gucci</h5>
                            <p>Gucci GG 3500/S WNQ/02</p>
                            <div class="price">
                                <h4>2. 300.000đ</h4>
                            </div>
                        </a>
                    </div>
                    <div class="item-pro-home">
                        <a href="">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/product-home4.png" alt="">
                            <h5>Gucci</h5>
                            <p>Gucci GG 3500/S WNQ/02</p>
                            <div class="price">
                                <h4>2. 300.000đ</h4>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="owl-carousel owl-theme" id="1">
                    <div class="item-pro-home">
                        <a href="">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/product-home1.png" alt="">
                            <h5>Gucci</h5>
                            <p>Gucci GG 3500/S WNQ/02</p>
                            <div class="price">
                                <h4>2. 300.000đ</h4>
                            </div>
                        </a>
                    </div>
                    <div class="item-pro-home">
                        <a href="">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/product-home2.png" alt="">
                            <h5>Gucci</h5>
                            <p>Gucci GG 3500/S WNQ/02</p>
                            <div class="price">
                                <h4>2. 300.000đ</h4>
                            </div>
                        </a>
                    </div>
                    <div class="item-pro-home">
                        <a href="">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/product-home3.png" alt="">
                            <h5>Gucci</h5>
                            <p>Gucci GG 3500/S WNQ/02</p>
                            <div class="price">
                                <h4>2. 300.000đ</h4>
                            </div>
                        </a>
                    </div>
                    <div class="item-pro-home">
                        <a href="">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/product-home4.png" alt="">
                            <h5>Gucci</h5>
                            <p>Gucci GG 3500/S WNQ/02</p>
                            <div class="price">
                                <h4>2. 300.000đ</h4>
                            </div>
                        </a>
                    </div>
                    <div class="item-pro-home">
                        <a href="">
                            <img src="{{ PUBLIC_ASSETS_URL }}img/product-home4.png" alt="">
                            <h5>Gucci</h5>
                            <p>Gucci GG 3500/S WNQ/02</p>
                            <div class="price">
                                <h4>2. 300.000đ</h4>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            
        </div> <!-- end product -->

        <div class="news-promotion">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <div class="title-cate">
                        <h3>{% lang home_news_promotion='TIN TỨC KHUYẾN MÃI' %}</h3>
                        <p>{% lang home_title_shipping='Miễn phí vận chuyển & GIÁ TỐT NHẤT BẢO HÀNH CHO TẤT CẢ SẢN PHẨM' %}</p>
                    </div>
                </div>
            </div>
            <div class="list-news-promotion">
                <div class="row">
                    <div class="col-md-6">
                        <div class="item-news">
                            <div class="img-news">
                                <a href="">
                                    <img src="{{ PUBLIC_ASSETS_URL }}img/img-news-home.png" alt="">
                                </a>
                            </div>
                            <div class="content-news">
                                <a href="">
                                    <div class="title-content">
                                        <h3>Khuyến mãi nhân dịp noel Giảm ngay 20% Kính mát</h3>
                                        <p><img src="{{ PUBLIC_ASSETS_URL }}img/lock.png" alt="">27/11/2015</p>
                                    </div>
                                    <p>Duis aute irure dolor reprehenderit in tiing voluptate velit esse cillum fugiat </p>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="item-news">
                            <div class="img-news">
                                <a href="">
                                    <img src="{{ PUBLIC_ASSETS_URL }}img/img-news-home1.png" alt="">
                                </a>
                            </div>
                            <div class="content-news">
                                <a href="">
                                    <div class="title-content">
                                        <h3>Khuyến mãi nhân dịp noel Giảm ngay 20% Kính mát</h3>
                                        <p><img src="{{ PUBLIC_ASSETS_URL }}img/lock.png" alt="">27/11/2015</p>
                                    </div>
                                    <p>Duis aute irure dolor reprehenderit in tiing voluptate velit esse cillum fugiat </p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="list-partner">
            {% include 'partials/partner.tpl' %}
        </div>

    </section>
        
</section><!-- #page-header -->

{% endblock %}
{% block rightsidebar %}
{# just for making global right sidebar blank in this view #}
{% endblock %}
