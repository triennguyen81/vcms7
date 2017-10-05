{% for alertGroup in ALERT.groups(true) %}
	{% if alertGroup.label is not empty %}
		<div class="alert alert-{{ alertGroup.label == 'error' ? 'danger' : alertGroup.label }} alert-dismissible">
		    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
		    {% if alertGroup.title is not empty %}
		    	<h4 style="margin-bottom: 5px !important"><i class="icon fa fa-{{ alertGroup.icon }}"></i> {{ alertGroup.title }}</h4>
		    {% endif %}
		    {% for message in alertGroup.messages %}
				<p>{% if alertGroup.title is empty %}<i class="icon fa fa-{{ alertGroup.icon }}"></i> {% endif %}{{ message|raw }}</p>
			{% endfor %}
		</div>
	{% endif %}
{% endfor %}