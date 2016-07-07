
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
				<div class="news-cate">
					<div class="title">
						<h4>{{ LANG.t('about_title',' Dịch vụ') }}</h4>
					</div>
					<div class="list-news-cate">
						{% for item in articles %}
							<div class="item-news">
								<a class="img" href="{{ item.getItemSlug }}">
									<img src="{{ listFiles[item.getId].getImageThumbUrl(270, 168, 2) }}" alt="{{ key }}">
								</a>
								<div class="content-item-news">
									<a href="{{ item.getItemSlug }}"><h4>{{ item.getTitle }}</h4></a>
									<p>{{ item.getIntro [0:100]}}... </p>
									<a class="view-more" href="{{ item.getItemSlug }}"><i class="fa fa-caret-right" aria-hidden="true"></i> Xem thêm</a>
								</div>
							</div>
						{% endfor %}
					</div>
					{% include 'partials/paging.tpl' %}
				</div>
			</div>
		</div>
		{% include 'partials/product_highlight.tpl' %}
	</section>

</section>

{% endblock %}

{% block custom_js %}

{% endblock custom_js %}

