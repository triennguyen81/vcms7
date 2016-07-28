{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}

<div id="main" role="main">
    <div class="banner-slider">
        {% include 'partials/banner.tpl' %}
    </div>
    <!--end banner slider-->

    <!--breadrumd-->
    <section class="container">
        {% include 'partials/breadcrumb.tpl' %}

        <div class="content-about">
            <div class="title">
                <h3>{{ LANG.t('about_title',' Giới thiệu') }}</h3>
                <img src="{{ PUBLIC_ASSETS_URL }}img/border-bot-title.png" alt="">
            </div>

            <div class="about">
                <div class="row">
                {% for article in articles %}
                    <div class="col-md-4">
                        <a href="{% if filePDF[article.getId] %} {{ filePDF[article.getId].getImageUrl }} {% else %} {{ article.getItemSlug }} {% endif %} ">
                            <div class="title-about">
                                <img src="{{ listFiles[article.getId].getImageThumbUrl(45, 45) }}" alt="{{ article.getTitle }}">
                                <h5>{{ article.getTitle }}</h5>
                            </div>
                            <p>{{ article.getIntro [0:150]}}...</p>
                        </a>
                    </div>
                {% endfor %}
                </div>
            </div>
            
        </div>
    </section>
</div>
{% include 'partials/partner.tpl' %}

{% endblock %}

{% block custom_js %}

{% endblock custom_js %}

