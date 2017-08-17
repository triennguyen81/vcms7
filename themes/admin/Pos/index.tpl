{% extends 'layout.tpl' %}
{% block header %}{% lang pos_index_header = 'Quản lý cửa hàng' %}{% endblock %}
{% block body %}
<div class="col-lg-12">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue text-light-red"></i>
            <h3 class="box-title">{% lang pos_list = 'Danh sách Cửa hàng' %}</h3>
            <div class="pull-right">
                <a href="{{ MODULE_URL }}create" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang global_btn_create = 'Thêm mới' %}</a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <div class="col-md-12">
                <table class="table dataTable table-responsive table-hover table-striped">
                    <thead>
                        <tr>
                            <th style="width: 50px">ID</th>
                            <th>{% lang pos_name = 'Tên cửa hàng' %}</th>
                            <th>{% lang pos_action = "Tác vụ" %}</th>
                            <th style="width: 200px">{% lang pos_phone = 'Điện thoại' %}</th>
                            <th style="width: 200px">{% lang pos_address = 'Địa chỉ' %}</th>
                            <th>{% lang pos_created_at = "Ngày tạo" %}</th>
                            <th style="width: 80px">{% lang global_status = 'Trạng thái' %}</th>
                            <th style="width: 50px">{% lang pos_edit = 'Sửa' %}</th>
                            <th style="width: 50px">{% lang pos_delete = 'Xoá' %}</th>
                        </tr>
                    </thead>
                    <tbody>
                    {% for key, row in poss %}
                        <tr>
                            <td>{{ row.getId }}</td>
                            <td>{{ row.getTitle }}
                                <p class="help-block">{{ row.getDescription }}</p>
                            </td>
                            <td class="btn-group">
                                <a href="{{ MODULE_URL }}sale/{{ row.getId }}" class="btn btn-info" title="{% lang pos_input_sale = 'Ghi nhận bán hàng' %}"><i class="fa fa-usd"></i></a>
                                <a href="{{ MODULE_URL }}quantity/{{ row.getId }}" class="btn btn-info" title="{% lang warehouse_input_quantity = 'Điều chỉnh hàng tồn' %}"><i class="fa fa-tasks"></i></a>
                            </td>
                            <td>{{ row.getPhone }}</td>
                            <td>{{ row.getAddress }}</td>
                            <td>{{ row.getCreatedAt|date('d/m/Y') }}</td>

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
