<div class="form-group">
	<div class="btn btn-default btn-file">
		<i class="fa fa-upload"></i> {{ LANG.t(REQUEST.vs(0) ~ '_upload_file',"Tải file") }}
		<input id="files_to_upload" type="file" name="files[]" multiple="">
	</div>
	<button type="button" class="btn btn-default" title="{{ LANG.t(REQUEST.vs(0) ~ '_add_folder',"Add new folder") }}" data-toggle="lightbox" data-remote="{{ MODULE_URL }}folder/{{ indexFolder.getId }}" data-title="{{ LANG.t(REQUEST.vs(0) ~ '_insert_folder_name',"Nhập tên thư mục") }}">
		<i class="fa fa-plus"></i> <i class="fa fa-folder-open"></i>
	</button>
	<button type="button" class="btn btn-default" title="{{ LANG.t(REQUEST.vs(0) ~ '_import_folder',"Đồng bộ file từ thư mục") }}" data-toggle="lightbox" data-remote="{{ MODULE_URL }}import/{{ indexFolder.getId }}" data-title="{{ LANG.t(REQUEST.vs(0) ~ '_import_folder',"Đồng bộ file từ thư mục") }}">
		<i class="fa fa-download"></i>
	</button>
	<a class="btn btn-default" title="{{ LANG.t(REQUEST.vs(0) ~ '_delete_empty_folder',"Xoá các thư mục rỗng") }}" href="{{ MODULE_URL }}cleanemptyfolder">
		<i class="fa fa-trash"></i>
	</a>
</div>
