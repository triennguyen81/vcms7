{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}

<section id="news-page">
	<div class="container">
		<div class="row">
			<div class="col-md-3">
				<section class="detail-page sidebar-top">
					{% include 'Product/category_menu.tpl' %}
				</section>
			</div>
			<div class="col-md-9">
				<div id="breadcrumb">
					{% include 'partials/breadcrumb.tpl' %}
					<div class="clearfix"></div>
				</div><!-- #breadcrumb -->
				<div class="like">
					<p>Like và chia sẻ: </p>
					<div class="social">
						<!-- Go to www.addthis.com/dashboard to customize your tools -->
						<!-- Go to www.addthis.com/dashboard to customize your tools -->
						<div class="addthis_native_toolbox"></div>
					</div>
				</div>
			</div>
		</div>

		<div class="news-top">
			{{ MENU.render('menu-news') }}
			<div class="content-news-top">
				<div class="row">
				{% for article in articles %}
					{% if loop.index <= 4 %}
						<div class="col-md-3">
							<div class="item">
								<a href="{{ article.getItemSlug }}">
									<div class="image">
										<img src="{{ listFiles[article.getId].getImageThumbUrl(263, 150, 2) }}" alt="">
									</div>
									<p>{{ article.getTitle }}</p>
								</a>
							</div>
						</div>
					{% endif %}
				{% endfor %}
				</div>
			</div>
		</div>
		<div class="content-news">
			<div class="row">
				<div class="col-md-9">
					{% for article in articles %}
						{% if loop.index > 4 %}
							<div class="item-news">
								<a href="{{ article.getItemSlug }}">
									<div class="image">
										<img src="{{ listFiles[article.getId].getImageUrl }}" alt="">
									</div>

									<div class="content">
										<h4>{{ article.getTitle }}</h4>
										<p>{{ article.getIntro [0:70]}}...</p>
									</div>
								</a>
							</div>
						{% endif %}
					{% endfor %}

					<div class="clearfix"></div>

					{% include 'partials/paging.tpl' %}
				</div>

				<div class="col-md-3">
					{% include 'News/sidebar.tpl' %}
				</div>
			</div>
		</div>
	</div>
</section>

{% endblock %}

{% block custom_js %}

{% endblock custom_js %}

