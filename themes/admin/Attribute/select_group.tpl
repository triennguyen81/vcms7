{% extends 'layout.tpl' %}
{% block header %}
	{{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý ' ~ REQUEST.vs(0)) }}
{% endblock %}

{% block body %}
<div class="col-md-12">
	<div class="form-control">
		<select id="">
		{% for group in listAttributeGroups %}
			<option value="{{ group.getId }}">
				{{ group.getTitle }}
			</option>
		{% endfor %}
		</select>
	</div>
</div>
{% endblock body %}