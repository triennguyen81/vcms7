{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('collaborator_index_header', "Quản lý thành viên") }} {% endblock %}
{% block body %}
{% include 'Collaborator/filter.tpl' %}
<div class="col-md-12">
    <form id="form_multi_update_collaborators" action="{{ MODULE_URL }}MultiUpdate" method="post">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">{{ LANG.t('collaborator_title',"Danh sách thành viên") }}</h3>
                <div class="box-tools pull-right">
                    <a class="btn btn-info" href="{{ MODULE_URL }}add" title="{% lang collaborator_add = 'Thêm mới CTV' %}">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            <div class="box-body">
                <div class="table-responsive">
                    <div class="col-md-2">
                        <div id="sticker">
                            <button name="action_multi_delete" class="btn btn-danger" type="submit" value="1" title="{% lang noedit global_btn_delete_title = "Xóa hết các mục đã chọn" %}">
                                <i class="fa fa-remove"></i> {% lang global_delete = "Xóa" %}
                            </button>
                        </div>
                    </div>
                    <table class="table">
                        <tr>
                            <th style="width: 50px"><input id="chkAllCollaborators" class="minimal" type="checkbox"></th>
                            <th>#</th>
                            <th>{% lang collaborator_name = "Họ Tên" %}</th>
                            <th>{{ LANG.t('collaborator_email',"Email") }}</th>
                            <th>{{ LANG.t('collaborator_phone',"Số điện thoại") }}</th>
                            <th style="width: 50px">{{ LANG.t('global_edit',"Sửa") }}</th>
                            <th style="width: 50px">{{ LANG.t('global_delete',"Xóa") }}</th>
                        </tr>
                        {% for item in items%}
                        <tr>
                            <td>
                                <input name="chkId[]" class="minimal chkCollaborator" type="checkbox" value="{{ item.getId }}">
                            </td>
                            <td>{{ item.getId }}</td>
                            <td>
                                <a data-name="last_name" class="editable-text" data-type="text" data-pk="{{ item.getId }}" data-value="{{ item.getLastName }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">
                                    {{ item.getName }}
                                </a>
                            </td>
                            <td>{{ item.getEmail }}</td>
                            <td>
                                <a data-name="phone" class="editable-text" data-type="text" data-pk="{{ item.getId }}" data-value="{{ item.getPhone }}" data-url="{{ MODULE_URL }}updateField" href="javascript:void(0);">
                                    {{ item.getPhone }}
                                </a>
                            </td>
                            <td>
                                <hasperm>
                                <a href="{{ MODULE_URL }}edit/{{ item.getId }}"><i class="fa fa-2x fa-edit">&nbsp;</i></a>
                                </hasperm>
                            </td>
                            <td>
                                <hasperm>
                                    <a data-objact="delete" data-objname="{{ item.getTitle }}" data-objid="{{ item.getId }}" data-toggle="modal" data-target="#modal-confirm" href="#"><i class="text-red fa-2x fa fa-close">&nbsp;</i></a>
                                </hasperm>
                            </td>
                        </tr>
                        {% endfor %}
                    </table>
                </div><!-- .table-responsive -->
            </div><!-- .box-body -->
            <div class="box-footer">
                {% include 'partials/paging.tpl' %}
            </div><!-- .box-footer -->
        </div>
    </form>
</div>

{% endblock %}
{% block custom_js %}
{% include 'partials/confirm.tpl' %}
{% include 'partials/editable.tpl' %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
$vsAdmin.initCheckAll('#form_multi_update_collaborators', '#chkAllCollaborators', '.chkCollaborator');

jQuery(function ($) {
    $(document).ready(function() {
        $("#sticker").sticky({topSpacing: 60, zIndex: 999});
    });
});
</script>
{% endblock custom_js %}
