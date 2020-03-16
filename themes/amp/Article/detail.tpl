{# Extends layout.tpl for global layout structure #}
{% extends 'layout.tpl' %}
{# The following redefined block to overwrite block that defined in layout.tpl #}
{% block custom_css %}
    {% if SETTING.s('google_amp_in_dev', 1) != 1 %}
        {% include 'assets/css/'~SETTING.s('global_public_style','default')~'/detail.css' %}
        {% include 'assets/css/'~SETTING.s('global_public_style','default')~'/profile.css' %}
    {% else %}
    <link href="{{ PUBLIC_ASSETS_URL }}css/{{ SETTING.s('global_public_style','default') }}/detail.css" rel="stylesheet"/>
    <link href="{{ PUBLIC_ASSETS_URL }}css/{{ SETTING.s('global_public_style','default') }}/profile.css" rel="stylesheet"/>
    {% endif %}
{% endblock custom_css %}
{% block body_children %}
<amp-sidebar id="article-toc-m" layout="nodisplay" side="right">
    <button class="btn btn-blue-skype btn-close" on="tap:article-toc-m.close"><i class="fa fa-close"></i></button>
    {% include 'Article/toc.tpl' %}
</amp-sidebar>
{% endblock %}
{% block body %}
<article id="article-detail" class="article-detail">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-7">
                <h1>{{ article.getTitle }}</h1>
                <div class="info">
                    Đăng bởi <a href="{{ ROOT_URL }}{{ article.author.getItemSlug }}"><strong>{{ article.author.fullname }}</strong></a> - <time datetime="{{ article.getPublishedAt }}">Ngày đăng: {{ article.getPublishedAt|date('d/m/Y') }}</time>
                </div>
                <div class="editor content">
                {% set audioFiles = FILE.get(article, 'document') %}
                {% if audioFiles is not empty %}
                    <div class="audio">
                        <p class="help-block">Bạn đọc có thể bấm vào đây để nghe tin tức này</p>
                        {% for audioFile in audioFiles %}
                        <amp-audio width="320" height="30" src="{{ ROOT_URL }}{{ audioFile.getURL }}">
                            <div fallback>
                                <p>Trình duyệt của bạn không hỗ trợ file âm thanh.</p>
                            </div>
                            <source src="{{ ROOT_URL }}{{ audioFile.getURL }}" type="{{ audioFile.file.type.getMimeType }}">
                        </amp-audio>
                        {% endfor %}

                    </div>
                {% endif %}
                    {{ article.getContent|raw }}
                </div>
                {% tag article = article.getId %}
                {% include 'partials/share.buttons.tpl' %}
                <aside id="article-author" class="d-flex align-items-start mb-5">
                    {% if FILE.hasFeatured(article.author) %}
                    <a class="mr-2" href="{{ ROOT_URL }}{{ article.author.getItemSlug }}" rel="author">
                        <amp-img src="{{ FILE.getFeatured(article.author).getThumbURL(96,96,6) }}" width="96" height="96"></amp-img>
                        <noscript><img src="{{ FILE.getFeatured(article.author).getThumbURL(96,96,6) }}"></noscript>
                    </a>
                    {% endif %}
                    <div class="info">
                        <a href="{{ ROOT_URL }}{{ article.author.getItemSlug }}" rel="author"><strong>{{ article.author.fullname }}</strong></a>
                        <p>{{ article.author.getIntro }}</p>
                        <div class="d-flex flex-wrap">
                            {% for link in article.author.links %}
                            <a class="btn-social btn btn-info" href="{{ link.getUrl }}"><i class="fa {{ link.getIcon }}"></i></a>
                            {% endfor %}
                        </div>
                    </div>
                </aside>
                <div id="other-articles">
                    <h5>Bài viết liên quan</h5>
                    <div class="row">
                        {% for otherArticle in sameCategoryArticles %}
                        <article class="col-6 col-lg-4 mb-4">
                            <a href="{{ BASE_URL }}{{ otherArticle.getItemSlug }}">
                                <amp-img layout="responsive" alt="{{ otherArticle.getTitle }}" src="{{ FILE.getFeatured(otherArticle).getThumbURL(224,154,6) }}" width="224" height="154"></amp-img>
                                <noscript><img alt="{{ otherArticle.getTitle }}" class="img-fluid" src="{{ FILE.getFeatured(otherArticle).getThumbURL(224,154,6) }}"></noscript>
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
<script async custom-element="amp-audio" src="https://cdn.ampproject.org/v0/amp-audio-0.1.js"></script>
<script async custom-element="amp-youtube" src="https://cdn.ampproject.org/v0/amp-youtube-0.1.js"></script>
<script async custom-element="amp-iframe" src="https://cdn.ampproject.org/v0/amp-iframe-0.1.js"></script>
{% endblock %}
