{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block breadcrumb %}
{% endblock %}

{% block body %}
<div class="banner">
    <div class="col-sm-3 banner-mat">
        <img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/ba1.jpg" alt="">
    </div>
    <div class="col-sm-6 matter-banner">
        <div class="slider">
            <div class="callbacks_container">
                <ul class="rslides" id="home-slider">
                {% for banner in banners %}
					<li>
                        <img src="{{ banner.getImageUrl }}" alt="{{ banner.getData('alt') }}">
                    </li>
			    {% endfor %}
                </ul>
            </div>
        </div>
    </div>
    <div class="col-sm-3 banner-mat">
        <img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/ba.jpg" alt="">
    </div>
    <div class="clearfix"></div>
</div><!-- .banner -->

<div class="content">
    <div class="container">
        <div class="content-top">
            <h1>{% lang home_recent_products = 'Sản phẩm mới nhất' %}</h1>
            <div class="content-top1">
                <div class="col-md-3 col-md2">
                    <div class="col-md1">
                        <a href="single.html">
                            <img class="img-responsive" src="images/pi.png" alt="" />
                        </a>
                        <h3><a href="single.html">Tops</a></h3>
                        <div class="price">
                            <h5 class="item_price">$300</h5>
                            <a href="#" class="item_add">Add To Cart</a>
                            <div class="clearfix"></div>
                        </div>
                    </div><!-- .col-md1 -->
                </div><!-- .col-md-3.col-md2 -->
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