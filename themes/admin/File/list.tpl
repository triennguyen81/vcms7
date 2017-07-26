{% set dataLimit = SETTING.s(fileSettingGroup ~ '_file_' ~ fileType ~ '_limit', 1) %}
{% set fileIcon = {pdf:'pdf',doc:'word',docx:'word',xls:'excel',xlsx:'excel'} %}
{{ (dataLimit > 1) and showFileResponsive ? '<div class="row">' }}
{% for fid,file in listFiles %}
	{% if (dataLimit > 1) and showFileResponsive %}
	<div class="col-lg-4 col-md-3 col-sm-6">
	{% endif %}
		<div class="thumbnail{{ file.getData('representative') == 2 or (file.getData('representative') is empty and dataLimit == 1) ? ' file_representative' }}">
	        <div class="file_image">
				{% if file.getExtension in fileIcon|keys %}
							<a target="_blank" href="https://docs.google.com/viewer?url={{ROOT_URL}}{{file.getUrl}}&embedded=true"><i class="fa fa-file-{{ fileIcon[file.getExtension] }}-o fa-5x" aria-hidden="true" ></i></a>
							{% else %}
								<a href="{{ file.getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ file.getFileName }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_view_image', 'Xem hình đầy đủ') }}">
									<img src="{{ file.getImageThumbUrl(100, 90) }}" alt="{{ file.getName }}" class="thumbnail" />
								</a>
							{% endif %}
				<div class="representative">
					<input name="file_{{ fileObjectType }}_representative" class="rdo_representative" type="radio" class="form-control" value="{{ file.getId }}" title="{% lang file_select_representative = 'Chọn file đại diện' %}"{{ file.getData('representative') == 2 or (file.getData('representative') is empty and dataLimit == 1) ? ' checked="checked"' }} data-object="{{ fileObjectType }}" data-item="{{ fileItemId }}" data-ajax="{{ file.getData('item_id') }}"/>
					<input name="hd_file_{{ fileObjectType }}_ids[]" type="hidden" value="{{ fid }}" />
				</div>
				<div class="remove_data">
					<button class="btn btn-danger btn-sm delete_file_data" title="{% lang file_delete_file = 'Xóa file' %}" data-file="{{ file.getId }}" data-object="{{ fileObjectType }}" data-item="{{ fileItemId }}" type="button">
						<i class="fa fa-close"></i>
					</button>
				</div>
			</div>
			{% if (SETTING.s(fileSettingGroup ~ '_file_' ~ fileType ~ '_data' , '1')) %}
			<div class="data">
				{% if (SETTING.s(fileSettingGroup ~ '_file_' ~ fileType ~ '_title', '1')) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_title = 'Tiêu đề' %}</span>
				    <input name="file_{{ fileObjectType }}_title_{{ fid }}" type="text" class="form-control{{ file.getData('item_id') ? ' file_title' }}" value="{{ file.getData('title') }}" data-file="{{ file.getId }}" data-object="{{ fileObjectType }}" data-item="{{ fileItemId }}"/>
				</div>
				{% endif %}
				{% if (SETTING.s(fileSettingGroup ~ '_file_' ~ fileType ~ '_description', '1')) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_description = 'Mô tả' %}</span>
				    <input name="file_{{ fileObjectType }}_desc_{{ fid }}" type="text" class="form-control{{ file.getData('item_id') ? ' file_desc' }}" value="{{ file.getData('description') }}" data-file="{{ file.getId }}" data-object="{{ fileObjectType }}" data-item="{{ fileItemId }}"/>
				</div>
				{% endif %}
				{% if (SETTING.s(fileSettingGroup ~ '_file_' ~ fileType ~ '_alt', '1')) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_alt = 'Nội dung thay thế' %}</span>
				    <input name="file_{{ fileObjectType }}_alt_{{ fid }}" type="text" class="form-control{{ file.getData('item_id') ? ' file_alt' }}" value="{{ file.getData('alt') }}" data-file="{{ file.getId }}" data-object="{{ fileObjectType }}" data-item="{{ fileItemId }}"/>
				</div>
				{% endif %}
				{% if (SETTING.s(fileSettingGroup ~ '_file_' ~ fileType ~ '_url', '1')) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_url = 'Liên kết URL' %}</span>
				    <input name="file_{{ fileObjectType }}_url_{{ fid }}" type="text" class="form-control{{ file.getData('item_id') ? ' file_url' }}" value="{{ file.getData('url') }}" data-file="{{ file.getId }}" data-object="{{ fileObjectType }}" data-item="{{ fileItemId }}"/>
				</div>
				{% endif %}
				{% if (SETTING.s(fileSettingGroup ~ '_file_' ~ fileType ~ '_order', '1')) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_order = 'Thứ tự' %}</span>
				    <input name="file_{{ fileObjectType }}_order_{{ fid }}" type="text" class="form-control{{ file.getData('item_id') ? ' file_order' }}" value="{{ file.getData('order') }}" data-file="{{ file.getId }}" data-object="{{ fileObjectType }}" data-item="{{ fileItemId }}"/>
				</div>
				{% endif %}
			</div>
			{% endif %}
		</div>
	{% if dataLimit > 1 and showFileResponsive %}
	</div><!-- .col-lg-2 -->
	{{ loop.index % 3 ? '' : '<div class="clearfix visible-lg-block"></div>' }}
	{{ loop.index % 4 ? '' : '<div class="clearfix visible-md-block"></div>' }}
	{{ loop.index % 2 ? '' : '<div class="clearfix visible-sm-block"></div>' }}
	{% endif %}
{% endfor %}
{{ (dataLimit > 1) and showFileResponsive ? '</div><!-- .row -->' }}