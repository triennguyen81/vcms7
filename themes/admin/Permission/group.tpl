{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('permission_group_index_header',"Quản lý nhóm admin") }} {% endblock %}
{% block body %}
    <div class="row">
        <div class="col-md-4">
            <div class="box box-info">
                <div class="box-header with-border">
                    {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
                    {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
                    <h3 class="box-title">{% if not edit %}{{ LANG.t('permission_group_create',"Tạo nhóm mới") }}
                        {% else %}{{ LANG.t('permission_group_edit',"Chỉnh sửa nhóm: ") }}<b>{{ groupdata.getTitle }}</b>{% endif %}
                    </h3>
                </div>
                <div class="box-body">
                    <form action="{{ MODULE_URL }}{% if not edit %}group{% else %}editgroup{% endif %}" method="post">
                    {% if groupdata.getId %}<input type="hidden" name="groups_id" value="{{ groupdata.getId }}" />{% endif %}
                    <div class="form-group">
                        <label>{{ LANG.t('permission_group_title',"Tên nhóm") }}</label>
                        <input type="text" class="form-control" name="groups_title" value="{{ groupdata.getTitle }}" />
                    </div>
                    <div class="form-group">
                        <label>{{ LANG.t('permission_group_desc',"Mô tả") }}</label>
                        <textarea name="groups_description" class="form-control" row="5">{{ groupdata.getDescription }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>{{ LANG.t('permission_group_status',"Trạng thái") }}</label>
                            <div class="checkbox">
                              <input class="minimal" type="checkbox" name="groups_status"{% if groupdata.getStatus %} checked{% endif %}> {{ LANG.t('permission_group_active',"Kích hoạt") }}
                          </div>
                    </div>
                </div>
                    <div class="box-footer">
                        <button type="submit" name="submit" class="btn btn-primary">
                            {% if not edit %}{{ LANG.t('permission_group_add_btn',"Thêm") }}
                            {% else %}{{ LANG.t('permission_group_edit_btn',"Sửa") }}{% endif %}
                        </button>
                        {% if not edit %}<button type="reset" class="btn btn-default pull-right">{{ LANG.t('permission_group_cancel_btn',"Bỏ qua") }}</button>
                        {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default pull-right">{{ LANG.t('permission_group_cancel_btn',"Bỏ qua") }}</button>{% endif %}
                    </div>
                </form>
                </div>
            </div>
            <div class="col-md-8">
                <div class="box box-info">
                    <div class="box-header width-border">
                        <i class="fa fa-bars text-light-blue"></i>
                        <h3 class="box-title">{{ LANG.t('permission_group_current_list',"Danh Sách Nhóm") }}</h3>
                    </div>
                    <div class="box-body no-padding">
                        <table class="table">
                            <tr>
                            <th style="width: 160px">{{ LANG.t('permission_group_title') }}</th>
                            <th>{{ LANG.t('permission_group_desc') }}</th>
                            <th style="width: 40px">{{ LANG.t('permission_group_assign',"Quyền") }}</th>
                            <th style="width: 80px">{{ LANG.t('permission_group_status',"Trạng thái") }}</th>
                            <th style="width: 40px">{{ LANG.t('permission_group_edit_action',"Sửa") }}</th>
                            <th style="width: 40px">{{ LANG.t('permission_group_delete_action',"Xoá") }}</th>
                        </tr>
                        {% for group in groups %}<tr>
                            <td>{{ group.getTitle }}</td>
                            <td>{{ group.getDescription }}</td>
                            <td><a title="{{ LANG.t('permission_assign_group_title',"Phân quyền cho nhóm này") }}" href="{{ MODULE_URL }}assigngroup/{{ group.getId }}"><i class="fa fa-2x fa-key">&nbsp;</i></a></td>
                            <td id="td-{{ group.getId }}">{% if group.getStatus %}<a href="javascript:setStatus({{ group.getId }},'disable','group')" title="{{ LANG.t('global_btn_active',"Trạng thái đang bật, bấm vào đây để TẮT") }}"><i class="fa fa-2x fa-toggle-on">
                                {% else %}<a href="javascript:setStatus({{ group.getId }},'enable','group')" title="{{ LANG.t('global_btn_disable',"Trạng thái đang tắt, bấm vào đây để BẬT") }}"><i class="fa fa-2x fa-toggle-off">{% endif %}</i></a></td>
                            <td><a href="{{ MODULE_URL }}editgroup/{{ group.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a></td>
                            <td><a href="{{ MODULE_URL }}deletegroup/{{ group.getId }}"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a></td>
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
