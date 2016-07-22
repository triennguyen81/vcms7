{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section class="container">
    <div class="page">
        <div class="col-md-12">
            <h1 class="typo1">{{ data.getTitle }}</h1>
            <div class="panel panel-default">
                <div class="panel-body">
                     {{ data.getContent | raw }}
                </div>
            </div>
        </div>
    </div>
</section>
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
