<div class="row">
<div class="col-md-12">
	<div class="box box-info">
        <div class="box-header with-border">
			<div class="pull-left">
				<form id="form_upload_files" method="post" action="{{ MODULE_URL }}upload" enctype="multipart/form-data">
					<div class="btn btn-default btn-file">
						<i class="fa fa-upload"></i> {{ LANG.t(REQUEST.vs(0) ~ '_upload_file',"Tải file") }}
						<input id="files_to_upload" type="file" name="files[]" multiple="">
					</div>

					<button type="button" class="btn btn-default" title="{{ LANG.t(REQUEST.vs(0) ~ '_add_folder',"Add new folder") }}">
						<i class="fa fa-plus"></i> <i class="fa fa-folder-open"></i>
					</button>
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
</div>
{% include 'partials/global_js.tpl' %}
<script type="text/javascript">
checkAll();
</script>