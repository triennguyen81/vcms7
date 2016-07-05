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
					<h2>{{ cate.getTitle }}</h2>
					<div class="editor">
						{{ cate.getData.getContent | raw }}
					</div>
					<div class="morebt">
						<span id="viewmore">{{ LANG.t('product_view_all_conttent_cate','Xem tất cả nội dung') }}<i class="fa fa-plus-square"></i></span>
					</div>

					<div class="row">
					{% for product in list %}
						<div class="col-md-3 col-sm-4">
							<div class="item">
								<a href="{{product.getItemSlug}}">
									<img class="img-responsive" src="{{ listFiles[product.getId].getImageThumbUrl(600, 400, 2) }}">
									<h3>{{ product.getTitle }}</h3>
								</a>
							</div>
						</div>
					{% endfor %}
					</div><!--row-->

					<div class="row">
						{% include "partials/paging.tpl" %}
					</div>
				</section><!--end bloock-->
			</div>
		</div>
	</div>
</section>

{% endblock body %}

{% block custom_js %}
{% include 'partials/sidebar_js.tpl' %}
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
					<h2>{{ cate.getTitle }}</h2>
					<div class="editor">
						{{ cate.getData.getContent | raw }}
					</div>
					<div class="morebt">
						<span id="viewmore">{{ LANG.t('product_view_all_conttent_cate','Xem tất cả nội dung') }}<i class="fa fa-plus-square"></i></span>
					</div>

					<div class="row row-product">
					{% for product in list %}
						<div class="col-md-3 col-sm-4 col-product">
							<div class="item">
								<a href="{{product.getItemSlug}}">
									<img class="img-responsive" src="{{ listFiles[product.getId].getImageThumbUrl(600, 535, 2) }}">
									<h3>{{ product.getTitle }}</h3>
								</a>
							</div>
						</div>
					{% endfor %}
					</div><!--row-->

					<div class="row">
						{% include "partials/paging.tpl" %}
					</div>
				</section><!--end bloock-->
			</div>
		</div>
	</div>
</section>

{% endblock body %}

{% block custom_js %}
{% include 'partials/sidebar_js.tpl' %}
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
{% endblock custom_js %}