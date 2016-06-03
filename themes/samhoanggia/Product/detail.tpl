{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">
#html5-watermark {
   display: none !important
}
</style>
{% endblock custom_css %}

{% block body %}

<section id="main-page">
    <div class="banner-page">
        <img src="{{ PUBLIC_ASSETS_URL }}img/banner-page.png" alt="">
        <div class="title-banner-page">
            <h3>{{ data.getTitle }}</h3>
        </div>
    </div>

    <div class="main-content-product product-detail">
        <section class="container">
            <div class="row">
                <div class="col-md-12">
                    {% include 'partials/breadcrumb.tpl' %}
                </div>

                <div class="col-md-6">
                    <div class="img-product-detail">
                        <img src="{{ listFiles[data.getId].getImageUrl() }}" alt="{{ data.getTitle }}">
                        {#<img src="{{ listFiles[data.getId].getImageThumbUrl(555, 391) }}" alt="">#}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="main-product-detail">
                        <h4>{{ data.getTitle }}</h4>
                        <ul>
                            <li><p>{{ LANG.t('home_MSP',' MSP:') }}</p><i>:</i> {{data.getCode}}</li>
                            <li>
                                <p>{% lang global_status = 'Tình trạng' %}</p><i>:</i>
                                {% if data.isInLabel(5) %}
                                    {% lang product_in_stock = 'Còn hàng' %}
                                {% else %}
                                    {% lang product_out_stock = 'Hết hàng' %}
                                {% endif %}
                            </li>
                            <li><p>{{ LANG.t('product_price',' Giá hiện tại:') }}</p><i>:</i> {{ data.getPrice | number_format }}</li>
                            <li>
                                <p>{{ LANG.t('product_number',' Số lượng:') }}</p>
                                <div class="form-group">
                                    <input id="input_add_cart" class="form-control" type="number" value="1" min="1" max="10" />
                                </div>
                            </li>
                            <li>
                                <div class="buynow">
                                    <a href="{{ BASE_URL }}cart/add/{{ data.getId }}" title="{% lang product_buy_now_title = 'Mua ngay sản phẩm này' %}">
                                        {% lang product_buy_now = 'Mua ngay' %}
                                    </a>
                                </div>
                                {% if productNotLike and userLogined %}
                                <a href="{{ MODULE_URL }}addObject/User/{{ userLogined.getId }}/{{ data.getId }}" class="likenow">
                                    <label>Yêu thích</label> <span><i class="fa fa-heart" aria-hidden="true"></i></span>
                                </a>
                                {% endif %}
                                <div class="open-cart">
                                    <a href="" id="add_cart">
                                        {% lang cart_add = 'Cho vào giỏ hàng' %}
                                        <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="content-detail-product">
                <ul id="menu" role="tablist">
                    <li class="active">
                        <a href="#thong-tin-san-pham" role="tab" data-toggle="tab">
                            {{ LANG.t('product_info',' Thông tin sản phẩm') }}
                        </a>
                    </li>
                    <li>
                        <a href="#hinh-anh-san-pham" role="tab" data-toggle="tab">
                            {{ LANG.t('product_album',' Hình ảnh sản phẩm') }}
                        </a>
                    </li>
                    <li>
                        <a href="#video-san-pham" role="tab" data-toggle="tab">
                            {{ LANG.t('product_video',' Video sản phẩm') }}
                        </a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div id="thong-tin-san-pham" class="tab-pane active">
                        <div class="content">
                            {{ data.getContent | raw }}
                        </div>
                    </div>
                    <div id="hinh-anh-san-pham" class="tab-pane">
                       <div class="content">
                            {{ data.getAlbum | raw }}
                        </div>
                    </div>
                    <div id="video-san-pham" class="tab-pane">
                       <div class="content">
                            {{ data.getVideo | raw }}
                        </div>
                    </div>
                </div><!-- .tab-content -->
            </div>
        </section>
        <div class="product-concern">
        <section id="relate-product" class="container">
            <div class="relate-title title">
                <h4>{{ LANG.t('product_relate_title','SẢN PHẨM LIÊN QUAN') }}</h4>
            </div>
            <div class="clearfix"></div>
            <section class="block"><!--block-->
                <div class="row">
                    <div class="owl-carousel owl-theme list-product" id="owl-list-product-concern">
                    {% for product in relatedProducts %}
                        <div class="col-md-3">
                            <div class="item-product">
                                <a href="{{ product.getItemSlug }}">
                                    <div class="image">
                                        <img src="{{ listFiles[product.getId].getImageThumbUrl(239, 239, 2) }}" alt="">
                                    </div>
                                </a>
                                <div class="content-item-product">
                                    <h4>{{ product.getTitle }}</h4>
                                    <img src="{{ PUBLIC_ASSETS_URL }}img/border-product-home.png" alt="">
                                    <ul class="price-product">
                                        <li>{{ LANG.t('home_MSP',' MSP:') }} {{ product.getCode }}</li>
                                        <li>{{ LANG.t('home_price',' Giá:') }} <span>{{ product.getPrice | number_format }} {{ LANG.t('home_unit',' VND') }}</span></li>
                                    </ul>
                                    <div class="buynow">
                                        <a href="">Mua ngay</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    {% endfor %}
                    </div>
                </div><!--row-->
            </section><!--end bloock-->
        </section>
    </div>
    </div>

</section>


{% endblock body %}

{% block custom_js %}
<script type="text/javascript">
$(document).ready(function(){
    $('#content-product >h3').click(function(){
        $(this).parent().find('.editor').slideToggle(300);
    });

    $('#policy >h3').click(function(){
        $(this).parent().find('.editor').slideToggle(300);
    });

    $('#input_add_cart').bootstrapNumber();

    $('#add_cart').click(function(e){
        e.preventDefault();

        location.href = '{{ BASE_URL }}cart/add/{{ data.getId }}/' + $('#input_add_cart').val();
    });
});
</script>
{% endblock custom_js %}

