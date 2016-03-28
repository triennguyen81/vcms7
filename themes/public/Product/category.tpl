{% for key, row in products %}
	<p>
    <a href="{{ BASE_URL }}{{ row.getItemSlug }}">
	    {{ row.getTitle }}
	</a>
	</p>
{% endfor %}