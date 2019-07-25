{% set offWebPageContext = true %}
{
    "@context": "https://schema.org",
    "@type": "ContactPage",
    "@id": "{{ CANONICAL }}",
    "name": "{{ TITLE }}",
    "headline": "{% lang global_headline = 'Bạn đồng hành cùng du học sinh' %}",
    "url": "{{ CANONICAL }}",
    "description": "{{ META_DESCRIPTION }}",
    "breadcrumb": {% include 'Schema/BreadcrumbList.json.tpl' %},
    "author": {% include 'Schema/include.Organization.json.tpl' %},
    "copyrightHolder": {% include 'Schema/include.Organization.json.tpl' %},
    "copyrightYear": "1998",
    "mainEntityOfPage": {% include 'Schema/WebPage.json.tpl' %},
    "relatedLink": "{{ ROOT_URL }}{{ PATH.getAlias('abouts',1) }}"
}
