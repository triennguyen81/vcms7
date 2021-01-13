<form id="frm" action="{{ MODULE_URL }}saveaddress/{{ address.getId }}" method="post">
{% if address.getId %}<input type="hidden" name="id" value="{{ address.id }}" />{% endif %}
<div class="box box-info">
    <div class="box-header with-border">
        {% if not address.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">{% if not address.getId %}{% lang address_create = 'Tạo địa chỉ mới' %}
            {% else %}{% lang address_edit = 'Chỉnh sửa địa chỉ: ' %}<b>{{ address.title }}</b>{% endif %}
        </h3>
    </div>
    <div class="box-body">
        <div class="form-group">
            <label>{% lang address_label = 'Địa chỉ' %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control" name="address" value="{{ address.getAddress }}" />
        </div>
        <div class="form-group">
            <label>{% lang global_order = 'Thứ tự' %}</label>
            <input type="text" class="form-control" name="order" value="{{ address.getOrder }}" />
            <p class="help-block">{% lang global_order_help = 'Nhập vào số thứ tự để sắp xếp. Thứ tự càng cao sẽ được ưu tiên sắp xếp trước.' %}</p>
        </div>
        <div class="form-group">
            <label>{% lang global_status = 'Trạng thái' %}</label>
            <div class="radio">
                <label class="no-padding">
                    <input type="radio" name="status" value="1"{{ address.getStatus or address.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = 'Kích hoạt' %}
                </label>
            </div>
            <div class="radio">
                <label class="no-padding">
                    <input type="radio" name="status" value="0"{{ address.getStatus is defined and address.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = 'Vô hiệu hóa' %}
                </label>
            </div>
        </div>
    </div><!-- .box-body -->
    <div class="box-footer">
        <div class="btn-group pull-right">
            <a href="{{ MODULE_URL }}address" class="btn btn-default" title="{% lang noedit global_btn_cancel = 'Bỏ qua' %}"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</a>
            <button type="submit" name="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
        </div>
    </div><!-- .box-footer -->
</div>
</form>
