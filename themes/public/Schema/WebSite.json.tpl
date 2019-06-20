<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebSite",
    "name": "{{ SETTING.s('global_website_name', 'Viet Solution') }}",
    "url": "{{ ROOT_URL }}",
    "sameAs": [
        {% include 'Schema/property.sameAs.tpl' %}
    ],
    "potentialAction": {
        "@type": "SearchAction",
        "target": "{{ ROOT_URL }}/article/search?keyword={search_term}",
        "query-input": "required name=search_term"
    }
}
</script>
