{% extends 'layout.tpl' %}

{% block custom_css %}
{% endblock custom_css %}

{% block body %}
<section id="product-page" class="detail-page">
	<div class="news-page">
		<section class="container">
			<div class="row">
				<div class="col-md-3">
					<section class="detail-page sidebar-top">
						{% include 'Product/category_menu.tpl' %}
						{% include 'Product/filter.tpl' %}
					</section>
				</div>
				<div class="col-md-9">
					<div class="main-news">
						{% include 'partials/breadcrumb.tpl' %}

						<div class="title-main">
							<div class="content-main-title">
								<div class="main-title">
									<div class="like-share">
										<div class="arrange">
											<div class="form-group">
										      	<label class="col-sm-5">Sắp xếp theo:</label>
										      	<select class="col-sm-7">
										        	<option>Giá: Từ cao đến thấp</option>
										        	<option>Giá: Từ thấp đến cao</option>
										      	</select>
										    </div>
										</div>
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
						</div>
						<div class="content-product">
							<div class="row">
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

						   		{% for product in listProduct %}
							   		<div class="col-lg-3 col-md-3">
							   			<div class="item-product-news">
							   				<div class="image">
							   					<a href="{{ BASE_URL ~ product.getItemSlug }}" title="{{ product.getTitle }}">
							   						<img src="{{ listFilesProduct[product.getId].getImageThumbUrl(147, 141, 2) }}" alt="">
							   					</a>
							   					{#<div class="icon-news">
							   						<p>{{ LANG.t('product_icon_new',' New ') }}</p>
							   					</div>#}
							   				</div>
							   				<div class="content-product">
							   					<h5>
							   						<a href="{{ BASE_URL ~ product.getItemSlug }}" title="{{ product.getTitle }}">
							   							{{ product.getTitle }}
							   						</a>
							   					</h5>
							   					{% if product.getDiscountPrice %}
													<h2>{{ product.getDiscountPrice | number_format }} {{ LANG.t('product_unit','đ') }}</h2>
												{% else %}
													<h2>{{ product.getPrice | number_format }} {{ LANG.t('product_unit','đ') }}</h2>
												{% endif %}
							   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
							   					{% if product.getDiscountPrice %}
								   					<p>
								   						<img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">
								   						{{ LANG.t('product_discount_price',' Giảm:') }} {{ (product.getPrice - product.getDiscountPrice) | number_format }} {{ LANG.t('product_unit',' đ') }}
								   					</p>
								   				{% endif %}
							   				</div>
								   			<a href="{{ BASE_URL }}cart/add/{{ product.getId }}" class="btn btn-primary cart" title="Thêm sản phẩm này vào giỏ hàng">
								   				<i class="fa fa-cart-plus"></i>
								   			</a>
							   			</div>
							   		</div>

							   		{{ loop.index % 4 ? '' : '<div class="clearfix visible-lg-block visible-md-block"></div>' }}
							   	{% endfor %}

							   	{% include 'partials/paging.tpl' %}
							</div><!-- .row -->
						</div>
					</div>
				</div>
			</div><!-- .row -->
		</section><!-- .container -->
	</div><!-- .news-page -->
</section><!-- #page-header -->

{% endblock body %}