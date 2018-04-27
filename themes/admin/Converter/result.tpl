{% extends 'layout.tpl' %}
{% block body %}
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
setTimeout(function(){
    $(location).attr('href',"{{ MODULE_URL }}{{ REQUEST.vs(1) }}/{{ REQUEST.vs(2) }}&page={{ page+1 }}");
},3000);
</script>
{% endblock %}
