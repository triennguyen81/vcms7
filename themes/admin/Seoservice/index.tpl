{% extends 'layout.tpl' %}
{% block custom_css %}
<style>
.client-website {
    border: 1px solid #ccc;
    padding: 5px;
    margin: 10px 0px;
    background: #efefef;
    width: 200px;
    float: left;
}
</style>
{% endblock %}
{% block header %}{% lang seoservice_index_header = 'Quản lý dịch vụ SEO' %} {% endblock %}
{% block body %}
    {% include 'Seoservice/client.form.tpl' %}
    {% include 'Seoservice/search.form.tpl' %}
    {% include 'Seoservice/client.list.tpl' %}
{% endblock %}
{% block custom_js %}
{% include 'Seoservice/transfer.modal.tpl' %}
{% include 'Seoservice/js.tpl' %}
{% endblock %}
