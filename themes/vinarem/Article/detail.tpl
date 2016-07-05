{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section id="main-page">
    <div class="container">
        <div class="row">
            <div class="col-md-4">      
                <img class="img-responsive" src="{{PUBLIC_ASSETS_URL}}img/about.jpg">
                <p>{{ data.getIntro }}</p>
            </div>
            <div class="col-md-8">              
                <div class="editor">
                     {{ data.getContent | raw }}
                </div>
            </div>
        </div>
    </div>
</section>
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
