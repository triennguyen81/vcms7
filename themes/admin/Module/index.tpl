{% extends 'layout.tpl' %}
{% block header %}{% lang module_index_header = "Quản lý module" %} {% endblock %}
{% block body %}
{% include 'Module/quickcreate.tpl' %}
<div class="col-md-12">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang module_list = "Danh sách Module" %}</h3>
        </div>
        <div class="box-body">
            <table class="table table-responsive table-hover table-striped">
                <tr>
                    <th style="width: 20px">ID</th>
                    <th>{% lang module_title = "Tên" %}</th>
                    <th>{% lang module_description = "Mô tả" %}</th>
                    <th style="width: 80px">{% lang module_public = "Public" %}</th>
                    <th style="width: 80px">{% lang module_admin = "Admin" %}</th>
                    <th style="width: 80px">{% lang module_status = "Trạng thái" %}</th>
                    <th style="width: 160px">{% lang module_action = "Tiện ích" %}</th>
                </tr>
                {% for key, module in modules %}
                <tr>
                    <td>{{ module.getId }}</td>
                    <td>{{ module.getTitle }} - v{{ module.getVersion }}</td>
                    <td>{{ module.getDescription }}</td>
                    <td>
                        {% if module.isPublic() %}<a href="{{ MODULE_URL }}disablepublic/{{ module.getId }}" title="{% lang noedit module_disable_public = "Tắt Public" %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                        {% else %}<a href="{{ MODULE_URL }}enablepublic/{{ module.getId }}" title="{% lang noedit module_enable_public = "Bật Public" %}"><i class="fa fa-2x fa-toggle-off"></i></a>{% endif %}
                    <td>
                        {% if not module.isCore %}
                            {% if module.isAdmin() %}<a href="{{ MODULE_URL }}disableadmin/{{ module.getId }}" title="{% lang noedit module_disable_admin = "Tắt Admin" %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                            {% else %}<a href="{{ MODULE_URL }}enableadmin/{{ module.getId }}" title="{% lang noedit module_enable_admin = "Bật Admin" %}"><i class="fa fa-2x fa-toggle-off"></i></a>{% endif %}
                        {% endif %}
                    </td>
                    <td>
                        {% if module.isActive() %}<a href="{{ MODULE_URL }}disable/{{ module.getId }}" title="{% lang noedit module_disable_status = "Tắt" %}"><i class="fa fa-2x fa-toggle-on"></i></a>
                        {% else %}<a href="{{ MODULE_URL }}enable/{{ module.getId }}" title="{% lang noedit module_enable_status = "Bật" %}"><i class="fa fa-2x fa-toggle-off"></i></a>{% endif %}
                    </td>
                    <td>
                        {% if not module.isCore or ADMIN.isRoot %}<a data-message="{% lang module_uninstall_message = 'Tất cả dữ liệu liên quan đến module này sẽ bị xoá khỏi hệ thống. Vui lòng backup dữ liệu trước khi thao tác chức năng này. Hoặc bạn có thể sử dụng chức năng <b>vô hiệu hoá</b> nếu chỉ muốn ngừng hoạt động module này tạm thời.' %}" href="#" data-url="{{ MODULE_URL }}uninstall/{{ module.getId }}" data-title="{{ module.getTitle }}" data-toggle="modal" data-target="#modal-confirm" title="{% lang noedit module_uninstall = "Gỡ bỏ module" %}"><i class="fa fa-2x text-red fa-close"></i></a>{% endif %}
                        {% if module.isUpToDate %}<a href="#" title="{% lang noedit module_is_uptodate = "Module này đã được cập nhật mới nhất" %}"><i class="fa fa-2x text-green fa-check"></i></a>
                        {% else %}<a title="{% lang noedit module_not_uptodate = "Module này cần được cập nhật" %}" href="{{ MODULE_URL }}upgrade/{{ module.getId }}"><i class="text-red fa-2x fa fa-refresh"></i></a>{% endif %}
                        <a href="{{ MODULE_URL }}edit/{{ module.getId }}" title="{% lang noedit module_edit = "Chỉnh sửa" %}"><i class="fa fa-2x fa-edit"></i></a>
                        <a title="{% lang noedit module_setting = "Cấu hình" %}" href="{{ module.getSettingURL }}"><i class="fa fa-2x fa-cog"></i></a>
                    </td>
                </tr>
                {% endfor %}
            </table>
        </div>
    </div>
</div>
{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% endblock %}
