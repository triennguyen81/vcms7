{# Extends layout.tpl for global layout structure #}
{% extends 'layout.tpl' %}
{# The following redefined block to overwrite block that defined in layout.tpl #}
{% block custom_css %}
    {% if SETTING.s('google_amp_in_dev', 1) != 1 %}
    <link href="https://fonts.googleapis.com/css?family=Caveat+Brush|Covered+By+Your+Grace&display=swap" rel="stylesheet" type="text/css">
    <style amp-custom>
        {% include 'assets/css/'~SETTING.s('global_public_style','default')~'/dist/home.css' %}
    </style>
    {% else %}
    <link href="https://fonts.googleapis.com/css?family=Caveat+Brush|Covered+By+Your+Grace&display=swap" rel="stylesheet" type="text/css">
    <link href="{{ PUBLIC_ASSETS_URL }}css/{{ SETTING.s('global_public_style','default') }}/dist/home.css" rel="stylesheet"/>
    {% endif %}
{% endblock custom_css %}

{% block breadcrumb %}
{% endblock breadcrumb %}

{% block body %}
<div class="container">
    <section id="home-top-articles" class="row">
        {% for homeArticle in homeArticles %}
        <div class="col-md-4">
            <article>
                <span class="hot">Tin hot</span>
                <a href="{{ BASE_URL }}{{ homeArticle.getItemSlug }}">
                    <amp-img alt="{{ homeArticle.getTitle }}" layout="responsive" width="736" height="368" src="{{ FILE.getFeatured(homeArticle).getThumbURL(736,368,6) }}"></amp-img>
                    <noscript><img alt="{{ homeArticle.getTitle }}" class="img-fluid" src="{{ FILE.getFeatured(homeArticle).getThumbURL(736,368,6) }}"></noscript>
                    <h5>{{ homeArticle.getTitle }}</h5>
                </a>
            </article>
        </div>
        {% endfor %}
    </section>
    <div class="row">
        <div class="col-md-8 col-sm-7 article-sections">
            <section class="odd">
                <h3>Tin mới nhất</h3>
                <div class="row">
                {% for recentArticle in recentArticles %}
                    {% if loop.first %}
                        {% set imgWidth = 825 %}
                        {% set imgHeight = 385 %}
                    {% else %}
                        {% set imgWidth = 324 %}
                        {% set imgHeight = 160 %}
                    {% endif %}
                    <div class="col-12">
                        <article class="pb-2 mb-4">
                            <a href="{{ BASE_URL }}{{ recentArticle.getItemSlug }}">
                                <amp-img width="{{ imgWidth }}" height="{{ imgHeight }}" layout="responsive" alt="{{ recentArticle.getTitle }}" src="{{ FILE.getFeatured(recentArticle).getThumbURL(imgWidth, imgHeight, 6) }}"></amp-img>
                                <noscript><img  class="img-fluid" alt="{{ recentArticle.getTitle }}" src="{{ FILE.getFeatured(recentArticle).getThumbURL(imgWidth, imgHeight, 6) }}" /></noscript>
                            </a>
                            <div class="info">
                                <h4><a href="{{ BASE_URL }}{{ recentArticle.getItemSlug }}">{{ recentArticle.getTitle }}</a></h4>
                                <strong><a href="{{ BASE_URL }}{{ recentArticle.lastParent.getItemSlug }}">{{ recentArticle.lastParent.getTitle }}</a></strong>
                                <time datetime="{{ recentArticle.getPublishedAt }}">{{ recentArticle.getPublishedAt|date('d/m/Y') }}</time>
                            </div>
                            {% if not loop.first %}<p>{{ recentArticle.getIntro }}</p>{% endif %}
                        </article>
                    </div>
                {% endfor %}
                </div>
            </section>
            {% for category in topLevelCategories %}
            {% set parentLoop = loop %}
            <section class="{{ parentLoop.index % 2 != 1?'odd':'even' }}">
                <h3>{{ category.getTitle }}</h3>
                <div class="row">
                {% for article in category.children %}
                    {% if loop.first and parentLoop.index % 2 != 1 %}
                        {% set imgWidth = 825 %}
                        {% set imgHeight = 385 %}
                    {% else %}
                        {% set imgWidth = 397 %}
                        {% set imgHeight = 196 %}
                    {% endif %}
                    <div class="{{ parentLoop.index % 2 == 1?'col-md-6':'col-12' }}">
                        <article class="pb-2 mb-4">
                            <a href="{{ BASE_URL }}{{ article.getItemSlug }}">
                                <amp-img layout="responsive" width="{{ imgWidth }}" height="{{ imgHeight }}" alt="{{ article.getTitle }}" src="{{ FILE.getFeatured(article).getThumbURL(imgWidth, imgHeight, 6) }}"></amp-img>
                                <noscript><img  class="img-fluid" alt="{{ article.getTitle }}" src="{{ FILE.getFeatured(article).getThumbURL(imgWidth, imgHeight, 6) }}" /></noscript>
                            </a>
                            <div class="info">
                                <h4><a href="{{ BASE_URL }}{{ article.getItemSlug }}">{{ article.getTitle }}</a></h4>
                                <strong><a href="{{ BASE_URL }}{{ article.lastParent.getItemSlug }}">{{ article.lastParent.getTitle }}</a></strong>
                                <time datetime="{{ article.getPublishedAt }}">{{ article.getPublishedAt|date('d/m/Y') }}</time>
                            </div>
                            {% if not loop.first or parentLoop.index % 2 == 1 %}<p>{{ article.getIntro }}</p>{% endif %}
                        </article>
                    </div>
                {% endfor %}
                </div>
            </section>
            {% endfor %}
        </div>
        <div class="col-md-4 col-sm-5" id="sidebar">
            {% include 'partials/sidebar.tpl' %}
        </div>
    </div>
</div>
{% endblock body %}
{% block custom_js %}
<!-- Javascript include here for home page only -->
{% endblock custom_js %}
