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

    <div class="container">
        {% include 'partials/breadcrumb.tpl' %}
        <div class="content-about content-page-about-us">
            {{ data.getContent | raw }}
        </div>
    </div>
</section>
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
