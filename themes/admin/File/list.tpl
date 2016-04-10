<div class="box-body table-responsive no-padding">
	<table class="table">
	{% for fid,file in listFiles %}
		<tr{{ file.getData('representative') == 2 ? ' class="tr_representative"' }}>
            <td class="file_image" style="width: 100px">
            	<div>
					<input name="file_representative" class="file_representative" type="radio" class="form-control" value="{{ file.getData('representative') }}" title="{% lang file_select_representative = 'Chọn file đại diện' %}"{{ file.getData('representative') == 2 ? ' checked="checked"' }}/>
					<input name="hd_file_ids[]" type="hidden" value="{{ fid }}" />
				</div>
				{% if file.getImageUrl %}
					<a href="{{ file.getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ file.getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
						<img src="{{ file.getImageThumbUrl(100, 90) }}" alt="{{ file.getName }}" />
					</a>
				{% endif %}
				<div>
					<button class="btn btn-danger delete_file_data" title="{% lang file_delete_file = 'Xóa file' %}" idata="{{ file.getId }}" type="button" >
						<i class="fa fa-close"></i>
					</button>
				</div>
			</td>
			{% if (SETTING.s(objectType ~ '_file_data', '1')) %}
			<td>
				{% if (SETTING.s(objectType ~ '_file_data_title', '1')) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_title = 'Tiêu đề' %}</span>
				    <input name="file_title_{{ fid }}" type="text" class="form-control{{ file.getData('title') ? ' file_title' }}" value="{{ file.getData('title') }}" idata="{{ file.getId }}" />
				</div>
				{% endif %}
				{% if (SETTING.s(objectType ~ '_file_data_description', '1')) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_description = 'Mô tả' %}</span>
				    <input name="file_desc_{{ fid }}" type="text" class="form-control{{ file.getData('description') ? ' file_desc' }}" value="{{ file.getData('description') }}" idata="{{ file.getId }}" />
				</div>
				{% endif %}
				{% if (SETTING.s(objectType ~ '_file_data_alt', '1')) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_alt = 'Nội dung thay thế' %}</span>
				    <input name="file_alt_{{ fid }}" type="text" class="form-control{{ file.getData('alt') ? ' file_alt' }}" value="{{ file.getData('alt') }}" idata="{{ file.getId }}" />
				</div>
				{% endif %}
				{% if (SETTING.s(objectType ~ '_file_data_url', '1')) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_url = 'Liên kết URL' %}</span>
				    <input name="file_url_{{ fid }}" type="text" class="form-control{{ file.getData('url') ? ' file_url' }}" value="{{ file.getData('url') }}" idata="{{ file.getId }}" />
				</div>
				{% endif %}
				{% if (SETTING.s(objectType ~ '_file_data_order', '1')) %}
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_order = 'Thứ tự' %}</span>
				    <input name="file_order_{{ fid }}" type="text" class="form-control{{ file.getData('order') ? ' file_order' }}" value="{{ file.getData('order') }}" idata="{{ file.getId }}" />
				</div>
				{% endif %}
			</td>
			{% endif %}
		</tr>
	{% endfor %}
	</table>
</div>