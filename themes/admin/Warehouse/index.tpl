{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}assets/css/erp.css">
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
        <div class="box-body table-responsive no-padding">
            <div class="col-md-12">
                <table class="table dataTable table-responsive table-hover table-striped">
                    <thead>
                        <tr>
                            <th style="width: 50px">ID</th>
                            <th>{% lang warehouse_name = 'Tên kho hàng' %}</th>
                            <th style="width: 180px">{% lang warehouse_action = "Tác vụ" %}</th>
                            <th style="width: 120px">{% lang warehouse_phone = 'Điện thoại' %}</th>
                            <th style="width: 250px">{% lang warehouse_address = 'Địa chỉ' %}</th>
                            <th style="width: 100px">{% lang warehouse_creator = 'Người tạo' %}</th>
                            <th>{% lang warehouse_created_at = "Ngày tạo" %}</th>
                        </tr>
                    </thead>
                    <tbody>
                    {% for key, row in warehouses %}
                        <tr>
                            <td>{{ row.getId }}</td>
                            <td>{{ row.getTitle }}
                                <p class="help-block">{{ row.getDescription }}</p>
                            </td>
                            <td class="btn-group">
                                <a href="{{ MODULE_URL }}deposit/{{ row.getId }}" class="btn btn-info" title="{% lang warehouse_deposit_this = 'Nhập hàng vào kho này' %}"><i class="fa fa-sign-in"></i></a>
                                <a href="{{ MODULE_URL }}withdraw/{{ row.getId }}" class="btn btn-info" title="{% lang warehouse_withdraw_this = 'Xuất hàng trong kho này' %}"><i class="fa fa-sign-out"></i></a>
                                <a href="{{ MODULE_URL }}quantity/{{ row.getId }}" class="btn btn-info" title="{% lang warehouse_input_quantity = 'Điều chỉnh hàng tồn' %}"><i class="fa fa-tasks"></i></a>
                                <a href="{{ MODULE_URL }}tracking/{{ row.getId }}" class="btn btn-info" title="{% lang warehouse_view_tracking = 'Xem thống kê' %}"><i class="fa fa-list"></i></a>
                            </td>
                            <td>{{ row.getPhone }}</td>
                            <td>{{ row.getAddress }}</td>
                            <td>{{ row.getCreator.getFirstName }} {{ row.getCreator.getLastName }}</td>
                            <td>{{ row.getCreatedAt|date('d/m/Y') }}</td>
                        </tr>
                    {% endfor %}
                    </tbody>
                </table>
            </div>
        </div><!-- .box-body -->
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% endblock custom_js %}
