{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block breadcrumb %}
{% endblock breadcrumb %}

{% block body %}
<section id="main-home">
	<div class="main-content-home">
		<section class="container">
			<div class="main-home-top">
				<div class="row">
					<div class="col-md-3">
						<section class="detail-page sidebar-top">
							<div class="title">
								<h4>DANH MỤC SẢN PHẨM</h4>
							</div>
							<div class="content-sidebar-top">
								{% include 'partials/product_category.tpl' %}
							</div>
						</section><!-- #detail-page -->
					</div>
					<div class="col-md-9">
						<ul id="thumbnails">
							{% set i = 0 %}
                            {% for banner in banners %}
                            {% set i = i + 1 %}

								<li>
								    <a href="#slide{{ i }}">
								    	<img src="{{ banner.getImageUrl }}" alt="">
								    </a>
								</li>
						    {% endfor %}
						</ul>
						<div class="thumb-box">
							<!-- <div class="row"> -->
							  	<ul class="thumbs">
							  	{% set i = 0 %}
	                            {% for banner in banners %}
	                            {% set i = i + 1 %}
									<li>
										<a href="#{{ i }}" data-slide="{{ i }}">
									    	<div class="content">
									    		<p>{{ banner.getData('title') | raw }}</p>
									    	</div>
								    	</a>
								    </li>
							    {% endfor %}
							  	</ul>
							<!-- </div> -->
						</div>
					</div>
				</div>
			</div>
			<div class="main-product">
				<div class="row">
					<div class="col-md-9">
						<div class="detail-main-product">
							<ul id="menu-main-product">
							    <li class="active">
							    	<a href="#san-pham-moi" data-toggle="tab">
							    		<img src="{{ PUBLIC_ASSETS_URL }}img/icon-pro-news.png" alt="">{{ LANG.t('home_title_product_new',' SẢN PHẨM MỚI ') }}
							    	</a>
							    </li>
							    <li>
							    	<a href="#san-pham-ban-chay" data-toggle="tab">
							    		<img src="{{ PUBLIC_ASSETS_URL }}img/icon-selling.png" alt="">{{ LANG.t('home_title_product_bestbuy',' Sản phẩm bán chạy ') }}
							    	</a>
							    </li>
							    <div class="view-all">
							    	<a href="{{ BASE_URL }}product" title="{{ LANG.t('home_title_product_see_detail',' Xem chi tiết ') }}">
							    		{{ LANG.t('home_title_product_see_detail',' Xem chi tiết ') }}<i class="fa fa-angle-double-right" aria-hidden="true"></i>
							    	</a>
							    </div>
							</ul>

							<div class="tab-content">
								<div id="san-pham-moi" class="tab-pane active">
								   <div class="row">
								   {% for newProduct in newProduct %}
								   		<div class="col-lg-3 col-md-3">
								   			<div class="item-product-news">
								   				<div class="image">
								   					<a href="{{ BASE_URL ~ newProduct.getItemSlug }}" title="{{ newProduct.getTitle }}">
								   						<img src="{{ listFilesNewProduct[newProduct.getId].getImageThumbUrl(147, 141, 2) }}" alt="">
								   					</a>
								   					<div class="icon-news">
								   						<p>{{ LANG.t('product_icon_new',' New ') }}</p>
								   					</div>
								   				</div>
								   				<div class="content-product">
								   					<h5>
								   						<a href="{{ BASE_URL ~ newProduct.getItemSlug }}" title="{{ newProduct.getTitle }}">
								   							{{ newProduct.getTitle }}
								   						</a>
								   					</h5>
								   					<h2>{{ newProduct.getPrice | number_format }} {{ LANG.t('product_unit',' đ') }}</h2>
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   					{% if newProduct.getDiscountPrice %}
									   					<p>
									   						<img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">
									   						{{ LANG.t('product_discount_price',' Giảm:') }} {{ (newProduct.getPrice - newProduct.getDiscountPrice) | number_format }} {{ LANG.t('product_unit',' đ') }}
									   					</p>
									   				{% endif %}
								   				</div>
									   			<a href="{{ BASE_URL }}cart/add/{{ newProduct.getId }}" class="btn btn-primary cart" title="Thêm sản phẩm này vào giỏ hàng">
									   				<i class="fa fa-cart-plus"></i>
									   			</a>
								   			</div>
								   		</div>

								   		{{ loop.index % 4 ? '' : '<div class="clearfix visible-lg-block visible-md-block"></div>' }}
								   	{% endfor %}
								   </div>
								</div>
								<div id="san-pham-ban-chay" class="tab-pane">
								   <div class="row">
								   		{% for special in specials %}
									   		<div class="col-lg-3 col-md-3">
									   			<div class="item-product-news">
									   				<div class="image">
									   					<a href="{{ BASE_URL ~ special.getItemSlug }}" title="{{ special.getTitle }}">
									   						<img src="{{ listFilesSpecials[special.getId].getImageThumbUrl(147, 141, 2) }}" alt="">
									   					</a>
									   					<div class="icon-news">
									   						<p>{{ LANG.t('product_icon_new',' New ') }}</p>
									   					</div>
									   				</div>
									   				<div class="content-product">
									   					<h5>
									   						<a href="{{ BASE_URL ~ special.getItemSlug }}" title="{{ special.getTitle }}">
									   							{{ special.getTitle }}
									   						</a>
									   					</h5>
									   					<h2>{{ special.getPrice | number_format }} {{ LANG.t('product_unit',' đ') }}</h2>
									   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
									   					{% if special.getDiscountPrice %}
									   					<p>
									   						<img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">
									   						{{ LANG.t('product_discount_price',' Giảm:') }} {{ (special.getPrice - special.getDiscountPrice) | number_format }} {{ LANG.t('product_unit',' đ') }}
									   					</p>
									   				{% endif %}
									   				</div>
										   			<a href="{{ BASE_URL }}cart/add/{{ special.getId }}" class="btn btn-primary cart" title="Thêm sản phẩm này vào giỏ hàng">
										   				<i class="fa fa-cart-plus"></i>
										   			</a>
									   			</div>
									   		</div>

									   		{{ loop.index % 4 ? '' : '<div class="clearfix visible-lg-block visible-md-block"></div>' }}
									   	{% endfor %}
								   </div>
								</div>
							</div><!-- .tab-content -->
						</div>
					</div>
					<div class="col-md-3">
						{% include 'Frontpage/sidebar_right.tpl' %}
					</div>
				</div>
			</div>

		{% for cate in cateProducts %}
			<div class="list-detail-product">
				<div class="title">
					<h4>
						<a href="{{ BASE_URL ~ cate.getItemSlug }}" title="{{ cate.getTitle }}">
							{{ cate.getTitle }}
						</a>
					</h4>
					<div class="select-product">
						<ul>
							{% for k2,c2 in cate.listChildren %}
								<li>
									<a href="{{ BASE_URL ~ c2.getItemSlug }}" title="{{ c2.getTitle }}">
										{{ c2.getTitle }}
									</a>
								</li>
								{{ loop.last ? '' : '<li>/</li>' }}
							{% endfor %}
						</ul>
					</div>
				</div>
				<div class="detail-product">
					<div class="row">
						<div class="col-md-3">
							<div class="item-left">
							{% if listImageCP[cate.getId].getImageUrl %}
								<a href="{{ BASE_URL ~ cate.getItemSlug }}" title="{{ cate.getTitle }}">
									<img src="{{ listImageCP[cate.getId].getImageThumbUrl(270, 295, 2) }}" alt="{{ listImageCP[cate.getId].getData('alt') }}">
								</a>
							{% endif %}
							</div>
						</div>
						<div class="col-md-9">
							<div class="row">
								<div class="owl-carousel owl-theme list-product" id="owl-list-product">
								{% for pro in cate.listPro %}
									<div class="col-md-3">
										<div class="item-detail-product">
											<div class="image">
												<a href="{{ BASE_URL ~ pro.getItemSlug }}" title="{{ pro.getTitle }}">
													<img src="{{ cate.listFiles[pro.getId].getImageThumbUrl(239, 239, 2) }}" alt="">
												</a>
												{#<div class="saleoff">
													<img src="{{ PUBLIC_ASSETS_URL }}img/sale-off.png" alt="">
												</div>#}
											</div>
											<div class="content">
												<h5>
													<a href="{{ BASE_URL ~ pro.getItemSlug }}" title="{{ pro.getTitle }}">
														{{ pro.getTitle }}
													</a>
												</h5>
												{% if pro.getDiscountPrice %}
													<h3>{{ pro.getDiscountPrice | number_format }} {{ LANG.t('product_unit','đ') }}</h3>
													<h4>{{ pro.getPrice | number_format }} {{ LANG.t('product_unit','đ') }}</h4>
												{% else %}
													<h3>{{ pro.getPrice | number_format }} {{ LANG.t('product_unit','đ') }}</h3>
												{% endif %}
												<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   				{#<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt=""><span>Mua online giảm:</span> 200,000đ</p>#}
											</div>
											<a href="{{ BASE_URL }}cart/add/{{ pro.getId }}" class="btn btn-primary cart" title="Thêm sản phẩm này vào giỏ hàng">
								   				<i class="fa fa-cart-plus"></i>
								   			</a>
										</div>
									</div>
								{% endfor %}
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		{% endfor %}

		</section>
	</div>
</section><!-- #page-header -->

{% endblock body %}

{% block custom_js %}
<script type="text/javascript">
jQuery(document).ready(function($){
	var thumbs = jQuery('#thumbnails').slippry({
  // general elements & wrapper
  slippryWrapper: '<div class="slippry_box thumbnails" />',
  // options
  transition: 'horizontal',
  pager: false,
  auto: true,
  onSlideBefore: function (el, index_old, index_new) {
    jQuery('.thumbs a .content').removeClass('active');
    jQuery('.content', jQuery('.thumbs a')[index_new]).addClass('active');
  }
});

jQuery('.thumbs a').click(function () {
  thumbs.goToSlide($(this).data('slide'));
  return false;
});
});
</script>
{% endblock custom_js %}