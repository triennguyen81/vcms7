<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "headline": "{{ article.getTitle }}",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ BASE_URL }}{{ article.getItemSlug }}"
  },
  "image": {
    "@type": "ImageObject",
    "url": "{{ FILE.getFeatured(article).getThumbURL(1200,600) }}",
    "height": 1200,
    "width": 600,
    "caption": "{{ article.getTitle }}"
},
"datePublished": "{{ article.getPublishedAt|date('c') }}",
  "dateModified": "{{ article.getUpdatedAt|date('c') }}",
  "author": {
    "@type": "Person",
    "name": "{% if article.author is not empty %}{{ article.author.getFirstName }} {{ article.author.getLastName }}{% else %}Tony Nguyen{% endif %}"
  },
   "publisher": {
    "@type": "Organization",
    "name": "{% lang global_website_name = 'Viet Solution' %}",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ PUBLIC_ASSETS_URL }}img/logo.png",
      "width": 600,
      "height": 60
    }
  },
  "description": "{{ article.getIntro }}"
}
</script>
