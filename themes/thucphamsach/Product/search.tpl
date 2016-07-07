{% extends 'layout.tpl' %}

{% block body %}
<section id="main-page">
	{% include 'partials/banner_page.tpl' %}

	<div class="main-content-product main-search">
		<div class="container">
			<div class="row">
			<div class="col-md-3">
				{% include 'partials/sidebar.tpl' %} 
			</div>
			<div class="col-md-9">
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
				
				<div class="row">
					{% for productId,product in listProduct %}
						<div class="col-md-4 ">
							<div class="item-product">
								<a href="{{ product.getItemSlug }}">
									<div class="image">
										<img src="{{ listFilesProduct[product.getId].getImageThumbUrl(248, 181, 2) }}">
									</div>
								</a>
								<a href="{{ product.getItemSlug }}">
									<div class="content">
										<h5>{{ product.getTitle }}</h5>
										<h4>{{ product.getPrice | number_format }} {{ LANG.t('home_unit',' ₫ / Kg') }}</h4>
									</div>
								</a>
							</div>
						</div>
					{% endfor %}
				</div>
				{% include 'partials/paging.tpl' %}
			</div><!-- .row -->

			
			</div>
				
		</div><!-- .container -->
	</div>
</section><!-- #main-page -->

{% endblock body %}