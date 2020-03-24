{# Extends layout.tpl for global layout structure #}
{% extends 'layout.tpl' %}
{# The following redefined block to overwrite block that defined in layout.tpl #}
{% block custom_css %}
    {% if SETTING.s('google_amp_in_dev', 1) != 1 %}
    <style amp-custom>
        {% include 'assets/css/'~SETTING.s('global_public_style','default')~'/dist/category.css' %}
    </style>
    {% else %}
    <link href="{{ PUBLIC_ASSETS_URL }}css/{{ SETTING.s('global_public_style','default') }}/dist/category.css" rel="stylesheet"/>
    {% endif %}
{% endblock custom_css %}
{% block body %}
<main class="container">
    <div class="row">
        <div class="col-md-8 col-sm-7 category">
            <h1>{{ category.getTitle }}</h1>
            {% for article in articles %}
            <article>
                <a href="{{ BASE_URL }}{{ article.getItemSlug }}">
                    <amp-img alt="{{ article.getTitle }}" layout="responsive" src="{{ FILE.getFeatured(article).getThumbURL(730, 367, 6) }}" width="730" height="367"></amp-img>
                    <noscript><img alt="{{ article.getTitle }}" class="img-fluid" src="{{ FILE.getFeatured(article).getThumbURL(730, 367, 6) }}" /></noscript>
                </a>
                <div class="info">
                    <h1><a href="{{ BASE_URL }}{{ article.getItemSlug }}">{{ article.getTitle }}</a></h1>
                    <time datetime="{{ article.getPublishedAt }}">Ngày đăng: {{ article.getPublishedAt|date('d/m/Y') }}</time>
                    <p>{{ STRING.safeTruncate(article.getIntro,200) }}</p>
                    <a class="btn btn-blue-skype" href="{{ BASE_URL }}{{ article.getItemSlug }}">Xem thêm</a>
                </div>
            </article>
            {% endfor %}
            {% include 'partials/paging.tpl' %}
        </div>
        <div class="col-md-4 col-sm-5" id="sidebar">
            {% include 'partials/sidebar.tpl' %}
        </div>
    </div>
</main>
{% endblock body %}

{% block custom_js %}
<!-- Javascript include here for home page only -->
{% endblock custom_js %}
