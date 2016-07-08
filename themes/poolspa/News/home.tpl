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
                        <h3>{{ LANG.t('news_title',' Tin tức') }}</h3>
                        <img src="{{ PUBLIC_ASSETS_URL }}img/border-bot-title.png" alt="">
                    </div>

                    <div class="main-content">
                        <div class="list-news">
                            <div class="row">
                                {% for article in articles %}
                                    <div class="col-md-4 item-news">
                                        <a href="{{ article.getItemSlug }}">
                                            <img src="{{ listFiles[article.getId].getImageThumbUrl(360, 245) }}" alt="">
                                            <div class="content-item-news">
                                                <div class="content-top">
                                                    <h5>{{ article.getTitle }}</h5>
                                                    <h6>{{ article.getDate | date("d")}}<span>{{ article.getDate | date("m/y")}}</span></h6>
                                                </div>
                                                <p>{{ article.getIntro [0:100]}}...</p>
                                            </div>
                                        </a>
                                    </div>
                                {% endfor %}
                            </div>
                            {% include 'partials/paging.tpl' %}
                        </div>
                    </div>
                </div>
            </section>

        </div>
{% include 'partials/partner.tpl' %}
{% endblock %}

{% block custom_js %}

{% endblock custom_js %}

