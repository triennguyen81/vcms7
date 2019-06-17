<form enctype="multipart/form-data" id="frm-import" action="{{ MODULE_URL }}import" method="post">
<div id="modal-import" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">{% lang virtual_import_header = 'Nạp dữ liệu module ảo' %}</h4>
      </div>
      <div class="modal-body">
        <p>{% lang virtual_import_desc = 'Bạn đang sử dụng chức năng nạp dữ liệu danh sách module ảo thông qua file XML. <b>Lưu ý</b> rằng, những module đã tồn tại trùng class sẽ được bỏ qua và không được nạp.' %}</p>
        <div class="form-group">
            <label>{% lang virtual_import_file = 'Chọn file nạp dữ liệu' %}</label>
            <input id="import-file" name="import_file" class="form-control" type="file" />
            <p class="help-block">{% lang virtual_import_file_help = 'Chỉ chấp nhập file với định dạng XML' %}. <b id="file-msg" class="text-red"></b></p>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">{% lang global_btn_cancel = 'Bỏ qua' %}</button>
        <button type="submit" class="btn btn-primary">{% lang virtual_import_btn = 'Nạp dữ liệu' %}</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</form>
