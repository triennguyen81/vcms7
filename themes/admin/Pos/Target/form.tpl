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
    {% lang pos_target_header = 'Thiết lập chỉ tiêu' %}
{% endblock %}
{% block body %}<!-- Default box -->
<form id="frm-pos-target" name="frm" role="form" action="{{ MODULE_URL }}savetarget/{{ pos.getId }}" method="post">
    <div class="col-lg-12">
        <div class="box box-info">
            <div class="box-header with-border">
                <i class="fa fa-info-circle text-light-blue"></i>
                <h3 class="box-title">
                    {% lang pos_title = 'Cửa hàng' %}: <strong>{{ pos.getTitle }}</strong>
                </h3>
                <p class="help-block inline">
                    - <u>{% lang pos_phone = 'Điện thoại' %}</u>: {{ pos.getPhone }}
                    - <u>{% lang pos_address = 'Địa chỉ' %}</u>: {{ pos.getAddress }}
                    - <u>{% lang pos_email = 'Email' %}</u>: {{ pos.getEmail }}
                </p>
                <div id="sticker" class="pull-right">
                    <div class="pull-right btn-group">
                        <a href="{{ MODULE_URL }}all" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</a>
                        {% if not pos.getId %}
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_create = 'Tạo mới' %}</button>
                        {% else %}
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
                        {% endif %}
                    </div>
                </div>
            </div>
            <div class="box-body">
                <div class="row">
                    <div class="col-md-3 col-sm-5 col-xs-5 form-group" style="min-width: 250px">
                        <div class="input-group">
                            <div class="input-group-addon">
                                {% lang pos_title = 'Cửa hàng' %}:
                            </div>
                            <select id='pos-target-pos' class="form-control vs-select">
                                {% for row in poss %}
                                <option value="{{ row.getId }}"{{ row.getId==pos.getId?' selected':'' }}>{{ row.getTitle }}</option>
                                {% endfor %}
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-5 col-xs-5 form-group" style="min-width: 250px">
                        <div class="input-group">
                            <div class="input-group-addon">
                                 <i class="fa fa-calendar"></i>
                            </div>
                           <input id="pos-view-date" class="form-control" type="text" placeholder="{% lang noedit accounting_transaction_date_today = 'Hôm nay' %}" />
                        </div>
                    </div>
                </div>
                {% include 'partials/ajax.messagebox.tpl' %}
                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        <li class="active">
                            <a href="#pos-target-weekdays" data-toggle="tab">{% lang pos_tab_target_weekdays = 'Ngày trong tuần' %}</a>
                        </li>
                        <li>
                            <a href="#pos-target-days" data-toggle="tab">{% lang pos_tab_target_days = 'Ngày trong tháng' %}</a>
                        </li>
                    </ul><!-- .nav nav-tabs -->
                    <div class="tab-content">
                        <div id="pos-target-weekdays" class="tab-pane active">
                            <div class="table-responsive">
                            {% include 'Pos/Target/form.weekdays.tpl' %}
                            </div>
                        </div>
                        <div id="pos-target-days" class="tab-pane">
                            <div class="table-responsive">
                            {% include 'Pos/Target/form.days.tpl' %}
                            </div>
                        </div>
                    </div><!-- .tab-content -->
                </div><!-- .nav-tabs-custom -->
            </div>
            <div class="box-footer">
                <div class="pull-right btn-group">
                    <a href="{{ MODULE_URL }}all" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</a>
                    {% if not pos.getId %}
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_create = 'Tạo mới' %}</button>
                    {% else %}
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = 'Lưu' %}</button>
                    {% endif %}
                </div>
            </div>
        </div><!-- /.box -->
    </div>
</form>
{% endblock %}
{% block custom_js %}
{% include 'Pos/Target/form.js.tpl' %}
{% include 'Product/Form/modal.tpl' %}
{% include 'Product/Form/modal.js.tpl' %}
{% endblock %}
