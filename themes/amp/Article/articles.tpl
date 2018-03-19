{% for article in articles %}
<article>
    <amp-img layout="responsive" width="400" height="400" src="{{ FILE.getFeatured(article).getThumbURL(400, 400, 2) }}" alt="{{ article.getTitle }}"></amp-img>
    <noscript><img src="{{ FILE.getFeatured(article).getThumbURL(400, 400, 2) }}" alt="{{ article.getTitle }}"></noscript>
    <div class="description">
        <time datetime="{{ article.getPublishedAt }}">{{ article.getPublishedAt | date("d/m/Y") }}</time>
        <a title="{{ article.getTitle }}" href="{{ BASE_URL }}{{ article.getItemSlug }}"><h1>{{ STRING.safeTruncate(article.getTitle,38) }}</h1></a>
        <p>{{ STRING.safeTruncate(article.getIntro,135) }}</p>
    </div>
    <div class="btn-detail">
        <a href="{{ BASE_URL }}{{ article.getItemSlug }}#content">{% lang home_news_more = 'Chi tiết' %} <i class="fa fa-angle-right" aria-hidden="true"></i></a>
    </div>
</article>
{% endfor %}
<div class="clearfix"></div>
