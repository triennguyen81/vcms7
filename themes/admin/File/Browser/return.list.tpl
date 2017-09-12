{% set isReponsive = (browserSetting.limit(1) > 1) and browserSetting.responsive %}
{% set browserObject = browserSetting.object|lower %}
<div class="row">
{% for fid,fileData in listFileData %}
	{% if isReponsive %}<div class="file-container col-lg-3 col-md-4 col-sm-6">
	{% else %}<div class="file-container col-md-12">{% endif %}
		<div class="thumbnail{{ fileData.featured == 1 or (fileData.featured is empty and browserSetting.limit(1) == 1) ? ' file_representative' }}">
			<input data-id="{{ fid }}" class="file-selected"{% if browserSetting.objectId is empty %} name="files[object][{{ browserObject }}][][file_id]"{% endif %} type="hidden" value="{{ fid }}" />
	        <div class="file_image">
				{#{% if fileData.getExtension in fileIcon|keys %}
							<a target="_blank" href="https://docs.google.com/viewer?url={{ROOT_URL}}{{fileData.getURL }}&embedded=true"><i class="fa fa-file-{{ fileIcon[fileData.getExtension] }}-o fa-5x" aria-hidden="true" ></i></a>
							{% else %}#}
								<a href="{{ fileData.getImageUrl }}" data-toggle="lightbox" title="{% lang file_view_full_image = 'Xem đầy đủ' %}">
									<img src="{{ fileData.file.getURL }}" alt="{{ fileData.file.getName }}" class="thumbnail" />
								</a>
							{#{% endif %}#}
				<div class="file-featured">
					<input name="files[featured][{{ browserObject }}]" type="radio" class="file-featured-check form-control minimal" {{ browserSetting.objectId is empty?'value='~fid:' data-id='~fid }} title="{% lang file_select_featured = 'Chọn file đại diện' %}"{{ fileData.featured == 1 or (fileData.featured is empty and browserSetting.limit(1) == 1) ? ' checked="checked"' }} data-object="{{ fileData.objectType }}" data-object-id="{{ fileData.objectId }}" />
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
				    <input name="file_{{ fileObjectType }}_title_{{ fid }}" type="text" class="form-control{{ fileData.getData('item_id') ? ' file_title' }}" value="{{ fileData.getData('title') }}" data-file="{{ fileData.getId }}" data-object="{{ fileObjectType }}" data-item="{{ fileItemId }}"/>
				</div>
				{% endif %}
				{% if browserSetting.description(0) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_description = 'Mô tả' %}</span>
				    <input name="file_{{ fileObjectType }}_desc_{{ fid }}" type="text" class="form-control{{ fileData.getData('item_id') ? ' file_desc' }}" value="{{ fileData.getData('description') }}" data-file="{{ fileData.getId }}" data-object="{{ fileObjectType }}" data-item="{{ fileItemId }}"/>
				</div>
				{% endif %}
				{% if browserSetting.alt(0) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_alt = 'Nội dung thay thế' %}</span>
				    <input name="file_{{ fileObjectType }}_alt_{{ fid }}" type="text" class="form-control{{ fileData.getData('item_id') ? ' file_alt' }}" value="{{ fileData.getData('alt') }}" data-file="{{ fileData.getId }}" data-object="{{ fileObjectType }}" data-item="{{ fileItemId }}"/>
				</div>
				{% endif %}
				{% if browserSetting.url(0) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_url = 'Liên kết URL' %}</span>
				    <input name="file_{{ fileObjectType }}_url_{{ fid }}" type="text" class="form-control{{ fileData.getData('item_id') ? ' file_url' }}" value="{{ fileData.getData('url') }}" data-file="{{ fileData.getId }}" data-object="{{ fileObjectType }}" data-item="{{ fileItemId }}"/>
				</div>
				{% endif %}
				{% if browserSetting.order(0) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_order = 'Thứ tự' %}</span>
				    <input name="file_{{ fileObjectType }}_order_{{ fid }}" type="text" class="form-control{{ fileData.getData('item_id') ? ' file_order' }}" value="{{ fileData.getData('order') }}" data-file="{{ fileData.getId }}" data-object="{{ fileObjectType }}" data-item="{{ fileItemId }}"/>
				</div>
				{% endif %}
			</div>
			{% endif %}
		</div>
	</div><!-- .col-lg-2 -->
{% endfor %}
</div>
{% if browserSetting.objectId is empty %}
{% include 'File/Input/container.js.tpl' %}
{% endif %}
