<ul>
{% for cateProducts in cateProducts %}
	<li>
		<a href="{{ BASE_URL ~ cateProducts.getItemSlug }}" title="{{ cateProducts.getTitle }}">
			{{ cateProducts.getTitle }}
		</a>
	</li>
{% endfor %}
</ul>