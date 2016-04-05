{% extends 'ajax.tpl' %}

{% block header %}{{ LANG.t(REQUEST.vs(0) ~ '_header',"Quản lý file") }} {% endblock %}
{% block custom_css %}
<style type="text/css">
	.file_image img{
		max-width: 100px
	}
	.icon-folder{
		color: #EAD946
	}
</style>
{% endblock custom_css %}
{% block body %}
<div class="col-md-12">
	<div class="box box-info">
        <div class="box-header with-border">
        	{{ listFileTitle }}
		</div><!-- .box-header -->
		<form id="form_popup_multi_update_file_data" method="post" action="{{ MODULE_URL }}popUpMultiUpdateData/{{ dataUrl }}/folder/{{ indexFolder.getId }}" enctype="multipart/form-data">
		<div class="box-body table-responsive no-padding">
			<table class="table table-hover">
				<tr>
					<th><input id="chk_all_file_data" name="chkAll" class="minimal" type="checkbox"></th>
					<th></th>
					<th>{{ LANG.t(REQUEST.vs(0) ~ '_name', 'Tên file') }}</th>
					<th>{% lang global_type = 'Loại' %}</th>
					<th>{% lang global_size = 'Dung lượng' %}</th>
					<th>{% lang global_date_created = 'Ngày tạo' %}</th>
					<th>{% lang global_order = 'Thứ tự' %}</th>
					<th>{% lang global_action = 'Thao tác' %}</th>
				</tr>
				{% for fileDataId,item in itemData %}
					<tr>
						<td>
							<input name="chkId[]" class="minimal chk_file_data" type="checkbox" value="{{ fileDataId }}">
						</td>
						<td class="file_image">
							<img src="{{ item.file.getImageThumbUrl(45, 30) }}" alt="{{ item.file.getName }}">
						</td>
						<td>{{ item.file.getName }}</td>
						<td>{{ item.file.getExtension }}</td>
						<td>{{ item.file.getSizeFormatBytes }}</td>
						<td>{{ item.file.getDateTimeCreated }}</td>
						<td>
                            <input name="chkOrder[]" type="text" class="form-control" value="{{ item.order }}" style="width: 60px" />
                            <input name="hdId[]" type="hidden" class="form-control" value="{{ fileDataId }}" />
                        </td>
						<td>
							<div class="btn-group pull-right">
								{% if item.file.getImageUrl %}
									<a href="{{ item.file.getImageUrl }}" class="btn btn-success" data-toggle="lightbox" data-gallery="file_data_images" data-title="{{ item.file.getFileName }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_view_image', 'Xem hình đầy đủ') }}">
										<i class="fa fa-eye"></i>
									</a>
								{% endif %}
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
				<button name="action_multi_change_order" class="btn btn-info" type="submit" value="1" title="{% lang global_button_order_title = "Cập nhật thứ tự" %}">
					<i class="fa fa-sort-numeric-asc"></i> {% lang global_button_order = "Sắp xếp" %}
				</button>
				<button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang global_button_delete_title = "Xóa hết các mục đã chọn" %}">
                	<i class="fa fa-remove"></i> {% lang global_button_delete = "Xóa" %}
                </button>
            </div>
		</div><!-- .box-footer -->
		</form>
	</div><!-- .box-info -->

	<div class="box box-info">
        <div class="box-header with-border">
			<div class="pull-left">
				<form id="form_upload_files" method="post" action="{{ url }}/folder/{{ indexFolder.getId }}" enctype="multipart/form-data">
					<div class="btn btn-default btn-file">
						<i class="fa fa-upload"></i> {{ LANG.t(REQUEST.vs(0) ~ '_upload_file',"Tải file") }}
						<input id="files_to_upload" type="file" name="files[]" multiple="">
					</div>

					<button type="button" class="btn btn-default" title="{{ LANG.t(REQUEST.vs(0) ~ '_add_folder',"Add new folder") }}" data-toggle="lightbox" data-remote="{{ MODULE_URL }}folder/{{ indexFolder.getId }}" data-title="{{ LANG.t(REQUEST.vs(0) ~ '_insert_folder_name',"Nhập tên thư mục") }}">
						<i class="fa fa-plus"></i> <i class="fa fa-folder-open"></i>
					</button>
				</form>
			</div><!-- .pull-left -->
			<div class="pull-right">
				<form id="form_popup_multi_update_file" method="post" action="{{ MODULE_URL }}popUpSearch/{{ dataUrl }}">
					<div class="input-group">
						<input name="kw" class="form-control" placeholder="{% lang global_search_keyword 'Nhập từ khóa tìm kiếm ...' %}"></input>
						<span class="input-group-btn">
							<button class="btn btn-default"><i class="fa fa-search"></i></button>
						</span>
					</div>
				</form>
			</div>

			<div class="clearfix"></div>

			<ul id="list_file_input" class="list-group no-padding" style="margin: 5px 0"></ul>
			<button id="start_upload" class="btn btn-primary" style="display: none">{{ LANG.t(REQUEST.vs(0) ~ '_start_upload',"Start upload") }}</button>
		</div><!-- .box-header -->
		<form id="form_popup_multi_update_file" method="post" action="{{ MODULE_URL }}popUpMultiUpdate/{{ dataUrl }}/folder/{{ indexFolder.getId }}">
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
							<a href="{{ url }}/folder/{{ indexFolder.getParentId }}" title="{% lang global_back = 'Quay lại' %}">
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
{% include 'partials/confirm.tpl' %}
<script type="text/javascript">
initCheckAll('#form_popup_multi_update_file', '#chk_all_file', '.chk_file');
initCheckAll('#form_popup_multi_update_file_data', '#chk_all_file_data', '.chk_file_data');

$(document).ready(function(){
	$('#files_to_upload').change(function(){
		var input = document.getElementById("files_to_upload");
		var ul = document.getElementById("list_file_input");

		while (ul.hasChildNodes()) {
			ul.removeChild(ul.firstChild);
		}

		for (var i = 0; i < input.files.length; i++) {
			var li = document.createElement("li");
			li.setAttribute('class', 'list-group-item');
			li.innerHTML = input.files[i].name;
			ul.appendChild(li);
		}

		if(ul.hasChildNodes()) {
			$('#start_upload').show();
		}
	});

	$('#start_upload').click(function(){
		$('#form_upload_files').submit();
	});
});
</script>
{% endblock custom_js %}
