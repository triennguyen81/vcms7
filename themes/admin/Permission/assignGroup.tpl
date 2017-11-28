{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
.sticky-wrapper { width: 100%; }
</style>
{% endblock %}
{% block header %}{% lang permission_assign_group_index_header = "Phân quyền cho nhóm: " %} <b>{{ group.getTitle }}</b>{% endblock %}
{% block body %}
<div class="col-md-4">
    <div id="box-new-assign">
        <div class="box box-info">
            <div class="box-header with-border">
                <i class="fa fa-plus-circle text-light-blue"></i>
                <h3 class="box-title">{% lang permission_group_assign_create = "Thêm quyền mới cho nhóm này" %}
                </h3>
            </div>
            <div class="box-body">
                <form action="{{ MODULE_URL }}assigngroup" method="post">
                <input type="hidden" name="group_id" value="{{ group.getId }}" />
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
            </div>
            <div class="box-footer">
                <button type="reset" class="btn btn-default"><i class="fa fa-refresh"></i> {% lang permission_cancel_btn = "Bỏ qua" %}</button>
                <button type="submit" name="submit" class="btn btn-primary pull-right"><i class="fa fa-save"></i> {% lang permission_group_assign_add_btn = "Thêm" %}</button>
            </div>
            </form>
        </div>
    </div>
</div>
<div class="col-md-8">
    <div class="box box-info">
        <div class="box-header width-border">
            <i class="fa fa-bars text-light-blue"></i>
            <h3 class="box-title">{% lang permission_current_list = "Danh Sách Quyền" %}</h3>
            <div class="box-tools pull-right">
                <a href="{{ MODULE_URL }}group" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = 'Quay lại' %}</a>
            </div>
        </div>
        <div class="box-body">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 40px">{% lang permission_id = "ID" %}</th>
                        <th style="width: 240px">{% lang permission_title %}</th>
                        <th>{% lang permission_path %}</th>
                        <th style="width: 40px">{% lang permission_edit_action = "Sửa" %}</th>
                    </tr>
                </thead>
                <tbody>
                {% for permission in permissions %}
                <tr>
                    <td>{{ permission.getId }}</td>
                    <td>{% if permission.isRoot %}<b>{{ permission.getTitle }}</b>
                        {% else %}<i class="fa fa-angle-double-right">&nbsp;</i>{{ permission.getTitle }}{% endif %}</td>
                    <td>{{ permission.getPath }}</td>
                    <td>
                        <div class="checkbox" style="margin-top:0">
                          <input value="{{ permission.getId }}" class="minimal" type="checkbox"{% if group.hasPermissionId(permission.getId) %}checked{% endif %} />
                      </div>
                    </td>
                </tr>
                {% endfor %}
                </tbody>
            </table>
        </div>
        <div class="box-footer">
            <div class="box-tools pull-right">
                <a href="{{ MODULE_URL }}group" class="btn btn-default"><i class="fa fa-reply"></i> {% lang global_back = 'Quay lại' %}</a>
            </div>
        </div>
    </div>
</div>
{% endblock %}
{% block custom_js %}
<script type="text/javascript" src="{{ VENDOR_THEME_URL }}sticky/jquery.sticky.js"></script>
<script type="text/javascript">
$('#box-new-assign').sticky({topSpacing: 60, zIndex: 999});
$('.table input').on('ifUnchecked',(function() {
    var permissionId = $(this).val();
    var groupId = {{ group.getId }};
    var url = "{{ MODULE_URL }}removefromgroup/";
    $.get(url,{ permission_id: permissionId, group_id: groupId })
    .done(function(data) {
        if(data.error_msg == '') {
            var msg = '{% lang permission_group_assign_remove = "Quyền đã được gỡ bỏ khỏi nhóm" %}';
            notie.alert(1, msg, 3);
        } else {
            notie.alert(3, data.error_msg, 3);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
}));
$('.table input').on('ifChecked',(function() {
    var permissionId = $(this).val();
    var groupId = {{ group.getId }};
    var url = "{{ MODULE_URL }}addtogroup/";
    $.get(url,{ permission_id: permissionId, group_id: groupId })
    .done(function(data) {
        if(data.error_msg == '') {
            var msg = '{% lang permission_group_assign_add = "Quyền đã được thêm vào nhóm" %}';
            notie.alert(1, msg, 3);
        } else {
            notie.alert(3, data.error_msg, 3);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
}));
</script>
{% endblock %}
