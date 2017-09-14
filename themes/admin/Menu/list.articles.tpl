<ul class="check-list">
{% for row in articles %}
<li><input value="{{ row.getId }}" name="chkIdArt[]" type="checkbox" class="chkArticle minimal" /> {{ row.getTitle }}</li>
{% endfor %}
</ul>
