<form id="frm" action="{{ MODULE_URL }}save/{{ exchange.getId }}" method="post">
<div class="box box-info">
    <div class="box-header with-border">
        {% if not exchange.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">{% if not exchange.getId %}{% lang stock_exchange_create = 'Tạo sàn mới' %}
            {% else %}{% lang stock_exchange_edit = 'Chỉnh sửa sàn: ' %}<b>{{ exchange.getCode }}</b>{% endif %}
        </h3>
    </div>
    <div class="box-body">
        <div class="form-group">
            <label>{% lang stock_exchange_code = 'Mã sàn' %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
            <input type="text" class="form-control" name="code" value="{{ exchange.getCode }}" />
            <p class="help-block">Mã sàn chứng khoán. Ví dụ: HOSE.</p>
        </div>
        <div class="form-group">
            <label>{% lang stock_exchange_name = 'Tên sàn' %}</label>
            <input type="text" class="form-control" name="name" value="{{ exchange.getName }}" />
            <p class="help-block">Tên sàn chứng khoán. Ví dụ: Sàn chứng khoán TPHCM.</p>
        </div>
        <div class="form-group">
            <label>{% lang stock_exchange_description = 'Mô tả' %}</label>
            <textarea type="text" class="form-control" name="description" value="{{ exchange.getDescription }}"></textarea>
            <p class="help-block">Mô tả ngắn gọn.</p>
        </div>
    </div><!-- .box-body -->
    <div class="box-footer">
        <div class="btn-group pull-right">
            <a href="{{ MODULE_URL }}" class="btn btn-default" title="{% lang noedit global_btn_cancel = 'Bỏ qua' %}"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</a>
            <button type="submit" name="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
        </div>
    </div><!-- .box-footer -->
</div>
</form>
