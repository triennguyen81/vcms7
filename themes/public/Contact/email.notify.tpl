<h4>{{ LANG.t(REQUEST.vs(0) ~ '_email_notify_header', 'Thông tin đăng ký mua web nhấp nhấp gửi từ website') }} <strong>{{ BASE_URL }}</strong></h4>

<div class="content">
	<p><em>{{ LANG.t(REQUEST.vs(0) ~ '_email_notify_name', 'Họ tên') }}:</em> <strong>{{ contact.getName }}</strong></p>
	<p><em>Email:</em> <strong>{{ contact.getEmail }}</strong></p>
	{% if contact.getPhone is not empty %}
		<p><em>{{ LANG.t(REQUEST.vs(0) ~ '_email_notify_phone', 'Số điện thoại') }}:</em> <strong>{{ contact.getPhone }}</strong></p>
	{% endif %}
	{% if SETTING.s(REQUEST.vs(0) ~ '_email_notify_show_content', 1) %}
		<p><em>{{ LANG.t(REQUEST.vs(0) ~ '_email_notify_content', 'Nội dung liên hệ') }}:</em> <strong>{{ contact.getContent|raw }}</strong></p>
	{% endif %}
	{% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 0) %}
        {% for attr in attributes %}
            <p><em>{{ attr.getPublicTitle }}:</em> <strong>{{ contact.attribute(attr.getKey) }}</strong></p>
        {% endfor %}
    {% endif %}
</div>
