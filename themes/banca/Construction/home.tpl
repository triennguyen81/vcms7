{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}

<section id="main-page">
	<div class="container">
		<div class="row">
			<div class="wraper-construc">
			{% for article in articles %}
				<div class="col-md-3 col-sm-6">
					<div class="item">
						<a href="{{ article.getItemSlug }}">
							<img class="img-responsive" src="{{ listFiles[article.getId].getImageThumbUrl(600, 400) }}">
						</a>
						<div class="intro">
							<a href="{{ article.getItemSlug }}"><h3> {{ article.getTitle }} <i class="fa fa-angle-double-right"></i></h3></a>
							<p>{{ article.getIntro }} </p>
						</div>
					</div>
				</div>
			{% endfor %}
			</div>
		</div>
	</div>
</section>

{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
