{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}

<section id="main-page">
	<div class="banner-page">
		<img src="{{ PUBLIC_ASSETS_URL }}img/banner-page.png" alt="">
		<div class="title-banner-page">
			<h3>{{ LANG.t('news_title_index',' Tin tức ') }}</h3>
		</div>
	</div>

	<div class="container main-content-product">
		<div class="main-news">
			<div class="row">
				{% include 'partials/breadcrumb.tpl' %}
				<div id="wraper-news">
					{% for article in articles %}
						<div class="col-md-3">
							<div class="item-news">
								<a href="{{ article.getItemSlug }}" title="{{ article.getTitle }}">
									<div class="image">
										<img src="{{ listFiles[article.getId].getImageThumbUrl(263, 156) }}" alt="{{ article.getTitle }}">
										<div class="date">
											<p>{{ article.getDate | date("d/m")}}</p>
											<p>{{ article.getDate [0:4]}}</p>
										</div>
									</div>
								</a>
								<div class="item-content-news">
									<a href="{{ article.getItemSlug }}"><h4>{{ article.getTitle }}</h4></a>
									<p>{{ article.getIntro [0:70]}}...</p>
								</div>
							</div>
						</div>
					{% endfor %}

				</div>
				<div class="col-md-12">
					{% include "partials/paging.tpl" %}
				</div>
			</div>
		</div>
	</div>

</section>

{% endblock %}

{% block custom_js %}

{% endblock custom_js %}

