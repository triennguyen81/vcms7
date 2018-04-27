{% extends 'layout.tpl' %}

{% block header %}
    {% lang email_group_header_title = 'Quản lý nhóm email' %}
{% endblock header %}

{% block body %}
{% hasperm 'email/createGroup' %}
<hasperm>
<div class="col-md-5">
    {% include 'Email/group.form.tpl' %}
</div>
</hasperm>
{% endperm %}

<div class="col-md-7">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang email_group_list = 'Danh sách nhóm email' %}</h3>
            <div class="pull-right"></div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
            <form id="form_multi_update_groups" action="{{ MODULE_URL }}MultiUpdateGroup{{ paramsReturn is defined ? '&' ~ paramsReturn }}" method="post">
            <div class="col-md-6">
                <div id="sticker" class="btn-group">
                    {% hasperm 'newsletter/delete' %}
                        <hasperm>
                            <button name="action_multi_delete" class="btn btn-danger btn-multi" type="submit" value="1" title="{% lang noedit global_btn_delete_title = 'Xóa hết các mục đã chọn' %}"><i class="fa fa-remove"></i></button>
                        </hasperm>
                    {% endperm %}
                </div>
            </div>
            <table id="treetable" class="table dataTable table-responsive table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 50px">
                            <div id="sticker" class="input-group">
                                <input name="chkAll" id="chkAllGroups" class="minimal" type="checkbox">
                            </div>
                        </th>
                        <th style="width: 50px">#</th>
                        <th>{% lang email_group_title = 'Tiêu đề' %}</th>
                        <th style="width: 120px">{% lang email_group_created_at = 'Ngày tạo' %}</th>
                        {% hasperm 'newsletter/changestatus' %}
                            <th style="width: 120px">
                                <hasperm>{% lang email_group_stats = 'Trạng thái' %}</hasperm>
                            </th>
                        {% endperm %}
                        {% hasperm 'newsletter/edit' %}
                            <th style="width: 100px">
                                <hasperm>{% lang email_group_edit = 'Sửa' %}</hasperm>
                            </th>
                        {% endperm %}
                        {% hasperm 'newsletter/delete' %}
                            <th style="width: 40px">
                                <hasperm>{% lang email_group_delete = 'Xoá' %}</hasperm>
                            </th>
                        {% endperm %}
                    </tr>
                </thead>
                <tbody>
                {% for key, item in list %}
                    <tr>
                        <td>
                            <input name="chkId[]" class="minimal chkGroup" type="checkbox" value="{{ item.getId }}">
                        </td>
                        <td>{{ item.getId }}</td>
                        <td>
                            <a title="{% lang noedit newsletter_edit_hint = "Bấm vào đây để chỉnh sửa tiêu đề" %}" data-name="title" class="editable-text" data-type="text" data-pk="{{ item.getId }}" data-value="{{ item.getTitle }}" data-url="{{ MODULE_URL }}updateGroupField" href="javascript:void(0);">{{ item.getTitle }}</a>
                        </td>
                        <td>{{ item.getCreatedAt|date('d/m/Y H:i:s') }}</td>
                        {% hasperm 'newsletter/changestatus' %}
                            <td id="td-{{ item.getId }}">
                                <hasperm>
                                    <a class="vs-status" data-id="{{ item.getId }}" data-status={{ item.getStatus?'true':'false' }} data-extend="group" href="#" title="{% if item.getStatus %}{% lang global_btn_status_enable = "Trạng thái đang được bật, bấm vào đây để TẮT" %}{% else %}{% lang global_btn_status_disable = "Trạng thái đang được tắt, bấm vào đây để BẬT" %}{% endif %}"><i class="fa fa-2x fa-toggle-{{ item.getStatus?'on':'off' }}"></i></a>
                                </hasperm>
                            </td>
                        {% endperm %}
                        {% hasperm REQUEST.vs(0)~'/edit' %}
                            <td>
                                <hasperm>
                                    <a title="{% lang noedit email_group_btn_edit_hint = "Sửa nội dung nhóm email này" %}" href="{{ MODULE_URL }}editGroup/{{ item.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ paramsReturn is defined ? '&' ~ paramsReturn }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a>
                                </hasperm>
                            </td>
                        {% endperm %}
                        {% hasperm REQUEST.vs(0)~'/delete' %}
                            <td>
                                <hasperm>
                                <a title="{% lang noedit email_group_btn_delete_hint = "Xoá nhóm email này" %}" data-url="{{ MODULE_URL }}delete/group/{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                                </hasperm>
                            </td>
                        {% endperm %}
                    </tr>
                {% endfor %}
                </tbody>
            </table>
            </form>
        </div><!-- .box-body -->
        <div class="box-footer">
            {% include 'partials/paging.tpl' %}
        </div>
    </div><!-- .box -->
    </div>
{% endblock %}

{% block custom_js %}
{% include 'partials/editable.tpl' %}
{% include 'partials/confirm.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $vsAdmin.initCheckAll('#form_multi_update_groups', '#chkAllGroups', '.chkGroup');

    $("#sticker").sticky({topSpacing: 60, zIndex: 999});
});
</script>
{% endblock custom_js %}
