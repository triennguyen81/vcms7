{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}
<section id="page-header" class="detail-page">
	<div class="news-page">
		<section class="container">
			<div class="row">
				<div class="col-md-3">
					<section class="detail-page sidebar-top sidebar-news">
						{% include 'Product/category_menu.tpl' %}
					</section>
				</div>
				<div class="col-md-9">
					<div class="main-news">
						<div id="breadcrumb">
							<ul class="list breadcrumb">
								<li><a href="?p=home">TRANG CHỦ </a></li>
								<li>THIẾT BỊ KỸ THUẬT SỐ</li>
							</ul>
							<div class="clearfix"></div>
						</div><!-- #breadcrumb -->

						<div class="title-main">
							<div class="content-main-title">
								<div class="title">
									<h3>THIẾT BỊ KỸ THUẬT SỐ</h3>
								</div>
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
						   		{% for product in list %}
							   		<div class="col-md-3">
							   			<div class="item-product-news">
								   			<a href="{{ BASE_URL ~ product.getItemSlug }}" title="{{ product.getTitle }}">
								   				<div class="image">
								   					<img src="{{ listFiles[product.getId].getImageThumbUrl(147, 141, 2) }}" alt="">
								   					<div class="icon-news">
								   						<p>{{ LANG.t('product_icon_new',' New ') }}</p>
								   					</div>
								   				</div>
								   				<div class="content-product">
								   					<h5>{{ product.getTitle }}</h5>
								   					<h2>{{ product.getPrice | number_format }} {{ LANG.t('product_unit',' đ') }}</h2>
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   					{% if product.getDiscountPrice %}
									   					<p>
									   						<img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">
									   						{{ LANG.t('product_discount_price',' Giảm:') }} {{ product.getDiscountPrice | number_format }} {{ LANG.t('product_unit',' đ') }}
									   					</p>
									   				{% endif %}
								   				</div>
								   			</a>
							   			</div>
							   		</div>
							   	{% endfor %}
							   	<div class="see-more-product">
							   		<a href="">Xem thêm sản phẩm  >></a>
							   	</div>
							</div>
						</div>
					</div>
				</div>
			</div><!-- .row -->
		</section><!-- .container -->
	</div><!-- .news-page -->
</section><!-- #page-header -->

{% endblock body %}
