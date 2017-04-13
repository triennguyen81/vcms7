{% set dataLimit = SETTING.s('banner_file_image_limit', 1) %}
<div class="row">
{% for fid,file in listFiles %}
	<div class="col-lg-4 col-md-3 col-sm-6">
		<div class="thumbnail">
	        <div class="file_image">
				{% if file.getImageUrl %}
					<a href="{{ file.getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ file.getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
						<img src="{{ file.getImageUrl }}" class="img-responsive" alt="{{ file.getName }}" />
					</a>
				{% else %}
					<i class="fa fa-5x {{ listFileTypes[file.getExtension].getIcon }}"></i>
					<p class="help-block">{{ file.getFileName }}</p>
				{% endif %}
				<input name="hd_file_banner_ids[]" type="hidden" value="{{ fid }}" />
				<div class="remove_data">
					<button class="btn btn-danger btn-sm delete_file_data" title="{% lang file_delete_file = 'Xóa file' %}" data-file="{{ file.getId }}" data-object="{{ fileObjectType }}" data-item="{{ fileItemId }}" type="button">
						<i class="fa fa-close"></i>
					</button>
				</div>
			</div>
			{% if (SETTING.s('banner_file_image_data' , '1')) %}
			<div class="data">
				{% if (SETTING.s('banner_file_image_title', '1')) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_title = 'Tiêu đề' %}</span>
				    <input name="file_{{ fileObjectType }}_title_{{ fid }}" type="text" class="form-control{{ file.getData('item_id') ? ' file_title' }}" value="{{ file.getData('title') }}" data-file="{{ file.getId }}" data-object="{{ fileObjectType }}" data-item="{{ fileItemId }}"/>
				</div>
				{% endif %}
				{% if (SETTING.s('banner_file_image_description', '1')) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_description = 'Mô tả' %}</span>
				    <input name="file_{{ fileObjectType }}_desc_{{ fid }}" type="text" class="form-control{{ file.getData('item_id') ? ' file_desc' }}" value="{{ file.getData('description') }}" data-file="{{ file.getId }}" data-object="{{ fileObjectType }}" data-item="{{ fileItemId }}"/>
				</div>
				{% endif %}
                {% if (SETTING.s('banner_file_image_alt', '1')) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_alt = 'Nội dung thay thế' %}</span>
				    <input name="file_{{ fileObjectType }}_alt_{{ fid }}" type="text" class="form-control{{ file.getData('item_id') ? ' file_alt' }}" value="{{ file.getData('alt') }}" data-file="{{ file.getId }}" data-object="{{ fileObjectType }}" data-item="{{ fileItemId }}"/>
				</div>
				{% endif %}
				{% if SETTING.s('banner_time_tracking',0) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang banner_image_from = "Từ ngày" %}</span>
					{% if banner.images(fid) is not empty %}
				    <input type="text" class="image-autosave datepicker form-control" value="{{ banner.images(fid).from }}" data-field="from" data-id="{{ banner.images(fid).getId }}" />
					{% else %}
					<input name="banner_images[{{ fid }}][from]" type="text" class="datepicker form-control" />
					{% endif %}
					<div class="input-group-addon">
	                    <i class="fa fa-calendar"></i>
	                </div>
				</div>
                <div class="input-group">
				    <span class="input-group-addon">{% lang banner_image_to = "Đến ngày" %}</span>
					{% if banner.images(fid) is not empty %}
				    <input type="text" class="image-autosave datepicker form-control" value="{{ banner.images(fid).to }}" data-field="to" data-id="{{ banner.images(fid).getId }}" />
					{% else %}
					<input name="banner_images[{{ fid }}][to]" type="text" class="datepicker form-control" />
					{% endif %}
					<div class="input-group-addon">
	                    <i class="fa fa-calendar"></i>
	                </div>
				</div>
				{% endif %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_url = 'Liên kết URL' %}</span>
				    <input name="file_{{ fileObjectType }}_url_{{ fid }}" type="text" class="form-control{{ file.getData('item_id') ? ' file_url' }}" value="{{ file.getData('url') }}" data-file="{{ file.getId }}" data-object="{{ fileObjectType }}" data-item="{{ fileItemId }}"/>
				</div>
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_order = 'Thứ tự' %}</span>
				    <input name="file_{{ fileObjectType }}_order_{{ fid }}" type="text" class="form-control{{ file.getData('item_id') ? ' file_order' }}" value="{{ file.getData('order') }}" data-file="{{ file.getId }}" data-object="{{ fileObjectType }}" data-item="{{ fileItemId }}"/>
				</div>
			</div>
			{% endif %}
		</div>
	</div><!-- .col-lg-2 -->
	{{ loop.index % 3 ? '' : '<div class="clearfix visible-lg-block"></div>' }}
	{{ loop.index % 4 ? '' : '<div class="clearfix visible-md-block"></div>' }}
	{{ loop.index % 2 ? '' : '<div class="clearfix visible-sm-block"></div>' }}
{% endfor %}
</div><!-- .row -->
{% if banner is empty %}
{% include 'partials/date.picker.tpl' %}
{% endif %}
