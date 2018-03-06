<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "Bắn Cá Đổi Thưởng",
    "alternateName": "Game Bắn Cá Đổi Thưởng",
    "url": "https://www.bancadoithuong.com/",
    "logo": "{{PUBLIC_ASSETS_URL}}img/logo.png",
    "sameAs": [
    "https://plus.google.com/+GameB%E1%BA%AFnc%C3%A1%C4%91%E1%BB%95ith%C6%B0%E1%BB%9Fng",
    "https://www.facebook.com/bancadoithuong"
    ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [{% for nav in BREADCRUMB %}
    {
        "@type": "ListItem",
        "position": {{ loop.index }},
        "item": {
          "@id": "{{ BASE_URL }}{{ nav.path }}",
          "name": "{{ nav.title }}"
        }
    }{{ not loop.last?',' }}{% endfor %}
]}
</script>
