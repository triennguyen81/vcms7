{% extends 'layout.tpl' %}

{% block body %}
<section id="page-header" class="detail-page">
	<div class="main-product">
		<div class="banner-page">
			<img src="{{ PUBLIC_ASSETS_URL }}img/banner-page.png" alt="{% lang libraryImage_page_title = 'Thư viện hình ảnh' %}">
			<div class="title-banner-page">
				<h3>{% lang libraryImage_page_title = 'Thư viện hình ảnh' %}</h3>
			</div>
		</div>
		<div class="main-content-product">
			<section class="container">
				<section id="breadcrumb">
					<ul class="breadcrumb">
						<li>
							<a href="{{ BASE_URL }}" title="{% lang home_page_link_title = 'Trang chủ' %}">
								<i style="font-size:18px" class="fa fa-home"></i>
							</a>
						</li>
						<li>Thư viện</li>
						<li>{% lang libraryImage_page_title = 'Thư viện hình ảnh' %}</li>
					</ul>
					<div class="clearfix"></div>
				</section><!-- #breadcrumb -->

				<div class="plugins-social">
					<!-- Go to www.addthis.com/dashboard to customize your tools -->
					<script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-56fcd4647fbd1d24"></script>

					<!-- Go to www.addthis.com/dashboard to customize your tools -->
					<div class="addthis_native_toolbox"></div>
				</div>
				<div class="main-news main-system">
					<div class="row">
					{% for articleId,article in articles %}
						<div class="col-md-4">
							<div class="item-library-image">
								<a href="{{ article.getItemSlug }}" title="{{ article.getTitle }}">
									<div class="image">
										<img src="{{ listFiles[articleId].getImageThumbUrl(370, 293, 2) }}" alt="{{ article.getTitle }}">
									</div>
									<div class="content">
										<h4>{{ article.getTitle }}</h4>
									</div>
								</a>
							</div>
						</div>
					{% endfor %}
					</div><!-- .row -->

					{% include "partials/paging.tpl" %}
				</div><!-- .main-news.main-system -->
			</section><!-- .container -->
		</div><!-- .main-content-product -->
	</div><!-- .main-product -->
</section><!-- #page-header -->
{% endblock body %}