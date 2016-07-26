{% extends 'layout.tpl' %}
{% block header %}
	{{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý ' ~ REQUEST.vs(0)) }}
{% endblock %}

{% block body %}
<div class="col-md-12">
	<form method="post">
		<div class="box box-info">
	        <div class="box-body">
				<div class="form-group">
					<select name="attribute_group" class="form-control">
					{% for group in listAttributeGroups %}
						<option value="{{ group.getId }}">
							{{ group.getTitle }}
						</option>
					{% endfor %}
					</select>
				</div>
				<div class="form-group">
					<button class="btn btn-primary" type="submit">{% lang global_select = 'Chọn' %}</button>
				</div>
			</div>
		</div>
	</form>
</div>
{% endblock body %}