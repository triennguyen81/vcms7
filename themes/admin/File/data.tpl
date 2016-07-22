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
		{% lang file_data_limit = 'Số file cho phép:' %} <small class="label bg-red">{{ dataLimit }}</small>
	</p>
</div>
<div id="list_files_{{ fileObjectType }}" class="list_files">{% include 'File/list.tpl' %}</div>
