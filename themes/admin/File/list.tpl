<div class="row">
{% for fid,file in listFiles %}
	<div class="col-lg-4 col-md-6 col-sm-6">
		<div class="thumbnail{{ file.getData('representative') == 2 ? ' file_representative' }}">
	        <div class="file_image">
				{% if file.getImageUrl %}
					<a href="{{ file.getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ file.getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
						<img src="{{ file.getImageUrl }}" class="img-responsive" alt="{{ file.getName }}" />
					</a>
				{% else %}
					<i class="fa fa-5x {{ listFileTypes[file.getExtension].getIcon }}"></i>
				{% endif %}
				<div class="representative">
					<input name="file_representative" class="rdo_representative" type="radio" class="form-control" value="{{ file.getId }}" title="{% lang file_select_representative = 'Chọn file đại diện' %}"{{ file.getData('representative') == 2 ? ' checked="checked"' }} data-ajax="{{ file.getData('item_id') }}"/>
					<input name="hd_file_ids[]" type="hidden" value="{{ fid }}" />
				</div>
				<div class="remove_data">
					<button class="btn btn-danger btn-sm delete_file_data" title="{% lang file_delete_file = 'Xóa file' %}" idata="{{ file.getId }}" data-ajax="{{ file.getData('item_id') }}" type="button">
						<i class="fa fa-close"></i>
					</button>
				</div>
			</div>
			{% if (SETTING.s(settingGroup ~ '_file_data', '1')) %}
			<div class="data">
				{% if (SETTING.s(settingGroup ~ '_file_data_title', '1')) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_title = 'Tiêu đề' %}</span>
				    <input name="file_title_{{ fid }}" type="text" class="form-control{{ file.getData('item_id') ? ' file_title' }}" value="{{ file.getData('title') }}" idata="{{ file.getId }}" />
				</div>
				{% endif %}
				{% if (SETTING.s(settingGroup ~ '_file_data_description', '1')) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_description = 'Mô tả' %}</span>
				    <input name="file_desc_{{ fid }}" type="text" class="form-control{{ file.getData('item_id') ? ' file_desc' }}" value="{{ file.getData('description') }}" idata="{{ file.getId }}" />
				</div>
				{% endif %}
				{% if (SETTING.s(settingGroup ~ '_file_data_alt', '1')) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_alt = 'Nội dung thay thế' %}</span>
				    <input name="file_alt_{{ fid }}" type="text" class="form-control{{ file.getData('item_id') ? ' file_alt' }}" value="{{ file.getData('alt') }}" idata="{{ file.getId }}" />
				</div>
				{% endif %}
				{% if (SETTING.s(settingGroup ~ '_file_data_url', '1')) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_url = 'Liên kết URL' %}</span>
				    <input name="file_url_{{ fid }}" type="text" class="form-control{{ file.getData('item_id') ? ' file_url' }}" value="{{ file.getData('url') }}" idata="{{ file.getId }}" />
				</div>
				{% endif %}
				{% if (SETTING.s(settingGroup ~ '_file_data_order', '1')) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_order = 'Thứ tự' %}</span>
				    <input name="file_order_{{ fid }}" type="text" class="form-control{{ file.getData('item_id') ? ' file_order' }}" value="{{ file.getData('order') }}" idata="{{ file.getId }}" />
				</div>
				{% endif %}
			</div>
			{% endif %}
		</div>
	</div><!-- .col-lg-2 -->
	{{ loop.index % 3 ? '' : '<div class="clearfix visible-lg-block"></div>' }}
	{{ loop.index % 2 ? '' : '<div class="clearfix visible-md-block"></div>' }}
	{{ loop.index % 2 ? '' : '<div class="clearfix visible-sm-block"></div>' }}
{% endfor %}
</div><!-- .row -->