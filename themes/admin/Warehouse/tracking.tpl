{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.css">
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}assets/css/erp.css">
{% endblock %}
{% block header %}{% lang warehouse_tracking_header = 'Thống kê kho hàng' %}{% endblock %}
{% block body %}
<div class="col-lg-12" style="max-width: 1200px">
    <div class="box box-info">
        <div class="box-header">
            <div class="pull-right btn-group">
                <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = 'Quay lại' %}</a>
                {% hasperm 'warehouse/tracking/lock' %}
                <a data-toggle="modal" data-target="#modal-warehouse-lock" href="#" title="{% lang warehouse_lock_title = 'Khoá dữ liệu kho hàng' %}" data-url="{{ MODULE_URL }}lock/{{ warehouse.getId }}" class="btn btn-primary"><i class="fa fa-lock"></i> {% lang warehouse_btn_lock = 'Khoá dữ liệu' %}</a>
                {% endperm %}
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
                <div class="col-md-4 col-sm-6 col-xs-5 form-group" style="min-width: 300px">
                    <div class="input-group">
                        <div class="input-group-addon">
                             <i class="fa fa-calendar"></i>
                        </div>
                       <input id="warehouse-tracking-view-date" class="form-control" type="text" placeholder="{% lang noedit accounting_transaction_date_today = "Hôm nay" %}" />
                    </div>
                </div>
                <div class="col-md-2 btn-group">
                    <a href="{{ MODULE_URL }}tracking/{{ warehouse.getId }}" title="{% lang noedit warehouse_tracking_view_by_time = 'Xem theo hoạt động' %}" class="btn btn-default{{ REQUEST.get('view') is empty?' active' }}"><i class="fa fa-list"></i></a>
                    <a href="{{ MODULE_URL }}tracking/{{ warehouse.getId }}&view=tracking" title="{% lang noedit warehouse_tracking_view_by_product = 'Xem theo nguyên vật liệu' %}" class="btn btn-default{{ REQUEST.get('view') is not empty?' active' }}"><i class="fa fa-archive"></i></a>
                </div>
            </div>
            <div class="table-responsive">
                {% if REQUEST.get('view') is empty %}
                    {% include 'Warehouse/tracking.times.tpl' %}
                {% else %}
                    {% include 'Warehouse/tracking.trackings.tpl' %}
                {% endif %}
            </div>
        </div><!-- .box-body -->
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'Warehouse/lock.modal.tpl' %}
{% include 'Warehouse/tracking.js.tpl' %}
{% endblock custom_js %}
