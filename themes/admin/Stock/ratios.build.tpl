{% extends 'layout.tpl' %}

{% block body %}
{% endblock %}

{% block custom_js %}
<script>
$(document).ready(function(){
  setInterval(function(){
    $(location).attr('href', '{{ MODULE_URL }}rebuildratioindex/{{ code.getId }}');
}, {{ REQUEST.get('refresh')*1000 }});
});
</script>
{% endblock %} 