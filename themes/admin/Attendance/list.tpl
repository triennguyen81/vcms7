{% extends 'layout.tpl' %}
{% block header %}{% lang attendance_header = 'Danh sách người dùng đăng nhập' %}{% endblock %}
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
                            <!-- <th>{% lang admin_avatar = 'Hình' %}</th> -->
                            <th>{% lang admin_lastname = 'Họ' %}</th>
                            <th>{% lang admin_firstname = 'Tên' %}</th>
                            <th>{% lang attendance_check_in = 'Check in' %}</th>
                            <th>{% lang attendance_check_out = 'Check out ' %}</th>
                            <th>{% lang attendance_status = 'Trạng thái' %}</th>
                            <th>{% lang attendance_action = 'Tác vụ' %}
                        </tr>
                    </thead>
                    <tbody>
                    {% for row in attendances %}
                        <tr>
                            <td>{{ row.id }}</td>
                            {# <td>{{ adminImgs[row.getId].getImageThumbUrl(100,100) }}</td> #}
                            <td>{{ row.user.getLastName }}</td>
                            <td>{{ row.user.getFirstName }}</td>
                            <td>{{ row.getStartTime('d/m/Y H:i:s') }}
                                <p class="help-block">{{ row.getCheckinIp }}<br />{{ row.getCheckinLanIp }}</p>
                            </td>
                            <td>{{ row.getEndTime('d/m/Y H:i:s') }}
                                <p class="help-block">{{ row.getCheckoutIp }}<br />{{ row.getCheckoutLanIp }}</p>
                            </td>
                            <td>{% if row.getStatus %}<span class="label label-success">Hợp lệ</span>{% else %}<span class="label label-warning">Chờ duyệt</span>{% endif %}</td>
                            <td class="btn-group">
                                {% hasperm 'attendance/changestatus' %}
                                {% if row.getStatus %}<a class="btn btn-info" title="{% lang attendance_btn_unapprove_title = 'Chuyển sang chế độ chờ duyệt' %}" href="{{ MODULE_URL }}changestatus/{{ row.getId }}"><i class="fa fa-refresh"></i></a>
                                {% else %}<a class="btn btn-info" title="{% lang attendance_btn_approve_title = 'Duyệt đăng nhập này' %}" href="{{ MODULE_URL }}changestatus/{{ row.getId }}"><i class="fa fa-check"></i></a>{% endif %}
                                {% endperm %}
                                {% hasperm 'attendance/delete' %}
                                <a class="btn btn-danger" data-url="{{ MODULE_URL }}delete/{{ row.getId }}" data-title="{{ row.getFirstName }} {{ row.getLastName }}" data-toggle="modal" data-target="#modal-confirm" href="#">
                                    <i class="fa fa-close"></i>
                                </a>
                                {% endperm %}
                            </td>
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
{% include 'Attendance/list.js.tpl' %}
{% endblock custom_js %}
