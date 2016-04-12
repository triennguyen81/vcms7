<div class="col-md-4">
    <aside id="category-right">{{ CATEGORY.render('news') }}</aside>
    <aside id="right-article">
        <h3><span>{% lang article_hot_news = "Tin tức & Sự kiện nổi bật" %}</span></h3>
        {% for article in recentByCategories %}
        <article>
            <figure>
                <img src="{{ listFiles[article.getId].getImageThumbUrl(60,60) }}" />
            </figure>
            <h4><a href="{{ BASE_URL }}{{ article.getItemSlug }}">{{ article.getTitle }}</a></h4>
        </article>
        {% endfor %}
    </aside>
    {% include 'SupportOnline/block.tpl' %}
</div>
