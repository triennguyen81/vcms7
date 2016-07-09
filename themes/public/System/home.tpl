{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}

<section id="main-page">
	<div class="banner-page">
		<img src="{{ PUBLIC_ASSETS_URL }}img/banner-page.png" alt="">
		<div class="title-banner-page">
			<h3>{{ LANG.t('system_title_index',' Hệ thống ') }}</h3>
		</div>
	</div>

	<div class="container main-content-product">
		<div class="main-news ">
			<div class="row">
				{% include 'partials/breadcrumb.tpl' %}

				<div id="wraper-news" class="main-system">
					{% for article in articles %}
						<div class="col-md-4">
							<div class="item-system">
								<a href="{{ article.getItemSlug }}">
									<div class="image">
										<img src="{{ listFiles[article.getId].getImageThumbUrl(360, 285) }}" alt="">
										<div class="content">
											<h4>{{ article.getTitle }}</h4>
										</div>
									</div>
								</a>
							</div>
						</div>
					{% endfor %}
				</div>
			</div>
			<div class="col-md-12">
				{% include 'partials/paging.tpl' %}
			</div>
		</div>
	</div>

</section>

{% endblock %}

{% block custom_js %}

{% endblock custom_js %}

