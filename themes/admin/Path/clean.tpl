{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block header %}{% lang path_clean_header = 'Dọn dẹp đường dẫn' %}{% endblock %}
{% block body %}
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
$(document).ready(function(){
  setInterval(function(){
    $(location).attr('href', '{{ MODULE_URL }}clean');
}, 1000);
});
</script>
{% endblock custom_js %}
