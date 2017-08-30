{% extends 'layout.tpl' %}
{% block header %}{% lang pos_index_header = 'Quản lý cửa hàng' %}{% endblock %}
{% block body %}
<div class="col-lg-12">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue text-light-red"></i>
            <h3 class="box-title">{% lang pos_list = 'Danh sách Cửa hàng' %}</h3>
            <div class="pull-right">
                {% hasperm 'pos/create' %}<a href="{{ MODULE_URL }}create" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang global_btn_create = 'Thêm mới' %}</a>{% endperm %}
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <table class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 50px">ID</th>
                        <th>{% lang pos_name = 'Tên cửa hàng' %}</th>
                        <th>{% lang pos_action = "Tác vụ" %}</th>
                        <th class="hidden-xs" style="width: 120px">{% lang pos_phone = 'Điện thoại' %}</th>
                        <th class="hidden-xs" style="width: 200px">{% lang pos_address = 'Địa chỉ' %}</th>
                        <th class="hidden-xs">{% lang pos_created_at = "Ngày tạo" %}</th>
                        {% hasperm 'pos/edit' %}<th style="width: 80px"><hasperm>{% lang global_status = 'Trạng thái' %}</hasperm></th>{% endperm %}
                        {% hasperm 'pos/edit' %}<th style="width: 50px"><hasperm>{% lang pos_edit = 'Sửa' %}</hasperm></th>{% endperm %}
                        {% hasperm 'pos/delete' %}<th style="width: 50px"><hasperm>{% lang pos_delete = 'Xoá' %}</hasperm></th>{% endperm %}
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
                            <a href="{{ MODULE_URL }}sale/add/{{ row.getId }}" class="btn btn-info" title="{% lang noedit pos_input_sale = 'Ghi nhận bán hàng' %}"><i class="fa fa-usd"></i></a>
                            <a href="{{ MODULE_URL }}sale/view/{{ row.getId }}" class="btn btn-info" title="{% lang noedit pos_view_sale = 'Xem hoạt động bán hàng' %}"><i class="fa fa-list"></i></a>
                            {% hasperm 'pos/target/edit' %}
                            <a href="{{ MODULE_URL }}target/{{ row.getId }}" class="btn btn-info" title="{% lang noedit pos_sale_target_day_title = 'Thiết lập chỉ tiêu theo ngày' %}"><i class="fa fa-calendar"></i></a>
                            {% endperm %}
                        </td>
                        <td class="hidden-xs">{{ row.getPhone }}</td>
                        <td class="hidden-xs">{{ row.getAddress }}</td>
                        <td class="hidden-xs">{{ row.getCreatedAt|date('d/m/Y') }}</td>

                        {% hasperm 'pos/edit' %}<td><hasperm><a class="vs-status" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang noedit global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang noedit global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a></hasperm></td>{% endperm %}
                        {% hasperm 'pos/edit' %}<td><hasperm><a href="{{ MODULE_URL }}edit/{{ row.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></hasperm></td>{% endperm %}
                        {% hasperm 'pos/delete' %}<td><hasperm><a data-objact="delete" data-objname="{{ row.getFirstName }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#">
                                <i class="text-red fa fa-2x fa-close">&nbsp;</i>
                            </a>
                        </hasperm></td>{% endperm %}
                    </tr>
                {% endfor %}
                </tbody>
            </table>
        </div><!-- .box-body -->
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% endblock custom_js %}
