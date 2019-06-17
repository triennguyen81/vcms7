<div class="col-md-12">
<div class="box box-info{% if not path %} collapsed-box{% endif %}">
    <div class="box-header with-border">
        <i data-widget="collapse" class="fa fa-plus-circle text-light-blue"></i>
        <h3 class="box-title">{% lang path_create = 'Tạo Đường Dẫn Mới' %}</h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
        </div>
    </div>
    <div class="box-body">
        <form action="{{ MODULE_URL }}index" method="post">
        <div class="col-md-4">
            <div class="form-group">
                <label for="real">{% lang path_real = 'Đường dẫn nguồn' %}</label>
                <input id="real" type="text" class="form-control" name="real" value="{{ path.getReal }}" />
                <p class="help-block">{% lang path_real_help = 'Đường dẫn theo module hệ thống. Ví dụ: products/detail/123' %}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="alias">{% lang path_alias = 'Đường dẫn đích' %}</label>
                <input id="alias" type="text" class="form-control" name="alias" value="{{ path.getAlias }}" />
                <p class="help-block">{% lang path_alias_help = 'Đường dẫn hiển thị. Lưu ý: Hệ thống sẽ tự động điều chỉnh nếu đường dẫn bị trùng lặp. Ví dụ: san-pham/ten-san-pham' %}</p>
            </div>
        </div>
        <div class="col-md-3">
            <label>&nbsp</label>
            <div class="btn-group" style="width: 100%">
                <button type="submit" name="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
                <button type="reset" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</button>
            </div>
        </div>
    </div>
    </form>
    </div>
</div>
