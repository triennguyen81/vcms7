<form id="frm-file-upload" method="post" action="{{ MODULE_URL }}upload/{{ REQUEST.vs(1) ~ browserUrl }}" enctype="multipart/form-data">
	<div class="row">
		<div class="col-md-12">
			<div class="form-group btn-group">
				<button type="button" class="btn btn-default" title="{% lang file_add_folder = 'Tạo folder mới' %}" data-toggle="lightbox" data-remote="{{ MODULE_URL }}folder/create" data-title="{% lang file_add_folder_title = 'Tạo thư mục mới trong' %}: <small class='label bg-aqua'>{% if not currentFolder.isRoot %}{{ currentFolder.getTitle }}{% else %}{% lang file_root_folder = 'Thư mục gốc' %}{% endif %}</small>">
				    <i class="fa fa-plus"></i> <i class="fa fa-folder-open"></i>
				</button>
				<div class="btn btn-default btn-file">
					<i class="fa fa-upload"></i> {% lang file_upload = 'Tải file' %}
					<input id="file-upload" type="file" name="files[]" multiple="">
				</div>
				{% if REQUEST.vs(1) != 'browser' %}
				<button type="button" class="btn btn-default" title="{% lang noedit file_import_folder = 'Đồng bộ file từ thư mục' %}" data-toggle="lightbox" data-remote="{{ MODULE_URL }}import" data-title="{% lang noedit file_import_folder = 'Đồng bộ file từ thư mục' %}"><i class="fa fa-download"></i></button>
				{% if ADMIN.isRoot %}<button type="button" class="btn btn-default" title="{% lang noedit file_folder_reset = 'Thiết lập lại cấu trúc thư mục' %}" data-toggle="lightbox" data-remote="{{ MODULE_URL }}folder/resetform" data-title="{% lang noedit file_folder_reset = 'Thiết lập lại cấu trúc thư mục' %}"><i class="fa fa-refresh"></i></button>{% endif %}
				{% endif %}
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			{% include 'File/form.upload.list.tpl' %}
		</div>
	</div>
</form>
