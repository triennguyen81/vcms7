{% extends 'layout.tpl' %}
{% block body %}
<div id="article-detail" class="col-lg-8">
    <article>
        <figure>
            <img class="img-responsive" src="{{ listFiles[data.getId].getImageThumbUrl(600, 400) }}" />
        </figure>
        {% for category in data.getCategories %}
        <a class="btn btn-sm btn-info" href="{{ BASE_URL }}{{ category.getItemSlug }}">{{ category.getTitle }}</a>
        {% endfor %}
        <header>
        <h1>{{ data.getTitle }}</h1>
            <i class="fa fa-calendar-o"></i> {{ data.publicPublishedTime }}
            &nbsp;{% tag article = data.getId %}
        </header><!-- .page-head -->
        {{ data.getContent | raw }}
    </article>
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
{% block rightsidebar %}
{% include 'Article/rightsidebar.tpl' %}
{% endblock %}
