{% extends CALL_FROM in ['banner', 'rte', 'form', 'setting', 'attribute'] ? 'ajax.tpl' : 'layout.tpl' %}
{% block header %}{{ LANG.t(REQUEST.vs(0) ~ '_header',"Quản lý file") }} {% endblock %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}sweetalert/dist/sweetalert.css">
{% include 'File/css.tpl' %}
<style type="text/css">
	.sticky-wrapper{
		float: left
	}
	.file_image img{
		max-width: 100px
	}
</style>
{% endblock custom_css %}
{% block body %}
<div class="col-md-12">
	<div class="box">
		<div class="box-header with-border">
			<div class="row">
				{% if not searching %}
				<div class="col-md-7 col-sm-7">
					<form id="form_upload_files" method="post" action="{{ MODULE_URL }}upload/{{ indexFolder.getId }}/{{ PARAM_URL }}" enctype="multipart/form-data">
						{% include 'File/form.upload.tpl' %}
					</form>
				</div>
				{% endif %}
				<div class="col-md-5 col-sm-5">
					<form id="form_popup_search_file" method="post" action="{{ MODULE_URL }}search/{{ PARAM_URL }}">
						{% include 'File/form_search.tpl' %}
					</form>
				</div>
			</div><!-- .row -->

			<ul id="list_file_input" class="list-group no-padding" style="margin: 5px 0"></ul>
			<button id="start_upload" class="btn btn-primary" style="display: none">{{ LANG.t('file_start_upload',"Bắt đầu tải file") }}</button>
		</div><!-- .box-header -->
	</div><!-- .box -->
