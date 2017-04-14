{% if ERRORS %}
<div class="alert alert-danger alert-dismissible">
	<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
	<h4><i class="icon fa fa-warning"></i> {% lang error_header = "Có lỗi xảy ra" %}</h4>
	{% for error in ERRORS %}
	<p>{{ error | raw }}</p>
	{% endfor %}
</div>
{% endif %}
{% if MESSAGE %}
<div class="alert alert-success alert-dismissible">
	<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
	{% if MESSAGETITLE %}<h4><i class="icon fa fa-check"></i> {{ MESSAGETITLE }}!</h4>{% endif %}
	<p>{{ STRING.htmlDecode(MESSAGE)|raw }}</p>
</div>
{% endif %}
