{% extends 'layout.tpl' %}
{% block custom_css %}
<style>
</style>
{% endblock %}
{% block header %}{% lang seoservice_achieve_header = "Thành tích SEO" %} {% endblock %}
{% block body %}
<div class="col-lg-4">
    {% include 'Seoservice/Achieve/form.tpl' %}
    {% include 'Seoservice/Achieve/categories.tpl' %}
</div>
<div class="col-lg-6">
    {% include 'Seoservice/Achieve/keywords.tpl' %}
</div>
{% endblock %}
{% block custom_js %}
{% include 'Seoservice/Achieve/keywords.js.tpl' %}
{% endblock %}
