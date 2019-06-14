{# Extends layout.tpl for global layout structure #}
{% extends 'layout.tpl' %}
{# The following redefined block to overwrite block that defined in layout.tpl #}
{% block custom_css %}
    {% if SETTING.s('google_amp_in_dev', 1) is empty %}
        <style amp-custom>
        {% include 'assets/css/detail.css' %}
        </style>
    {% else %}
    <link href="{{ PUBLIC_ASSETS_URL }}css/detail.css" rel="stylesheet"/>
    {% endif %}
{% endblock custom_css %}
{% block body %}
<article id="article-detail" class="article-detail">
    <amp-sidebar id="article-toc-m" layout="nodisplay" side="right">
        <button class="btn btn-blue-skype btn-close" on="tap:article-toc-m.close"><i class="fa fa-close"></i></button>
        {% include 'Article/toc.tpl' %}
    </amp-sidebar>
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-7">
                <h1>{{ article.getTitle }}</h1>
                <div class="info">
                    Đăng bởi <strong>{{ article.author.getFullname }}</strong> - <time datetime="{{ article.getPublishedAt }}">Ngày đăng: {{ article.getPublishedAt|date('d/m/Y') }}</time>
                </div>
                <div class="editor content">
                {% set audioFiles = FILE.get(article,'document') %}
                {% if audioFiles is not empty %}
                    <div class="audio">
                        <p class="help-block">Bạn đọc có thể bấm vào đây để nghe tin tức này</p>
                        <audio controls>
                            {% for audioFile in audioFiles %}
                            <source src="{{ audioFile.getURL }}" type="{{ audioFile.file.type.getMimeType }}">
                            {% endfor %}
                            Trình duyệt của bạn không hỗ trợ file âm thanh.
                        </audio>
                    </div>
                {% endif %}
                    {{ article.getContent|raw }}
                </div>
                {% tag article = article.getId %}
                {% include 'partials/share.buttons.tpl' %}
                <aside id="article-author" class="d-flex mb-5">
                    <img src="{{ FILE.getFeatured(article.author.profile).getThumbURL(96,96,6) }}">
                    <div class="info">
                        <strong>{{ article.author.getFullname }}</strong>
                        <p>{{ article.author.profile.getIntro }}</p>
                    </div>
                </aside>
                <div id="other-articles">
                    <h5>Bài viết liên quan</h5>
                    <div class="row">
                        {% for otherArticle in sameCategoryArticles %}
                        <article class="col-6 col-lg-4 mb-4">
                            <a href="{{ BASE_URL }}{{ otherArticle.getItemSlug }}">
                                <img alt="{{ otherArticle.getTitle }}" class="img-fluid" src="{{ FILE.getFeatured(otherArticle).getThumbURL(224,154,6) }}">
                                {{ otherArticle.getTitle }}
                            </a>
                        </article>
                        {% endfor %}
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-5 d-none d-md-block">
                <div id="sidebar">
                {% include 'partials/sidebar.tpl' %}
                {% include 'Article/toc.tpl' %}
                </div>
            </div>
        </div>
    </div>
    <div id="btn-toc" class="d-block d-md-none">
        <button on="tap:article-toc-m.toggle" class="btn btn-blue-skype"><i class="fa fa-list-ol"></i> Mục lục</button>
    </div>
</article>
{% endblock body %}

{% block custom_js %}
<script async custom-element="amp-position-observer" src="https://cdn.ampproject.org/v0/amp-position-observer-0.1.js"></script>
<script>

</script>
{% endblock custom_js %}
