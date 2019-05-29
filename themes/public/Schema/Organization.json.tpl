{
    "@type": "Organization",
    "name": "{{ SETTING.s('global_website_name', 'Viet Solution') }}",
    "legalName": "Viet Solution E-commerce Co., Ltd",
    "url": "{{ ROOT_URL }}",
    "logo": "{{ PUBLIC_ASSETS_URL }}img/logo.png",
    "foundingDate": "2014",
    "email": "tapdoantrananhlongan@gmail.com",
    "founder": {% include 'Schema/Person.json.tpl' %},
    "contactPoint": [{
        "@type": "ContactPoint",
        "telephone": "+84-888-289-678",
        "email": "tapdoantrananhlongan@gmail.com",
        "contactType": "Sales"
    }],
    "sameAs": [
        "https://www.facebook.com/tapdoantrananhgroupvn/",
        "https://twitter.com/Trananhgroup",
        "https://www.linkedin.com/company/tapdoantrananh"
    ]
}
