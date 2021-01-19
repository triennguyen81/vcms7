<form enctype="multipart/form-data" id="frm-import" action="{{ MODULE_URL }}importservice" method="post">
<div id="modal-import" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">{% lang Business_import_header = 'Nạp dữ liệu' %}</h4>
      </div>
      <div class="modal-body">
        <p>{% lang product_import_desc = 'Bạn đang sử dụng chức năng nạp dữ liệu sản phẩm thông qua file Excel. <b>Lưu ý</b> rằng, tên cột của file import phải chính xác với tên cột của file export. Sản phẩm sẽ được chỉnh sửa theo thông tin từ file excel tương ứng với giá trị của cột id.' %}</p>
        <div class="form-group">
            <label>{% lang business_import_file = 'Chọn file nạp dữ liệu' %}</label>
            <input id="import-file" name="import_file" class="form-control" type="file" />
            <p class="help-block">{% lang business_import_file_help = 'Chỉ chấp nhập file với định dạng Excel' %}. <b id="file-msg" class="text-red"></b></p>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">{% lang global_btn_cancel = 'Bỏ qua' %}</button>
        <button type="submit" class="btn btn-primary">{% lang product_import_btn = 'Nạp dữ liệu' %}</a>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</form>
