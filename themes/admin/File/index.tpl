{% extends REQUEST.get('rte') ? 'ajax.tpl' : 'layout.tpl' %}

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
			<div class="pull-left">
				<form id="form_upload_files" method="post" action="{{ MODULE_URL }}upload/{{ indexFolder.getId }}{{ RTE_URL }}" enctype="multipart/form-data">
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
				<form id="form_popup_multi_update_file" method="post" action="{{ MODULE_URL }}search">
					<div class="input-group">
						<input name="kw" class="form-control" placeholder="{% lang global_search_keyword 'Nhập từ khóa tìm kiếm ...' %}" value="{{ REQUEST.post('kw') }}" />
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
		<form id="form_multi_update_file" method="post" action="{{ MODULE_URL }}MultiUpdate/folder/{{ indexFolder.getId }}{{ RTE_URL }}">
		<div class="box-body table-responsive no-padding">
			<table class="table table-hover">
				<tr>
					<th><input id="chkAllFile" name="chkAll" class="minimal" type="checkbox"></th>
					<th></th>
					<th>{{ LANG.t(REQUEST.vs(0) ~ '_name', 'File name') }}</th>
					<th>{{ LANG.t('global_type', 'Type') }}</th>
					<th>{{ LANG.t('global_size', 'Size') }}</th>
					<th>{{ LANG.t('global_date', 'Date') }}</th>
					<th>{{ LANG.t('global_action', 'Action') }}</th>
				</tr>
				{% if not isRoot %}
					<tr>
						<td></td>
						<td colspan="6">
							<a href="{{ MODULE_URL }}index/folder/{{ indexFolder.getParentId }}{{ RTE_URL }}" style="display: block" title="{{ LANG.t('global_back', 'Quay lại') }}">
								<i class="fa fa-long-arrow-left fa-3x"></i>
							</a>
						</td>
					</tr>
				{% endif %}
				{% for folder in listFolder %}
					<tr>
						<td></td>
						<td>
							<a href="{{ MODULE_URL }}index/folder/{{ folder.getId }}{{ RTE_URL }}" title="{{ folder.getTitle }}">
								<i class="fa fa-folder fa-2x icon-folder"></i>
							</a>
						</td>
						<td>
							<a href="{{ MODULE_URL }}index/folder/{{ folder.getId }}{{ RTE_URL }}" title="{{ folder.getTitle }}">
								{{ folder.getTitle }}
							</a>
						</td>
						<td>
							<a href="{{ MODULE_URL }}index/folder/{{ folder.getId }}{{ RTE_URL }}" title="{{ folder.getTitle }}">
								{{ LANG.t(REQUEST.vs(0) ~ '_folder_type', 'Thư mục') }}
							</a>
						</td>
						<td></td>
						<td>
							<a href="{{ MODULE_URL }}index/folder/{{ folder.getId }}{{ RTE_URL }}" title="{{ folder.getTitle }}">
								{{ folder.getDateTimeCreated }}
							</a>
						</td>
						<td>
							<div class="btn-group pull-right">
								<a href="#" class="btn btn-info" data-toggle="lightbox" data-remote="{{ MODULE_URL }}editFolder/{{ folder.getId }}" data-title="{{ LANG.t(REQUEST.vs(0) ~ '_rename_folder', 'Đổi tên thư mục') }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_rename_folder', 'Đổi tên thư mục') }}">
									<i class="fa fa-edit"></i>
								</a>
								<a href="#" class="btn btn-danger" data-target="#modal-confirm" data-toggle="modal" data-objname="{{ folder.getTitle }}" data-objurl="{{ MODULE_URL }}deleteFolder/{{ folder.getId }}{{ RTE_URL }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_delete_folder', 'Xóa thư mục') }}">
									<i class="fa fa-close">&nbsp;</i>
								</a>
							</div>
						</td>
					</tr>
				{% endfor %}
				{% for file in items %}
					<tr>
						<td>
							<input id="chkFile" name="chkId[]" class="minimal" type="checkbox" value="{{ file.getId }}">
						</td>
						<td class="file_image">
							{% if file.getImageUrl %}
								<a href="{{ file.getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ file.getFileName }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_view_image', 'Xem hình đầy đủ') }}">
									<img src="{{ file.getImageThumbUrl(100, 90) }}" alt="{{ file.getName }}" />
								</a>
							{% endif %}
						</td>
						<td>{{ file.getName }}</td>
						<td>{{ file.getExtension }}</td>
						<td>{{ file.getSizeFormatBytes }}</td>
						<td>{{ file.getDateTimeCreated }}</td>
						<td>
							<div class="btn-group pull-right">
								{% if RTE_URL %}
									<a href="#" class="btn btn-warning apply_img" title="{{ LANG.t(REQUEST.vs(0) ~ '_button_select_title', "Chọn file") }}" data-img-url="{{ file.getImageUrl }}">
										<i class="fa fa-check"></i>
									</a>
								{% endif %}
								{% if file.getImageUrl %}
									<a href="{{ file.getImageUrl }}" class="btn btn-success" data-toggle="lightbox" data-gallery="file_images_btns" data-title="{{ file.getFileName }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_view_image', 'Xem hình đầy đủ') }}">
										<i class="fa fa-eye"></i>
									</a>
								{% endif %}
								<a href="#" class="btn btn-info" data-toggle="lightbox" data-remote="{{ MODULE_URL }}editFile/{{ file.getId }}" data-title="{{ LANG.t(REQUEST.vs(0) ~ '_rename_file', 'Đổi tên file') }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_rename_file', 'Đổi tên file') }}">
									<i class="fa fa-edit"></i>
								</a>
								<a href="#" class="btn btn-danger" data-target="#modal-confirm" data-toggle="modal" data-objurl="{{ MODULE_URL }}delete/{{ file.getId }}/folder/{{ file.getCategoriesId }}{{ RTE_URL }}" data-objname="{{ file.getFileName }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_delete_file', 'Xóa file') }}">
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
                <button name="action_multi_copy" class="btn btn-info" type="submit" value="1" title="{{ LANG.t(REQUEST.vs(0) ~ '_button_copy_title', "Sao chép file") }}">
                	<i class="fa fa-copy"></i> {{ LANG.t(REQUEST.vs(0) ~ '_button_copy', "Sao chép") }}
                </button>
                <button name="action_multi_move" class="btn btn-primary" type="submit" value="1" title="{{ LANG.t(REQUEST.vs(0) ~ '_button_move_title', "Di chuyển file") }}">
                	<i class="fa fa-cut"></i> {{ LANG.t(REQUEST.vs(0) ~ '_button_move', "Di chuyển") }}
                </button>
                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{{ LANG.t('global_button_delete_title', "Xóa hết các mục đã chọn") }}">
                	<i class="fa fa-remove"></i> {{ LANG.t('global_button_delete', "Xóa") }}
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
initCheckAll('#form_multi_update_file', '#chkAllFile', '.chkFile');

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

	{% if RTE_URL %}
		$('.apply_img').click(function(){
	        var img_url = $(this).attr('data-img-url');
	        var dialogArguments = top.tinymce.activeEditor.windowManager.getParams();

	        dialogArguments.window.$('#' + dialogArguments.input).val(img_url);

	        top.tinymce.activeEditor.windowManager.close();
	    });
	{% endif %}
});
</script>
{% endblock custom_js %}
