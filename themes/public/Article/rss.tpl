<?xml version="1.0" encoding="UTF-8" ?>
<rss version="2.0">
<channel>
  <title>{{ SETTING.s('global_website_name', 'Viet Solution') }} Feed</title>
  <link>{{ ROOT_URL }}</link>
  <description>{{ SETTING.s('global_website_description') }}</description>
  <language>vi</language>
  {% for article in articles %}
  <item>
    <title>{{ article.getTitle }}</title>
    <link>{{ BASE_URL }}{{ article.getItemSlug }}</link>
    <description>{{ article.getIntro }}</description>
    {% if FILE.hasFeatured(article) %}
    {% set image = FILE.getFeatured(article) %}
    <enclosure url="{{ image.getURL }}" length="{{ image.file.getSize }}" type="{{ image.file.type.getMimeType }}" />
    {% endif %}
  </item>
  {% endfor %}
</channel>
</rss>
