{
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "{{ TITLE }}",
    "url": "{{ CANONICAL }}",
    "description": "{{ META_DESCRIPTION }}",
    "breadcrumb": {% include 'Schema/BreadcrumbList.json.tpl' %}
    {% if article is not empty %},
    "mainEntity": {% include 'Schema/Article.json.tpl' %}
    {% endif %}
    {% if REQUEST.vs(0) in ['article','product'] and REQUEST.vs(1) != 'detail' %},
        {% if REQUEST.vs(0) == 'product' %}{% set listItems = products %}{% else %}{% set listItems = articles %}{% endif %}
        "mainEntity": {% include 'Schema/ItemList.tpl' %}
    {% endif %}
}
