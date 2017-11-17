<h4>Thông tin liên hệ được gửi từ website <strong>{{ BASE_URL }}</strong></h4>

<div class="content">
	<p><em>{{ LANG.t(REQUEST.vs(0) ~ '_name', 'Họ tên') }}:</em> <strong>{{ contact.getName }}</strong></p>
	<p><em>Email:</em> <strong>{{ contact.getEmail }}</strong></p>
	{% if contact.getPhone is not empty %}
		<p><em>{{ LANG.t(REQUEST.vs(0) ~ '_phone', 'Số điện thoại') }}:</em> <strong>{{ contact.getPhone }}</strong></p>
	{% endif %}
	{% if SETTING.s(REQUEST.vs(0) ~ '_view_show_content', 1) %}
		<p><em>{{ LANG.t(REQUEST.vs(0) ~ '_text_content', 'Nội dung liên hệ') }}:</em> <strong>{{ contact.getContent|raw }}</strong></p>
	{% endif %}
	{% if SETTING.s(REQUEST.vs(0) ~ '_allow_select_attribute', 0) %}
        {% for attr in attributes %}
            <p><em>{{ attr.getPublicTitle }}:</em> <strong>{{ contact.attribute(attr.getKey) }}</strong></p>
        {% endfor %}
    {% endif %}
</div>
