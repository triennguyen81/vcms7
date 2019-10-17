{
    "@type": "Organization",
    "name": "{{ SETTING.s('global_website_name', 'Viet Solution') }}",
    "legalName": "{{ SETTING.s('organization_legal_name', 'Viet Solution E-commerce Co., Ltd') }}",
    "url": "{{ ROOT_URL }}",
    "logo": "{{ ROOT_URL }}{{ SETTING.s('global_header_logo', '') }}",
    "foundingDate": "{{ SETTING.s('organization_founding_date', '2019') }}",
    "email": "{{ SETTING.s('organization_email', 'tinthitruongmiennam@gmail.com') }}",
    "founder": {% include 'Schema/include/Person.json.tpl' %},
    "contactPoint": [{
        "@type": "ContactPoint",
        "telephone": "+84-3754-5839",
        "email": "in7@hcm.fpt.vn",
        "contactType": "Sales"
    }],
    "sameAs": [
        {% for url in SETTING.s('organization_social_urls')|split('\n') %}{{ ('"' ~ url ~ '"')|raw }}{{ not loop.last?',' }}{% endfor %}
    ]
}
