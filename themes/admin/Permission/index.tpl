{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('permission_index_header',"Phân quyền nhóm & người dùng") }} {% endblock %}
{% block body %}
    <div class="row">
        <div class="col-md-4">
            <div class="box box-info">
                <div class="box-header with-border">
                    {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
                    {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
                    <h3 class="box-title">{% if not edit %}{{ LANG.t('permission_create',"Thiết lập quyền mới") }}
                        {% else %}{{ LANG.t('permission_edit',"Chỉnh sửa quyền: ") }}<b>{{ permissiondata.getTitle }}</b>{% endif %}
                    </h3>
                </div>
                <div class="box-body">
                    <form action="{{ MODULE_URL }}{% if not edit %}index{% else %}edit{% endif %}" method="post">
                    {% if permissiondata.getId %}<input type="hidden" name="permissions_id" value="{{ permissiondata.getId }}" />{% endif %}
                    <div class="form-group">
                        <label>{{ LANG.t('permission_title',"Tên phân quyền") }}</label>
                        <input type="text" class="form-control" name="permissions_title" value="{{ permissiondata.getTitle }}" />
                    </div>
                    <div class="form-group">
                        <label>{{ LANG.t('permission_desc',"Mô tả") }}</label>
                        <textarea name="permissions_description" class="form-control" row="5">{{ permissiondata.getDescription }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>{{ LANG.t('permission_path',"Đường dẫn") }}</label>
                        <input type="text" class="form-control" name="permissions_path" value="{{ permissiondata.getPath }}" />
                        <p class="help-block">{{ LANG.t('permission_path_help',"Đường dẫn hệ thống. Ví dụ: controllername/action") }}</p>
                    </div>
                    <div class="form-group">
                        <label>{{ LANG.t('permission_status',"Trạng thái") }}</label>
                            <div class="checkbox">
                              <input class="minimal" type="checkbox" name="permissions_status"{% if permissiondata.getStatus %} checked{% endif %}> {{ LANG.t('permission_active',"Kích hoạt") }}
                          </div>
                    </div>
                </div>
                    <div class="box-footer">
                        <button type="submit" name="submit" class="btn btn-primary">
                            {% if not edit %}{{ LANG.t('permission_add_btn',"Thiết lập") }}
                            {% else %}{{ LANG.t('permission_edit_btn',"Sửa") }}{% endif %}
                        </button>
                        {% if not edit %}<button type="reset" class="btn btn-default pull-right">{{ LANG.t('permission_cancel_btn',"Bỏ qua") }}</button>
                        {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default pull-right">{{ LANG.t('permission_cancel_btn',"Bỏ qua") }}</button>{% endif %}
                    </div>
                </form>
                </div>
            </div>
            <div class="col-md-8">
                <div class="box box-info">
                    <div class="box-header width-border">
                        <i class="fa fa-bars text-light-blue"></i>
                        <h3 class="box-title">{{ LANG.t('permission_current_list',"Danh Sách Quyền") }}</h3>
                    </div>
                    <div class="box-body no-padding">
                        <table class="table">
                            <tr>
                            <th style="width: 240px">{{ LANG.t('permission_title') }}</th>
                            <th>{{ LANG.t('permission_desc') }}</th>
                            <th style="width: 80px">{{ LANG.t('permission_status',"Trạng thái") }}</th>
                            <th style="width: 40px">{{ LANG.t('permission_edit_action',"Sửa") }}</th>
                            <th style="width: 40px">{{ LANG.t('permission_delete_action',"Xoá") }}</th>
                        </tr>
                        {% for permission in permissions %}<tr>
                            <td>{% if permission.isRoot %}<b>{{ permission.getTitle }}</b>
                                {% else %}<i class="fa fa-angle-double-right">&nbsp;</i>{{ permission.getTitle }}{% endif %}</td>
                            <td>{{ permission.getDescription }}</td>
                            <td id="td-{{ permission.getId }}">{% if permission.getStatus %}<a href="javascript:setStatus({{ permission.getId }},'disable')" title="{{ LANG.t('global_btn_active',"Trạng thái đang bật, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on">
                                {% else %}<a href="javascript:setStatus({{ permission.getId }},'enable')" title="{{ LANG.t('global_btn_disable',"Trạng thái đang tắt, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                            <td><a href="{{ MODULE_URL }}edit/{{ permission.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                            <td><a href="{{ MODULE_URL }}delete/{{ permission.getId }}"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
                            </tr>
                        {% endfor %}
                        </table>
                    </div>
                </div>
            </div>
        </div>
{% endblock %}
{% block custom_js %}
{% include 'partials/setStatus.tpl' %}
{% endblock %}
