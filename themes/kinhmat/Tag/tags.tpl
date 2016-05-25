{% extends 'layout.tpl' %}
{% block body %}
<div id="tag-content" class="col-lg-8">
    <h1><span>{{ tag.getTitle }}</span></h1>
    {% for content in tagContents %}
    <div id="main-content" class="{% if loop.index == 1 %}col-md-12{% else %}col-md-6{% endif %}">
        <figure>
            <img class="img-responsive" src="{{ listFiles[content.getId].getImageThumbUrl(600, 400) }}" />
        </figure>
        {% for category in content.getCategories %}
        <a class="btn btn-sm btn-info" href="{{ BASE_URL }}{{ category.getItemSlug }}">{{ category.getTitle }}</a>
        {% endfor %}
        <header>
        {% if loop.index == 1%}<h2><a href="{{ BASE_URL }}{{ content.getItemSlug }}">{{ content.getTitle }}</a></h2>
        {% else %}<h4><a href="{{ BASE_URL }}{{ article.getItemSlug }}">{{ content.getTitle }}</a></h4>{% endif %}
            <i class="fa fa-calendar-o"></i> {{ content.publicPublishedTime }}
            &nbsp;{% tag moduleName = content.getId %}
        </header><!-- .page-head -->
        <div class="article-intro">
            {{ content.getIntro }}
        </div>
    </div>
    {% endfor %}
</div>
{% endblock %}
{% block rightsidebar %}
{% include 'Article/rightsidebar.tpl' %}
{% endblock %}
