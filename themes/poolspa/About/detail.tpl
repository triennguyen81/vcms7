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
                <div class="question-diff about-concern">
                    <h4>{{ LANG.t('about_diff',' Các giới thiệu khác ') }}</h4>
                    <div class="owl-carousel owl-theme" id="owl-list-news">
                        {% for diffAbout in relatedArticles %}
                            <div class="col-md-4">
                                <a href="{{ diffAbout.getItemSlug }}">
                                    <div class="title-about">
                                        <img src="{{ listFiles[diffAbout.getId].getImageThumbUrl(45, 45, 2) }}" alt="">
                                        <h5>{{ diffAbout.getTitle }}</h5>
                                    </div>
                                    <p>{{ diffAbout.getIntro [0:100]}}...</p>
                                </a>
                            </div>
                        {% endfor %}
                    </div>
                </div>
            </div>
        </section>
    </div>
</section>
{% include 'partials/partner.tpl' %}
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
