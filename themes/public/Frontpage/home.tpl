{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block breadcrumb %}
{% endblock %}

{% block body %}
<div class="banner">
    <div class="col-sm-3 banner-mat">
        <img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/ba1.jpg" alt="{% lang home_banner_left = 'Banner quảng cáo bên trái' %}">
    </div>
    <div class="col-sm-6 matter-banner">
        <div class="slider">
            <div class="callbacks_container">
                <ul class="rslides" id="home-slider">
                {% for banner in banners %}
					<li>
                    {% if banner.getData('url') %}
                        <a href="{{ banner.getData('url') }}" title="{{ banner.getData('title') }}" target="_blank">
                    {% endif %}
                        <img src="{{ banner.getImageUrl }}" alt="{{ banner.getData('alt') }}">
                    {% if banner.getData('url') %}
                        </a>
                    {% endif %}
                    </li>
			    {% endfor %}
                </ul>
            </div>
        </div>
    </div>
    <div class="col-sm-3 banner-mat">
        <img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/ba.jpg" alt="{% lang home_banner_left = 'Banner quảng cáo bên phải' %}">
    </div>
    <div class="clearfix"></div>
</div><!-- .banner -->

<div class="content">
    <div class="container">
        <div class="content-top">
            <h1>{% lang home_recent_products = 'Sản phẩm mới nhất' %}</h1>
            <div class="content-top1">
            {% for productId, product in listRecentProducts %}
                <div class="col-md-3 col-md2">
                    <div class="col-md1">
                    {% if listRecentProductImgs[productId].getImageUrl %}
                        <a href="{{ BASE_URL ~ product.getItemSlug }}" title="{{ product.getTitle }}">
                            <img src="{{ listRecentProductImgs[productId].getImageThumbUrl(190, 210, 2) }}" class="img-responsive" alt="{{ product.getTitle }}" />
                        </a>
                    {% endif %}
                        <h2 class="product-title">
                            <a href="{{ BASE_URL ~ product.getItemSlug }}" title="{{ product.getTitle }}">
                                {{ product.getTitle }}
                            </a>
                        </h2>
                        <div class="product-info">
                            <h4 class="sales">{{ product.getSalesPrice | number_format }}<i>{% lang global_currency_default = 'đ' %}</i></h4>
                            {% if product.getBasePrice %}
                                <h4 class="base">{{ product.getBasePrice | number_format }}<i>{% lang global_currency_default = 'đ' %}</i></h4>
                            {% endif %}
                            <a href="#" class="add-cart" title="{% lang cart_label_add = 'Mua hàng' %}" data-product-id="{{ product.getId }}">
                                {% lang cart_label_add = 'Mua hàng' %}
                            </a>
                        </div>
                    </div><!-- .col-md1 -->
                </div><!-- .col-md-3.col-md2 -->

                {{ loop.index % 4 ? '' : '<div class="clearfix visible-lg-block visible-md-block"></div>' }}
                {{ loop.index % 2 ? '' : '<div class="clearfix visible-sm-block visible-xs-block"></div>' }}
            {% endfor %}

                <div class="clearfix"></div>
            </div><!-- .content-top1 -->
        </div><!-- .content-top -->
    </div><!-- .container -->
</div><!-- .content -->
{% endblock body %}

{% block custom_js %}
<script src="{{ PUBLIC_ASSETS_URL }}js/responsiveslides.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
	$("#home-slider").responsiveSlides({
		auto: true,
		speed: 500,
		namespace: "callbacks",
		pager: true,
	});
});
</script>
{% endblock custom_js %}