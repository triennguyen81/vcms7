{% extends 'layout.tpl' %}
{% block custom_css %}
{% include 'Label/label.css.tpl' %}
{% endblock custom_css %}
{% block header %}{% lang label_header = 'Quản lý' %} {{ module.getName }}{% endblock %}
{% block body %}
<div class="col-md-6">
    {% include 'Label/form.tpl' %}
</div>
<div class="col-md-6">
    {% include 'Label/labels.tpl' %}
</div>
{% endblock %}
{% block custom_js %}
{% include 'File/Input/container.js.tpl' %}
<script src="{{ VENDOR_THEME_URL }}jquery-sortable-lists/jquery-sortable-lists.min.js"></script>
{% include 'partials/modal.confirm.tpl' %}
{% if ADMIN.isRoot %}
{% include 'partials/binarytree.reset.tpl' %}
{% endif %}
{% include 'Label/index.js.tpl' %}
{% endblock custom_js %}
