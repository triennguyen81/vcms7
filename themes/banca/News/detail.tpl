{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section id="main-page">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="editor news-detail">
                    {{data.getContent | raw}}
                </div>
                <section id="relate-product">
                    <div class="relate-title news-concern">
                        <h3>{% lang news_relate = "Tin tức liên quan" %}</h3>
                        <hr/>
                    </div>
                    <div class="row">
                        <div id="wraper-news" class="list-item-news-concern">
                            <div class="owl-carousel owl-theme" id="owl-list-news-concern">
                                {% for article in relatedArticles %}
                                    <div class="col-md-3">
                                        <div class="item-news-home">
                                            <a href="{{ BASE_URL }}{{ article.getItemSlug }}">
                                                <div class="image">
                                                    <img src="{{ listFiles[article.getId].getImageThumbUrl(263, 263, 2) }}" alt="">
                                                </div>
                                                <div class="content-news">
                                                    <h6>{{ article.getDate | date("m/d/Y")}}</h6>
                                                    <h3>{{ article.getTitle }}</h3>
                                                    <p>{{ article.getIntro [:98] }}</p>
                                                </div>
                                            </a>
                                            <div class="see-detail">
                                                <a href="{{ BASE_URL }}{{ article.getItemSlug }}">{% lang home_news_more = 'Chi tiết' %} <i class="fa fa-angle-right" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                {% endfor %}
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</section>
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
