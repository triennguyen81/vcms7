<div id="right-sidebar" class="col-md-4">
    <aside id="category-right">{{ CATEGORY.render('consulting') }}</aside>
    <aside id="right-article">
        <h3><span>{% lang article_hot_news = "Tin tức & Sự kiện nổi bật" %}</span></h3>
        {% for article in recentByCategories %}
        <article>
            <figure>
                <a title="{% lang article_view = "Xem bài viết" %}: {{ article.getTitle }}" href="{{ BASE_URL }}{{ article.getItemSlug }}">
                    <img width="75" height="75" alt="{{ article.getTitle }}" src="{{ listFiles[article.getId].getImageThumbUrl(75,75) }}" />
                </a>
            </figure>
            <h4><a title="{% lang article_view = "Xem bài viết" %}: {{ article.getTitle }}" href="{{ BASE_URL }}{{ article.getItemSlug }}">{{ article.getTitle }}</a></h4>
        </article>
        {% endfor %}
    </aside>
    {% include 'Supportonline/block.tpl' %}
</div>
