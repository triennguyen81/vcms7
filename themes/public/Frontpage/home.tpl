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