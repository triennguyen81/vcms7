{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}assets/css/erp.css">
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}Warehouse/assets/css/warehouse.css">
{% endblock %}
{% block header %}{% lang warehouse_index_header = 'Quản lý kho hàng' %}{% endblock %}
{% block body %}
<div class="col-lg-12" style="max-width: 1200px">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue text-light-red"></i>
            <h3 class="box-title">{% lang warehouse_list = 'Danh sách kho hàng' %}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <table class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 50px">ID</th>
                        <th>{% lang warehouse_name = 'Tên kho hàng' %}</th>
                        <th class="warehouse-list-action" style="width: 260px">{% lang warehouse_action = 'Tác vụ' %}</th>
                        <th class="hidden-xs" style="width: 120px">{% lang warehouse_phone = 'Điện thoại' %}</th>
                        <th class="hidden-xs hidden-sm" style="width: 250px">{% lang warehouse_address = 'Địa chỉ' %}</th>
                        <th class="hidden-xs" style="width: 100px">{% lang warehouse_creator = 'Người tạo' %}</th>
                        <th class="hidden-xs">{% lang warehouse_created_at = 'Ngày tạo' %}</th>
                    </tr>
                </thead>
                <tbody>
                {% for key, row in warehouses %}
                    <tr>
                        <td>{{ row.getId }}</td>
                        <td>{{ row.getTitle }}
                            <p class="help-block">{{ row.getDescription }}</p>
                            <div class="btn-group warehouse-list-action-mobile">
                                {% hasperm 'warehouse/deposit' %}
                                <a href="{{ MODULE_URL }}deposit/{{ row.getId }}" class="btn btn-info" title="{% lang warehouse_deposit_this = 'Nhập hàng vào kho này' %}"><i class="fa fa-sign-in"></i></a>
                                {% endperm %}
                                {% hasperm 'warehouse/withdraw' %}
                                <a href="{{ MODULE_URL }}withdraw/{{ row.getId }}" class="btn btn-info" title="{% lang warehouse_withdraw_this = 'Xuất hàng trong kho này' %}"><i class="fa fa-sign-out"></i></a>
                                {% endperm %}
                                {% hasperm 'warehouse/quantity' %}
                                <a href="{{ MODULE_URL }}quantity/{{ row.getId }}" class="btn btn-info" title="{% lang warehouse_input_quantity = 'Kiểm kê kho hàng' %}"><i class="fa fa-tasks"></i></a>
                                {% endperm %}
                                {% hasperm 'warehouse/tracking' %}
                                <a href="{{ MODULE_URL }}tracking/{{ row.getId }}" class="btn btn-info" title="{% lang warehouse_view_tracking = 'Xem thống kê' %}"><i class="fa fa-list"></i></a>
                                {% endperm %}
                                {% hasperm 'warehouse/stock' %}
                                <a href="{{ MODULE_URL }}stock/{{ row.getId }}" class="btn btn-info" title="{% lang noedit warehouse_stock_title = 'Quản lý đặt hàng' %}"><i class="fa fa-list-alt"></i></a>
                                {% endperm %}
                                {% hasperm 'warehouse/target/edit' %}
                                <a href="{{ MODULE_URL }}target/{{ row.getId }}" class="btn btn-info" title="{% lang noedit warehouse_target_title = 'Thiết lập chỉ tiêu cho kho hàng' %}"><i class="fa fa-calendar"></i></a>
                                {% endperm %}
                            </div>
                        </td>
                        <td class="btn-group warehouse-list-action" align="center">
                            {% hasperm 'warehouse/deposit' %}
                            <a href="{{ MODULE_URL }}deposit/{{ row.getId }}" class="btn btn-info" title="{% lang warehouse_deposit_this = 'Nhập hàng vào kho này' %}"><i class="fa fa-sign-in"></i></a>
                            {% endperm %}
                            {% hasperm 'warehouse/withdraw' %}
                            <a href="{{ MODULE_URL }}withdraw/{{ row.getId }}" class="btn btn-info" title="{% lang warehouse_withdraw_this = 'Xuất hàng trong kho này' %}"><i class="fa fa-sign-out"></i></a>
                            {% endperm %}
                            {% hasperm 'warehouse/quantity' %}
                            <a href="{{ MODULE_URL }}quantity/{{ row.getId }}" class="btn btn-info" title="{% lang warehouse_input_quantity = 'Kiểm kê kho hàng' %}"><i class="fa fa-tasks"></i></a>
                            {% endperm %}
                            {% hasperm 'warehouse/tracking' %}
                            <a href="{{ MODULE_URL }}tracking/{{ row.getId }}" class="btn btn-info" title="{% lang warehouse_view_tracking = 'Xem thống kê' %}"><i class="fa fa-list"></i></a>
                            {% endperm %}
                            {% hasperm 'warehouse/stock' %}
                            <a href="{{ MODULE_URL }}stock/{{ row.getId }}" class="btn btn-{{ row.isNeededToOrder?'danger':'info' }}" title="{% lang noedit warehouse_stock_title = 'Quản lý đặt hàng' %}: {% if row.isNeededToOrder %}{% lang warehouse_stock_needed_order = 'Cần đặt hàng' %}{% else %}{% lang warehouse_stock_no_needed_order = 'Không cần đặt hàng' %}{% endif %}"><i class="fa fa-list-alt"></i></a>
                            {% endperm %}
                            {% hasperm 'warehouse/target/edit' %}
                            <a href="{{ MODULE_URL }}target/{{ row.getId }}" class="btn btn-info" title="{% lang noedit warehouse_target_title = 'Thiết lập chỉ tiêu cho kho hàng' %}"><i class="fa fa-calendar"></i></a>
                            {% endperm %}
                        </td>
                        <td class="hidden-xs">{{ row.getPhone }}</td>
                        <td class="hidden-xs hidden-sm">{{ row.getAddress }}</td>
                        <td class="hidden-xs">{{ row.getCreator.getFirstName }} {{ row.getCreator.getLastName }}</td>
                        <td class="hidden-xs">{{ row.getCreatedAt|date('d/m/Y') }}</td>
                    </tr>
                {% endfor %}
                </tbody>
            </table>
        </div><!-- .box-body -->
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/modal.confirm.tpl' %}
{% endblock custom_js %}
