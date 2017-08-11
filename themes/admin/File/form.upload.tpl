<form id="frm-upload" method="post" action="{{ MODULE_URL }}upload/{{ currentFolder.getId }}/{{ PARAM_URL }}" enctype="multipart/form-data">
	<div class="form-group btn-group">
		<div class="btn btn-default btn-file">
			<i class="fa fa-upload"></i> {{ LANG.t(REQUEST.vs(0) ~ '_upload_file',"Tải file") }}
			<input id="file-upload" type="file" name="files[]" multiple="">
		</div>
		<button type="button" class="btn btn-default" title="{% lang file_add_folder = 'Tạo folder mới' %}" data-toggle="lightbox" data-remote="{{ MODULE_URL }}folder/{{ currentFolder.getId }}" data-title="{% lang file_add_folder_title = 'Tạo thư mục mới trong' %}: <small class='label bg-aqua'> {% if currentFolder.getId %}{{ currentFolder.getTitle }}{% else %}{% lang file_root_folder = 'Thư mục gốc' %}{% endif %} </small>">
			<i class="fa fa-plus"></i> <i class="fa fa-folder-open"></i>
		</button>
		<button type="button" class="btn btn-default" title="{{ LANG.t(REQUEST.vs(0) ~ '_import_folder',"Đồng bộ file từ thư mục") }}" data-toggle="lightbox" data-remote="{{ MODULE_URL }}import/{{ currentFolder.getId }}" data-title="{{ LANG.t(REQUEST.vs(0) ~ '_import_folder',"Đồng bộ file từ thư mục") }}">
			<i class="fa fa-download"></i>
		</button>
	</div>
</form>
