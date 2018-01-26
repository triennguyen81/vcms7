{% for item in list %}
	<span class="label label-primary">{{ item.getEmail }}<button type="button" class="close" aria-hidden="true" data-id="{{ item.getId }}">×</button></span>&nbsp;
{% endfor %}