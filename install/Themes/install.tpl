{% extends 'layout.tpl' %}
{% block content_header %}{{ MENU.install }}{% endblock %}
{% block body %}
{% if next %}
<p class="help-block">Hệ thống sẽ tự động chuyển trang để tiếp tục quá trình cài đặt trong vòng 5s...</p>
{% endif %}
{% endblock %}
{% block custom_js %}
{% if next %}
<script>
$(document).ready(function(){
  setInterval(function(){
    $(location).attr('href', '{{ INSTALL_URL }}install/{{ next }}');
},5000);
});
</script>
{% endif %}
{% endblock %}
