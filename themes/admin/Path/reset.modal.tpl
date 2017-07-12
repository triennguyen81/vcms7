<style type="text/css">
.variable-hint { margin-bottom: 20px; }
.variable-hint li { float: left; }
.variable-hint li:nth-child(odd) { clear: both; width: 110px; font-weight: bold; }
.variable-hint li:nth-child(even) { list-style: none; }
.variable-hint li:last-child { clear: both; list-style: none; padding-bottom: 20px; }
</style>
<form id="frm-reset-path" action="{{ BASE_URL }}path/reset" method="post">
    <input type="hidden" name="module" value="{{ REQUEST.vs(0) }}" />
<div id="modal-reset-path" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">{% lang path_reset = "Thiết lập lại đường dẫn" %}</h4>
      </div>
      <div class="modal-body">
        <p>{% lang path_reset_help = "Tác vụ này sẽ thiết lập lại đường dẫn cho toàn bộ nội dung của module này. Để bắt đầu việc thiết lập, bắt đầu bằng cách chỉnh sửa cấu trúc đường dẫn bên dưới." %}</p>
        <ul class="variable-hint">
            <li>%category%</li><li>: Đường dẫn danh mục</li>
            <li>%date%</li><li>: Cấu trúc ngày tháng</li>
            <li>%detail%</li><li>: Cấu trúc module detail</li>
            <li>%itemname%</li><li>: Tiêu đề nội dung</li>
            <li>%modulename%</li><li>: Tên module</li>
            <li></li>
        </ul>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label>Cấu trúc đường dẫn</label>
                    <input class="form-control" type="text" name="format" value="{{ SETTING.s(REQUEST.vs(0)~'_slug_format','%detail%/%itemname%') }}" />
                </div>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-close"></i> {% lang global_cancel = "Bỏ qua" %}</button>
        <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> {% lang path_reset_btn = "Thiết lập" %}</a>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</form>
<script type="text/javascript">
$('#frm-migrate').submit(function(e){
    var $url = $(this).attr('action')+'&'+$('#form_multi_update_articles').serialize();
    $(this).attr('action',$url);
});
$('#modal-migrate').on('show.bs.modal', function (event) {
    var $url = "{{ MODULE_URL }}modules";
    $.get($url)
    .done(function(result) {
        if(result.status === true) {
            $('#modules').html('');
            $.each(result.data, function(moduleClass, moduleName){
                $('#modules').append('<option value="'+moduleClass+'">'+moduleName+'</option>');
            });
        }
        else {
            notie.alert(3, result.message, 3);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus, 3);
    });
})
</script>
