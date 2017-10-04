{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}assets/css/erp.css">
{% endblock %}
{% block header %}
    {% if pos.getId %}{% lang pos_edit_header = 'Chỉnh sửa cửa hàng' %}
    {% else %}{% lang pos_setup_header = 'Thiết lập cửa hàng' %}{% endif %}
{% endblock %}
{% block body %}<!-- Default box -->
<form id="frm-pos" name="frm" role="form" action="{{ MODULE_URL }}save/{{ pos.getId }}" method="post">
    <div class="col-lg-12" style="max-width: 1240px;">
        <div class="box box-info">
            <div class="box-header with-border">
                <i class="fa fa-info-circle text-light-blue"></i>
                <h3 class="box-title">
                    {% lang pos_info_title = 'Thông tin cửa hàng' %}
                </h3>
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
                <div class="nav-tabs-custom">
                    <ul class="nav nav-tabs">
                        <li class="active">
                            <a href="#pos-info" data-toggle="tab">{% lang pos_tab_general_info = 'Thông tin chung' %}</a>
                        </li>
                        <li>
                            <a href="#pos-target" data-toggle="tab">{% lang pos_tab_target = 'Thiết lập chỉ tiêu' %}</a>
                        </li>
                        <li>
                            <a href="#pos-warehouse" data-toggle="tab">{% lang pos_tab_warehouse = 'Kho hàng' %}</a>
                        </li>
                    </ul><!-- .nav nav-tabs -->
                    <div class="tab-content">
                        <div id="pos-info" class="tab-pane active">
                            {% include 'Pos/form.tab.info.tpl' %}
                        </div>
                        <div id="pos-target" class="tab-pane">
                            {% include 'Pos/form.tab.target.tpl' %}
                        </div>
                        <div id="pos-warehouse" class="tab-pane">
                            {% include 'Pos/form.tab.warehouse.tpl' %}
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
{% include 'partials/confirm.tpl' %}
{% include 'Pos/form.js.tpl' %}
{% include 'Admin/form.modal.tpl' %}
{% include 'Admin/form.modal.js.tpl' %}
{% include 'partials/slug.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}autonumeric/autoNumeric-min.js"></script>
{% include 'Warehouse/form.input.js.tpl' %}
{% include 'Warehouse/form.deposit.js.tpl' %}
{% include 'Warehouse/product.modal.tpl' %}
{% include 'Warehouse/product.modal.js.tpl' %}
{% include 'Product/Form/modal.tpl' %}
{% include 'Product/Form/modal.js.tpl' %}
{% endblock %}
