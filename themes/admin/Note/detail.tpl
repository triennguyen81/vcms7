{% if note is empty %}{% include 'partials/messages.tpl' %}
{% else %}{{ note.getContent|raw }}{% endif %}