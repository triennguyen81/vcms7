{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}

<section id="main-page">
	<div class="news-page">
		<section class="container">
			<div class="product-detail-top">
				<div class="row">
					<div class="col-md-3">
						{% include 'partials/sidebar-products-detail.tpl' %}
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
			</div>

			<div class="news-top">
				{{ MENU.render('menu-news') }}
				<div class="content-news-top">
					<div class="row">
					{% for article in articles %}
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
					{% endfor %}
					</div>
				</div>
			</div>
			<div class="content-news">
				<div class="row">
					<div class="col-md-9">
					{% for article in articles %}
						<div class="item-news">
							<a href="{{ article.getItemSlug }}">
								<div class="image">
									<img src="{{ listFiles[article.getId].getImageThumbUrl(407, 216, 2) }}" alt="">
								</div>
								
								<div class="content">
									<h4>{{ article.getTitle }}</h4>
									<p>{{ article.getIntro [0:70]}}...</p>
								</div>
							</a>
						</div>
					{% endfor %}
						<div class="paging">
							{% include "partials/paging.tpl" %}
						</div>
					</div>

					<div class="col-md-3">
						<?php require_once('sidebar-news.php') ?>
					</div>
				</div>
			</div>
		</section>
	</div>

</section>

{% endblock %}

{% block custom_js %}

{% endblock custom_js %}