<div class="row">
	<div class="col-md-8">
		<form id="form_multi_update_file" method="post" action="{{ MODULE_URL }}MultiUpdateFile/folder/{{ indexFolder.getId }}/{{ PARAM_URL }}">
		<div class="box box-info">
	        <div class="box-header with-border">
				<div id="sticker" class="input-group">
					{% if FILE_DATA_LIMIT > 1 %}
						<span class="input-group-addon">
							<input id="chkAllFile" name="chkAll" class="chkAllFile" type="checkbox">
						</span>
					{% endif %}
					<span class="input-group-btn">
						{% if CALL_FROM in ['banner','rte', 'form', 'setting', 'attribute'] %}
							<button id="btn_select_file" type="button" class="btn btn-warning" title="{{ LANG.t(REQUEST.vs(0) ~ '_button_select_title', "Chọn file") }}">
								<i class="fa fa-check"></i>
							</button>
						{% endif %}
		                {#<button name="action_multi_copy" class="btn btn-info" type="submit" value="1" title="{{ LANG.t(REQUEST.vs(0) ~ '_button_copy_title', "Sao chép file") }}">
		                	<i class="fa fa-copy"></i> {{ LANG.t(REQUEST.vs(0) ~ '_button_copy', "Sao chép") }}
		                </button>
		                <button name="action_multi_move" class="btn btn-primary" type="submit" value="1" title="{{ LANG.t(REQUEST.vs(0) ~ '_button_move_title', "Di chuyển file") }}">
		                	<i class="fa fa-cut"></i> {{ LANG.t(REQUEST.vs(0) ~ '_button_move', "Di chuyển") }}
		                </button>#}
		                <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{{ LANG.t('global_btn_delete_title', "Xóa hết các mục đã chọn") }}">
		                	<i class="fa fa-remove"></i> {{ LANG.t('global_btn_delete', "Xóa") }}
		                </button>
		            </span>
	            </div>
			</div><!-- .box-header -->
			<div class="box-body table-responsive no-padding">
				<table class="table table-hover table-striped">
					<thead>
						<tr>
							<th style="width: 40px;"></th>
							<th style="width: 120px; "></th>
							<th>{{ LANG.t(REQUEST.vs(0) ~ '_name', 'File name') }}</th>
							<th style="width: 120px;">{{ LANG.t('global_type', 'Type') }}</th>
							<th style="width: 120px;">{{ LANG.t('global_size', 'Size') }}</th>
							<th style="width: 120px">{{ LANG.t('global_date', 'Date') }}</th>
							<th style="width: 120px">{{ LANG.t('global_action', 'Action') }}</th>
						</tr>
					</thead>
					<tbody>
					{% if not isRoot and not searching %}
						<tr>
							<td></td>
							<td colspan="6">
								<a href="{{ MODULE_URL }}index/folder/{{ indexFolder.getParentId }}/{{ PARAM_URL }}" style="display: block" title="{{ LANG.t('global_back', 'Quay lại') }}">
									<i class="fa fa-long-arrow-left fa-3x"></i>
								</a>
							</td>
						</tr>
					{% endif %}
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
					{% for folder in listFolder %}
						<tr>
							<td></td>
							<td>
								<a href="{{ MODULE_URL }}index/folder/{{ folder.getId }}/{{ PARAM_URL }}" title="{{ folder.getTitle }}">
									<i class="fa fa-folder fa-2x icon-folder"></i>
								</a>
							</td>
							<td>
								<a href="{{ MODULE_URL }}index/folder/{{ folder.getId }}/{{ PARAM_URL }}" title="{{ folder.getTitle }}">
									{{ folder.getTitle }}
								</a>
							</td>
							<td>
								<a href="{{ MODULE_URL }}index/folder/{{ folder.getId }}/{{ PARAM_URL }}" title="{{ folder.getTitle }}">
									{{ LANG.t(REQUEST.vs(0) ~ '_folder_type', 'Thư mục') }}
								</a>
							</td>
							<td></td>
							<td>
								<a href="{{ MODULE_URL }}index/folder/{{ folder.getId }}/{{ PARAM_URL }}" title="{{ folder.getTitle }}">
									{{ folder.getDateTimeCreated }}
								</a>
							</td>
							<td>
								<div class="btn-group pull-right">
									<a href="#" class="btn btn-danger" data-target="#modal-confirm" data-toggle="modal" data-objname="{{ folder.getTitle }}" data-objurl="{{ MODULE_URL }}deleteFolder/{{ folder.getId }}/{{ PARAM_URL }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_delete_folder', 'Xóa thư mục') }}">
										<i class="fa fa-close">&nbsp;</i>
									</a>
								</div>
							</td>
						</tr>
					{% endfor %}
	                {% set fileIcon = {pdf:'pdf',doc:'word',docx:'word',xls:'excel',xlsx:'excel'} %}
					{% for file in items %}
						<tr>
							<td>
								{% set fileURL =  file.getImageUrl %}
								{% if fileURL is empty %}{% set fileURL = file.getUrl %}{% endif %}
								{% if CALL_FROM == 'rte' or FILE_DATA_LIMIT == 1 %}
									{% set typename = 'radio'%}
								{% else %}
									{% set typename = 'checkbox'%}
								{% endif %}
								<input name="chkId[]" class="chkFile" type="{{ typename }}" value="{{ file.getId }}" data-img-url="{{ fileURL }}">
							</td>
							<td class="file_image">

								{% if file.getExtension in fileIcon|keys %}
									<a class="js-open-modal btn" href="#" data-modal-id="popup1"> <i class="fa fa-file-{{ fileIcon[file.getExtension] }}-o fa-5x" aria-hidden="true" ></i></a>
									<div id="popup1" class="modal-box">
								  		<header> <a href="#" class="js-modal-close close">×</a>
								   			 <h3>{{ file.getName }}</h3>
								  		</header>
								  		<div class="modal-body">
								    		<iframe src="https://docs.google.com/viewer?url={{ROOT_URL}}{{ file.getImageUrl }}&embedded=true" width="100%"></iframe>
									  	</div>
								  		<footer> <a href="#" class="btn btn-small js-modal-close">Close</a> </footer>
									</div>
								{% else %}
									<a href="{{ file.getImageUrl }}" data-toggle="lightbox" data-gallery="file_images_imgs" data-title="{{ file.getFileName }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_view_image', 'Xem hình đầy đủ') }}">
										<img src="{{ file.getImageThumbUrl(100, 90) }}" alt="{{ file.getName }}" class="thumbnail" />
									</a>

								{% endif %}
							</td>
							<td>
								<p style="word-wrap: break-word; width: 300px;">{{ file.getName }}</p>
								<input type="text" class="form-control" name="urlImage" value="{{ ROOT_URL }}{{ file.getUrl }}"></td>
							<td>{{ file.getExtension }}</td>
							<td>{{ file.getSizeFormatBytes }}</td>
							<td>{{ file.getDateTimeCreated }}</td>
							<td>
								<div class="btn-group pull-right">
									<a href="{{ file.getUrl }}" class="btn btn-primary">
										<i class="fa fa-download">&nbsp;</i>
									</a>
									{% if CALL_FROM == 'rte' %}
										<a href="#" class="btn btn-warning apply_img" title="{{ LANG.t(REQUEST.vs(0) ~ '_button_select_title', "Chọn file") }}" data-img-url="{{ file.getImageUrl }}">
											<i class="fa fa-check"></i>
										</a>
									{% endif %}
									<a href="#" class="btn btn-danger" data-target="#modal-confirm" data-toggle="modal" data-objurl="{{ MODULE_URL }}delete/{{ file.getId }}/folder/{{ file.getCategoriesId }}/{{ PARAM_URL }}" data-objname="{{ file.getFileName }}" title="{{ LANG.t(REQUEST.vs(0) ~ '_delete_file', 'Xóa file') }}">
										<i class="fa fa-close">&nbsp;</i>
									</a>
								</div>
							</td>
						</tr>
					{% endfor %}
					</tbody>
				</table>
			</div><!-- .box-body -->
			<div class="box-footer"></div><!-- .box-footer -->
		</div><!-- .box-info -->
		</form>
	</div>
	<div class="col-md-4">
		<div class="box box-default">
            <div class="box-header with-border">
              <h3 class="box-title">Dung Lượng</h3>

              <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                </button>
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
	              <div class="info-box bg-red">
	            	<span class="info-box-icon"><i class="fa fa-hdd-o" aria-hidden="true"></i></span>
		            <div class="info-box-content">
		              <span class="info-box-text">Tổng Dung Lượng</span>
		              <span class="info-box-number">{{totalDisk}}</span>

		              <div class="progress">
		                <div class="progress-bar" style="width: 100%"></div>
		              </div>
		              <span class="progress-description">
		                    Bạn có {{totalDisk}} trên hosting
		                  </span>
		            </div>
			            <!-- /.info-box-content -->
				</div>
				<div class="info-box bg-yellow">
				            <span class="info-box-icon"><i class="fa fa-hdd-o" aria-hidden="true"></i></span>

				            <div class="info-box-content">
				              <span class="info-box-text">Dung Lượng Đã Dùng</span>
				              <span class="info-box-number">{{usedDisk}}</span>

				              <div class="progress">
				                <div class="progress-bar" style="width: {{percentUsed}}%"></div>
				              </div>
				              <span class="progress-description">
				                    Đã dùng {{percentUsed}}%
				                  </span>
				            </div>
				            <!-- /.info-box-content -->
				</div>
				<div class="info-box bg-green">
				            <span class="info-box-icon"><i class="fa fa-battery-empty" aria-hidden="true"></i></span>

				            <div class="info-box-content">
				              <span class="info-box-text">Dung Lượng Trống</span>
				              <span class="info-box-number">{{freeDisk}}</span>

				              <div class="progress">
				                <div class="progress-bar" style="width: {{percentFree}}%"></div>
				              </div>
				              <span class="progress-description">
				                    Còn Trống {{percentFree}}%
				                  </span>
				            </div>
				            <!-- /.info-box-content -->
				</div>
    		</div>
                <!-- /.col -->
          </div>
	  </div>
  </div>
</div>
{% endblock body %}

{% block custom_js %}
{% include 'partials/confirm.tpl' %}
<script src="{{ VENDOR_THEME_URL }}sweetalert/dist/sweetalert.min.js" type="text/javascript"></script>
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
initCheckAll('#form_multi_update_file', '#chkAllFile', '.chkFile');

jQuery(function ($) {
    $(document).ready(function() {
    	{% set topSpacing = CALL_FROM in ['rte', 'form'] ? 10 : 60 %}
        $("#sticker").sticky({topSpacing: {{ topSpacing }}, zIndex: 999});
    });
});
</script>
<script>
$(function(){

var appendthis =  ("<div class='modal-overlay js-modal-close'></div>");

	$('a[data-modal-id]').click(function(e) {
		e.preventDefault();
    $("body").append(appendthis);
    $(".modal-overlay").fadeTo(500, 0.7);
    //$(".js-modalbox").fadeIn(500);
		var modalBox = $(this).attr('data-modal-id');
		$('#'+modalBox).fadeIn($(this).data());
	});


$(".js-modal-close, .modal-overlay").click(function() {
    $(".modal-box, .modal-overlay").fadeOut(500, function() {
        $(".modal-overlay").remove();
    });

});

$(window).resize(function() {
    $(".modal-box").css({
        top: -100,
    });
});

$(window).resize();

});
</script>
{% include 'File/js.tpl' %}
{% endblock custom_js %}
