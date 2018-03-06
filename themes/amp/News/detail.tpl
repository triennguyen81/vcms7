{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<article id="article" class="container">
    <h1>{{ article.getTitle }}</h1>
    {{article.getContent | raw}}
    <a style="text-align:center;" href="{{ BASE_URL }}"><h2>{% lang home_title_tag = "Bắn cá đổi thưởng" %}</h2></a>
    {% tag article = article.getId %}
</article>
<aside class="container">
    <h1>{% lang news_relate = "Tin tức liên quan" %}</h1>
    <hr/>
    {% set articles = olderArticles %}
    {% include 'Article/articles.tpl' %}
</aside>
{% endblock %}
{% block custom_js %}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "headline": "{{ article.getTitle }}",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ BASE_URL }}{{ article.getItemSlug }}"
  },
  "image": {
    "@type": "ImageObject",
    "url": "{{ FILE.getFeatured(article).getThumbURL(800,800) }}",
    "height": 800,
    "width": 800
},
"datePublished": "{{ article.getPublishedAt|date('c') }}",
  "dateModified": "{{ article.getUpdatedAt|date('c') }}",
  "author": {
    "@type": "Person",
    "name": "{{ article.author.getFirstName }} {{ article.author.getLastName }}"
  },
   "publisher": {
    "@type": "Organization",
    "name": "Bắn Cá Đổi Thưởng",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ PUBLIC_ASSETS_URL }}img/logo.png",
      "width": 600,
      "height": 60
    }
  },
  "description": "{{ article.getIntro }}"
}
</script>
{% endblock custom_js %}
