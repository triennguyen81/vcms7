{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block header %}{% lang location_buildpath_header = 'Thiết lập đường dẫn khu vực' %}{% endblock %}
{% block body %}
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
$(document).ready(function(){
  setInterval(function(){
    $(location).attr('href', '{{ MODULE_URL }}buildpath&page={{ page+1 }}');
}, 1000);
});
</script>
{% endblock custom_js %}
