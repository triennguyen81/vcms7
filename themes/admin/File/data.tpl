<input id="file_data_object_type" type="hidden" value="{{ fileObjectType }}" />
<input id="file_data_item_id" type="hidden" value="{{ fileItemId }}" />
<input id="file_data_setting_group" type="hidden" value="{{ REQUEST.vs(0) }}" />
{% if listFiles|length < SETTING.s(REQUEST.vs(0) ~ '_image_limit', 1) %}
	<a class="btn btn-info" href="{{ REQUEST.r }}file/index/&call-from=form&type=image&limit={{ SETTING.s(REQUEST.vs(0) ~ '_image_limit', 1) }}" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}">
		<i class="fa fa-1x fa-file-photo-o"></i> {{ LANG.t(REQUEST.vs(0) ~ '_list', 'Danh sách file') }}
	</a>
{% endif %}
<div id="list_files">{% include 'File/list.tpl' %}</div>
