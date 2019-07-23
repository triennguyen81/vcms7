{
    "@type": "Organization",
    "name": "{{ SETTING.s('global_website_name', 'Viet Solution') }}",
    "url": "{{ ROOT_URL }}",
    "logo": {
        "@type": "ImageObject",
        "name": "{{ SETTING.s('global_website_name', 'Viet Solution') }}",
        "width": "265",
        "height": "90",
        "url": "{{ ROOT_URL }}{{ SETTING.s('global_header_logo', '') }}"
    },
    "foundingDate": "{{ SETTING.s('organization_founding_date', '2019') }}",
    "email": "{{ SETTING.s('organization_email', 'tinthitruongmiennam@gmail.com') }}",
    "founder": {% include 'Schema/include/Person.json.tpl' %},
    "sameAs": [
        {% for url in SETTING.s('organization_social_urls')|split('\n') %}{{ ('"' ~ url ~ '"')|raw }}{{ not loop.last?',' }}{% endfor %}
    ]
}
