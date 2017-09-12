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
{% endblock %}
{% block custom_js %}

{% endblock %}
