{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<section class="container">
    <div class="page">
        <div class="col-md-12">
            <h1 class="typo1">{{ data.getTitle }}</h1>
            <div class="panel panel-default">
                <div class="panel-body">
                     {{ data.getContent | raw }}
                </div>
            </div>

            <div class="panel panel-default">
                <div class="panel-heading">
                    <h4>{% lang news_relate = "Tin tức liên quan" %}</h4>
                </div>
                <div class="panel-body">
                {% for article in relatedArticles %}
                    <div class="col-lg-3 col-md-3 col-sm-6 news-item">
                        <div class="thumbnail">
                            <a href="{{ article.getItemSlug }}" title="{{ article.getTitle }}">
                                <img src="{{ listFiles[article.getId].getImageThumbUrl(300, 200) }}" alt="{{ article.getTitle }}" class="img-responsive">
                            </a>
                        </div>
                        <h2 class="news-title">
                            <a href="{{ article.getItemSlug }}" title="{{ article.getTitle }}">
                                {{ article.getTitle }}
                            </a>
                        </h2>
                    </div>
                    {{ loop.index % 4 ? '' : '<div class="clearfix visible-lg-block visible-md-block"></div>' }}
                    {{ loop.index % 2 ? '' : '<div class="clearfix visible-sm-block"></div>' }}
                {% endfor %}
                </div><!-- .panel-body -->
            </div><!-- .panel.panel-default -->
        </div><!-- .col-md-12 -->
    </div><!-- .page -->
</section><!-- .container -->
{% endblock %}
{% block custom_js %}
{% endblock custom_js %}
