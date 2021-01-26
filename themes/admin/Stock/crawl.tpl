{% extends 'layout.tpl' %}

{% block body %}
{% endblock %}

{% block custom_js %}
<script>
$(document).ready(function(){
  setInterval(function(){
    $(location).attr('href', "{{ MODULE_URL }}{{ toLocation|raw }}{{ year is not null?('&year='~(year + 1))|raw }}&refresh={{ REQUEST.get('refresh') }}");
}, {{ REQUEST.get('refresh')*1000 }});
});
</script>
{% endblock %} 