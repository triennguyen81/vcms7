{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.css">
{% endblock %}
{% block header %}{% lang warehouse_tracking_header = 'Thống kê kho hàng' %}{% endblock %}
{% block body %}
<div class="col-lg-12" style="max-width: 800px">
    <div class="box box-info">
        <div class="box-header">
            <div class="pull-right">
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
            <div class="row">
                <div class="col-md-4 col-sm-6 col-xs-5 form-group" style="min-width: 300px">
                    <div class="input-group">
                        <div class="input-group-addon">
                            {% lang warehouse_title = 'Kho hàng' %}:
                        </div>
                        <select id='warehouse-tracking-view-pos' class="form-control vs-select">
                            {% for row in warehouses %}
                            <option value="{{ row.getId }}"{{ row.getId==pos.getId?' selected':'' }}>{{ row.getTitle }}</option>
                            {% endfor %}
                        </select>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 col-xs-5 form-group" style="min-width: 300px">
                    <div class="input-group">
                        <div class="input-group-addon">
                             <i class="fa fa-calendar"></i>
                        </div>
                       <input id="warehouse-tracking-view-date" class="form-control" type="text" placeholder="{% lang noedit accounting_transaction_date_today = "Hôm nay" %}" />
                    </div>
                </div>
            </div>
            <table class="table table-bordered table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 50px">{% lang global_header_number = 'STT' %}</th>
                        <th>{% lang warehouse_product = 'Sản phẩm' %}</th>
                        <th style="width: 120px">{% lang warehouse_deposit = 'Nhập kho' %}</th>
                        <th style="width: 120px">{% lang warehouse_current_quantity = 'Kiểm kê tồn kho' %}</th>
                        <th style="width: 120px">{% lang warehouse_product_unit = 'Đơn vị'%}</th>
                        <th style="width: 50px">{% lang warehouse_tracking_detail = 'Chi tiết' %}</th>
                    </tr>
                </thead>
                <tbody>
                {% for trackingRecord in warehouseStatistic.trackings %}
                    <tr>
                        <td>{{ loop.index }}</td>
                        <td><a data-target="btn-tracking-detail-{{ trackingRecord.tracking.getId }}" href="#" class="tracking-detail">{{ trackingRecord.tracking.getProductTitle }}</td>
                        <td align="right">{{ trackingRecord.deposit|number_format }}</td>
                        <td align="right">{{ trackingRecord.quantity|number_format }}</td>
                        <td align="center">{{ trackingRecord.tracking.unit.getTitle }}</td>
                        <td><button id="btn-tracking-detail-{{ trackingRecord.tracking.getId }}" data-id="{{ trackingRecord.tracking.getId }}" data-expand=false type="button" class="btn-tracking-detail btn btn-info"><i class="fa fa-list"></i></button></td>
                    </tr>
                {% endfor %}
                </tbody>
            </table>
        </div><!-- .box-body -->
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'Warehouse/tracking.js.tpl' %}
{% endblock custom_js %}
