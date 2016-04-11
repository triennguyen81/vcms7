<a class="btn btn-info" href="{{ REQUEST.r }}file/index/image&call-from=form" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit file_list = 'Danh sách file' %}" title="{% lang noedit file_list = 'Danh sách file' %}">
	<i class="fa fa-1x fa-file-photo-o"></i> {% lang noedit file_list = 'Danh sách file' %}
</a>
{% if not objectType %}
	{% set objectType = REQUEST.vs(0) %}
{% endif %}
<div id="list_files">{% include 'File/list.tpl' %}</div>
