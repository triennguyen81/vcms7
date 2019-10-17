{
  "@context":"https://schema.org",
  "@type":"ItemList",
  "itemListElement":[
      {% for listItem in listItems %}
      {
      "@type":"ListItem",
      "position":{{ loop.index }},
      "name": "{{ listItem.getTitle }}",
      "url":"{{ ROOT_URL }}{{ listItem.getItemSlug }}",
      "image": "{{ FILE.getFeatured(listItem).getThumbURL(332,190,1) }}",
      "description": "{{ (listItem.getIntro|raw)|striptags }}"
      }{% if not loop.last %},{% endif %}
      {% endfor %}
  ]
}
