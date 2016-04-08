<div class="box-body table-responsive no-padding">
	<table class="table">
	{% for fid,file in listFiles %}
		<tr{{ listData.fid.representative == 2 ? ' class="tr_representative"' }}>
            <td class="file_image" style="width: 100px">
            	<div>
					<input name="rdo_representative" class="file_representative" type="radio" class="form-control" value="{{ file.getId }}" title="{% lang file_select_representative = 'Chọn file đại diện' %}"{{ listData.fid.representative == 2 ? ' checked="checked"' }}/>
				</div>
				{% if file.getImageUrl %}
					<a href="{{ file.getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ file.getFileName }}" title="{% lang file_view_image = 'Xem hình đầy đủ' %}">
						<img src="{{ file.getImageThumbUrl(100, 90) }}" alt="{{ file.getName }}" />
					</a>
				{% endif %}
				<div>
					<a href="#" class="btn btn-danger" data-target="#modal-confirm" data-toggle="modal" data-objurl="{{ REQUEST.r }}file/deleteData/{{ listData.fid.getId }}" data-objname="{{ file.getFileName }}" title="{% lang file_delete_file = 'Xóa file' %}">
						<i class="fa fa-close">&nbsp;</i>
					</a>
				</div>
			</td>
			<td>
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_title = 'Tiêu đề' %}</span>
				    <input type="text" class="form-control" id="file_title" value="{{ LANG.t('file_info_title_' ~ listData.fid.getId) }}" />
				</div>
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_description = 'Mô tả' %}</span>
				    <input type="text" class="form-control" id="file_desc" value="{{ LANG.t('file_info_desc_' ~ listData.fid.getId) }}" />
				</div>
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_alt = 'Nội dung thay thế' %}</span>
				    <input type="text" class="form-control" id="file_alt" value="{{ LANG.t('file_info_alt_' ~ listData.fid.getId) }}" />
				</div>
				<div class="input-group">
				    <span class="input-group-addon">{% lang global_url = 'Liên kết URL' %}</span>
				    <input type="text" class="form-control" id="file_url" value="{{ LANG.t('file_info_url_' ~ listData.fid.getId) }}" />
				</div>
			</td>
		</tr>
	{% endfor %}
	</table>
</div>