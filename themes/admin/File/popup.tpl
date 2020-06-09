{% extends 'ajax.tpl' %}

{% block header %}{{ LANG.t(REQUEST.vs(0) ~ '_header',"Quản lý file") }} {% endblock %}
{% block custom_css %}
	{% include 'File/css.tpl' %}
{% endblock custom_css %}
{% block body %}
<div class="col-md-12">
	<div class="box box-info">
        <div class="box-header with-border">
        	{{ listFileTitle }}
		</div><!-- .box-header -->
		<form id="form_popup_multi_update_file_data" method="post" action="{{ MODULE_URL }}popUpMultiUpdateData/{{ dataUrl }}/folder/{{ currentFolder.getId }}" enctype="multipart/form-data">
		<div class="box-body table-responsive no-padding">
			<table class="table table-hover">
				<tr>
					<th><input id="chk_all_file_data" name="chkAll" class="minimal" type="checkbox"></th>
					<th></th>
					<th>{{ LANG.t(REQUEST.vs(0) ~ '_name', 'Tên file') }}</th>
					<th>{% lang global_type = 'Loại' %}</th>
					<th>{% lang global_order = 'Thứ tự' %}</th>
					<th>{{ LANG.t(REQUEST.vs(0) ~ '_representative', 'File đại diện') }}</th>
					<th>{% lang global_action = 'Thao tác' %}</th>
				</tr>
				{% for fileDataId,item in itemData %}
					<tr{{ item.representative == 2 ? ' class="tr_representative"' }}>
						<td>
							<input name="chkId[]" class="minimal chk_file_data" type="checkbox" value="{{ fileDataId }}">
						</td>
						<td class="file_image">
							{% if item.file.getImageUrl %}
								<a href="{{ item.file.getImageUrl }}" data-toggle="lightbox" data-gallery="file_data_images_1" data-title="{{ item.file.getFileName }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_view_image', 'Xem hình đầy đủ') }}">
									<img src="{{ item.file.getImageThumbUrl(45, 30) }}" alt="{{ item.file.getName }}">
								</a>
							{% endif %}
						</td>
						<td>{{ item.file.getName }}</td>
						<td>{{ item.file.getExtension }}</td>
						<td>
                            <input name="chkOrder[]" type="text" class="form-control" value="{{ item.order }}" style="width: 60px" />
                            <input name="hdId[]" type="hidden" class="form-control" value="{{ fileDataId }}" />
                        </td>
                        <td>
                        	<input name="rdo_representative" class="file_representative" type="radio" class="form-control" value="{{ fileDataId }}"{{ item.representative == 2 ? ' checked="checked"' }}/>
                        </td>
						<td>
							<div class="btn-group pull-right">
								{% if item.file.getImageUrl %}
									<a href="{{ item.file.getImageUrl }}" class="btn btn-success" data-toggle="lightbox" data-gallery="file_data_images_2" data-title="{{ item.file.getFileName }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_view_image', 'Xem hình đầy đủ') }}">
										<i class="fa fa-eye"></i>
									</a>
								{% endif %}
								<a href="#" class="btn btn-default" title="{{ LANG.t(REQUEST.vs(0) ~ '_info_update',"Cập nhật thông tin file") }}" data-toggle="lightbox" data-remote="{{ MODULE_URL }}info/{{ fileDataId }}" data-title="{{ LANG.t(REQUEST.vs(0) ~ '_info_update',"Cập nhật thông tin file") }}">
									<i class="fa fa-info"></i>
								</a>
								<a href="#" class="btn btn-info" data-toggle="lightbox" data-remote="{{ MODULE_URL }}editFile/{{ item.file.getId }}" data-title="{{ LANG.t(REQUEST.vs(0) ~ '_rename_file', 'Đổi tên file') }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_rename_file', 'Đổi tên file') }}">
									<i class="fa fa-edit "></i>
								</a>
								<a href="#" class="btn btn-danger" data-target="#modal-confirm" data-toggle="modal" data-objurl="{{ MODULE_URL }}popUpDeleteData/{{ item.file.getId }}/folder/{{ item.file.getCategoriesId }}/{{ dataUrl }}" data-objname="{{ item.file.getFileName }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_delete_file', 'Xóa file') }}">
									<i class="fa fa-close">&nbsp;</i>
								</a>
							</div>
						</td>
					</tr>
				{% endfor %}
			</table>
		</div><!-- .box-body -->
		<div class="box-footer">
			<div class="btn-group">
				<button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang global_btn_order_title = 'Cập nhật thứ tự' %}">
					<i class="fa fa-sort-numeric-asc"></i> {% lang global_btn_order = 'Sắp xếp' %}
				</button>
				<button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang global_btn_delete_title = 'Xóa hết các mục đã chọn' %}">
                	<i class="fa fa-remove"></i> {% lang global_btn_delete = 'Xóa' %}
                </button>
            </div>
		</div><!-- .box-footer -->
		</form>
	</div><!-- .box-info -->

	<div class="box box-info">
        <div class="box-header with-border">
			<div class="pull-left">
				<form id="form_upload_files" method="post" action="{{ url }}/folder/{{ currentFolder.getId }}" enctype="multipart/form-data">
					{% include 'File/form_upload.tpl' %}
				</form>
			</div><!-- .pull-left -->
			<div class="pull-right">
				<form id="form_popup_search_file" method="post" action="{{ MODULE_URL }}popUpSearch/{{ dataUrl }}">
					{% include 'File/form_search.tpl' %}
				</form>
			</div>

			<div class="clearfix"></div>

			<ul id="list_file_input" class="list-group no-padding" style="margin: 5px 0"></ul>
			<button id="start_upload" class="btn btn-primary" style="display: none">{{ LANG.t(REQUEST.vs(0) ~ '_start_upload',"Start upload") }}</button>
		</div><!-- .box-header -->
		<form id="form_popup_multi_update_file" method="post" action="{{ MODULE_URL }}popUpMultiUpdate/{{ dataUrl }}/folder/{{ currentFolder.getId }}">
		<div class="box-body table-responsive no-padding">
			<table class="table table-hover">
				<tr>
					<th><input id="chk_all_file" name="chkAll" class="minimal" type="checkbox"></th>
					<th></th>
					<th>{{ LANG.t(REQUEST.vs(0) ~ '_name', 'Tên file') }}</th>
					<th>{% lang global_type = 'Loại' %}</th>
					<th>{% lang global_size = 'Dung lượng' %}</th>
					<th>{% lang global_date_created = 'Ngày tạo' %}</th>
					<th>{% lang global_action = 'Thao tác' %}</th>
				</tr>
				{% if not isRoot %}
					<tr>
						<td></td>
						<td colspan="6">
							<a href="{{ url }}/folder/{{ currentFolder.getParentId }}" title="{% lang global_back = 'Quay lại' %}">
								<i class="fa fa-long-arrow-left fa-2x icon-folder"></i>
							</a>
						</td>
					</tr>
				{% endif %}
				{% for folder in listFolder %}
					<tr>
						<td></td>
						<td>
							<a href="{{ url }}/folder/{{ folder.getId }}" title="{{ folder.getTitle }}">
								<i class="fa fa-folder fa-3x text-warning"></i>
							</a>
						</td>
						<td>
							<a href="{{ url }}/folder/{{ folder.getId }}" title="{{ folder.getTitle }}">
								{{ folder.getTitle }}
							</a>
						</td>
						<td>
							<a href="{{ url }}/folder/{{ folder.getId }}" title="{{ folder.getTitle }}">
								{{ LANG.t(REQUEST.vs(0) ~ '_folder_type', 'Thư mục') }}
							</a>
						</td>
						<td></td>
						<td>
							<a href="{{ url }}/folder/{{ folder.getId }}" title="{{ folder.getTitle }}">
								{{ folder.getDateTimeCreated }} 
								{# This one showed when using VSCategory not folder entity, need to review and update #}
							</a>
						</td>
						<td>
							<div class="btn-group pull-right">
								<a href="#" class="btn btn-info" data-toggle="lightbox" data-remote="{{ MODULE_URL }}editFolder/{{ folder.getId }}" data-title="{{ LANG.t(REQUEST.vs(0) ~ '_rename_folder', 'Đổi tên thư mục') }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_rename_folder', 'Đổi tên thư mục') }}">
									<i class="fa fa-edit"></i>
								</a>
								<a href="#" class="btn btn-danger" data-target="#modal-confirm" data-toggle="modal" data-objurl="{{ MODULE_URL }}popUpDelete/{{ dataUrl }}" data-objid="{{ folder.getId }}" data-objname="{{ folder.getTitle }}" data-objact="deleteFolder" title="{{ LANG.t(REQUEST.vs(0) ~ '_delete_folder', 'Xóa thư mục') }}">
									<i class="fa fa-close">&nbsp;</i>
								</a>
							</div>
						</td>
					</tr>
				{% endfor %}
				{% for file in items %}
					<tr>
						<td>
							<input name="chkId[]" class="minimal chk_file" type="checkbox" value="{{ file.getId }}">
						</td>
						<td class="file_image">
							{% if file.getImageUrl %}
								<a href="{{ file.getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ file.getFileName }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_view_image', 'Xem hình đầy đủ') }}">
									<img src="{{ file.getImageThumbUrl(45, 30) }}" alt="{{ file.getName }}" />
								</a>
							{% endif %}
						</td>
						<td>{{ file.getName }}</td>
						<td>{{ file.getExtension }}</td>
						<td>{{ file.getSizeFormatBytes }}</td>
						<td>{{ file.getDateTimeCreated }}</td>
						<td>
							<div class="btn-group pull-right">
								{% if file.getImageUrl %}
									<a href="{{ file.getImageUrl }}" class="btn btn-success" data-toggle="lightbox" data-gallery="file_images_btns" data-title="{{ file.getFileName }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_view_image', 'Xem hình đầy đủ') }}">
										<i class="fa fa-eye"></i>
									</a>
								{% endif %}
								<a href="#" class="btn btn-info" data-toggle="lightbox" data-remote="{{ MODULE_URL }}editFile/{{ file.getId }}" data-title="{{ LANG.t(REQUEST.vs(0) ~ '_rename_file', 'Đổi tên file') }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_rename_file', 'Đổi tên file') }}">
									<i class="fa fa-edit "></i>
								</a>
								<a href="#" class="btn btn-danger" data-target="#modal-confirm" data-toggle="modal" data-objurl="{{ MODULE_URL }}popUpDelete/{{ file.getId }}/folder/{{ file.getCategoriesId }}/{{ dataUrl }}" data-objname="{{ file.getFileName }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_delete_file', 'Xóa file') }}">
									<i class="fa fa-close">&nbsp;</i>
								</a>
							</div>
						</td>
					</tr>
				{% endfor %}
			</table>
		</div><!-- .box-body -->
		<div class="box-footer">
			<div class="btn-group">
                <button name="action_multi_select_file" class="btn btn-info" type="submit" value="1" title="{{ LANG.t(REQUEST.vs(0) ~ '_button_select_title', "Chọn file") }}">
                	<i class="fa fa-check"></i> {{ LANG.t(REQUEST.vs(0) ~ '_button_select', "Chọn") }}
                </button>
            </div>
		</div><!-- .box-footer -->
		</form>
	</div><!-- .box-info -->
</div>
{% endblock body %}
{% block custom_js %}
{% include 'partials/modal.confirm.tpl' %}
<script>
$vsAdmin.initCheckAll('#form_popup_multi_update_file', '#chk_all_file', '.chk_file');
$vsAdmin.initCheckAll('#form_popup_multi_update_file_data', '#chk_all_file_data', '.chk_file_data');
</script>
{% include 'File/js.tpl' %}
{% endblock custom_js %}
