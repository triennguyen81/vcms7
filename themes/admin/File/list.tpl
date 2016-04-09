<div class="box-body table-responsive no-padding">
	<table class="table">
	{% for fid,file in listFiles %}
		<tr{{ listData.fid.getRepresentative == 2 ? ' class="tr_representative"' }}>
            <td class="file_image" style="width: 100px">
            	<div>
					<input name="file_representative" class="file_representative" type="radio" class="form-control" value="{{ listData[fid].getId ? listData.fid.getId : fid }}" title="{% lang file_select_representative = 'Chọn file đại diện' %}"{{ listData.fid.representative == 2 ? ' checked="checked"' }}/>
					<input name="hd_file_ids[]" type="hidden" value="{{ fid }}" />
				</div>
				{% if file.getImageUrl %}
					<a href="{{ file.getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ file.getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
						<img src="{{ file.getImageThumbUrl(100, 90) }}" alt="{{ file.getName }}" />
					</a>
				{% endif %}
				<div>
					<button class="btn btn-danger delete_file_data" title="{% lang file_delete_file = 'Xóa file' %}" idata="{{ listData.fid.getId }}" type="button" >
						<i class="fa fa-close"></i>
					</button>
				</div>
			</td>
			<td>
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_title = 'Tiêu đề' %}</span>
				    <input name="file_title_{{ fid }}" type="text" class="form-control{{ listData.fid.getId ? ' file_title' }}" value="{{ listData.fid.getId ? LANG.t('file_info_title_' ~ listData.fid.getId) }}" idata="{{ listData.fid.getId }}" />
				</div>
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_description = 'Mô tả' %}</span>
				    <input name="file_desc_{{ fid }}" type="text" class="form-control{{ listData.fid.getId ? ' file_desc' }}" value="{{ listData.fid.getId ? LANG.t('file_info_desc_' ~ listData.fid.getId) }}" idata="{{ listData.fid.getId }}" />
				</div>
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_alt = 'Nội dung thay thế' %}</span>
				    <input name="file_alt_{{ fid }}" type="text" class="form-control{{ listData.fid.getId ? ' file_alt' }}" value="{{ listData.fid.getId ? LANG.t('file_info_alt_' ~ listData.fid.getId) }}" idata="{{ listData.fid.getId }}" />
				</div>
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_url = 'Liên kết URL' %}</span>
				    <input name="file_url_{{ fid }}" type="text" class="form-control{{ listData.fid.getId ? ' file_url' }}" value="{{ listData.fid.getId ? LANG.t('file_info_url_' ~ listData.fid.getId) }}" idata="{{ listData.fid.getId }}" />
				</div>
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_order = 'Thứ tự' %}</span>
				    <input name="file_order_{{ fid }}" type="text" class="form-control{{ listData.fid.getId ? ' file_order' }}" value="{{ listData.fid.getOrder }}" idata="{{ listData.fid.getId }}" />
				</div>
			</td>
		</tr>
	{% endfor %}
	</table>
</div>