{% extends 'layout.tpl' %}

{% block custom_css %}
{% endblock custom_css %}

{% block body %}
<section id="main-page">
	<div class="news-page">
		<section class="container">
			<div class="row">
				<div class="col-md-3">
					<?php require_once('sidebar-products.php');?>
				</div>
				<div class="col-md-9">
					<div class="main-news">
						<div id="breadcrumb">
							{% include 'partials/breadcrumb.tpl' %}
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
								{% for listProduct in listProduct %}
							   		<div class="col-md-3">
							   			<div class="item-product-news">
								   			<a href="{{ listProduct.getItemSlug }}">
								   				<div class="image">
								   					<img src="{{ listFilesProduct[listProduct.getId].getImageThumbUrl(239, 239, 2) }}" alt="">
								   					<div class="icon-news">
								   						<p>New</p>
								   					</div>
								   				</div>
								   				<div class="content-product">
								   					<h5>{{ listProduct.getTitle }}</h5>
								   					<h2>{{ listProduct.getPrice | number_format }} {{ LANG.t('home_unit',' đ') }}</h2>
								   					<img src="{{ PUBLIC_ASSETS_URL }}img/img-border-product.png" alt="">
								   					<p><img src="{{ PUBLIC_ASSETS_URL }}img/icon-sell-product.png" alt="">{{ LANG.t('product_discount_price',' Giảm:') }} {{ special.getDiscountPrice | number_format }} {{ LANG.t('product_unit',' đ') }}</p>
								   				</div>
								   			</a>
							   			</div>
							   		</div>
							   	{% endfor %}
						   	</div>
						   	<div class="see-more-product">
						   		<a href="">Xem thêm sản phẩm  >></a>
						   	</div>
						</div>
					</div>
				</div>
			</div>
		</section>
	</div>
</section>

{% endblock body %}

{% block custom_js %}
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