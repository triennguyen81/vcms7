{% extends 'layout.tpl' %}
{% block header %}{% lang permission_group_index_header = "Quản lý nhóm admin" %} {% endblock %}
{% block body %}
<div class="col-md-4">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">{% if not edit %}{% lang permission_group_create = "Tạo nhóm mới" %}
                {% else %}{% lang permission_group_edit = "Chỉnh sửa nhóm: " %}<b>{{ group.getTitle }}</b>{% endif %}
            </h3>
        </div>
        <div class="box-body">
            <form action="{{ MODULE_URL }}{% if not edit %}group{% else %}editgroup{% endif %}" method="post">
            {% if group.getId %}<input type="hidden" name="id" value="{{ group.getId }}" />{% endif %}
            <div class="form-group">
                <label>{% lang permission_group_title = "Tên nhóm" %}</label>
                <input type="text" class="form-control" name="title" value="{{ group.getTitle }}" />
            </div>
            <div class="form-group">
                <label>{% lang permission_group_desc = "Mô tả" %}</label>
                <textarea name="description" class="form-control" row="5">{{ group.getDescription }}</textarea>
            </div>
            <div class="form-group">
                <label>{% lang permission_default_route = "Đường dẫn mặc định" %}</label>
                <input type="text" class="form-control" name="default_route" value="{{ group.getDefaultRoute }}" />
                <p class="help-block">{% lang permission_default_route_help = 'Trường hợp nhóm người dùng không có quyền sử dụng module mặc định. Sau khi đăng nhập sẽ được chuyển hướng đến đây.' %}</p>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>{% lang permission_group_view_in_admin = "Thêm/sửa người dùng" %}</label>
                        <div class="radio">
                            <label class="no-padding">
                                <input type="radio" name="view_in_admin_form" value="1"{{ group.getViewInAdminForm or group.getViewInAdminForm is not defined ? 'checked="checked"' }} class="minimal" /> {% lang permission_group_visible = "Hiển thị" %}
                            </label>
                        </div>
                        <div class="radio">
                            <label class="no-padding">
                                <input type="radio" name="view_in_admin_form" value="0"{{ group.getViewInAdminForm is defined and group.getViewInAdminForm == 0 ? 'checked="checked"' }} class="minimal" /> {% lang permission_group_invisible = "Ẩn" %}
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>{% lang permission_group_view_in_other = "Nơi khác" %}</label>
                        <div class="radio">
                            <label class="no-padding">
                                <input type="radio" name="view_in_other" value="1"{{ group.getViewInOther or group.getViewInOther is not defined ? 'checked="checked"' }} class="minimal" /> {% lang permission_group_visible = "Hiển thị" %}
                            </label>
                        </div>
                        <div class="radio">
                            <label class="no-padding">
                                <input type="radio" name="view_in_other" value="0"{{ group.getViewInOther is defined and group.getViewInOther == 0 ? 'checked="checked"' }} class="minimal" /> {% lang permission_group_invisible = "Ẩn" %}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>{% lang permission_group_status = "Trạng thái" %}</label>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="status" value="1"{{ group.getStatus or group.getStatus is not defined ? 'checked="checked"' }} class="minimal" /> {% lang global_enable = "Kích hoạt" %}
                    </label>
                </div>
                <div class="radio">
                    <label class="no-padding">
                        <input type="radio" name="status" value="0"{{ group.getStatus is defined and group.getStatus == 0 ? 'checked="checked"' }} class="minimal" /> {% lang global_disable = "Vô hiệu hóa" %}
                    </label>
                </div>
            </div>
        </div>
            <div class="box-footer">
                <button type="submit" name="submit" class="btn btn-primary">
                    {% if not edit %}{% lang permission_group_add_btn = "Thêm" %}
                    {% else %}{% lang permission_group_edit_btn = "Sửa" %}{% endif %}
                </button>
                {% if not edit %}<button type="reset" class="btn btn-default pull-right">{% lang permission_group_cancel_btn = "Bỏ qua" %}</button>
                {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default pull-right">{% lang permission_group_cancel_btn = "Bỏ qua" %}</button>{% endif %}
            </div>
        </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="box box-info">
            <div class="box-header width-border">
                <i class="fa fa-bars text-light-blue"></i>
                <h3 class="box-title">{% lang permission_group_current_list = "Danh Sách Nhóm" %}</h3>
            </div>
            <div class="box-body no-padding">
                <table class="table table-responsive table-hover table-striped">
                    <tr>
                    <th style="width: 40px">{% lang permission_id = "ID" %}</th>
                    <th style="width: 160px">{% lang permission_group_title %}</th>
                    <th>{% lang permission_group_desc %}</th>
                    <th style="width: 40px">{% lang permission_group_assign = "Quyền" %}</th>
                    <th style="width: 80px">{% lang permission_group_status = "Trạng thái" %}</th>
                    <th style="width: 40px">{% lang permission_group_edit_action = "Sửa" %}</th>
                    <th style="width: 40px">{% lang permission_group_delete_action = "Xoá" %}</th>
                </tr>
                {% for group in groups %}<tr>
                    <td>{{ group.getId }}</td>
                    <td>{{ group.getTitle }}</td>
                    <td>{{ group.getDescription }}</td>
                    <td><a title="{% lang noedit permission_assign_group_title = "Phân quyền cho nhóm này" %}" href="{{ MODULE_URL }}assigngroup/{{ group.getId }}"><i class="fa fa-2x fa-key">&nbsp;</i></a></td>
                    <td id="td-{{ group.getId }}">{% if group.getStatus %}<a href="javascript:setStatus({{ group.getId }},'disable','group')" title="{% lang noedit global_btn_active = "Trạng thái đang bật, bấm vào đây để TẮT" %}"><i class="fa fa-2x fa-toggle-on">
                        {% else %}<a href="javascript:setStatus({{ group.getId }},'enable','group')" title="{% lang noedit global_btn_disable = "Trạng thái đang tắt, bấm vào đây để BẬT" %}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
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
