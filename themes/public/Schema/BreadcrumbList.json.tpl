{
    "@type": "BreadcrumbList",
    "itemListElement": [{% for nav in BREADCRUMB %}
        {
            "@type": "ListItem",
            "position": {{ loop.index }},
            "item": {
                "@type": "{{ loop.first?'WebSite':'WebPage' }}",
                "@id": "{{ BASE_URL }}{{ PATH.getAlias(nav.path, 1) }}",
                "name": "{{ nav.title }}"
            }
        }{{ not loop.last?',' }}
    {% endfor %}]
}
