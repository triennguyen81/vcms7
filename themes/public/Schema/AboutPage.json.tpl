{
    "@context": "https://schema.org",
    "@type": "AboutPage",
    "name": "{{ TITLE }}",
    "headline": "{{ SETTING.s('about_headline', 'Dẫn đầu khác biệt') }}",
    "url": "{{ CANONICAL }}",
    "description": "{{ META_DESCRIPTION }}",
    "breadcrumb": {% include 'Schema/BreadcrumbList.json.tpl' %},
    "author": {% include 'Schema/Organization.json.tpl' %},
    "copyrightHolder": {% include 'Schema/Organization.json.tpl' %},
    "copyrightYear": "{{ SETTING.s('about_copyright_year', '2007') }}"
}
