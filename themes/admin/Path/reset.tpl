{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block header %}{% lang path_rest_header = 'Thiết lập lại đường dẫn' %}{% endblock %}
{% block body %}
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
$(document).ready(function(){
  setInterval(function(){
    $(location).attr('href', '{{ MODULE_URL }}reset&module={{ module }}&page={{ page+1 }}');
}, 1000);
});
</script>
{% endblock custom_js %}
