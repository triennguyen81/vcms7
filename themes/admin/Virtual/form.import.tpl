<form enctype="multipart/form-data" id="frm-import" action="{{ MODULE_URL }}import" method="post">
<input id="import-id" type="hidden" name="language_id" value="" />
<div id="modal-import" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">{% lang language_import_header = 'Nạp dữ liệu cho ngôn ngữ' %}: <b id="h4-name"></b></h4>
      </div>
      <div class="modal-body">
        <p>{% lang language_import_desc = 'Bạn đang sử dụng chức năng nạp dữ liệu ngôn ngữ thông qua file XML. Vui lòng chọn chính xác và hiểu các tuỳ chọn dưới đây để <b>tránh thất thoát dữ liệu</b>.' %}</p>
        <div class="form-group">
            <label>{% lang language_import_file = 'Chọn file nạp dữ liệu' %}</label>
            <input id="import-file" name="import_file" class="form-control" type="file" />
            <p class="help-block">{% lang language_import_file_help = 'Chỉ chấp nhập file với định dạng XML' %}. <b id="file-msg" class="text-red"></b></p>
        </div>
        <div class="form-group">
            <label>{% lang language_import_type = 'Kiểu nạp dữ liệu' %}</label>
            <div class="col-md-12">
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="import_type" value="0" /> {% lang language_import_type_new = 'Nạp mới hoàn toàn' %}
                        <p class="help-block">{% lang language_import_type_new_help = 'Tất cả dữ liệu cũ sẽ bị xoá và nạp dữ liệu mới theo file' %}</p>
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="import_type" value="1" checked /> {% lang language_import_type_change = 'Thay dữ liệu mới' %}
                        <p class="help-block">{% lang language_import_type_change_help = 'Dữ liệu cũ được giữ, dữ liệu trùng lặp thay mới bằng dữ liệu từ file' %}</p>
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="import_type" value="2" /> {% lang language_import_type_add = 'Giữ dữ liệu cũ' %}
                        <p class="help-block">{% lang language_import_type_help = 'Giữ dữ liệu cũ, dữ liệu trùng lặp từ file sẽ không được nạp' %}</p>
                    </label>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label>{% lang language_import_langtype = 'Loại ngôn ngữ' %}</label>
            <div class="col-md-12">
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="language_type" value="0" checked /> {% lang language_import_langtype_both = 'Cả hai' %}
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="language_type" value="1" /> {% lang language_import_langtype_admin = 'Chỉ Admin' %}
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="language_type" value="2" /> {% lang language_import_langtype_public = 'Chỉ Public' %}
                    </label>
                </div>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">{% lang language_cancel_btn = 'Bỏ qua' %}</button>
        <button type="submit" class="btn btn-primary">{% lang language_import_btn = 'Nạp dữ liệu' %}</a>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</form>
