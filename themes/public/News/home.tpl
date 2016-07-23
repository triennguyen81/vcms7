{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}
<section class="container">
    <div class="page">
		<h1 class="typo1">{{ LANG.t('news_title_index','Tin tức') }}</h1>
		{% for article in articles %}
			<div class="col-lg-3 col-md-3 col-sm-6 news-item">
				<div class="thumbnail">
					<a href="{{ article.getItemSlug }}" title="{{ article.getTitle }}">
						<img src="{{ listFiles[article.getId].getImageThumbUrl(300, 200) }}" alt="{{ article.getTitle }}" class="img-responsive">
					</a>
				</div>
				<h2 class="news-title">
					<a href="{{ article.getItemSlug }}" title="{{ article.getTitle }}">
						{{ article.getTitle }}
					</a>
				</h2>
			</div>
			{{ loop.index % 4 ? '' : '<div class="clearfix visible-lg-block visible-md-block"></div>' }}
            {{ loop.index % 2 ? '' : '<div class="clearfix visible-sm-block"></div>' }}
		{% endfor %}
		<div class="clearfix"></div>

		<div class="col-md-12">{% include "partials/paging.tpl" %}</div>
	</div><!-- .page -->
</section><!-- .container -->

{% endblock %}

{% block custom_js %}

{% endblock custom_js %}

