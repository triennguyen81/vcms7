{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.css">
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}assets/css/erp.css">
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}Warehouse/assets/css/warehouse.css">
{% endblock %}
{% block header %}{% lang warehouse_stock_header = 'Quản lý đặt hàng' %}{% endblock %}
{% block body %}
<div class="col-lg-12" style="max-width: 800px">
    <div class="box box-info">
        <div class="box-header">
            <div class="pull-right btn-group">
                <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = 'Quay lại' %}</a>
            </div>
            <i class="fa fa-list text-light-blue"></i>
            <h3 class="box-title">{% lang warehouse_title = 'Kho hàng' %}: {{ warehouse.getTitle }}</h3>
            <p class="help-block">
                {% if warehouse.getPhone is not empty %}<u>{% lang warehouse_phone = 'Điện thoại' %}</u>: {{ warehouse.getPhone }}{% endif %}
                {% if warehouse.getAddress is not empty %}- <u>{% lang warehouse_address = 'Địa chỉ' %}</u>: {{ warehouse.getAddress }}{% endif %}
                {% if warehouse.getEmail is not empty %}- <u>{% lang warehouse_email = 'Email' %}</u>: {{ warehouse.getEmail }}{% endif %}
            </p>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="row form-group">
                <div class="col-md-4 col-sm-6 col-xs-5 form-group" style="min-width: 300px">
                    <div class="input-group">
                        <div class="input-group-addon">
                            {% lang warehouse_title = 'Kho hàng' %}:
                        </div>
                        <select id='warehouse-tracking-view-warehouse' class="form-control vs-select">
                            <option value="{{ warehouse.getId }}">{{ warehouse.getTitle }}</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                {% include 'Warehouse/Stock/list.tpl' %}
            </div>
        </div><!-- .box-body -->
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/modal.confirm.tpl' %}
{% include 'Warehouse/lock.modal.tpl' %}
{% include 'Warehouse/tracking.js.tpl' %}
{% endblock custom_js %}
