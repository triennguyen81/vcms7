{% extends 'layout.tpl' %}
{% block custom_css %}
<style>
</style>
{% endblock %}
{% block header %}{% lang seoservice_achieve_header = "Thành tích SEO" %} {% endblock %}
{% block body %}
<div class="col-lg-12">
    {% include 'Seoservice/Achieve/form.tpl' %}
</div>
<div class="col-lg-4">
    {% include 'Seoservice/Achieve/categories.tpl' %}
</div>
{% endblock %}
{% block custom_js %}
{% include 'Seoservice/Achieve/index.js.tpl' %}
{% include 'partials/rte.tpl' %}
{% include 'partials/confirm.tpl' %}
{% endblock %}
