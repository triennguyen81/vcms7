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
}
