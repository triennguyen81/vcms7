<form action="{{ MODULE_URL }}migrate" method="post">
<div id="modal-migrate" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">{% lang category_migrate = "Chuyển danh mục sang module khác" %}</h4>
      </div>
      <div class="modal-body">
        <p>{% lang category_migrate_help = "Tác vụ này sẽ chuyển danh mục đến vị trí bất kỳ của một module khác. Lưu ý rằng nếu bạn chuyển danh mục có chứa danh mục khác, toàn bộ danh mục con cũng sẽ bị chuyển theo. Để bắt đầu việc chuyển danh mục, bắt đầu bằng cách chọn Module bên dưới." %}</p>
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Danh mục cần chuyển</label>
                    <select style="width: 100%;" class="form-control select2" name="migrate_category">
                        {% for key, row in list %}
                        {% if not row.isRoot %}<option value="{{ row.getId }}">{{ row.getCategoryTitle() }}</option>{% endif %}
                        {% endfor %}
                    </select>
                    <label>Module</label>
                    <select style="width: 100%;" name="to_module" id="modules" class="select2 form-control">
                    </select>
                </div>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">{{ LANG.t('global_confirm_no',"Không") }}</button>
        <button type="submit" class="btn btn-primary">{{ LANG.t('category_migrate_btn',"Chuyển") }}</a>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</form>
<script type="text/javascript">
$('#modal-migrate').on('show.bs.modal', function (event) {
    var $url = "{{ MODULE_URL }}modules";
    $.get($url)
    .done(function(result) {
        if(result.status === true) {
            $('#modules').html('');
            $.each(result.data, function(key,value){
                $('#modules').append('<option value="'+key+'">'+value+'</option>');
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
