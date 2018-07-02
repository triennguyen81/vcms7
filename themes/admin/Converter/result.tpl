{% extends 'layout.tpl' %}
{% block body %}
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
setTimeout(function(){
    $(location).attr('href',"{{ BASE_URL }}{{ REQUEST.vs }}&page={{ page+1 }}");
},3000);
</script>
{% endblock %}
