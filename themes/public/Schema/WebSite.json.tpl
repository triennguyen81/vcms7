{
    "@context": "https://schema.org",
    "@type": "WebSite",
    "name": "{{ SETTING.s('global_website_name', 'Viet Solution') }}",
    "url": "{{ ROOT_URL }}",
    "publisher": {% include 'Schema/include.Organization.json.tpl' %},
    "sameAs": [
        {% include 'Schema/property.sameAs.tpl' %}
    ],
    "potentialAction": {
        "@type": "SearchAction",
        "target": "{{ ROOT_URL }}article/search?keyword={search_term}",
        "query-input": "required name=search_term"
    },
    "keywords": "{% lang home_meta_keyword = '' %}",
    "description": "{% lang home_meta_description = '' %}"
}
