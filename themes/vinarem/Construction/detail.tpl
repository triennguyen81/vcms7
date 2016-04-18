{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}

<section id="main-page">
	<div class="container">
		<div class="row">
			<h2 class="title-construc">{{ data.getTitle }}</h2>
			<div class="fotorama"
			     data-nav="thumbs"
			      data-allowfullscreen="true">
			{% for gl in galerys %}
			  <img src="{{ gl.getImageUrl }}">
			{% endfor %}
			
			</div>
			<div class="editor">{{ data.getContent | raw}}</div>
		</div>
	</div>
</section>

{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
