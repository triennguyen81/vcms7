{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.css">
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}assets/css/erp.css">
<style type="text/css">
td input.form-control { padding: 6px 5px; text-align: right; }
input[type=number]::-webkit-outer-spin-button,
input[type=number]::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
input[type=number] {
    -moz-appearance:textfield;
}
</style>
{% endblock %}
{% block header %}
    {% lang warehouse_target_header = 'Thiết lập chỉ tiêu' %}
{% endblock %}
{% block body %}<!-- Default box -->
<form id="frm-warehouse-target" name="frm" role="form" action="{{ MODULE_URL }}savetarget/{{ warehouse.getId }}" method="post">
    <div class="col-lg-12">
        <div class="box box-info">
            <div class="box-header with-border">
                <i class="fa fa-info-circle text-light-blue"></i>
                <h3 class="box-title">
                    {% lang warehouse_title = 'Cửa hàng' %}: <strong>{{ warehouse.getTitle }}</strong>
                </h3>
                <p class="help-block inline">
                    - <u>{% lang warehouse_phone = 'Điện thoại' %}</u>: {{ warehouse.getPhone }}
                    - <u>{% lang warehouse_address = 'Địa chỉ' %}</u>: {{ warehouse.getAddress }}
                    - <u>{% lang warehouse_email = 'Email' %}</u>: {{ warehouse.getEmail }}
                </p>
                <div id="sticker" class="pull-right">
                    <div class="pull-right btn-group">
                        <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</a>
                        {% if not warehouse.getId %}
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_create = 'Tạo mới' %}</button>
                        {% else %}
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
                        {% endif %}
                    </div>
                </div>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-md-4 col-sm-5 col-xs-5 form-group" style="min-width: 250px">
                        <div class="input-group">
                            <div class="input-group-addon">
                                {% lang warehouse_title = 'Cửa hàng' %}:
                            </div>
                            <select id='warehouse-target-pos' class="form-control vs-select">
                                {% for row in warehouses %}
                                <option value="{{ row.getId }}"{{ row.getId==warehouse.getId?' selected':'' }}>{{ row.getTitle }}</option>
                                {% endfor %}
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-3 col-xs-5 form-group" style="max-width: 220px">
                        <div class="input-group">
                            <div class="input-group-addon">
                                {% lang warehouse_benchmark_days = 'Số ngày cân đối' %}:
                            </div>
                            <input style="text-align: right;" type="number" class="warehouse-field-autosave form-control" data-field="benchmark_days" data-id="{{ warehouse.getId }}" value="{{ warehouse.getBenchmarkDays }}" />
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-3 col-xs-5 form-group" style="max-width: 220px">
                        <div class="input-group">
                            <div class="input-group-addon">
                                {% lang warehouse_order_days = 'Số ngày đặt hàng' %}:
                            </div>
                            <input style="text-align: right;" type="number" class="warehouse-field-autosave form-control" data-field="order_days" data-id="{{ warehouse.getId }}" value="{{ warehouse.getOrderDays }}" />
                        </div>
                    </div>
                </div>
                {% include 'partials/ajax.messagebox.tpl' %}
                <div class="table-responsive">
                {% include 'Warehouse/Target/form.weekdays.tpl' %}
                </div>
            </div>
            <div class="box-footer">
                <div class="pull-right btn-group">
                    <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</a>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
                </div>
            </div>
        </div><!-- /.box -->
    </div>
</form>
{% endblock %}
{% block custom_js %}
{% include 'Warehouse/Target/form.js.tpl' %}
{% include 'Warehouse/product.modal.tpl' %}
{% include 'Warehouse/product.modal.js.tpl' %}
{% endblock %}
