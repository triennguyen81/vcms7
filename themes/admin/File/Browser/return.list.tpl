{% set isReponsive = (browserSetting.limit(1) > 1) and browserSetting.responsive %}
{% set browserObject = browserSetting.object|lower %}

<div class="row">
{% for fid,fileData in listFileData %}
{% if isReponsive %}
	<div class="file-container col-lg-3 col-md-4 col-sm-6">
{% else %}
	<div class="file-container col-md-12">
{% endif %}
		<div class="thumbnail{{ fileData.featured == 1 or (fileData.featured is empty and browserSetting.limit(1) == 1) ? ' file_representative' }}">
			<input data-id="{{ fid }}" class="file-selected"{% if browserSetting.objectId is empty %} name="files[object][{{ browserObject }}][{{ browserSetting.group }}][{{ loop.index }}][file_id]"{% endif %} type="hidden" value="{{ fid }}" />
	        <div class="file_image">
				{#{% if fileData.getExtension in fileIcon|keys %}
							<a target="_blank" href="https://docs.google.com/viewer?url={{ROOT_URL}}{{fileData.getURL }}&embedded=true"><i class="fa fa-file-{{ fileIcon[fileData.getExtension] }}-o fa-5x" aria-hidden="true" ></i></a>
							{% else %}#}
								<a href="{{ fileData.file.getURL }}" data-toggle="lightbox" title="{% lang file_view_full_image = 'Xem đầy đủ' %}">
									<img src="{{ fileData.file.getURL }}" alt="{{ fileData.file.getName }}" class="thumbnail" />
								</a>
							{#{% endif %}#}
				<div class="file-featured">
					<input name="files[featured][{{ browserObject }}][{{ browserSetting.group }}]" type="radio" class="file-featured-check form-control minimal" {{ browserSetting.objectId is empty?'value='~fid:' data-id='~fid }} title="{% lang file_select_featured = 'Chọn file đại diện' %}"{{ fileData.featured == 1 or (fileData.featured is empty and browserSetting.limit(1) == 1) ? ' checked="checked"' }} data-object="{{ fileData.objectType }}" data-object-id="{{ fileData.objectId }}" data-group="{{ browserSetting.group }}" />
				</div>
				<div class="file-remove">
					<button class="file-btn-delete-data btn btn-danger btn-xs" title="{% lang file_delete_file = 'Xóa file' %}" data-id="{{ fileData.id }}" data-object="{{ fileData.objectType }}" data-object-id="{{ fileData.objectId }}" type="button">
						<i class="fa fa-close"></i>
					</button>
				</div>
			</div>
			{% if browserSetting.data(0) %}
			<div class="data">
				{% if browserSetting.title(0) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_title = 'Tiêu đề' %}</span>
				    <input name="files[object][{{ browserObject }}][{{ browserSetting.group }}][{{ loop.index }}][title]" type="text" class="form-control file_title" value="{{ fileData.title }}" data-file="{{ fileData.id }}" data-object="{{ fileData.objectType }}" data-object-id="{{ browserSetting.objectId }}" data-group="{{ browserSetting.group }}"/>
				</div>
				{% endif %}
				{% if browserSetting.description(0) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_description = 'Mô tả' %}</span>
				    <input name="files[object][{{ browserObject }}][{{ browserSetting.group }}][{{ loop.index }}][description]" type="text" class="form-control file_desc" value="{{ fileData.description }}" data-file="{{ fileData.id }}" data-object="{{ fileData.objectType }}" data-object-id="{{ browserSetting.objectId }}" data-group="{{ browserSetting.group }}"/>
				</div>
				{% endif %}
				{% if browserSetting.alt(0) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_alt = 'Nội dung thay thế' %}</span>
				    <input name="files[object][{{ browserObject }}][{{ browserSetting.group }}][{{ loop.index }}][alt]" type="text" class="form-control file_alt" value="{{ fileData.alt }}" data-file="{{ fileData.id }}" data-object="{{ fileData.objectType }}" data-object-id="{{ browserSetting.objectId }}" data-group="{{ browserSetting.group }}"/>
				</div>
				{% endif %}
				{% if browserSetting.url(0) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_url = 'Liên kết URL' %}</span>
				    <input name="files[object][{{ browserObject }}][{{ browserSetting.group }}][{{ loop.index }}][url]" type="text" class="form-control file_url" value="{{ fileData.url }}" data-file="{{ fileData.id }}" data-object="{{ fileData.objectType }}" data-object-id="{{ browserSetting.objectId }}" data-group="{{ browserSetting.group }}"/>
				</div>
				{% endif %}
				{% if browserSetting.order(0) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_order = 'Thứ tự' %}</span>
				    <input name="files[object][{{ browserObject }}][{{ browserSetting.group }}][{{ loop.index }}][order]" type="text" class="form-control file_order" value="{{ fileData.order }}" data-file="{{ fileData.id }}" data-object="{{ fileData.objectType }}" data-object-id="{{ browserSetting.objectId }}" data-group="{{ browserSetting.group }}"/>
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
</div>
{% if browserSetting.objectId is empty %}
{% include 'File/Input/container.js.tpl' %}
{% endif %}
