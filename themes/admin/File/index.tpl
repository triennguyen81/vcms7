{% extends 'layout.tpl' %}
{% block header %}{% lang file_header = 'Quản lý file' %}{% endblock %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}sweetalert/dist/sweetalert.css">
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}File/assets/css/main.css">
{% endblock custom_css %}
{% block body %}
<div class="col-md-12">
	<div class="box">
		<div class="box-header with-border">
			{% include 'File/Folder/toolbar.tpl' %}
		</div><!-- .box-header -->
	</div><!-- .box -->
<div class="row">
	<div class="col-md-12">
		<div id="file-folder-list" class="box box-info">
	        <div class="box-header with-border">
				{% include 'File/index.toolbar.tpl' %}
			</div><!-- .box-header -->
			<div class="box-body table-responsive">
				{% include 'partials/ajax.messagebox.tpl' %}
				{% include 'File/breadcrumb.tpl' %}
				<form id="form-multi-update-file" method="post" action="{{ MODULE_URL }}MultiUpdateFile/folder/{{ currentFolder.getId }}/{{ PARAM_URL }}">
				<input id="folder-destination" type="hidden" name="destination" />
				<table class="table table-hover table-striped">
					<thead>
						<tr>
							<th style="width: 40px;"><input id="chk-all-file" name="chkAll" class="minimal" type="checkbox"></th>
							<th style="width: 120px; ">
								{% if not currentFolder.isRoot %}<a href="{{ MODULE_URL }}index/{{ currentFolder.getParentId }}" title="{% lang file_back = 'Về thư mục cha' %}">
								<i class="fa fa-long-arrow-left fa-2x"></i></a>{% endif %}
							</th>
							<th>{% lang file_name = 'Tên file' %}</th>
							<th style="width: 120px">{% lang file_type = 'Kiểu file' %}</th>
							<th style="width: 120px">{% lang file_size = 'Dung lượng' %}</th>
							<th style="width: 120px">{% lang file_date = 'Ngày' %}</th>
							<th style="width: 120px">{% lang file_action = 'Tác vụ'  %}</th>
						</tr>
					</thead>
					<tbody id="file-browser-body">
					{% if searching %}
						<tr>
							<td></td>
							<td colspan="6">
								<a href="{{ MODULE_URL }}index/{{ PARAM_URL }}" style="display: block" title="{{ LANG.t('global_back', 'Quay lại') }}">
									<i class="fa fa-long-arrow-left fa-3x"></i>
								</a>
							</td>
						</tr>
					{% endif %}
					{% for folder in folders if ADMIN.hasPermission('file/index/' ~ folder.getId) %}
						<tr>
							<td><input data-title="{{ folder.title }}" data-type='folder' data-not-empty='{{ folder.isEmpty }}' name="chk_folder_ids[]" class="minimal folder chk-file" type="checkbox" value="{{ folder.getId }}"></td>
							<td>
								<a href="{{ MODULE_URL }}index/{{ folder.getId }}" title="{{ folder.getTitle }}">
									<i class="fa fa-folder fa-2x icon-folder"></i>
								</a>
							</td>
							<td>
								<a href="{{ MODULE_URL }}index/{{ folder.getId }}" title="{{ folder.getTitle }}">
									{{ folder.getTitle }}
								</a>
							</td>
							<td>
								<a href="{{ MODULE_URL }}index/{{ folder.getId }}" title="{{ folder.getTitle }}">
									{% lang file_folder_type = 'Thư mục' %}
								</a>
							</td>
							<td><a href="{{ MODULE_URL }}index/{{ folder.getId }}" title="{% lang file_folder_number_of_children = 'Số lượng file & folder' %}">
								({{ folder.numberOfChildren|number_format }})</a></td>
							<td>
								<a href="{{ MODULE_URL }}index/{{ folder.getId }}" title="{{ folder.getTitle }}">
									{{ folder.getCreatedAt|date('d/m/Y') }}
								</a>
							</td>
							<td class="btn-group btn-group-xs">
								<a href="#" class="btn btn-info" data-toggle="lightbox" data-remote="{{ MODULE_URL }}folder/edit/{{ folder.getId }}" data-title="{% lang file_edit_folder_title = 'Chỉnh sửa thư mục' %}: <small class='label bg-aqua'>{{ folder.getTitle }}</small>"><i class="fa fa-edit"></i></a>
								{% hasperm 'file/folder/delete' %}<a href="#" class="btn btn-danger" data-target="#modal-confirm" data-toggle="modal" data-url="{{ MODULE_URL }}folder/delete/{{ folder.getId }}" title="{% lang file_delete_folder_title = 'Xoá thư mục này' %}" data-confirm-title="{% lang file_delete_folder_confirm = 'Bạn có chắc muốn xoá thư mục này' %}"><i class="fa fa-close"></i></a>{% endperm %}
							</td>
						</tr>
					{% endfor %}
					{% set fileIcon = {pdf:'pdf',doc:'word',docx:'word',xls:'excel',xlsx:'excel'} %}
					{% include 'File/index.files.tpl' %}
					</tbody>
				</table>
				</form>
			</div><!-- .box-body -->
			<div class="box-footer"></div><!-- .box-footer -->
		</div><!-- .box-info -->
	</div>
</div>
{% endblock body %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/editable.tpl' %}
{% include 'File/index.js.tpl' %}
{% endblock custom_js %}
