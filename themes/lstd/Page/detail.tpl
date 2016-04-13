{% extends 'layout.tpl' %}
{% block body %}
<div id="page-detail" class="col-lg-8">
    <article>
        <header>
        <h1><span>{{ data.getTitle }}</span></h1>
        </header><!-- .page-head -->
        {{ data.getContent | raw }}
        {% tag article = data.getId %}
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
