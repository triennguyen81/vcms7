{% extends 'layout.tpl' %}
{% block body %}
<div class="container">
    <main id="article-detail" class="col-md-12 col-lg-10 wrapper">
        <div class="row">
            <div class="col-lg-8">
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
                {% if relatedARticles %}
                <aside>
                    <h3>{% lang article_related = "Bài viết liên quan" %}</h3>
                    {% for article in relatedArticles %}
                    <article class="col-md-4">
                        <figure>
                            <img class="img-responsive" src="{{ listFiles[article.getId].getImageThumbUrl(200,150) }}" />
                        </figure>
                        <h4>{{ article.getTitle }}</h4>
                    </article>
                    {% endfor %}
                </aside>
                {% endif %}
            </div>
        </div>
    </main>
</div><!-- .container -->
{% endblock %}
