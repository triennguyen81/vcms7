{% extends 'layout.tpl' %}
{% block body %}
<div class="col-md-12">
    {% include 'partials/messages.tpl' %}
</div>
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
setTimeout(function(){
    $(location).attr('href',"{{ MODULE_URL }}custom/{{ REQUEST.vs(2) }}&page={{ page+1 }}");
},3000);
</script>
{% endblock %}
