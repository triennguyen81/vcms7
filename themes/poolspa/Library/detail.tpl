{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section id="main-page">
    <div class="banner-slider">
        <div class="banner-slider img-banner">
            <img src="{{ PUBLIC_ASSETS_URL }}img/bk-about.jpg" alt="">
        </div>
    </div>
    {% include 'partials/breadcrumb.tpl' %}
    <div class="container">
        <div class="title">
            <h3>{{ data.getTitle }}</h3>
            <img src="{{ PUBLIC_ASSETS_URL }}img/border-bot-title.png" alt="">
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="editor">
                    {{data.getContent | raw}}
                </div>
                <section id="relate-product" class="product-concern">
                    <div class="row">
                        <div class="question-diff">
                            <h4>{% lang question_relate = "CÂU HỎI KHÁC" %}</h4>
                            <div class="owl-carousel owl-theme" id="owl-list-question">
                                {% for relatedArticles in relatedArticles %}
                                    <div class="item">
                                        <img src="{{ listFiles[relatedArticles.getId].getImageThumbUrl(265, 204, 2) }}" alt="">
                                        <div class="content-item-question">
                                            <a href="{{ relatedArticles.getItemSlug }}"><h4>{{ relatedArticles.getTitle }} </h4></a>
                                            <img src="{{ PUBLIC_ASSETS_URL }}img/bor-question.png" alt="">
                                            <p>{{ relatedArticles.getIntro [0:100]}}...</p>
                                            <div class="see-detail">
                                                <a href="{{ relatedArticles.getItemSlug }}">Xem chi tiết</a>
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
{% include 'partials/partner.tpl' %}
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
