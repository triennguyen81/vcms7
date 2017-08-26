{% if ALERT.hasError %}
<div class="alert alert-danger alert-dismissible">
	<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
	{% set groupError = ALERT.getError %}
	<h4><i class="icon fa fa-warning"></i>
		{% if groupError.title is empty %}{% lang error_header = "Có lỗi xảy ra" %}
		{% else %}{{ groupError.title }}{% endif %}
	</h4>
	{% for message in groupError.messages %}
	<p>{{ message|raw }}</p>
	{% endfor %}
</div>
{% endif %}
{% if ALERT.hasSuccess %}
<div class="alert alert-success alert-dismissible">
	<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
	{% set groupSuccess = ALERT.getSuccess %}
	{% if groupSuccess.title is not empty %}<h4><i class="icon fa fa-check"></i> {{ MESSAGETITLE }}!</h4>{% endif %}
	{% for message in groupError.messages %}
	<p>{{ message|raw }}</p>
	{% endfor %}
</div>
{% endif %}
{% if ALERT.hasInfo %}
<div class="alert alert-info alert-dismissible">
	<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
	{% set groupInfo = ALERT.getInfo %}
	{% if groupInfo.title is not empty %}<h4><i class="icon fa fa-info"></i> {{ MESSAGETITLE }}!</h4>{% endif %}
	{% for message in groupInfo.messages %}
	<p>{{ message|raw }}</p>
	{% endfor %}
</div>
{% endif %}
