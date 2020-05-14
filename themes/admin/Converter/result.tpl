{% extends 'layout.tpl' %}
{% block body %}
{% endblock %}
{% block custom_js %}
<script>
setTimeout(function(){
    $(location).attr('href',"{{ BASE_URL }}{{ REQUEST.vs }}{{ strParam|raw }}&page={{ page+1 }}");
},3000);
</script>
{% endblock %}
