{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section id="main-page">
    <div class="banner-page">
        <img src="{{ PUBLIC_ASSETS_URL }}img/banner-page.png" alt="">
        <div class="title-banner-page">
            <h3>{{ data.getTitle }}</h3>
        </div>
    </div>
    {% include 'partials/breadcrumb.tpl' %}
    <div class="container">
        <div class="main-news">
            <div class="library-detail">
                
                <div class="col-md-8 col-md-offset-2">
                    <div class="video">
                        {{data.getContent | raw}}
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</section>
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
