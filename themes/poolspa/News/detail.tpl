{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<div id="main" role="main">
            <div class="banner-slider">
                <div class="banner-slider img-banner">
                    <img src="{{ PUBLIC_ASSETS_URL }}img/bk-about.jpg" alt="">
                </div>
            </div>
            <section class="container">
                {% include 'partials/breadcrumb.tpl' %}
                <div class="content-about">
                    <div class="content-library content-news-detail">
                        <div class="content-detail-library">
                            <div class="top">
                                <div class="content-top">
                                    <img class="img-responsive" src="{{listFiles[data.getId].getImageThumbUrl(600,388,2)}}"/>
                                    <h4>{{data.getTitle}}</h4>
                                    <p class="lock"><img src="{{ PUBLIC_ASSETS_URL }}img/icon-lock.png">{{data.getCreatedAt |slice(8, 2)}}/{{data.getCreatedAt |slice(5, 2)}}/{{data.getCreatedAt |slice(0,4)}}</p>
                                    {{ data.getContent | raw }} 
                                </div>
                            </div>
                            <div class="question-diff">
                                <h4>{{ LANG.t('news_title_new',' Tin tức mới nhất') }}</h4>
                                <div class="owl-carousel owl-theme" id="owl-list-news">
                                    {% for article in relatedArticles %}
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
                            </div>
                        </div>
                    </div>
                    
                </div>
            </section>

        </div>
{% include 'partials/partner.tpl' %}
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
