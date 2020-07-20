{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock %}
{% block header %}{% lang landingpage_index_header = 'Quản lý Landing page' %} {% endblock %}
{% block body %}
<div class="col-md-4">
    {% include 'Landingpage/form.tpl' %}
</div>
<div class="col-md-8">
    {% include 'Landingpage/list.tpl' %}
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/modal.confirm.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'Landingpage/list.js.tpl' %}
{% endblock %}
