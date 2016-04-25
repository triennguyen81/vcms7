{% set dataLimit = SETTING.s(REQUEST.vs(0) ~ '_' ~ fileType ~ '_limit', 1) %}
<div class="form-group">
	<input id="file_data_object_type" type="hidden" value="{{ fileObjectType }}" />
	<input id="file_data_item_id" type="hidden" value="{{ fileItemId }}" />
	<input id="file_data_setting_group" type="hidden" value="{{ REQUEST.vs(0) }}" />
	<input id="file_type" type="hidden" value="{{ fileType }}" />
	{% if listFiles|length < dataLimit %}
		<a class="btn btn-info" href="{{ REQUEST.r }}file/index/&call-from=form&type={{ fileType }}&limit={{ dataLimit }}" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}">
			<i class="fa fa-1x fa-file-photo-o"></i> {{ LANG.t(REQUEST.vs(0) ~ '_list_file_' ~ fileType, 'Danh sách file') }}
		</a>
	{% endif %}
	<p class="help-block">
		{% lang file_data_limit = 'Số file cho phép:' %} <small class="label bg-red">{{ dataLimit }}</small>
	</p>
</div>
<div id="list_files">{% include 'File/list.tpl' %}</div>
