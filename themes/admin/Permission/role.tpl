{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('permission_role_index_header',"Quản lý nhóm quyền") }} {% endblock %}
{% block body %}
    <div class="row">
        <div class="col-md-4">
            <div class="box box-info">
                <div class="box-header with-border">
                    {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
                    {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
                    <h3 class="box-title">{% if not edit %}{{ LANG.t('permission_role_create',"Tạo nhóm quyền mới") }}
                        {% else %}{{ LANG.t('permission_role_edit',"Chỉnh sửa nhóm quyền: ") }}<b>{{ roledata.getTitle }}</b>{% endif %}
                    </h3>
                </div>
                <div class="box-body">
                    <form action="{{ MODULE_URL }}{% if not edit %}role{% else %}editrole{% endif %}" method="post">
                    {% if roledata.getId %}<input type="hidden" name="roles_id" value="{{ roledata.getId }}" />{% endif %}
                    <div class="form-group">
                        <label>{{ LANG.t('permission_role_title',"Tên nhóm quyền") }}</label>
                        <input type="text" class="form-control" name="roles_title" value="{{ roledata.getTitle }}" />
                    </div>
                    <div class="form-group">
                        <label>{{ LANG.t('permission_role_desc',"Mô tả") }}</label>
                        <textarea name="roles_description" class="form-control" row="5">{{ roledata.getDescription }}</textarea>
                    </div>
                    {% if groups %}
                    <div class="form-group">
                        <label for="group_ids[]">{{ LANG.t('permission_role_group','Nhóm') }}</label>
                        <select class="form-control" name="group_ids[]" multiple="multiple">
                        {% for group in groups %}
                            <option value="{{ group.getId }}"{% if roledata.hasGroup(group.getId) %} selected{% endif %}>{{ group.getTitle }}</option>
                        {% endfor %}
                        </select>
                    </div>
                    {% endif %}
                    <div class="form-group">
                        <label>{{ LANG.t('permission_role_status',"Trạng thái") }}</label>
                            <div class="checkbox">
                              <input class="minimal" type="checkbox" name="roles_status"{% if roledata.getStatus %} checked{% endif %}> {{ LANG.t('permission_role_active',"Kích hoạt") }}
                          </div>
                    </div>
                </div>
                    <div class="box-footer">
                        <button type="submit" name="submit" class="btn btn-primary">
                            {% if not edit %}{{ LANG.t('permission_role_add_btn',"Thêm") }}
                            {% else %}{{ LANG.t('permission_role_edit_btn',"Sửa") }}{% endif %}
                        </button>
                        {% if not edit %}<button type="reset" class="btn btn-default pull-right">{{ LANG.t('permission_role_cancel_btn',"Bỏ qua") }}</button>
                        {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default pull-right">{{ LANG.t('permission_role_cancel_btn',"Bỏ qua") }}</button>{% endif %}
                    </div>
                </form>
                </div>
            </div>
            <div class="col-md-8">
                <div class="box box-info">
                    <div class="box-header width-border">
                        <i class="fa fa-bars text-light-blue"></i>
                        <h3 class="box-title">{{ LANG.t('permission_role_current_list',"Danh Sách Nhóm Quyền") }}</h3>
                    </div>
                    <div class="box-body no-padding">
                        <table class="table">
                            <tr>
                            <th style="width: 160px">{{ LANG.t('permission_role_title') }}</th>
                            <th>{{ LANG.t('permission_role_desc') }}</th>
                            <th style="width: 160px">{{ LANG.t('permission_role_group',"Nhóm") }}</th>
                            <th style="width: 80px">{{ LANG.t('permission_role_status',"Trạng thái") }}</th>
                            <th style="width: 40px">{{ LANG.t('permission_role_edit_action',"Sửa") }}</th>
                            <th style="width: 40px">{{ LANG.t('permission_role_delete_action',"Xoá") }}</th>
                        </tr>
                        {% for role in roles %}<tr>
                            <td>{{ role.getTitle }}</td>
                            <td>{{ role.getDescription }}</td>
                            <td>
                                {% for group in role.getGroups %}
                                    {{ group.getTitle }}<br />
                                {% endfor %}
                            </td>
                            <td id="td-{{ role.getId }}">{% if role.getStatus %}<a href="javascript:setStatus({{ role.getId }},'disable','role')" title="{{ LANG.t('global_btn_active',"Trạng thái đang bật, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on">
                                {% else %}<a href="javascript:setStatus({{ role.getId }},'enable','role')" title="{{ LANG.t('global_btn_disable',"Trạng thái đang tắt, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                            <td><a href="{{ MODULE_URL }}editrole/{{ role.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                            <td><a href="{{ MODULE_URL }}deleterole/{{ role.getId }}"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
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
