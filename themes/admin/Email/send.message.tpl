{% if status %}
<div class="alert alert-success alert-dismissible">
	<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
	<h4><i class="icon fa fa-check"></i> {% lang email_send_success = "Gửi email thành công" %}!</h4>
	<p>{% lang email_send_success_message = "Bạn có thể tiếp tục gửi mail bằng cách nhập vào thông tin khác bên dưới và bấm gửi" %}.</p>
</div>
{% else %}
<div class="alert alert-danger alert-dismissible">
	<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
	<h4><i class="icon fa fa-warning"></i> {% lang error_header = "Có lỗi xảy ra" %}</h4>
	{% for message in messages %}
	<p>{{ message|raw }}</p>
	{% endfor %}
</div>
{% endif %}
