{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}
<section id="main-page">
	{% include 'partials/banner_page.tpl' %}
	<section class="container">
		<div class="row">
			<div class="col-md-3">
				{% include 'partials/sidebar.tpl' %} 
			</div>
			<div class="col-md-9">
			{% if childCat %}
				<div class="product product-sale">
					<div class="title">
						<h3>{% lang product_hot = 'SẢN PHẨM HOT' %}</h3>
					</div>
					<div class="list-product">
						<div class="row">
							<div class="owl-carousel owl-theme owl-list-product">
								{% for proSale in proSale %}
									<div class="col-md-4 ">
										<div class="item-product">
											<a href="{{ proSale.getItemSlug }}">
												<div class="image">
													<img src="{{ listFilesProSale[proSale.getId].getImageThumbUrl(248, 181, 2) }}">
												</div>
											</a>
											<a href="{{ proSale.getItemSlug }}">
												<div class="content">
													<h5>{{ proSale.getTitle }}</h5>
													<h4>{{ proSale.getPrice | number_format }} {{ LANG.t('home_unit',' ₫ / Kg') }}</h4>
												</div>
											</a>
										</div>
									</div>
								{% endfor %}
							</div>
						</div>
					</div>
				</div>
				<!-- <div class="product product-news">
					<div class="title">
						<h3>SẢN PHẨM Mới</h3>
						<p>Lựa chọn sản phẩm và chất lượng mang lại giá trị dinh dưỡng cao cho gia đình bạn</p>
					</div>
					<div class="list-product">
						<div class="row">
							<div class="owl-carousel owl-theme owl-list-product">
								{% for proNew in proNew %}
									<div class="col-md-4 ">
										<div class="item-product">
											<a href="{{ proNew.getItemSlug }}">
												<div class="image">
													<img src="{{ listFilesProNew[proNew.getId].getImageThumbUrl(248, 181, 2) }}">
												</div>
											</a>
											<a href="{{ proNew.getItemSlug }}">
												<div class="content">
													<h5>{{ proNew.getTitle }}</h5>
													<h4>{{ proNew.getPrice | number_format }} {{ LANG.t('home_unit',' ₫ / Kg') }}</h4>
												</div>
											</a>
										</div>
									</div>
								{% endfor %}
							</div>
						</div>
					</div>
				</div> -->
				<div class="product-cate">
					{% for listCate in childCat %}
						<div class="title">
							<a href="{{ listCate.getItemSlug }}"><h4>{{ listCate.getTitle }}</h4></a>
						</div>
						<div class="row">
							<div class="owl-carousel owl-theme owl-list-product">
							{% for item in listFileCate[listCate.getId] %}
								<div class="col-md-4 ">
									<div class="item-product">
										<a href="{{ item.getItemSlug }}">
											<div class="image">
												<img src="{{ listFileProduct[item.getId].getImageThumbUrl(248, 181, 2) }}">
											</div>
										</a>
										<a href="">
											<div class="content">
												<h5>{{ item.getTitle }}</h5>
												<h4>{{ item.getPrice }} ₫ / Kg</h4>
											</div>
										</a>
									</div>
								</div>
							{% endfor %}
							</div>
						</div>
					{% endfor %}
				</div>
			{% else %}
				<div class="list-procate">
					<div class="title">
						<h4>{{ cate.getTitle }}</h4>
					</div>
					<div class="content-list-procate">
						<div class="row">
						{% for list in list %}
							<div class="col-md-4 ">
								<div class="item-product">
									<a href="{{ list.getItemSlug }}">
										<div class="image">
											<img src="{{ listFiles[list.getId].getImageThumbUrl(248, 181, 2) }}">
										</div>
									</a>
									<a href="">
										<div class="content">
											<h5>{{ list.getTitle }}</h5>
											<h4>{{ list.getPrice }} ₫ / Kg</h4>
										</div>
									</a>
								</div>
							</div>
						{% endfor %}

						</div>
					</div>
				</div>
			{% endif %}
			</div>
		</div>
	</section>

</section><!-- #main-page -->

{% endblock body %}

{% block custom_js %}
{% include 'partials/sidebar_js.tpl' %}
{% endblock custom_js %}