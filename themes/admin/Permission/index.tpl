{% extends 'layout.tpl' %}
{% block header %}{% lang permission_index_header = "Phân quyền nhóm & người dùng" %} {% endblock %}
{% block body %}
{% if ADMIN.hasPermission('permission/add') %}<div class="col-md-4">
<div class="box box-info">
    <div class="box-header with-border">
        {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
        {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
        <h3 class="box-title">{% if not edit %}{% lang permission_create = "Thiết lập quyền mới" %}
            {% else %}{% lang permission_edit = "Chỉnh sửa quyền: " %}<b>{{ permissiondata.getTitle }}</b>{% endif %}
        </h3>
    </div>
    <div class="box-body">
        <form action="{{ MODULE_URL }}{% if not edit %}index{% else %}edit{% endif %}" method="post">
        {% if permissiondata.getId %}<input type="hidden" name="id" value="{{ permissiondata.getId }}" />{% endif %}
        <div class="form-group">
            <label>{% lang permission_title = "Tên phân quyền" %}</label>
            <input type="text" class="form-control" name="title" value="{{ permissiondata.getTitle }}" />
        </div>
        <div class="form-group">
            <label>{% lang permission_desc = "Mô tả" %}</label>
            <textarea name="description" class="form-control" row="5">{{ permissiondata.getDescription }}</textarea>
        </div>
        <div class="form-group">
            <label>{% lang permission_path = "Đường dẫn" %}</label>
            <input type="text" class="form-control" name="path" value="{{ permissiondata.getPath }}" />
            <p class="help-block">{% lang permission_path_help = "Đường dẫn hệ thống. Ví dụ: controllername/action" %}</p>
        </div>
        <div class="form-group">
            <label>{% lang permission_status = "Trạng thái" %}</label>
                <div class="checkbox">
                  <input value="1" class="minimal" type="checkbox" name="status"{% if permissiondata.getStatus %} checked{% endif %}> {% lang permission_active = "Kích hoạt" %}
              </div>
        </div>
    </div>
        <div class="box-footer">
            <button type="submit" name="submit" class="btn btn-primary">
                {% if not edit %}{% lang permission_add_btn = "Thiết lập" %}
                {% else %}{% lang permission_edit_btn = "Sửa" %}{% endif %}
            </button>
            {% if not edit %}<button type="reset" class="btn btn-default pull-right">{% lang permission_cancel_btn = "Bỏ qua" %}</button>
            {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default pull-right">{% lang permission_cancel_btn = "Bỏ qua" %}</button>{% endif %}
        </div>
    </form>
    </div>
</div>
{% endif %}
<div class="col-md-8">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang permission_current_list = "Danh Sách Quyền" %}</h3>
        </div>
        <div class="box-body no-padding">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                <th style="width: 40px">{% lang permission_id = "ID" %}</th>
                <th>{% lang permission_title %}</th>
                <th>{% lang permission_path %}</th>
                <th style="width: 80px">{% lang permission_status = "Trạng thái" %}</th>
                <th style="width: 40px">{% lang permission_edit_action = "Sửa" %}</th>
                <th style="width: 40px">{% lang permission_delete_action = "Xoá" %}</th>
            </tr>
            {% for permission in permissions %}<tr>
                <td>{{ permission.getId }}</td>
                <td>{% if permission.isRoot %}<b>{{ permission.getTitle }}</b>
                    {% else %}<i class="fa fa-angle-double-right">&nbsp;</i>{{ permission.getTitle }}{% endif %}
                    <p class="help-block">{{ permission.getDescription }}</p>
                </td>
                <td>{{ permission.getPath }}</td>
                <td id="td-{{ permission.getId }}">{% if permission.getStatus %}<a href="javascript:setStatus({{ permission.getId }},'disable')" title="{% lang noedit global_btn_active = "Trạng thái đang bật, bấm vào đây để TẮT" %}"><i class="fa fa-2x fa-toggle-on">
                    {% else %}<a href="javascript:setStatus({{ permission.getId }},'enable')" title="{% lang noedit global_btn_disable = "Trạng thái đang tắt, bấm vào đây để BẬT" %}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                <td><a href="{{ MODULE_URL }}edit/{{ permission.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                <td><a href="{{ MODULE_URL }}delete/{{ permission.getId }}"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                </tr>
            {% endfor %}
            </table>
        </div>
    </div>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/setStatus.tpl' %}
{% endblock %}
