<h1>Thông tin liên hệ được gửi từ website <strong>{{ BASE_URL }}</strong></h1>

<div class="content">
	<p><em>Họ tên:</em> <strong>{{ contacts_name }}</strong></p>
	<p><em>Email:</em> <strong>{{ contacts_email }}</strong></p>
	{% if contacts_phone is not empty %}
		<p><em>Số điện thoại:</em> <strong>{{ contacts_phone }}</strong></p>
	{% endif %}
	<p><em>Nội dung liên hệ:</em> <strong>{{ contacts_content }}</strong></p>
</div>