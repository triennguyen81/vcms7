{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section id="main-page">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="editor">
                    {{data.getContent | raw}}
                </div>
                <section id="relate-product">
                    <div class="relate-title">
                        <h3>{% lang news_relate = "Tin tức liên quan" %}</h3>
                        <hr/>
                    </div>
                    <div class="row">
                        <div id="wraper-news">
                            {% for article in relatedArticles %}
                                <div class="col-md-3 col-sm-6">
                                    <div class="item">
                                        <div class="img-news">
                                            <a href="{{ article.getItemSlug }}"><img class="img-responsive" src="{{ listFiles[article.getId].getImageThumbUrl(600, 400) }}"/></a>
                                            <div class="date">
                                                <p>Tháng {{ article.getDate [5:2]}}</p>
                                                <span>{{ article.getDate [8:2]}}</span>
                                                <p>{{ article.getDate [0:4]}}</p>
                                            </div>
                                        </div>
                                        <a href="{{ article.getItemSlug }}"><h3>{{ article.getTitle }}</h3></a>
                                        <p>{{ article.getIntro [0:100]}}...</p>
                                        <a href="{{ article.getItemSlug }}">{% lang news_more = "Chi tiết" %} <i class="fa fa-angle-double-right"></i></a>
                                    </div>
                                </div>
                            {% endfor %}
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
