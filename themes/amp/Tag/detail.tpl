{% extends 'layout.tpl' %}
{% block body %}
<main id="articles" class="container">
	<h1>Chủ đề: {{ tag.getName }}</h1>
	<p>{{ tag.getDescription }}</p>
	{% set articles = tagContents %}
	{% include 'Article/articles.tpl' %}
	{% include "partials/paging.tpl" %}
</main>
{% endblock %}
