{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block header %}{% lang category_header = 'Quản lý Danh mục' %}{% endblock %}
{% block body %}
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
$(document).ready(function(){
  setInterval(function(){
    $(location).attr('href', '{{ MODULE_URL }}reset&processed={{ processedCount }}&refresh={{ REQUEST.get('refresh') }}&max={{ REQUEST.get('max') }}');
}, {{ REQUEST.get('refresh')*1000 }});
});
</script>
{% endblock custom_js %}
