{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.css">
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}assets/css/erp.css">
{% endblock %}
{% block header %}{% lang pos_sale_view_header = 'Hoạt động bán hàng' %}{% endblock %}
{% block body %}
<div class="col-lg-12" style="max-width: 1000px">
    <div class="box box-info">
        <div class="box-header">
            <div class="pull-right btn-group">
                <a href="{{ MODULE_URL }}all" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = 'Quay lại' %}</a>
                {% hasperm 'pos/sale/lock' %}
                <a data-toggle="modal" data-target="#modal-pos-lock" href="#" title="{% lang pos_sale_lock_title = 'Khoá dữ liệu hoạt động bán hàng' %}" data-url="{{ MODULE_URL }}sale/lock/{{ pos.getId }}" class="btn btn-primary"><i class="fa fa-lock"></i> {% lang pos_btn_lock = 'Khoá dữ liệu' %}</a>
                {% endperm %}
            </div>
            <i class="fa fa-list text-light-blue"></i>
            <h3 class="box-title">
                {% if pos.getId %}{% lang pos_title = 'Cửa hàng' %}: {{ pos.getTitle }}
                {% else %}{% lang pos_sale_view_all = 'Toàn bộ cửa hàng' %}{% endif %}
            </h3>
            <p class="help-block">
                {% if pos.getPhone is not empty %}<u>{% lang pos_phone = 'Điện thoại' %}</u>: {{ pos.getPhone }}{% endif %}
                {% if pos.getAddress is not empty %}- <u>{% lang pos_address = 'Địa chỉ' %}</u>: {{ pos.getAddress }}{% endif %}
                {% if pos.getEmail is not empty %}- <u>{% lang pos_email = 'Email' %}</u>: {{ pos.getEmail }}{% endif %}
            </p>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="row form-group">
                <div class="col-md-4 col-sm-6 col-xs-5 form-group" style="min-width: 300px">
                    <div class="input-group">
                        <div class="input-group-addon">
                            {% lang pos_title = 'Cửa hàng' %}:
                        </div>
                        <select id='pos-sale-view-pos' class="form-control vs-select">
                            <option value="">{% lang pos_view_all = 'Tất cả' %}</option>
                            {% for row in poss %}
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
                       <input id="pos-sale-view-date" class="form-control" type="text" placeholder="{% lang noedit accounting_transaction_date_today = 'Hôm nay' %}" />
                    </div>
                </div>
                <div class="col-md-2 btn-group">
                    <a href="{{ MODULE_URL }}sale/view/{{ pos.getId }}" title="{% lang noedit pos_sale_view_by_order = 'Xem theo hoạt động' %}" class="btn btn-default{{ REQUEST.get('view') is empty?' active' }}"><i class="fa fa-list"></i></a>
                    <a href="{{ MODULE_URL }}sale/view/{{ pos.getId }}&view=target" title="{% lang noedit pos_sale_view_by_target = 'Xem theo chỉ tiêu' %}" class="btn btn-default{{ REQUEST.get('view') is not empty?' active' }}"><i class="fa fa-line-chart"></i></a>
                </div>
            </div>
            <div class="table-responsive">
            {% if REQUEST.get('view') is empty %}
                {% include 'Pos/Sale/view.records.tpl' %}
            {% else %}
                {% include 'Pos/Sale/view.targets.tpl' %}
            {% endif %}
            </div>
        </div><!-- .box-body -->
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/modal.confirm.tpl' %}
{% include 'Pos/Sale/lock.modal.tpl' %}
{% include 'Pos/Sale/view.js.tpl' %}
{% endblock custom_js %}
