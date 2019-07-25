{# Google Event #}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Event",
  "name": "{{ article.getTitle }}",
  "startDate": "{{ article.attribute('start-time').value|date('d/m/Y H:i') }}",
  "location": {
    "@type": "Place",
    "name": "{{ article.attribute('location').value }}",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "{{ article.attribute('location').value }}",
      "addressRegion": "Vietnam",
      "addressCountry": "VN"
    }
  },
  "image": [
    "{{ FILE.getFeatured(article).getThumbURL(730,400,2) }}"
   ],
  "description": "{{ article.getIntro|raw|replace({ '"':'' }) }}",
  "endDate": "{{ article.attribute('end-time').value|date('d/m/Y H:i') }}",
  "offers": {
    "@type": "Offer",
    "url": "{{ ROOT_URL }}{{ article.getItemSlug }}#register",
    "price": "0",
    "priceCurrency": "VND",
    "validFrom": "{{ article.getPublishedAt|date('d/m/Y') }}"
  },
  "performer": {
    "@type": "PerformingGroup",
    "name": "{{ SETTING.s('global_website_name', 'Viet Solution') }}",
    "legalName": "Quoc Anh I.E.C",
    "slogan": "Bạn đồng hành cùng du học sinh",
    "url": "{{ ROOT_URL }}",
    "logo": {
        "@type": "ImageObject",
        "name": "Quoc Anh I.E.C",
        "width": "87",
        "height": "86",
        "url": "{{ ROOT_URL }}{{ SETTING.s('global_logo') }}"
    },
    "foundingDate": "1998",
    "email": "info@quocanh.edu.vn",
    "contactPoint": [{
        "@type": "ContactPoint",
        "telephone": "+84-28-3925-0945",
        "email": "info@quocanh.edu.vn",
        "contactType": "Customer service"
    },{
        "@type": "ContactPoint",
        "telephone": "+84-28-3925-3980",
        "email": "info@quocanh.edu.vn",
        "contactType": "Customer service"
    }],
    "sameAs": [
        {% include 'Schema/property.sameAs.tpl' %}
    ]
  }
}
</script>
