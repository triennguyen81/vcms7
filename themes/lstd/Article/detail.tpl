{% extends 'layout.tpl' %}
{% block body %}
<div class="container">
    <main id="article-detail" class="col-md-12 col-lg-10 wrapper">
        <div class="row">
            <article class="col-lg-8">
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
        </div>
    </main>
</div><!-- .container -->
{% endblock %}
