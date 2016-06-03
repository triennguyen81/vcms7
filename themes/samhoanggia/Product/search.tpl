{% extends 'layout.tpl' %}

{% block body %}
<section id="main-page">
	<div class="banner-page">
		<img src="{{ PUBLIC_ASSETS_URL }}img/banner-page.png" alt="">
		<div class="title-banner-page">
			<h3>{{ LANG.t('product_search_page_title_tag','Tìm sản phẩm') }}</h3>
		</div>
	</div>

	<div class="main-content-product">
		<div class="container">
			<div class="row">
				{% include 'partials/breadcrumb.tpl' %}

				{% if listProduct is empty %}
					<div class="alert alert-info" role="alert">
						<i class="fa fa-info-circle" style="margin-right: 20px"></i>Không có sản phẩm nào phù hợp với từ khóa tìm kiếm.
					</div>
				{% else %}
					<div class="alert alert-success" role="alert">
						<h4>
							<i class="fa fa-check-circle" style="margin-right: 20px"></i>Có {{ listProduct|length }} sản phẩm phù hợp với từ khóa <span class="label label-default">{{ productSearchKeyword }}</span>
						</h4>
					</div>
				{% endif %}

				{% for productId,product in listProduct %}
				<div class="col-md-3">
					<div class="item-product">
						<a href="{{ product.getItemSlug }}">
							<div class="image">
								<img src="{{ listFilesProduct[productId].getImageThumbUrl(239, 239, 2) }}" alt="{{ product.getTitle }}">
							</div>
						</a>
						<div class="content-item-product">
							<h4>{{ product.getTitle }}</h4>
							<img src="{{ PUBLIC_ASSETS_URL }}img/border-product-home.png" alt="">
							<ul class="price-product">
								<li>{{ LANG.t('home_MSP',' MSP:') }} {{ product.getCode }}</li>
								<li>{{ LANG.t('home_price',' Giá:') }} <span>{{ product.getPrice | number_format }} VND </span></li>
							</ul>
							<div class="buynow">
								<a href="{{ BASE_URL }}cart/add/{{ product.getId }}" title="{% lang product_buy_now_title = 'Mua ngay sản phẩm này' %}">
									{{ LANG.t('product_buynow','Mua ngay') }}
								</a>
							</div>
						</div>
					</div>
				</div>
				{% endfor %}
			</div><!-- .row -->

			{% include 'partials/paging.tpl' %}
		</div><!-- .container -->
	</div>
</section><!-- #main-page -->

{% endblock body %}