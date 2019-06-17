<script type="application/ld+json">
{
  "@context": "http://schema.org",
  "@type": "BlogPosting",
  "headline": "{{ article.getTitle }}",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ BASE_URL }}{{ article.getItemSlug }}"
  },
  "image": {
    "@type": "ImageObject",
    "url": "{{ FILE.getFeatured(article).getThumbURL(800,800) }}",
    "height": 800,
    "width": 800
},
"datePublished": "{{ article.getPublishedAt|date('c') }}",
  "dateModified": "{{ article.getUpdatedAt|date('c') }}",
  "author": {
    "@type": "Person",
    "name": "{{ article.author.getFirstName }} {{ article.author.getLastName }}"
  },
   "publisher": {
    "@type": "Organization",
    "name": "Du học Quốc Anh IEC",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ PUBLIC_ASSETS_URL }}img/logo_quocanh.png",
      "width": 186,
      "height": 60
    }
  },
  "description": "{{ article.getIntro }}"
}
</script>
{# Google Event #}
<script type="application/ld+json">
{
  "@context": "http://schema.org",
  "@type": "Event",
  "name": "{{article.getTitle}}",
  "startDate": "{{article.attribute('start-time').value|date('d/m/Y H:i') }}",
  "location": {
    "@type": "Place",
    "name": "{{article.attribute('location').value }}",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "{{article.attribute('location').value}}",
      "addressRegion": "Vietnam",
      "addressCountry": "VN"
    }
  },
  "image": [
    "{{FILE.getFeatured(article).getThumbURL(730,400,2)}}"
   ],
  "description": "{{ META_DESCRIPTION | raw}}",
  "endDate": "{{article.attribute('end-time').value|date('d/m/Y H:i') }}",
  "offers": {
    "@type": "Offer",
    "url": "{{article.attribute('register-url').value}}",
    "price": "0",
    "priceCurrency": "VND",
    "availability": "http://schema.org/InStock",
    "validFrom": "{{article.getPublishDate|date('d/m/Y')}}"
  },
  "performer": {
    "@type": "PerformingGroup",
    "name": "Quốc Anh I.E.C"
  }
}
</script>
