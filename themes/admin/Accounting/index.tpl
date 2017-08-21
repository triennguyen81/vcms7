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
                            <th>{% lang accouting_name = 'Tên tài khoản' %}</th>
                            <th>{% lang accounting_action = "Tác vụ" %}</th>
                            <th>{% lang accounting_currency = "Tiền tệ" %}</th>
                            <th>{% lang accounting_owner = "Chủ tài khoản" %}</th>
                            <th>{% lang accounting_created_at = "Ngày tạo" %}</th>
                            <th style="width: 80px">{% lang global_status = 'Trạng thái' %}</th>
                            <th style="width: 50px">{% lang pos_edit = 'Sửa' %}</th>
                            <th style="width: 50px">{% lang pos_delete = 'Xoá' %}</th>
                        </tr>
                    </thead>
                    <tbody>
                    {% for key, row in accountings %}
                        <tr>
                            <td>{{ row.getId }}</td>
                            <td>{{ row.getTitle }}
                                <p class="help-block">{{ row.getDescription }}</p>
                            </td>
                            <td class="btn-group">
                                <a href="{{ MODULE_URL }}transaction/{{ row.getId }}" class="btn btn-info" title="{% lang accounting_create_transaction = 'Ghi nhận thu/chi cho tài khoản này' %}"><i class="fa fa-exchange"></i></a>
                                <a href="{{ MODULE_URL }}view/{{ row.getId }}" class="btn btn-info" title="{% lang accounting_view_transaction = 'Xem giao dịch của tài khoản này' %}"><i class="fa fa-list-alt"></i></a>
                            </td>
                            <td>{{ row.currency.getIsoCode }} ({{ row.currency.getSymbol }})
                                <p class="help-block">{{ row.currency.getTitle }}</p>
                            </td>
                            <td>{{ row.owner.getFirstName }} {{ row.owner.getLastName }}</td>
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
