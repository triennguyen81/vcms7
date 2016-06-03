{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}
<section id="main-page">
	<div class="banner-page">
		<img src="{{ PUBLIC_ASSETS_URL }}img/banner-page.png" alt="">
		<div class="title-banner-page">
			<h3>{{ cate.getTitle }}</h3>
		</div>
	</div>

	<div class="main-content-product">
		<div class="container">
			<div class="row">
				{% include 'partials/breadcrumb.tpl' %}

				{% for list in list %}
				<div class="col-md-3">
					<div class="item-product">
						<a href="{{ BASE_URL }}{{ list.getItemSlug }}">
							<div class="image">
								<img src="{{ listFiles[list.getId].getImageThumbUrl(239, 239, 2) }}" alt="">
							</div>
						</a>
						<div class="content-item-product">
							<h4>{{ list.getTitle }}</h4>
							<img src="{{ PUBLIC_ASSETS_URL }}img/border-product-home.png" alt="">
							<ul class="price-product">
								<li>{{ LANG.t('home_MSP',' MSP:') }} {{ list.getCode }}</li>
								<li>{{ LANG.t('home_price',' Giá:') }} <span>{{ list.getPrice | number_format }} {{ LANG.t('home_unit',' VND') }}</span></li>
							</ul>
							<div class="buynow">
								<a href="">Mua ngay</a>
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
{% endblock custom_js %}