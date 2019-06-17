{% if status %}
	<div class="alert alert-success alert-dismissible">
		<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
		<h4><i class="icon fa fa-check"></i> {% lang email_send_success = 'Gửi email thành công' %}!</h4>
		{% if message is not empty %}
			<p>{{ message }}</p>
		{% endif %}
	</div>
{% else %}
	<div class="alert alert-danger alert-dismissible">
		<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
		<h4><i class="icon fa fa-warning"></i> {% lang error_header = 'Có lỗi xảy ra' %}</h4>
		{% for msg in message %}
			<p>{{ msg|raw }}</p>
		{% endfor %}
	</div>
{% endif %}
