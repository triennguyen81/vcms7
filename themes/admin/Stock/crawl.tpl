{% extends 'layout.tpl' %}

{% block body %}
{% endblock %}

{% block custom_js %}
<script>
$(document).ready(function(){
  setInterval(function(){
    $(location).attr('href', '{{ MODULE_URL }}{{ toLocation|raw }}&year={{ year + 1 }}');
}, {{ REQUEST.get('refresh')*2000 }});
});
</script>
{% endblock %} 