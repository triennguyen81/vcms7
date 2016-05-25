<<<<<<< HEAD
{% extends 'layout.tpl' %}

{% block custom_css %}
{% endblock custom_css %}

{% block body %}
<section id="main-page">
	<div class="container">
		<div class="row">
			<div class="col-md-3"><!--col-3-->
			{% include 'partials/sidebar.tpl' %}
		  	</div><!--end col -3-->
			<div class="col-md-9">
				<section class="block"><!--block-->
					<h2>{{LANG.t('product_promotion', 'Sản phẩm khuyến mãi')}}</h2>
					<div class="row">
							{% for promotion in promotions %}
								<div class="col-md-3 col-sm-4">
									<div class="item">
										<a href="{{promotion.getItemSlug}}">
											<img class="img-responsive" src="{{ listFiles[promotion.getId].getImageThumbUrl(600, 400, 2) }}">
											<h3>{{ promotion.getTitle }}{{promotion.getLabels}}</h3>
										</a>
									</div>
								</div>
							{% endfor %}
					</div><!--row-->
				</section><!--end bloock-->
				<section class="block"><!--block-->
					<h2>{{LANG.t('product_newest', 'Sản phẩm mới nhất')}}</h2>
					<div class="row">
						{% for newest in newests %}
							<div class="col-md-3 col-sm-4">
								<div class="item">
									<a href="{{newest.getItemSlug}}">
										<img class="img-responsive" src="{{ listFiles[newest.getId].getImageThumbUrl(600, 400, 2) }}">
										<h3>{{ newest.getTitle }}{{newest.getLabels}}</h3>
									</a>
								</div>
							</div>
						{% endfor %}
					</div><!--row-->
				</section><!--end bloock-->
				<section class="block"><!--block-->
					<h2>{{LANG.t('product_sales', 'Sản phẩm bán chạy')}}</h2>
					<div class="row">
						{% for sale in sales %}
							<div class="col-md-3 col-sm-4">
								<div class="item">
									<a href="{{sale.getItemSlug}}">
										<img class="img-responsive" src="{{ listFiles[sale.getId].getImageThumbUrl(600, 400, 2) }}">
										<h3>{{ sale.getTitle }}{{sale.getLabels}}</h3>
									</a>
								</div>
							</div>
						{% endfor %}
					</div><!--row-->
				</section><!--end bloock-->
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
=======
{% extends 'layout.tpl' %}

{% block custom_css %}
{% endblock custom_css %}

{% block body %}
<section id="main-page">
	<div class="container">
		<div class="row">
			<div class="col-md-3"><!--col-3-->
			{% include 'partials/sidebar.tpl' %}
		  	</div><!--end col -3-->
			<div class="col-md-9">
				<section class="block"><!--block-->
					<h2>{{LANG.t('product_promotion', 'Sản phẩm khuyến mãi')}}</h2>
					<div class="row row-product">
							{% for promotion in promotions %}
								<div class="col-md-3 col-sm-4 col-product">
									<div class="item">
										<a href="{{promotion.getItemSlug}}">
											<img class="img-responsive" src="{{ listFiles[promotion.getId].getImageThumbUrl(600, 535, 2) }}">
											<h3>{{ promotion.getTitle }}{{promotion.getLabels}}</h3>
										</a>
									</div>
								</div>
							{% endfor %}
					</div><!--row-->
				</section><!--end bloock-->
				<section class="block"><!--block-->
					<h2>{{LANG.t('product_newest', 'Sản phẩm mới nhất')}}</h2>
					<div class="row row-product">
						{% for newest in newests %}
							<div class="col-md-3 col-sm-4 col-product">
								<div class="item">
									<a href="{{newest.getItemSlug}}">
										<img class="img-responsive" src="{{ listFiles[newest.getId].getImageThumbUrl(600, 535, 2) }}">
										<h3>{{ newest.getTitle }}{{newest.getLabels}}</h3>
									</a>
								</div>
							</div>
						{% endfor %}
					</div><!--row-->
				</section><!--end bloock-->
				<section class="block"><!--block-->
					<h2>{{LANG.t('product_sales', 'Sản phẩm bán chạy')}}</h2>
					<div class="row row-product">
						{% for sale in sales %}
							<div class="col-md-3 col-sm-4 col-product">
								<div class="item">
									<a href="{{sale.getItemSlug}}">
										<img class="img-responsive" src="{{ listFiles[sale.getId].getImageThumbUrl(600, 535, 2) }}">
										<h3>{{ sale.getTitle }}{{sale.getLabels}}</h3>
									</a>
								</div>
							</div>
						{% endfor %}
					</div><!--row-->
				</section><!--end bloock-->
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
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
{% endblock custom_js %}