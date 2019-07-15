{
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "{{ SETTING.s('global_website_name', 'Viet Solution') }}",
    "legalName": "{% lang global_legal_name  = 'Công ty TNHH Thương mại Sapa' %}",
    "slogan": "{% lang global_slogan = 'Đẹp bếp nhà - Sang bàn ăn' %}",
    "address": {% include 'property.address.json.tpl' %},
    "url": "{{ ROOT_URL }}",
    "logo": "{{ ROOT_URL }}{{ SETTING.s('global_image_logo_header')|trim('./') }}",
    "foundingDate": "1997",
    "email": "sapakitchen@sapa.com.vn",
    "contactPoint": [
        {% include 'Schema/property.contactPoint.tpl' %}
    ],
    "sameAs": [
        {% include 'Schema/property.sameAs.json.tpl' %}
    ]
}
