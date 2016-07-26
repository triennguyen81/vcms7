{% extends 'layout.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block header %}{% lang admin_header = 'Quản lý Admin' %}{% endblock %}
{% block body %}
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang admin_list = 'Danh sách' %}</h3>
            <div class="pull-right">
                <button data-toggle="modal" data-target="#frm-admin" class="btn btn-default"><i class="fa fa-plus"></i></button>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <table class="table table-hover table-striped">
                <tr>
                    <th>ID</th>
                    <th>{% lang admin_lastname = "Họ" %}</th>
                    <th>{% lang admin_firstname = "Tên" %}</th>
                    <th>{% lang admin_email = "Email" %}</th>
                    <th>{% lang admin_last_login = "Lần đăng nhập cuối" %}</th>
                    {% hasperm 'admin/edit' %}
                    <th style="width: 80px"><hasperm>{% lang admin_status = 'Trạng thái' %}</hasperm></th>
                    <th style="width: 40px"><hasperm>{% lang admin_edit = 'Sửa' %}</hasperm></th>
                    {% endperm %}
                    {% hasperm 'admin/delete' %}
                        {% if ADMIN.isRoot %}
                            <th style="width: 40px"><hasperm>{% lang admin_delete = 'Xoá' %}</hasperm></th>
                        {% endif %}
                    {% endperm %}
                </tr>
                {% for row in list %}
                <tr>
                    <td>{{ row.getId }}</td>
                    <td>{{ row.getLastName }}</td>
                    <td>{{ row.getFirstName }}</td>
                    <td>{{ row.getEmail }}</td>
                    <td>{{ row.getLastLogin }}</td>
                    {% hasperm 'admin/edit' %}
                        <td id="td-{{ row.getId }}">
                            {% if ADMIN.getId == row.getId or ADMIN.isRoot %}
                                {% if row.getStatus %}
                                    <a href="javascript:setStatus({{ row.getId }},'disable')" title="{% lang noedit global_btn_enable = 'Đang ở trạng thái kích hoạt, bấm vào đây để vô hiệu hóa' %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                                {% else %}
                                    <a href="javascript:setStatus({{ row.getId }},'enable')" title="{% lang noedit global_btn_disable = 'Đang ở trạng thái vô hiệu hóa, bấm vào đây để kích hoạt' %}"><i class="fa fa-2x fa-toggle-off"></i></a>
                                {% endif %}
                            {% endif %}
                        </td>
                        <td>
                            {% if ADMIN.getId == row.getId or ADMIN.isRoot %}
                                <a href="{{ MODULE_URL }}edit/{{ row.getId }}">
                                    <i class="fa fa-2x fa-edit">&nbsp;</i>
                                </a>
                            {% endif %}
                        </td>
                    {% endperm %}
                    {% hasperm 'admin/delete' %}
                        {% if ADMIN.isRoot %}
                            <td>
                                <a data-objact="delete" data-objname="{{ row.getFirstName }}" data-objid="{{ row.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#">
                                    <i class="text-red fa fa-2x fa-close">&nbsp;</i>
                                </a>
                            </td>
                        {% endif %}
                    {% endperm %}
                </tr>
                {% endfor %}
            </table>
        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
    </div>
{% include 'Admin/form.tpl' %}
{% endblock body %}

{% block custom_js %}
{% if edit or error %}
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
                admin_email: {
                    required: true,
                    email: true
                },
                {% if not edit %}
                admin_password: {
                    required: true,
                    minlength: 6
                },
                admin_confirm_password: {
                    required: true,
                    minlength: 6,
                    equalTo: "#admin_password"
                },
                {% else %}
                admin_password: {
                    minlength: 6
                },
                admin_confirm_password: {
                    minlength: 6,
                    equalTo: "#admin_password"
                },
                {% endif %}
                admin_first_name: {
                    required: true,
                    minlength: 3
                },
            }
        });
    });
});
</script>
{% endblock custom_js %}
