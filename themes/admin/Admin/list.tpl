{% extends 'layout.tpl' %}
{% block header %}{% lang admin_header = 'Tài khoản quản trị viên' %}{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang admin_list = 'Danh sách Quản trị viên' %}</h3>
            <div class="pull-right">
                <a href="{{ MODULE_URL }}create" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang admin_add_button = "Tạo tài khoản mới" %}</a>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <div class="col-md-12">
                {% include 'partials/paging.tpl' %}
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <!-- <th>{% lang admin_avatar = "Hình" %}</th> -->
                            <th>{% lang admin_lastname = "Họ" %}</th>
                            <th>{% lang admin_firstname = "Tên" %}</th>
                            <th>{% lang admin_email = "Email" %}</th>
                            <th>{% lang admin_phone = "Điện thoại" %}</th>
                            <th>{% lang admin_last_login = "Lần đăng nhập cuối" %}</th>
                            {% event 'admin/list/header' %}
                            {% hasperm 'admin/edit' %}
                                <th style="width: 80px"><hasperm>{% lang global_status = 'Trạng thái' %}</hasperm></th>
                                <th style="width: 40px"><hasperm>{% lang global_edit = 'Sửa' %}</hasperm></th>
                            {% endperm %}
                            {% hasperm 'admin/delete' %}
                                <th style="width: 40px"><hasperm>{% lang global_delete = 'Xoá' %}</hasperm></th>
                            {% endperm %}
                        </tr>
                    </thead>
                    <tbody>
                    {% for row in admins %}
                        <tr>
                            <td>{{ row.id }}</td>
                            {# <td>{{ adminImgs[row.getId].getImageThumbUrl(100,100) }}</td> #}
                            <td>{{ row.getLastName }}</td>
                            <td>{{ row.getFirstName }}</td>
                            <td>{{ row.getEmail }}</td>
                            <td>{{ row.getPhone }}</td>
                            <td>{% if row.hasFailedLogin %}<a href="{{ MODULE_URL }}unlock/{{ row.getId }}" title="{% lang noedit admin_is_locked_until = 'Tài khoản này bị khoá cho đến khi: %s' row.lastFailedLogin.lockUntil.format('d/m/Y') %}"><i class="fa fa-lock"></i></a>{% else %}<i class="fa fa-check-circle-o text-green"></i>{% endif %} {{ row.getLastLogin }}</td>
                            {% event 'admin/list/row' row %}
                            {% hasperm 'admin/edit' %}
                                <td>
                                    <hasperm>
                                    {% if ADMIN.getId != row.getId or ADMIN.isRoot %}
                                        <a class="vs-status" data-id="{{ row.getId }}" data-status={{ row.getStatus?'true':'false' }} href="#" title="{% if row.getStatus %}{% lang global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ row.getStatus?'on':'off' }}"></i></a>
                                    {% endif %}
                                    </hasperm>
                                </td>
                                <td>
                                    <hasperm>
                                        <a href="{{ MODULE_URL }}edit/{{ row.getId }}">
                                            <i class="fa fa-2x fa-edit">&nbsp;</i>
                                        </a>
                                    </hasperm>
                                </td>
                            {% endperm %}
                            {% hasperm 'admin/delete' %}
                                <td>
                                    <hasperm>
                                    {% if ADMIN.getId != row.getId or ADMIN.isRoot %}
                                        <a data-url="{{ MODULE_URL }}delete/{{ row.getId }}" data-title="{{ row.getFirstName }} {{ row.getLastName }}" data-toggle="modal" data-target="#modal-confirm" href="#">
                                            <i class="text-red fa fa-2x fa-close">&nbsp;</i>
                                        </a>
                                    {% endif %}
                                    </hasperm>
                                </td>
                            {% endperm %}
                        </tr>
                    {% endfor %}
                    </tbody>
                </table>
                {% include 'partials/paging.tpl' %}
            </div>
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
</div>
{% endblock body %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% endblock custom_js %}
