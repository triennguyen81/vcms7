{% extends 'layout.tpl' %}
{% block custom_css %}

{% endblock %}
{% block header %}{% lang business_group_index_header = 'Quản nhóm DV & SP CNTT' %} {% endblock %}
{% block body %}
<div class="col-md-4">
    {% include 'Business/service/group.form.tpl' %}
</div>
<div class="col-md-8">
    {% include 'Business/service/group.list.tpl' %}
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/modal.confirm.tpl' %}

</script>
{% endblock %}
