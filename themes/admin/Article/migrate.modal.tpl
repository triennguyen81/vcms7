<form id="frm-migrate" action="{{ MODULE_URL }}migrate" method="post">
<div id="modal-migrate" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">{% lang article_migrate = "Chuyển bài viết sang module khác" %}</h4>
      </div>
      <div class="modal-body">
        <p>{% lang article_migrate_help = "Tác vụ này sẽ chuyển bài viết sang module ảo khác sử dụng module Article. Để bắt đầu việc chuyển bài viết, bắt đầu bằng cách chọn Module bên dưới." %}</p>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Module</label>
                    <select style="width: 100%;" name="to_module" id="modules" class="select2 form-control">
                    </select>
                </div>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">{{ LANG.t('global_confirm_no',"Không") }}</button>
        <button type="submit" class="btn btn-primary">{{ LANG.t('article_migrate_btn',"Chuyển") }}</a>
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
    .done(function(result) {console.log("Loaded");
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
