{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section id="main-home" class="detail-page">
	<div class="main-product">
		<div class="banner-page">
			<img src="{{ PUBLIC_ASSETS_URL }}img/banner-page.png" alt="">
			<div class="title-banner-page">
				<h3>{{ category.getTitle }}</h3>
			</div>
		</div>
		<div class="main-content-product">
			{% block breadcrumb %}
	        {% include 'partials/breadcrumb.tpl' %}
	        {% endblock %}
			<section class="container">
				<div class="row">
					{% for article in articles %}
						<div class="col-md-4">
							<div class="item-system">
								<a href="{{ article.getItemSlug }}">
									<div class="image">
										<img src="{{ listFiles[article.getId].getImageThumbUrl(370, 293, 2) }}" alt="">
										<div class="content">
											<h4>{{ article.getTitle }}</h4>
										</div>
									</div>
								</a>
							</div>
						</div>
					{% endfor %}
				</div>
				<div class="paging">
                    {% include "partials/paging.tpl" %}
                </div>
			</section>
		</div>
	</div>
		
</section><!-- #page-header -->
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
