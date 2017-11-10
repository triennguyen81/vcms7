{% extends 'layout.tpl' %}
{% block header %}{% lang credential_index_header = "Quản lý thông tin đăng nhập" %} {% endblock %}
{% block body %}
<div class="col-md-4">
    {% include 'Credential/form.tpl' %}
</div>
<div class="col-md-8">
    {% include 'Credential/list.tpl' %}
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'Credential/list.js.tpl' %}
{% endblock %}
