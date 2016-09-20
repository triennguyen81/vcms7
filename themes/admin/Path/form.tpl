<div class="col-md-12">
<div class="box box-info{% if not edit %} collapsed-box{% endif %}">
    <div class="box-header with-border">
        {% if not edit %}<i data-widget="collapse" class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">{% if not edit %}{% lang path_create = "Tạo Đường Dẫn Mới" %}
            {% else %}{% lang path_edit = "Chỉnh Sửa Đường Dẫn" %}{% endif %}
        </h3>
        <div class="box-tools pull-right">
            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-{% if not edit %}plus{% else %}minus{% endif %}"></i></button>
            <button type="button" class="btn btn-box-tool" data-widget="remove"><i class="fa fa-remove"></i></button>
        </div>
    </div>
    <div class="box-body">
        <form action="{{ MODULE_URL }}index" method="post">
        {% if data.getId %}<input type="hidden" name="paths_id" value="{{ data.getId }}" />{% endif %}
        <div class="col-md-4">
            <div class="form-group">
                <label>{% lang path_real = "Đường dẫn nguồn" %}</label>
                <input type="text" class="form-control" name="paths_real" value="{{ data.getReal }}" />
                <p class="help-block">{% lang path_real_help = "Đường dẫn theo module hệ thống. Ví dụ: products/detail/123" %}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label>{% lang path_alias = "Đường dẫn đích" %}</label>
                <input type="text" class="form-control" name="paths_alias" value="{{ data.getAlias }}" />
                <p class="help-block">{% lang path_alias_help = "Đường dẫn hiển thị. Lưu ý: Hệ thống sẽ tự động điều chỉnh nếu đường dẫn bị trùng lặp. Ví dụ: san-pham/ten-san-pham" %}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="btn-padding"></div>
            <button type="submit" name="submit" class="btn btn-primary">
                {% if not edit %}{% lang path_add_btn = "Thêm mới" %}
                {% else %}{% lang path_edit_btn = "Sửa" %}{% endif %}
            </button>
            {% if not edit %}<button type="reset" class="btn btn-default">{% lang path_cancel_btn = "Bỏ qua" %}</button>
            {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default">{% lang path_cancel_btn = "Bỏ qua" %}</button>{% endif %}
        </div>
    </div>
    </form>
    </div>
</div>
