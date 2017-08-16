{% extends 'layout.tpl' %}
{% block header %}{% lang warehouse_index_header = 'Quản lý kho hàng' %}{% endblock %}
{% block body %}
<div class="col-lg-12">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue text-light-red"></i>
            <h3 class="box-title">{% lang warehouse_list = 'Danh sách kho hàng' %}</h3>
            {% hasperm 'warehouse/create' %}
            <div class="pull-right">
                <hasperm><a href="{{ MODULE_URL }}create" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang global_btn_create = 'Thêm mới' %}</a></hasperm>
            </div>
            {% endperm %}
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <div class="col-md-12">
                <table class="table dataTable table-responsive table-hover table-striped">
                    <thead>
                        <tr>
                            <th style="width: 50px">ID</th>
                            <th>{% lang warehouse_name = 'Tên kho hàng' %}</th>
                            <th style="width: 200px">{% lang warehouse_phone = 'Điện thoại' %}</th>
                            <th style="width: 200px">{% lang warehouse_address = 'Địa chỉ' %}</th>
                            <th style="width: 100px">{% lang warehouse_creator = 'Người tạo' %}</th>
                            <th>{% lang warehouse_created_at = "Ngày tạo" %}</th>
                            <th style="width: 100px">{% lang warehouse_action = "Tác vụ" %}</th>
                            <th style="width: 80px">{% lang global_status = 'Trạng thái' %}</th>
                            <th style="width: 50px">{% lang warehouse_edit = 'Sửa' %}</th>
                            <th style="width: 50px">{% lang warehouse_delete = 'Xoá' %}</th>
                        </tr>
                    </thead>
                    <tbody>
                    {% for key, row in warehouses %}
                        <tr>
                            <td>{{ row.getId }}</td>
                            <td>{{ row.getTitle }}
                                <p class="help-block">{{ row.getDescription }}</p>
                            </td>
                            <td>{{ row.getPhone }}</td>
                            <td>{{ row.getAddress }}</td>
                            <td>{{ row.getCreator.getFirstName }} {{ row.getCreator.getLastName }}</td>
                            <td>{{ row.getCreatedAt|date('d/m/Y') }}</td>
                            <td class="btn-group">
                                <a href="{{ MODULE_URL }}deposit/{{ row.getId }}" class="btn btn-default" title="{% lang warehouse_deposit_this = 'Nhập hàng vào kho này' %}"><i class="fa fa-sign-in"></i></a>
                                <a href="{{ MODULE_URL }}quantity/{{ row.getId }}" class="btn btn-default" title="{% lang warehouse_input_quantity = 'Điều chỉnh hàng tồn' %}"><i class="fa fa-tasks"></i></a>
                            </td>
                            <td><a class="vs-status" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a></td>
                            <td><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                            <td><a data-objact="delete" data-objname="{{ row.getFirstName }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#">
                                    <i class="text-red fa fa-2x fa-close">&nbsp;</i>
                                </a>
                            </td>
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
