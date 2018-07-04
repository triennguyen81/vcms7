{% if browserSetting.alternate is not empty %}
{% set settingKey = browserSetting.alternate ~ '_' ~ browserSetting.object|lower ~ (browserSetting.key ? '_' ~ browserSetting.key) ~ '_' ~ browserSetting.group %}
{% else %}
{% set settingKey = browserSetting.object|lower ~ (browserSetting.key ? '_' ~ browserSetting.key) ~ '_' ~ browserSetting.group %}
{% endif %}
<div class="form-group">
	{% if files|length < browserSetting.limit(1) %}
		<a href="#" data-callback="fileBrowserOpen" data-limit={{ browserSetting.limit(1) }} data-target="file-list-{{ browserSetting.object|lower }}-{{ browserSetting.group }}" class="vs-box file-btn-select btn btn-info" data-url="{{ BASE_URL }}file/browser&return=list&object={{ browserSetting.object }}&group={{ browserSetting.group }}&responsive={{ browserSetting.responsive }}&alternate={{ browserSetting.alternate }}" data-vbtype="iframe">
			<i class="fa fa-1x fa-file"></i> {{ LANG.t(browserSetting.object|lower ~ '_' ~ browserSetting.group ~ '_input_btn', 'Chọn ' ~ browserSetting.group) }}
		</a>
	{% endif %}
	<p class="help-block inline">
		- {% lang file_input_limit = 'Số file cho phép' %}: <small class="label label-info">{{ browserSetting.limit(1) }}</small>
	</p>

	{% if SETTING.s(settingKey ~ '_show_extension_allow', 0) %}
		<p class="help-block">
			{% lang file_data_extension_allow = 'Định dạng file cho phép:' %} <small class="label label-info">{{ SETTING.s(settingKey ~ '_extension_allow','jpg,jpeg,png,gif') }}</small>
		</p>
	{% endif %}
	{% if SETTING.s(settingKey ~ '_show_dimension', 0) %}
		<p class="help-block">
			{% lang file_data_dimension = 'Kích thước tiêu biểu:' %} <small class="label label-info">{{ SETTING.s(settingKey ~ '_dimension', '100x100') }}</small>
		</p>
	{% endif %}
</div>
{% include 'partials/ajax.messagebox.tpl' %}
<div id="file-list-{{ browserSetting.object|lower }}-{{ browserSetting.group }}" class="list-files row">
	{% file browserSetting.object = browserSetting.objectId browserSetting = browserSetting  %}
</div>
