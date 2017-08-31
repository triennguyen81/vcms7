{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}bootstrap-daterangepicker/daterangepicker.css">
{% endblock %}
{% block header %}{% lang pos_list_header = 'Quản lý cửa hàng' %}{% endblock %}
{% block body %}
<div class="col-lg-12">
    <div class="box box-info">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue text-light-red"></i>
            <h3 class="box-title">{% lang pos_list = 'Danh sách Cửa hàng' %}</h3>
            <div class="pull-right box-tools">
                {% hasperm 'pos/create' %}<a href="{{ MODULE_URL }}create" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang global_btn_create = 'Thêm mới' %}</a>{% endperm %}
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body no-padding">
            {% include 'Pos/list.filter.tpl' %}
            {% include 'partials/paging.tpl' %}
            <table class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 50px">
                            <a title="{% lang noedit global_sort_by_this_column = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}all&sort=id{{ REQUEST.get('order') == '' ? '&order=desc' }}">ID</a>
                        </th>
                        <th>
                            <a title="{% lang noedit global_sort_by_this_column = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}all&sort=title{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang pos_name = 'Tên cửa hàng' %}</a>
                        </th>
                        <th style="min-width: 135px">{% lang pos_action = "Tác vụ" %}</th>
                        <th class="hidden-xs" style="width: 120px">{% lang pos_phone = 'Điện thoại' %}</th>
                        <th class="hidden-xs" style="width: 200px">{% lang pos_address = 'Địa chỉ' %}</th>
                        <th class="hidden-xs">
                            <a title="{% lang noedit global_sort_by_this_column = "Sắp xếp theo cột này" %}" href="{{ MODULE_URL }}all&sort=id{{ REQUEST.get('order') == '' ? '&order=desc' }}">{% lang pos_created_at = "Ngày tạo" %}</a>
                        </th>
                        {% hasperm 'pos/edit' %}<th style="width: 80px"><hasperm>{% lang global_status = 'Trạng thái' %}</hasperm></th>{% endperm %}
                        {% hasperm 'pos/edit' %}<th style="width: 80px"><hasperm>{% lang pos_edit = 'Sửa' %}</hasperm></th>{% endperm %}
                        {% if ADMIN.hasPermission('pos/delete') or ADMIN.hasPermission('pos/trash') %}<th style="width: 100px">{% lang pos_delete = 'Xoá' %}</th>{% endif %}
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
                        {% if ADMIN.hasPermission('pos/delete') or ADMIN.hasPermission('pos/trash') %}<td class="btn-group">
                            {% hasperm 'pos/trash' %}<a class="btn btn-default" data-objact="delete" data-objname="{{ row.getFirstName }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#">
                                <i class="fa fa-trash">&nbsp;</i></a>{% endperm %}
                            {% hasperm 'pos/delete' %}<a class="btn btn-danger" data-objact="delete" data-objname="{{ row.getFirstName }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#">
                                <i class="fa fa-close">&nbsp;</i></a>{% endperm %}
                        </td>{% endif %}
                    </tr>
                {% endfor %}
                </tbody>
            </table>
        </div><!-- .box-body -->
        <div class="box-footer">
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box -->
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'Pos/list.js.tpl' %}
{% endblock custom_js %}
