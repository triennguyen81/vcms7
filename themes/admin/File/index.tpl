{% extends 'layout.tpl' %}

{% block header %}{{ LANG.t(REQUEST.vs(0) ~ '_header',"Quản lý file") }} {% endblock %}
{% block custom_css %}
<style type="text/css">
	.file_image img{
		max-width: 100px
	}
</style>
{% endblock custom_css %}
{% block body %}
<div class="col-md-12">
	<div class="box box-info">
        <div class="box-header with-border">
			<div class="pull-left">
				<form id="form_upload_files" method="post" action="{{ MODULE_URL }}upload" enctype="multipart/form-data">
					<div class="btn btn-default btn-file">
						<i class="fa fa-upload"></i> {{ LANG.t(REQUEST.vs(0) ~ '_upload_file',"Tải file") }}
						<input id="files_to_upload" type="file" name="files[]" multiple="">
					</div>

					<button type="button" class="btn btn-default" title="{{ LANG.t(REQUEST.vs(0) ~ '_add_folder',"Add new folder") }}" data-toggle="lightbox" data-remote="{{ MODULE_URL }}folder/{{ indexFolder.getId }}" data-title="{{ LANG.t(REQUEST.vs(0) ~ '_insert_folder_name',"Nhập tên thư mục") }}">
						<i class="fa fa-plus"></i> <i class="fa fa-folder-open"></i>
					</button>
					<button class="btn btn-primary" data-remote="{{ MODULE_URL }}popup" data-toggle="lightbox" data-width="960">Chọn file</button>
				</form>
			</div><!-- .pull-left -->
			<div class="pull-right">
				<input class="form-control" placeholder="Text filter..."></input>
			</div>

			<div class="clearfix"></div>

			<ul id="list_file_input" class="list-group no-padding" style="margin: 5px 0"></ul>
			<button id="start_upload" class="btn btn-primary" style="display: none">{{ LANG.t(REQUEST.vs(0) ~ '_start_upload',"Start upload") }}</button>
		</div><!-- .box-header -->
		<div class="box-body table-responsive no-padding">
			<table class="table table-hover">
				<tr>
					<th><input name="chkAll" class="minimal" type="checkbox"></th>
					<th></th>
					<th>{{ LANG.t(REQUEST.vs(0) ~ '_name', 'File name') }}</th>
					<th>{{ LANG.t('global_type', 'Type') }}</th>
					<th>{{ LANG.t('global_size', 'Size') }}</th>
					<th>{{ LANG.t('global_date', 'Date') }}</th>
					<th>{{ LANG.t('global_action', 'Action') }}</th>
				</tr>
				{% if not root %}
					<tr>
						<td></td>
						<td colspan="6">
							<a href="{{ MODULE_URL }}index/folder/{{ indexFolder.getParentId }}">
								<i class="fa fa-long-arrow-left fa-3x"></i><br/>
								{{ LANG.t('global_back', 'Quay lại')}}
							</a>
						</td>
					</tr>
				{% endif %}
				{% for folder in listFolder %}
					<tr>
						<td></td>
						<td>
							<a href="{{ MODULE_URL }}index/folder/{{ folder.getId }}">
								<i class="fa fa-folder fa-3x"></i>
							</a>
						</td>
						<td>
							<a href="{{ MODULE_URL }}index/folder/{{ folder.getId }}">
								{{ folder.getTitle }}
							</a>
						</td>
						<td>{{ LANG.t(REQUEST.vs(0) ~ '_folder_type', 'Thư mục') }}</td>
						<td></td>
						<td>{{ folder.getDateTimeCreated }}</td>
						<td></td>
					</tr>
				{% endfor %}
				{% for file in items %}
					<tr>
						<td>
							<input name="chkId[]" class="minimal" type="checkbox" value="{{ file.getId }}">
						</td>
						<td class="file_image">
							<img src="{{ file.getImageThumbUrl(100, 90) }}" alt="{{ file.getName }}">
						</td>
						<td>{{ file.getName }}</td>
						<td>{{ file.getExtension }}</td>
						<td>{{ file.getSizeFormatBytes }}</td>
						<td>{{ file.getDateTimeCreated }}</td>
						<td></td>
					</tr>
				{% endfor %}
			</table>
		</div><!-- .box-body -->
		<div class="box-footer">

		</div><!-- .box-footer -->
	</div><!-- .box-info -->
</div>
{% endblock body %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript">
checkAll();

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
