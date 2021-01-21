<form id="frm" action="{{ MODULE_URL }}saveservicegroup/{{ group.getId }}" method="post">
{% if group.getId %}<input type="hidden" name="id" value="{{ group.id }}" />{% endif %}
<div class="box box-info">
    <div class="box-header with-border">
        {% if not group.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">{% if not group.getId %}{% lang business_service_group_create = 'Tạo nhóm mới' %}
            {% else %}{% lang business_service_group_edit = 'Chỉnh sủa nhóm: ' %}<b>{{ group.title }}</b>{% endif %}
        </h3>
    </div>
    <div class="box-body">
        <div class="form-group">
            <label>{% lang business_service_group_name = 'Tên nhóm' %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control" name="name" value="{{ group.getName }}" required />
        </div>
        <div class="form-group">
            <label>{% lang business_service_group_code = 'Mã nhóm' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input required type="text" class="form-control" name="code" value="{{ group.getCode }}" />
            <p class="help-block">{% lang global_order_help = 'Nhập vào mã nhóm để lấy giá trị import từ excel.' %}</p>
        </div>
        <div class="form-group">
            <label for="type">{% lang business_service_group_type = 'Loại nhóm' %} </label>
            <select name="type" id="type" class="form-control">
                <option value="1" {{ group.getType == 1 ? 'selected' : '' }}>{% lang busbusiness_service_group_service = 'DV CNTT' %}</option>
                <option value="2" {{ group.getType == 2 ? 'selected' : '' }}> {% lang business_service_group_product = 'SP CNTT' %}</option>
            </select>
        </div>
        <div class="form-group">
            <label>{% lang global_description = 'Mô tả' %}</label>
            <textarea name="description" id="description" cols="30" rows="3" class = "form-control">{{ group.getDescription }}</textarea>
        </div>
        <div class="form-group">
            <label>{% lang global_status = 'Trạng thái' %}</label>
            <div class="radio">
                <label class="no-padding">
                    <input type="radio" name="status" value="1"{{ group.getStatus or group.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = 'Kích hoạt' %}
                </label>
            </div>
            <div class="radio">
                <label class="no-padding">
                    <input type="radio" name="status" value="0"{{ group.getStatus is defined and group.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = 'Vô hiệu hóa' %}
                </label>
            </div>
        </div>
    </div><!-- .box-body -->
    <div class="box-footer">
        <div class="btn-group pull-right">
            <a href="{{ MODULE_URL }}group" class="btn btn-default" title="{% lang noedit global_btn_cancel = 'Bỏ qua' %}"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</a>
            <button type="submit" name="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
        </div>
    </div><!-- .box-footer -->
</div>
</form>
