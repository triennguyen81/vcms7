{% extends 'layout.tpl' %}
{% block body %}
<div id="page-detail" class="col-lg-8">
    <article>
        <header>
        <h1><span>{{ data.getTitle }}</span></h1>
        </header><!-- .page-head -->
        {{ data.getContent | raw }}
        {# tag article = data.getId #}
    </article>
    {% if listLawyers is not empty %}
        <section id="list-lawyers">
            <div class="row">
            {% for lawyerId,lawyer in listLawyers %}
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <a href="{{ BASE_URL ~ lawyer.getItemSlug }}" title="{{ lawyer.getTitle }}">
                        <img src="{{ listImgsLawyers[lawyerId].getImageThumbUrl(300, 300, 6) }}" class="img-responsive" alt="{{ lawyer.getTitle }}">
                    </a>
                    <h5 class="title">
                        <a href="{{ BASE_URL ~ lawyer.getItemSlug }}" title="{{ lawyer.getTitle }}">
                            {{ lawyer.getTitle }}
                        </a>
                    </h5>
                    <p class="desc">{{ lawyer.getIntro }}</p>
                </div>
                {{ loop.index % 3 ? '' : '<div class="clearfix visible-lg-block visible-md-block"></div>' }}
                {{ loop.index % 2 ? '' : '<div class="clearfix visible-sm-block"></div>' }}
            {% endfor %}
            </div>
        </section>
    {% endif %}
    {% if relatedArticles %}
    <aside id="related-post">
        <h3>
            <i class="fa fa-thumbs-up"></i> {% lang article_related = "Bài viết liên quan" %}
        </h3>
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
