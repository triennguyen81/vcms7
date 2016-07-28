{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">
#html5-watermark {
   display: none !important
}
</style>
{% endblock custom_css %}

{% block body %}

<div id="main" role="main">
    <div class="banner-slider img-banner">
        <img src="{{ PUBLIC_ASSETS_URL }}img/bk-about.jpg" alt="">
    </div>
    <!--end banner slider-->

    <!--breadrumd-->
    <section class="container">
        {% include 'partials/breadcrumb.tpl' %}

        <div class="content-about">
            <div class="title title-product title-product-detail">
                <h3>{{ data.getTitle }}</h3>
                <img src="{{ PUBLIC_ASSETS_URL }}img/border-bot-title.png" alt="">
                {% include 'partials/price.tpl' %}
            </div>

            <div class="main-product-detail">
                <div class="row">
                    <div class="col-md-8 image-detail image-product-detail">
                        <ul id="thumbnails">
                            {% set i = 0 %}
                            {% for listFilesPro in listLibrary %}
                            {% set i = i + 1 %}
                                <li>                                    
                                    <img class="zoom_01"
                                    src="{{ listLibrary[listFilesPro.getId].getImageThumbUrl(750, 416, 2) }}" 
                                    data-zoom-image="{{ listLibrary[listFilesPro.getId].getImageUrl() }}"
                                    alt="{{ childCat.getTitle }}">
                                </li>
                            {% endfor %}
                        </ul>
                        <div class="thumb-box">
                            <ul class="thumbs">
                                <div class="owl-carousel owl-theme" id="owl-list-thumb">
                                    {% set i = 0 %}
                                    {% for listFilesPro in listLibrary %}
                                    {% set i = i + 1 %}
                                        <li class="item"><a href="#{{ i }}" data-slide="{{ i }}"><img src="{{ listLibrary[listFilesPro.getId].getImageThumbUrl(127, 76, 2) }}" alt="{{ childCat.getTitle }}"></a></li>
                                    {% endfor %}
                                </div>
                            </ul>
                        </div>
                    </div>
                    <script src="{{ PUBLIC_ASSETS_URL }}js/vendor/jquery-1.11.2.min.js"></script>
                    <script src="{{ PUBLIC_ASSETS_URL }}js/jquery.elevatezoom.js"></script>
                    <script>
                        $('.zoom_01').elevateZoom({                      
                        zoomWindowPosition: 1
                       }); 
                    </script>
                    <div class="col-md-4">
                        <div class="info-product">
                            <div class="info-product-top content-item-cat-product">
                                <p>{{ LANG.t('product_code',' Mã sản phẩm: ') }}<span> {{ data.getCode }}</span></p>
                                <div class="madein">
                                    <p>{{ LANG.t('product_trademark',' Thương hiệu: ') }}<span>
                                        {% for lbth,mith in listTrademark %}
                                            {% if data.isInLabel(lbth) %}
                                                {{ mith.getTitle }}<br/>
                                            {% endif %}
                                        {% endfor %}</span></p>
                                    <p>{{ LANG.t('product_orgin',' Xuất xứ :') }}<span>
                                        {% for lb,mi in listMadeIn %}
                                            {% if data.isInLabel(lb) %}
                                                {{ mi.getTitle }}<br/>
                                            {% endif %}
                                        {% endfor %}</span></p>

                                    <p> {{ LANG.t('product_guarantee',' Bảo hành :') }}<span>
                                        {% for lbbh,lbmi in listGuarantee %}
                                            {% if data.isInLabel(lbbh) %}
                                                {{ lbmi.getTitle }}<br/>
                                            {% endif %}
                                        {% endfor %}</span></p>
                                </div>
                                <div class="price-detail">
                                    <h2>{{ data.getDiscountPrice | number_format }} {{ LANG.t('home_unit',' VND') }}</h2>
                                    <h4>{{ data.getPrice | number_format }} {{ LANG.t('home_unit',' VND') }}</h4>
                                </div>
                                <div class="link-social">
                                    <p><img src="" alt="">{{ LANG.t('product_link','Liên kết:') }}</p>
                                </div>
                            </div>  

                            <div class="content-info-product">
                                <h4>{{ LANG.t('product_desc',' Mô tả') }}</h4>
                                {{ data.getIntro | raw }}
                            </div>  
                        </div>
                    </div>
                </div>
                <div class="tab-detail">
                  <!-- Nav tabs -->
                    <ul class="nav nav-tabs" role="tablist">
                        <li role="presentation" class="active"><a href="#details" aria-controls="details" role="tab" data-toggle="tab">{{ LANG.t('product_details',' Chi tiết sản phẩm') }}</a></li>
                        <li role="presentation"><a href="#specifications" aria-controls="specifications" role="tab" data-toggle="tab">{{ LANG.t('product_specifications',' Thông số kỹ thuật') }}</a></li>
                        <li role="presentation"><a href="#manual" aria-controls="manual" role="tab" data-toggle="tab">{{ LANG.t('product_manual',' Hướng dẫn sử dụng') }}</a></li>
                    </ul>

                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div role="tabpanel" class="tab-pane active" id="details">
                            {{ data.getContent | raw }}
                        </div>
                        <div role="tabpanel" class="tab-pane" id="specifications">{{ data.getSpecifications | raw }}</div>
                        <div role="tabpanel" class="tab-pane" id="manual">{{ data.getManual | raw }}</div>
                  </div>
                </div>
                <!-- end tab -->
                <div class="product-concern">
                    <div class="title">
                        <h4>{{ LANG.t('product_related','Sản phẩm liên quan') }}</h4>
                    </div>
                    <div class="list-product-concern">
                        <div class="owl-carousel owl-theme" id="owl-list-product-concern">
                        {% for relatedProducts in relatedProducts %}
                            <div class="item">
                                <div class="item-cat-product">
                                    <div class="wrap-img">
                                        <a href="{{ relatedProducts.getItemSlug }}">
                                            <div class="above">
                                                <img src="{{ listFiles[relatedProducts.getId].getImageThumbUrl(243, 181, 2) }}" alt="">
                                            </div>
                                            <div class="behind">
                                                <img src="{{ PUBLIC_ASSETS_URL }}img/icon-search.png" alt="">
                                            </div>
                                        </a>
                                    </div>
                                    <div class="content-item-cat-product">
                                        <a href="{{ relatedProducts.getItemSlug }}"><h5>{{ relatedProducts.getTitle }}</h5></a>
                                        <p>{{ LANG.t('product_MSP',' Mã sản phẩm:') }} <span>{{ relatedProducts.getCode }}</span> </p>
                                        <h3>{{ relatedProducts.getDiscountPrice | number_format }} {{ LANG.t('product_unit',' VND') }}</h3>
                                        <h6>{{ relatedProducts.getPrice | number_format }} {{ LANG.t('product_unit',' VND') }}</h6>
                                        <div class="product-compare">
                                            <div class="pull-left">
                                                <div class="checkbox">
                                                    <label>
                                                      <input type="checkbox">{{ LANG.t('product_choose','Chọn để so sánh') }}
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="pull-right">
                                                <a href="{{ relatedProducts.getItemSlug }}">{{ LANG.t('product_more','Xem chi tiết') }}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        {% endfor %}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

{% include 'partials/partner.tpl' %}
{% endblock body %}

{% block custom_js %}
<script type="text/javascript">
$(document).ready(function(){
    $("#owl-list-thumb").owlCarousel({
      items: 5,
      navigation: true,
      pagination : false,
      autoplay: 4000,
        slideSpeed : 1000,
        paginationSpeed : 2000,
        itemsCustom : [
        [0, 2],
        [450, 2],
        [600, 7],
        [700, 4],
        [1000, 3],
        [1100, 5],
          ],
    });

    var thumbs = jQuery('#thumbnails').slippry({
    // general elements & wrapper
    slippryWrapper: '<div class="slippry_box thumbnails" />',
    // options
    transition: 'fade',
    // transClass: 'transition',
    pager: false,
    auto: true,
    onSlideBefore: function (el, index_old, index_new) {
      jQuery('.thumbs a img').removeClass('active');
      jQuery('img', jQuery('.thumbs a')[index_new]).addClass('active');
    }
    });

    jQuery('.thumbs a').click(function () {
        thumbs.goToSlide($(this).data('slide'));
        return false;
    });
});
</script>
{% endblock custom_js %}

