<div class="form-group">
	{% if files|length < browserSetting.limit(1) %}
		<a href="#" data-callback="fileBrowserOpen" data-limit={{ browserSetting.limit(1) }} data-target="file-list-{{ browserSetting.object|lower }}-{{ browserSetting.group }}" class="vs-box file-btn-select btn btn-info" data-url="{{ BASE_URL }}file/browser&return=list&object={{ browserSetting.object }}&group={{ browserSetting.group }}&responsive{{ browserSetting.responsive }}&alternate={{ browserSetting.alternate }}" data-vbtype="iframe">
			<i class="fa fa-1x fa-file"></i> {{ LANG.t(browserSetting.object|lower ~ '_' ~ browserSetting.group ~ '_input_btn', 'Chọn ' ~ browserSetting.group) }}
		</a>
	{% endif %}
	<p class="help-block inline">
		- {% lang file_input_limit = 'Số file cho phép' %}: <small class="label label-info">{{ browserSetting.limit(1) }}</small>
	</p>
</div>
{% include 'partials/ajax.messagebox.tpl' %}
<div id="file-list-{{ browserSetting.object|lower }}-{{ browserSetting.group }}" class="list-files row">
	{% file browserSetting.object = browserSetting.objectId browserSetting = browserSetting  %}
</div>
