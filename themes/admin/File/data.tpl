{% set dataLimit = SETTING.s(fileSettingGroup ~ '_file_' ~ fileType ~ '_limit', 1) %}
<div class="form-group">
	{% if listFiles|length < dataLimit %}
		<a class="btn btn-info" href="{{ REQUEST.r }}file/index/&call-from=form&type={{ fileType }}&object={{ fileObjectType }}&item={{ fileItemId }}&setting={{ fileSettingGroup }}&limit={{ dataLimit }}&responsive={{ showFileResponsive }}" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}">
			<i class="fa fa-1x fa-file"></i> {{ LANG.t(fileSettingGroup ~ '_list_file_' ~ fileType, 'Danh sách file') }}
		</a>
	{% else %}
		<label>{{ LANG.t(fileSettingGroup ~ '_list_file_' ~ fileType, 'Danh sách file') }}</label>
	{% endif %}
	<p class="help-block">
		{% lang file_data_limit = 'Số file cho phép:' %} <small class="label label-info">{{ dataLimit }}</small>
	</p>
	{% if SETTING.s(fileSettingGroup ~ '_file_' ~ fileType ~  '_show_extension_allow', 1) %}
		<p class="help-block">
			{% lang file_data_extension_allow = 'Định dạng file cho phép:' %} <small class="label label-info">{{ SETTING.s('file_' ~ fileType ~ '_extension_allow') }}</small>
		</p>
	{% endif %}
	{% if SETTING.s(fileSettingGroup ~ '_file_' ~ fileType ~  '_show_dimension', 1) %}
		<p class="help-block">
			{% lang file_data_dimension = 'Kích thước tiêu biểu:' %} <small class="label label-info">{{ SETTING.s(fileSettingGroup ~ '_' ~ (fileSettingDimension ?: 'default') ~ '_file_' ~ fileType ~ '_dimension', '100x100') }}</small>
		</p>
	{% endif %}
		{% if SETTING.s(fileSettingGroup ~ '_file_' ~ fileType ~  '_file_size', 1) %}
		<p class="help-block">
			{% lang file_data_file_size = 'Dung lượng File Cho Phép:' %} <small class="label label-info">{{ SETTING.s(fileSettingGroup ~ '_' ~ (fileSettingDimension ?: 'default') ~ '_file_' ~ fileType ~ '_file_size', '2M') }}</small>
		</p>
	{% endif %}
</div>
<div id="list_files_{{ fileObjectType }}" class="list_files">{% include 'File/list.tpl' %}</div>
