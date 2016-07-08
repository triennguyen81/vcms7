{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section id="main-page">
    <div id="main" role="main">
        <div class="banner-slider img-banner">
            <img src="{{ PUBLIC_ASSETS_URL }}img/bk-about.jpg" alt="">
        </div>
        <!--end banner slider-->
        <!--breadrumd-->
        <section class="container">
            {% include 'partials/breadcrumb.tpl' %}

            <div class="content-about">
                <div class="title">
                    <h3>{{ data.getTitle }}</h3>
                    <img src="{{ PUBLIC_ASSETS_URL }}img/border-bot-title.png" alt="">
                </div>

                <div class="content-about">
                    {{ data.getContent | raw }}
                </div>
            </div>
        </section>
    </div>
</section>
{% include 'partials/partner.tpl' %}
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
