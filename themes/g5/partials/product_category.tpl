<ul>
{% for cateProducts in cateProducts %}
	<li><a href="{{ BASE_URL }}{{ cateProducts.getItemSlug }}">{{ cateProducts.getTitle }}</a></li>
{% endfor %}
</ul>