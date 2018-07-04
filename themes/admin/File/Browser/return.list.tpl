{% set browserObject = browserSetting.object|lower %}

{% set canApprove = 0 %}
{% if ADMIN.hasPermission(browserObject ~ '/file/approve') %}
	{% set canApprove = 1 %}
{% endif %}

{% set isReponsive = (browserSetting.limit(1) > 1) and browserSetting.responsive %}

{% set fileIcon = {pdf:'pdf',doc:'word',docx:'word',xls:'excel',xlsx:'excel'} %}

{% for fid,fileData in listFileData %}
{% if isReponsive %}
	<div class="file-container col-lg-3 col-md-4 col-sm-6">
{% else %}
	<div class="file-container col-md-12">
{% endif %}
	{% if fileData.isApproved == 0 and browserSetting.show_approve(0) %}
		<div class="file-approving-container">
			<div class="file-approving-text">
				<h4 class="text-red">File chờ xét duyệt</h4>
				{% if canApprove %}
					<button type="button" data-id="{{ fid }}" class="file-btn-approve btn btn-info"><i class="fa fa-check-circle"></i> Duyệt</button>
				{% endif %}
			</div>
		</div>
	{% endif %}
		<div class="thumbnail{{ fileData.featured == 1 or (fileData.featured is empty and browserSetting.limit(1) == 1) ? ' featured' }}{{ fileData.isApproved or not browserSetting.show_approve(0) ? '' : ' file-not-approved' }}">
			<input data-file-id="{{ fileData.file.getId }}" class="file-selected"{% if browserSetting.objectId is empty %} name="files[object][{{ browserObject }}][{{ browserSetting.group }}][{{ fileData.file.getId }}][file_id]" value="{{ fileData.file.getId }}"{% endif %} type="hidden" />
	        <div class="file_image">
				{% if fileData.file.getExtension in fileIcon|keys %}
					<div class="media">
						<div class="media-left">
							<a target="_blank" href="{{ fileData.getURL }}"><i class="fa fa-file-{{ fileIcon[fileData.file.getExtension] }}-o fa-5x" aria-hidden="true" ></i></a>
						</div>
						<div class="media-body text-left">
							<a target="_blank" href="{{ fileData.getURL }}">{{ fileData.file.getFileName }}</a>
						</div>
					</div>
				{% else %}
					<a href="{{ fileData.file.getURL }}" data-toggle="lightbox" title="{% lang file_view_full_image = 'Xem đầy đủ' %}">
						<img src="{{ fileData.file.getURL }}" alt="{{ fileData.file.getName }}" class="thumbnail" />
					</a>
				{% endif %}
				<div class="file-featured">
					<input name="files[featured][{{ browserObject }}][{{ browserSetting.group }}]" type="radio" class="file-featured-check form-control minimal" title="{% lang file_select_featured = 'Chọn file đại diện' %}"{{ fileData.featured == 1 or (fileData.featured is empty and browserSetting.limit(1) == 1) ? ' checked="checked"' }} {% if browserSetting.objectId is empty %}value="{{ fileData.file.getId }}"{% else %} data-file-id="{{ fileData.file.getId }}" data-object="{{ fileData.objectType }}" data-object-id="{{ fileData.objectId }}" data-group="{{ browserSetting.group }}"{% endif %} />
				</div>
				<div class="file-remove">
					<button class="file-data-btn-delete btn btn-danger btn-xs" title="{% lang file_delete_file = 'Xóa file' %}" data-id="{{ fileData.id }}" type="button">
						<i class="fa fa-close"></i>
					</button>
				</div>
				<div class="file-toolbar-container">
					{% if fileData.visible %}<i data-id="{{ fid }}" class="file-visible fa fa-eye"></i>{% else %}<i data-id="{{ fid }}" class="file-visible fa fa-eye-slash"></i>{% endif %}
				</div>
			</div>
			{% if browserSetting.data(0) %}
				<div class="data">
					{% if browserSetting.title(0) %}
					<div class="input-group">
					    <span class="input-group-addon">{% lang global_title = 'Tiêu đề' %}</span>
					    <input{% if browserSetting.objectId is empty %} name="files[object][{{ browserObject }}][{{ browserSetting.group }}][{{ fileData.file.getId }}][title]"{% else %} data-id="{{ fileData.id }}" data-field="title"{% endif %} type="text" class="file-data-field form-control" value="{{ fileData.title }}" />
					</div>
					{% endif %}
					{% if browserSetting.description(0) %}
					<div class="input-group">
					    <span class="input-group-addon">{% lang global_description = 'Mô tả' %}</span>
					    <input{% if browserSetting.objectId is empty %} name="files[object][{{ browserObject }}][{{ browserSetting.group }}][{{ fileData.file.getId }}][description]"{% else %} data-id="{{ fileData.id }}" data-field="description"{% endif %} type="text" class="file-data-field form-control" value="{{ fileData.description }}" />
					</div>
					{% endif %}
					{% if browserSetting.alt(0) %}
					<div class="input-group">
					    <span class="input-group-addon">{% lang global_alt = 'Nội dung thay thế' %}</span>
					    <input{% if browserSetting.objectId is empty %} name="files[object][{{ browserObject }}][{{ browserSetting.group }}][{{ fileData.file.getId }}][alt]"{% else %} data-id="{{ fileData.id }}" data-field="alt"{% endif %} type="text" class="file-data-field form-control" value="{{ fileData.alt }}" />
					</div>
					{% endif %}
					{% if browserSetting.url(0) %}
					<div class="input-group">
					    <span class="input-group-addon">{% lang global_url = 'Liên kết URL' %}</span>
					    <input{% if browserSetting.objectId is empty %} name="files[object][{{ browserObject }}][{{ browserSetting.group }}][{{ fileData.file.getId }}][link]"{% else %} data-id="{{ fileData.id }}" data-field="link"{% endif %} type="text" class="file-data-field form-control" value="{{ fileData.link }}" />
					</div>
					{% endif %}
					{% if browserSetting.order(0) %}
					<div class="input-group">
					    <span class="input-group-addon">{% lang global_order = 'Thứ tự' %}</span>
					    <input{% if browserSetting.objectId is empty %} name="files[object][{{ browserObject }}][{{ browserSetting.group }}][{{ fileData.file.getId }}][order]"{% else %} data-id="{{ fileData.id }}" data-field="order"{% endif %} type="text" class="file-data-field form-control" value="{{ fileData.order }}" />
					</div>
					{% endif %}
				</div>
			{% endif %}
		</div><!-- .thumbnail -->
	</div><!-- .file-container -->
{% if isReponsive %}
	{{ loop.index % 4 ? '' : '<div class="clearfix visible-lg"></div>' }}
	{{ loop.index % 3 ? '' : '<div class="clearfix visible-md"></div>' }}
	{{ loop.index % 2 ? '' : '<div class="clearfix visible-sm"></div>' }}
{% endif %}
{% endfor %}
{% if isReload %}
<script type="text/javascript">
$vsAdmin.initCheck();
</script>
{% endif %}
