<form id="frm" action="{{ MODULE_URL }}save/{{ crontask.getId }}" method="post">
{% if crontask.getId %}<input type="hidden" name="id" value="{{ crontask.id }}" />{% endif %}
<div class="box box-info">
    <div class="box-header with-border">
        {% if not crontask.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">{% if not crontask.getId %}{% lang crontask_create = 'Tạo tác vụ mới' %}
            {% else %}{% lang crontask_edit = 'Chỉnh sửa tác vụ: ' %}<b>{{ crontask.getName }}</b>{% endif %}
        </h3>
    </div>
    <div class="box-body">
        <div class="form-group">
            <label>{% lang crontask_title = 'Tên tác vụ' %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control" name="name" value="{{ crontask.getName }}" />
        </div>
        <div class="form-group">
            <label>{% lang crontask_path = 'Đường dẫn' %}</label>
            <input type="text" class="form-control" name="path" value="{{ crontask.getPath }}" />
            <p class="help-block">{% lang crontask_path_help = 'Nhập vào đường dẫn thực thi tác vụ' %}</p>
        </div>
        <div class="form-group">
            <label>{% lang adminmenu_status = 'Trạng thái' %}</label>
            <div class="radio">
                <label class="no-padding">
                    <input type="radio" name="status" value="1"{{ crontask.getStatus or crontask.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = 'Kích hoạt' %}
                </label>
            </div>
            <div class="radio">
                <label class="no-padding">
                    <input type="radio" name="status" value="0"{{ crontask.getStatus is defined and crontask.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = 'Vô hiệu hóa' %}
                </label>
            </div>
        </div>
    </div><!-- .box-body -->
    <div class="box-footer">
        <button type="submit" name="submit" class="btn btn-primary">
            {% if not crontask.getId %}{% lang global_btn_add = 'Thêm mới' %}
            {% else %}{% lang global_btn_edit = 'Sửa' %}{% endif %}
        </button>
        {% if not crontask.getId %}<button type="reset" class="btn btn-default pull-right">{% lang global_btn_cancel = 'Bỏ qua' %}</button>
        {% else %}<a href="{{ MODULE_URL }}" class="btn btn-default pull-right" title="{% lang noedit global_btn_cancel = 'Bỏ qua' %}">{% lang global_btn_cancel = 'Bỏ qua' %}</a>{% endif %}
    </div><!-- .box-footer -->
</div>
</form>
