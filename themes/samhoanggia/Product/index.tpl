{% extends 'layout.tpl' %}

{% block custom_css %}
{% endblock custom_css %}

{% block body %}
<section id="main-page">
	<div class="banner-page">
		<img src="{{ PUBLIC_ASSETS_URL }}img/banner-page.png" alt="">
		<div class="title-banner-page">
			<h3>{{ LANG.t('product_title_index',' Sản phẩm') }}</h3>
		</div>
	</div>
	{% include 'partials/breadcrumb.tpl' %}
	<div class="main-content-product">
		<div class="container">
			<div class="row">
			{% for listProduct in listProduct %}
				<div class="col-md-3">
					<div class="item-product">
						<a href="{{ listProduct.getItemSlug }}">
							<div class="image">
								<img src="{{ listFiles[listProduct.getId].getImageThumbUrl(239, 239, 2) }}" alt="">
							</div>
						</a>
						<div class="content-item-product">
							<h4>{{ listProduct.getTitle }}</h4>
							<img src="{{ PUBLIC_ASSETS_URL }}img/border-product-home.png" alt="">
							<ul class="price-product">
								<li>{{ LANG.t('home_MSP',' MSP:') }} {{ listProduct.getCode }}</li>
								<li>{{ LANG.t('home_price',' Giá:') }} <span>{{ listProduct.getPrice | number_format }} {{ LANG.t('home_unit',' VND') }}</span></li>
							</ul>
							<div class="buynow">
								<a href="">{{ LANG.t('product_buynow',' Mua ngay:') }}</a>
							</div>
						</div>
					</div>
				</div>
			{% endfor %}
			</div>
		</div>
	</div>
</section>

{% endblock body %}

{% block custom_js %}
{% include 'partials/sidebar_js.tpl' %}
<script type="text/javascript">
	$('#cate-left > ul.lv1 >li > a').click(function(){
	    if(!$(this).hasClass('active')){
	        $(this).parent().parent().find('ul.lv2').slideUp('slow');
	        $(this).next().slideDown('slow');
	        $(this).parent().parent().find('a').removeClass('active');
	        $(this).addClass('active');
	        return false;
	    }
	});
</script>
{% endblock custom_js %}