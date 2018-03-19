{% extends 'layout.tpl' %}
{% block body %}
<main id="articles" class="container">
	<h1>Tin tức game bắn cá đổi thưởng</h1>
	{% include 'Article/articles.tpl' %}
	{% include "partials/paging.tpl" %}
</main>
{% endblock %}
