{
    "@context": "https://schema.org",
    "@type": "AboutPage",
    "name": "{{ TITLE }}",
    "headline": "Viet Solution - Dẫn đầu khác biệt",
    "url": "{{ CANONICAL }}",
    "description": "{{ META_DESCRIPTION }}",
    "breadcrumb": {% include 'Schema/BreadcrumbList.json.tpl' %},
    "author": {% include 'Schema/Organization.json.tpl' %},
    "copyrightHolder": {% include 'Schema/Organization.json.tpl' %},
    "copyrightYear": "2007"
}
