{% extends 'layout.tpl' %}
{% block header %}{% lang admin_header = 'Quản lý Tài khoản Quản trị viên' %}{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang admin_list = 'Danh sách Quản trị viên' %}</h3>
            <div class="pull-right">
                <button data-toggle="modal" data-target="#frm-admin" class="btn btn-primary"><i class="fa fa-plus"></i> {% lang admin_add_button = "Tạo tài khoản mới" %}</button>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            {% include 'partials/paging.tpl' %}
            <table class="table table-hover table-striped">
                <tr>
                    <th>ID</th>
                    <th>{% lang admin_avatar = "Avatar" %}</th>
                    <th>{% lang admin_lastname = "Họ" %}</th>
                    <th>{% lang admin_firstname = "Tên" %}</th>
                    <th>{% lang admin_email = "Email" %}</th>
                    <th>{% lang admin_last_login = "Lần đăng nhập cuối" %}</th>
                    {% hasperm 'admin/edit' %}
                    <th style="width: 80px"><hasperm>{% lang admin_status = 'Trạng thái' %}</hasperm></th>
                    <th style="width: 40px"><hasperm>{% lang admin_edit = 'Sửa' %}</hasperm></th>
                    {% endperm %}
                    {% hasperm 'admin/delete' %}
                        <th style="width: 40px"><hasperm>{% lang admin_delete = 'Xoá' %}</hasperm></th>
                    {% endperm %}
                </tr>
                {% for row in admins %}
                <tr>
                    <td>{{ row.id }}</td>
                    
                    <td><div class="iconAvatar">
                    {% if row.getAvatar is not empty %}
                                <img src="{{ row.getAvatar }}" class="img-responsive">
                           {%else %}
                                <img src="{{ ADMIN_THEME_URL }}assets/img/avatar_default.png" class="img-responsive">
                                     
                    {% endif %}
                        </div>
                    </td>
                    <td>{{ row.getLastName }}</td>
                    <td>{{ row.getFirstName }}</td>
                    <td>{{ row.getEmail }}</td>
                    <td>{{ row.getLastLogin }}</td>
                    {% hasperm 'admin/edit' %}
                        <td id="td-{{ row.getId }}">
                            {% if ADMIN.getId != row.getId or ADMIN.isRoot %}
                                {% if row.getStatus %}
                                    <a href="javascript:setStatus({{ row.getId }},'disable')" title="{% lang noedit global_btn_enable = 'Đang ở trạng thái kích hoạt, bấm vào đây để vô hiệu hóa' %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                                {% else %}
                                    <a href="javascript:setStatus({{ row.getId }},'enable')" title="{% lang noedit global_btn_disable = 'Đang ở trạng thái vô hiệu hóa, bấm vào đây để kích hoạt' %}"><i class="fa fa-2x fa-toggle-off"></i></a>
                                {% endif %}
                            {% endif %}
                        </td>
                        <td>
                            <a href="{{ MODULE_URL }}edit/{{ row.getId }}">
                                <i class="fa fa-2x fa-edit">&nbsp;</i>
                            </a>
                        </td>
                    {% endperm %}
                    {% hasperm 'admin/delete' %}
                        <td>
                            {% if ADMIN.getId != row.getId or ADMIN.isRoot %}
                                <a data-objact="delete" data-objname="{{ row.getFirstName }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#">
                                    <i class="text-red fa fa-2x fa-close">&nbsp;</i>
                                </a>
                            {% endif %}
                        </td>
                    {% endperm %}
                </tr>
                {% endfor %}
            </table>
            {% include 'partials/paging.tpl' %}
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
    </div>
{% include 'partials/filer.tpl' %}
{% include 'Admin/form.tpl' %}
{% endblock body %}

{% block custom_js %}
{% if admin is not empty %}
<script type="text/javascript">
$('#frm-admin').modal('show');
</script>
{% endif %}
{% include 'partials/setStatus.tpl' %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        //$("#admin_email").inputmask("email");
        $("#frm").validate({
            rules: {
                email: {
                    required: true,
                    email: true
                },
                first_name: {
                    required: true
                },
                {% if not edit %}
                password: {
                    required: true,
                    minlength: 6
                },
                confirm_password: {
                    equalTo: "#password"
                },
                {% else %}
                password: {
                    minlength: 6
                },
                confirm_password: {
                    equalTo: "#password"
                },
                {% endif %}
            },
            messages: {
                email: {
                    required: "{% lang noedit admin_required_email = "Bạn chưa nhập vào địa chỉ mail "%}",
                    email: "{% lang noedit admin_invalid_email = "Địa chỉ email không hợp lệ" %}"
                },
                first_name: {
                    required: "{% lang noedit admin_required_firstname = "Bạn chưa nhập vào tên" %}"
                },
                password: {
                    required: "{% lang noedit admin_require_password = "Bạn chưa nhập vào mật khẩu" %}",
                    minlength: "{% lang noedit admin_password_length = "Mật khẩu phải có ít nhất 6 ký tự" %}"
                },
                confirm_password: {
                    equalTo: "{% lang noedit admin_password_not_match = "Mật khẩu không trùng khớp" %}"
                }
            }
        });
    });
});
</script>
{% endblock custom_js %}
