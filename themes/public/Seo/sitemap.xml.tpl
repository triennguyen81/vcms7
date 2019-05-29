<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
{% for item in items %}<url>
      {% if fileName == 'tag' %}<loc>{{ BASE_URL }}{{ PATH.getAlias('tag/detail/'~extend) }}/{{ item.getSlug }}</loc>
      {% elseif fileName != 'menu' %}<loc>{{ BASE_URL }}{{ item.getItemSlug }}</loc>
      {% else %}<loc>{{ item.getObjectType != 'CustomLink' or '://' not in item.getItemSlug?BASE_URL }}{{ item.getItemSlug }}</loc>{% endif %}
      <lastmod>{{ item.getUpdatedAt|date('Y-m-d') }}</lastmod>
      <changefreq>{% if setPriority %}{% if loop.first %}daily{% else %}weekly{% endif %}{% else %}monthly{% endif %}</changefreq>
      <priority>{% if setPriority %}{% if loop.first %}1{% else %}{{ (10-item.getLevel)/10 }}{% endif %}{% else %}{{ priority }}{% endif %}</priority>
</url>{% endfor %}
</urlset>
