{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">

</style>
{% endblock custom_css %}

{% block body %}

<section id="product-detail-page" class="detail-page">
    <div class="news-page">
        <section class="container">
            <div class="product-detail-top">
                <div class="row">
                    <div class="col-md-3">
                        <section class="detail-page sidebar-top">
                            {% include 'Product/category_menu.tpl' %}
                        </section>
                    </div>
                    <div class="col-md-9">
                        {% include 'partials/breadcrumb.tpl' %}
                    </div>
                </div>
            </div>

            <div class="detail-product">
                <div class="row">
                <div class="col-md-9">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="image-product-detail row" id="list-promo">
                                <div class="col-md-3 wrap-list-img">
                                    <ul id="list-promo-img" class="thumbs-pro">
                                    {% set i = 0 %}
                                    {% for img in productFiles %}
                                        {% set i = i + 1 %}
                                        <li class="img-item">
                                            <a href="#{{ i }}" data-slide="{{ i }}">
                                                <img class="img-full" src="{{ img.getImageThumbUrl(100, 100, 2) }}">
                                            </a>
                                        </li>
                                    {% endfor %}
                                    </ul>
                                </div>
                                <div class="col-md-9">
                                    <ul id="thumbnails-pro" class="wrap-main-img">
                                    {% for img in productFiles %}
                                        <li>
                                            <img src="{{ img.getImageUrl }}" alt="">
                                        </li>
                                    {% endfor %}
                                    </ul>
                                    <div class="social-detail">
                                        <p>CHIA SẺ</p>
                                        <ul>
                                            <li>
                                                <a href=""><i class="fa fa-tumblr" aria-hidden="true"></i></a>
                                            </li>
                                            <li>
                                                <a href=""><i class="fa fa-facebook"></i></a>
                                            </li>
                                            <li>
                                                <a href=""><i class="fa fa-twitter"></i></a>
                                            </li>
                                            <li>
                                                <a href=""><i class="fa fa-youtube"></i></a>
                                            </li>
                                            <li>
                                                <a href=""><i class="fa fa-google-plus"></i></a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="content-detail-product">
                                <h1>{{ data.getTitle }}</h1>
                                {#<ul class="color">
                                    <li><a href=""></a></li>
                                    <li><a href=""></a></li>
                                    <li><a href=""></a></li>
                                </ul>#}
                                <div class="status">
                                    {% if data.isInLabel(10) %}
                                        <label class="label label-success">{% lang product_in_stock = 'Còn hàng' %}</label>
                                    {% else %}
                                        <label class="label label-danger">{% lang product_out_stock = 'Hết hàng' %}</label>
                                    {% endif %}
                                </div>
                                <h2 class="intro">{{ data.getIntro }}</h2>
                                {% if data.getDiscountPrice %}
                                    <h2>{{ data.getDiscountPrice | number_format }} {{ LANG.t('product_unit','đ') }}</h2>
                                    <h4>{{ data.getPrice | number_format }} {{ LANG.t('product_unit','đ') }}</h4>
                                {% else %}
                                    <h2>{{ data.getPrice | number_format }} {{ LANG.t('product_unit','đ') }}</h2>
                                {% endif %}
                                <div class="amount">
                                    <input id="input_add_cart" class="form-control" type="number" value="1" min="1" max="100" />
                                </div>
                                <div class="buy-now">
                                    <a href="{{ BASE_URL }}cart/add/{{ data.getId }}" id="add_cart" class="btn btn-primary" title="Thêm sản phẩm này vào giỏ hàng">
                                        <i class="fa fa-cart-plus"></i> Mua hàng
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="main-content-pro-detail">
                        <div class="">
                            <ul id="menu-pro-detail">
                                <li class="active">
                                    <a href="#gioi-thieu-san-pham" data-toggle="tab">Giới thiệu sản phẩm</a>
                                </li>
                                <li>
                                    <a href="#danh-gia-nhan-xet" data-toggle="tab">Đánh giá và nhận xét</a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <div id="gioi-thieu-san-pham" class="tab-pane active">
                                   <div class="content">
                                        {{ data.getContent | raw }}
                                   </div>
                                </div>
                                <div id="danh-gia-nhan-xet" class="tab-pane">
                                   <div class="content">
                                        <div id="fb-root"></div>
                                        <script>(function(d, s, id) {
                                          var js, fjs = d.getElementsByTagName(s)[0];
                                          if (d.getElementById(id)) return;
                                          js = d.createElement(s); js.id = id;
                                          js.src = "//connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v2.6";
                                          fjs.parentNode.insertBefore(js, fjs);
                                        }(document, 'script', 'facebook-jssdk'));</script>
                                        <div class="fb-comments" data-href="{{ CANONICAL }}" data-numposts="5"></div>
                                   </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                    <div class="col-md-3">
                        {% include 'Product/sidebar.tpl' %}
                    </div>
                </div>
            </div>


        </section>
    </div>
</section><!-- #page-header -->


{% endblock body %}

{% block custom_js %}
<script type="text/javascript">
$(document).ready(function(){
    var thumbs = jQuery('#thumbnails-pro').slippry({
        // general elements & wrapper
        slippryWrapper: '<div class="slippry_box thumbnails" />',
        // options
        transition: 'horizontal',
        pager: false,
        auto: false,
        onSlideBefore: function (el, index_old, index_new) {
            jQuery('.thumbs-pro a .content').removeClass('active');
            jQuery('.content', jQuery('.thumbs-pro a')[index_new]).addClass('active');
        }
    });

    jQuery('.thumbs-pro a').click(function () {
        thumbs.goToSlide($(this).data('slide'));
        return false;
    });

    $('#input_add_cart').bootstrapNumber();

    $('#add_cart').click(function(e){
        e.preventDefault();

        location.href = '{{ BASE_URL }}cart/add/{{ data.getId }}/' + $('#input_add_cart').val();
    });
});
</script>
{% endblock custom_js %}

