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
        <div class="row">
            <div class="col-md-12">
                <div class="editor">
                    {{data.getContent | raw}}
                </div>
                <section id="relate-product" class="product-concern">
                    <div class="relate-title title">
                        <h4>{% lang news_relate = "Tin tức liên quan" %}</h4>
                    </div>
                    <div class="row">
                        <div class="owl-carousel owl-theme list-product" id="owl-list-news-concern">
                            {% for article in relatedArticles %}
                                <div class="col-md-3">
                                    <div class="item-news">
                                        <a href="{{ article.getItemSlug }}">
                                            <div class="image">
                                                <img src="{{ listFiles[article.getId].getImageThumbUrl(263, 156) }}" alt="">
                                                <div class="date">
                                                    <p>{{ article.getDate | date("d/m")}}</p>
                                                    <p>{{ article.getDate [0:4]}}</p>
                                                </div>
                                            </div>
                                            
                                        </a>
                                        <div class="item-content-news">
                                            <a href="{{ article.getItemSlug }}"><h4>{{ article.getTitle }}</h4></a>
                                            <p>{{ article.getIntro [0:70]}}...</p>
                                        </div>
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
