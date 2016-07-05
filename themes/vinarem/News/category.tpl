<<<<<<< HEAD
{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}

<section id="main-page">

	<div class="container">

		<div class="row">

			<div id="wraper-news">

			{% for article in articles %}

				<div class="col-md-3 col-sm-6">

					<div class="item">

						<div class="img-news">

							<a href="{{ article.getItemSlug }}"><img class="img-responsive" src="{{ listFiles[article.getId].getImageThumbUrl(600, 400) }}"/></a>

							<div class="date">

								<p>Tháng {{ article.getDate [5:2]}}</p>

								<span>{{ article.getDate [8:2]}}</span>

								<p>{{ article.getDate [0:4]}}</p>

							</div>

						</div>

						<a href="{{ article.getItemSlug }}"><h3>{{ article.getTitle }}</h3></a>

						<p>{{ article.getIntro [0:100]}}...</p>

						<a href="{{ article.getItemSlug }}">{% lang news_more = "Chi tiết" %} <i class="fa fa-angle-double-right"></i></a>

					</div>

				</div>

			{% endfor %}

			</div>
			<div class="col-md-12">
			{% include "partials/paging.tpl" %}
			</div>

		</div>

	</div>

</section>

{% endblock %}

{% block custom_js %}

{% endblock custom_js %}

=======
{% extends 'layout.tpl' %}

{% block custom_css %}
{% endblock custom_css %}

{% block body %}
<section id="main-page">
	<div class="container">
		<div class="row">
			<div id="wraper-news">
			{% for article in articles %}
				<div class="col-md-3 col-sm-6">
					<div class="item">
						<div class="img-news">
							<a href="{{ article.getItemSlug }}"><img class="img-responsive" src="{{ listFiles[article.getId].getImageThumbUrl(600, 400) }}"/></a>
							<div class="date">
								<p>Tháng {{ article.getPublishDate [5:2]}}</p>
								<span>{{ article.getPublishDate [8:2]}}</span>
								<p>{{ article.getPublishDate [0:4]}}</p>
							</div>
						</div>
						<a href="{{ article.getItemSlug }}"><h3>{{ article.getTitle }}</h3></a>
						<p>{{ article.getIntro [0:100]}}...</p>
						<a href="{{ article.getItemSlug }}">{% lang news_more = "Chi tiết" %} <i class="fa fa-angle-double-right"></i></a>
					</div>
				</div>
			{% endfor %}
			</div>
			<div class="col-md-12">
			{% include "partials/paging.tpl" %}
			</div>
		</div>
	</div>
</section>
{% endblock body %}

{% block custom_js %}
{% endblock custom_js %}
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
