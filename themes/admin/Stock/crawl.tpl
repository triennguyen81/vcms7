{% extends 'layout.tpl' %}

{% block body %}
{% endblock %}

{% block custom_js %}
<script>
$(document).ready(function(){
  setInterval(function(){
    $(location).attr('href', '{{ MODULE_URL }}{{ toLocation|raw }}&year={{ year + 1 }}&refresh={{ REQUEST.get('refresh') }}');
}, {{ REQUEST.get('refresh')*1000 }});
});
</script>
{% endblock %} 