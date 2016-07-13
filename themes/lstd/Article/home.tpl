{% extends 'layout.tpl' %}
{% block body %}
<div id="article-category" class="col-lg-8">
    <h1><span>{{ moduleTitle }}</span></h1>
    {% for article in articles %}
    <article id="main-article" class="{% if loop.index == 1 %}col-md-12{% else %}col-md-6{% endif %}">
        <figure>
            {% if listFiles[article.getId] %}
                <img class="img-responsive" src="{{ listFiles[article.getId].getImageThumbUrl(600, 400) }}" />
            {% else %}
                <img class="img-responsive" src="{{ PUBLIC_ASSETS_URL }}img/luat.jpg" />
            {% endif %}
        </figure>
        {% for category in article.getCategories %}
        <a class="btn btn-sm btn-info" href="{{ BASE_URL }}{{ category.getItemSlug }}">{{ category.getTitle }}</a>
        {% endfor %}
        <header>
        {% if loop.index == 1%}<h2><a href="{{ BASE_URL }}{{ article.getItemSlug }}">{{ article.getTitle }}</a></h2>
        {% else %}<h4><a href="{{ BASE_URL }}{{ article.getItemSlug }}">{{ article.getTitle }}</a></h4>{% endif %}
            <i class="fa fa-calendar-o"></i> {{ article.publicPublishedTime }}
            &nbsp;{% tag article = article.getId %}
        </header><!-- .page-head -->
        <div class="article-intro">
            {{ article.getIntro }}
        </div>
    </article>
    {% endfor %}
    <div class="col-md-12">
        {% include "partials/paging.tpl" %}
    </div>
    {% if relatedArticles %}
    <aside id="related-post">
        <h3><i class="fa fa-thumbs-up"></i> {% lang article_related = "Bài viết liên quan" %}</h3>
        {% for article in relatedArticles %}
        <article class="col-md-4">
            <figure>
                <a href="{{ BASE_URL }}{{ article.getItemSlug }}"><img class="img-responsive" src="{{ listFiles[article.getId].getImageThumbUrl(200,150) }}" /></a>
            </figure>
            <h4><a href="{{ BASE_URL }}{{ article.getItemSlug }}">{{ article.getTitle }}</a></h4>
        </article>
        {% endfor %}        
    </aside>
    {% endif %}
</div>
{% endblock %}
