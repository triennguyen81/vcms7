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

                        <div class="like">
                            <p>Like và chia sẻ: </p>
                            <div class="social">
                                <!-- Go to www.addthis.com/dashboard to customize your tools -->
                                <script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-56fcd4647fbd1d24"></script>
                                <!-- Go to www.addthis.com/dashboard to customize your tools -->
                                <div class="addthis_native_toolbox"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="detail-product">
                <div class="row">
                <div class="col-md-9">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="image-product-detail" id="list-promo">
                                <div class="col-md-2 wrap-list-img">
                                    <ul id="list-promo-img" class="thumbs-pro">
                                    {% set i = 0 %}
                                    {% for img in productFiles %}
                                        {% set i = i + 1 %}
                                        <li class="img-item">
                                            <a href="#{{ i }}" data-slide="{{ i }}">
                                                <img class="img-full" src="{{ img.getImageThumbUrl(40, 60) }}">
                                            </a>
                                        </li>
                                    {% endfor %}
                                    </ul>
                                </div>
                                <div class="col-md-10">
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
                                <h5>{{ data.getTitle }}</h5>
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
                                {% if data.getDiscountPrice %}
                                    <h2>{{ data.getDiscountPrice | number_format }} {{ LANG.t('product_unit','đ') }}</h2>
                                    <h4>{{ data.getPrice | number_format }} {{ LANG.t('product_unit','đ') }}</h4>
                                {% else %}
                                    <h2>{{ data.getPrice | number_format }} {{ LANG.t('product_unit','đ') }}</h2>
                                {% endif %}
                                <h3>Quà khuyến mãi</h3>
                                <div class="content">
                                    <p>* Giảm ngay 5% khi Mua Laptop/ Tablet (đến 30/04)</p>
                                    <p>* Tặng Bộ 2 túi vải (đến 30/04)</p>
                                    <p>* Cơ hội trúng 1 tỷ tiền mặt Xem chi tiết (đến 30/04)</p>
                                    <p>* Mua sim Vina Bùm 50 giá chỉ từ 75.000đ</p>
                                    <p>* Mua sim Vina Bùm giá chỉ 120.000đ</p>
                                    <p>* Mua sim Mobi Big giá chỉ từ 75.000đ</p>
                                </div>
                                <p>- Bộ sản phẩm gồm: Hộp, Sạc, Tai nghe, Sách hướng dẫn, Cáp, Cây lấy sim </p>
                                <p>- Bảo hành chính hãng: thân máy 12 tháng, pin 12 tháng, sạc 6 tháng - <a href="">Xem điểm bảo hành</a></p>
                                <p>- Giao hàng tận nơi miễn phí trong 30 phút. <a href="">Tìm hiểu</a></p>
                                <p>- 1 đổi 1 trong 1 tháng với sản phẩm lỗi. <a href="">Tìm hiểu</a></p>
                                <div class="buy-now">
                                    <a href="">MUA HÀNG</a>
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
                                    <a href="#thong-so-ky-thuat" data-toggle="tab">Thông số kỹ thuật</a>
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
                                <div id="thong-so-ky-thuat" class="tab-pane">
                                    <div class="content"></div>
                                </div>
                                <div id="danh-gia-nhan-xet" class="tab-pane">
                                   <div class="content"></div>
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
        slippryWrapper: '<div class="slippry_box thumbnails col-md-10" />',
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
});
</script>
{% endblock custom_js %}

