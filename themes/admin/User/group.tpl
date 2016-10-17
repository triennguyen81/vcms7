{% extends 'layout.tpl' %}
{% block header %}{% lang user_group_index_header = "Quản lý nhóm người dùng" %} {% endblock %}
{% block body %}
<div class="col-md-4">
    <div class="box box-info">
        <div class="box-header with-border">
            {% if not groupdata.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">{% if not groupdata.getId %}{% lang user_group_create = "Tạo nhóm mới" %}
                {% else %}{% lang user_group_edit = "Chỉnh sửa nhóm" %}{% endif %}
            </h3>
        </div>
        <div class="box-body">
            <form action="{{ MODULE_URL }}savegroup/{{ groupdata.getId }}" method="post">
            <div class="form-group">
                <label>{% lang user_group_title = "Tên nhóm" %}  <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                <input type="text" class="form-control" name="user_groups_title" value="{{ groupdata.getTitle }}" />
            </div>
            <div class="form-group">
                <label>{% lang user_group_desc = "Mô tả" %}</label>
                <textarea name="user_groups_description" class="form-control" row="5">{{ groupdata.getDescription }}</textarea>
            </div>
            <div class="form-group">
                <label>{% lang user_group_status = "Trạng thái" %}</label>
                    <div class="checkbox">
                      <input value="1" class="minimal" type="checkbox" name="user_groups_status"{% if groupdata.getStatus %} checked{% endif %} /> {% lang user_group_active = "Kích hoạt" %}
                  </div>
            </div>
        </div>
            <div class="box-footer">
                <button type="submit" name="submit" class="btn btn-primary">
                    {% if not groupdata.getId %}{% lang user_group_add_btn = "Thêm" %}
                    {% else %}{% lang user_group_edit_btn = "Sửa" %}{% endif %}
                </button>
                {% if not groupdata.getId %}<button type="reset" class="btn btn-default pull-right">{% lang user_group_cancel_btn = "Bỏ qua" %}</button>
                {% else %}<button type="submit" name="cancel" value="1" class="btn btn-default pull-right">{% lang user_group_cancel_btn = "Bỏ qua" %}</button>{% endif %}
            </div>
        </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="box box-info">
            <div class="box-header width-border">
                <i class="fa fa-bars text-light-blue"></i>
                <h3 class="box-title">{% lang user_group_current_list = "Danh Sách Nhóm" %}</h3>
            </div>
            <div class="box-body no-padding">
                <table class="table table-responsive table-hover table-striped">
                    <tr>
                    <th style="width: 40px">{% lang user_group_id = "ID" %}</th>
                    <th style="width: 160px">{% lang user_group_title %}</th>
                    <th>{% lang user_group_desc %}</th>
                    <th style="width: 80px">{% lang user_group_status = "Trạng thái" %}</th>
                    <th style="width: 40px">{% lang user_group_edit_action = "Sửa" %}</th>
                    <th style="width: 40px">{% lang user_group_delete_action = "Xoá" %}</th>
                </tr>
                {% for group in groups %}<tr>
                    <td>{{ group.getId }}</td>
                    <td>{{ group.getTitle }}</td>
                    <td>{{ group.getDescription }}</td>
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
{% include 'partials/setStatus.tpl' %}
{% endblock %}
