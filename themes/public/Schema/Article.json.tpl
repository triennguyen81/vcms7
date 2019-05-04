{
  "@context": "https://schema.org",
  "@type": "Article",
  "@id": "{{ CANONICAL }}#main-content",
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
    "name": "{% if article.author is not empty %}{{ article.author.getFirstName }} {{ article.author.getLastName }}{% else %}Tony Nguyen{% endif %}"
  },
   "publisher": {% include 'Schema/Article.Organization.json.tpl' %},
  "description": "{{ article.getIntro }}"
}
