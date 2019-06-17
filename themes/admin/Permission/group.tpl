{% extends 'layout.tpl' %}
{% block header %}{% lang permission_group_index_header = 'Quản lý nhóm admin' %} {% endblock %}
{% block body %}
<div class="col-md-4">
    {% include 'Permission/group.form.tpl' %}
</div>
    <div class="col-md-8">
        <div class="box box-info">
            <div class="box-header width-border">
                <i class="fa fa-bars text-light-blue"></i>
                <h3 class="box-title">{% lang permission_group_current_list = 'Danh Sách Nhóm' %}</h3>
            </div>
            <div class="box-body no-padding">
                <table class="table table-responsive table-hover table-striped">
                    <tr>
                    <th style="width: 40px">{% lang permission_id = 'ID' %}</th>
                    <th style="width: 160px">{% lang permission_group_title %}</th>
                    <th>{% lang permission_group_desc %}</th>
                    <th style="width: 40px">{% lang permission_group_assign = 'Quyền' %}</th>
                    <th style="width: 80px">{% lang permission_group_status = 'Trạng thái' %}</th>
                    <th style="width: 40px">{% lang permission_group_edit_action = 'Sửa' %}</th>
                    <th style="width: 40px">{% lang permission_group_delete_action = 'Xoá' %}</th>
                </tr>
                {% for group in groups %}<tr>
                    <td>{{ group.getId }}</td>
                    <td>{{ group.getTitle }}</td>
                    <td>{{ group.getDescription }}</td>
                    <td><a title="{% lang noedit permission_assign_group_title = 'Phân quyền cho nhóm này' %}" href="{{ MODULE_URL }}assigngroup/{{ group.getId }}"><i class="fa fa-2x fa-key">&nbsp;</i></a></td>
                    <td>
                        <a class="vs-status" data-id="{{ group.getId }}" data-status={{ group.getStatus?'true':'false' }} href="#" title="{% if group.getStatus %}{% lang global_btn_status_enable = 'Trạng thái đang được bật, bấm vào đây để TẮT' %}{% else %}{% lang global_btn_status_disable = 'Trạng thái đang được tắt, bấm vào đây để BẬT' %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ group.getStatus?'on':'off' }}"></i></a>
                    </td>
                    <td><a href="{{ MODULE_URL }}editgroup/{{ group.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                    <td><a href="{{ MODULE_URL }}deletegroup/{{ group.getId }}"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                    </tr>
                {% endfor %}
                </table>
            </div>
        </div>
</div>
{% endblock %}
{% block custom_js %}
{% endblock %}
