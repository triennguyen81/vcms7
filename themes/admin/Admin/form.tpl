{% extends 'layout.tpl' %}
{% block custom_css %}
<style type="text/css">
/*#list_files_admin {
    width: 160px;
    height: 160px;
    padding: 10px;
}
#list_files_admin>.row {
    margin: 0 auto;
}
#avatar {
    border: 1px solid #d2d6de;
}*/
</style>
{% endblock %}
{% block header %}
{% if not admin.getId %}
    {% lang admin_form_create_header = 'Tạo tài khoản mới' %}
{% else %}
    {% lang admin_form_edit_header = 'Chỉnh sửa tài khoản' %}
{% endif %}
{% endblock %}
{% block body %}
<form id="frm-admin" name="frm_admin" role="form" action="{{ MODULE_URL }}save/{{ admin.id }}" method="post">
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            {% if not admin.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not admin.getId %}{% lang admin_create_title = 'Tạo tài khoản quản trị viên mới' %}
                {% else %}{% lang admin_edit_title = 'Chỉnh sửa tài khoản: ' %} <b>{{ admin.getFirstName }} {{ admin.getLastName }}</b>{% endif %}
            </h3>
            <div class="pull-right">
                <div id="sticker" class="pull-right">
                    <div class="pull-right btn-group">
                        <button type="button" class="btn btn-default vs-back"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</button>
                        <button type="submit" class="pull-left btn btn-primary"><i class="fa fa-save"></i> {% if admin.getId %}{% lang global_btn_edit = 'Lưu' %}{% else %}{% lang global_btn_add = 'Thêm' %}{% endif %}</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="box-body">
            <div class="nav-tabs-custom">
                <ul class="nav nav-tabs">
                    <li class="active">
                        <a href="#admin-info" data-toggle="tab">{% lang admin_tab_general_info = 'Thông tin người dùng' %}</a>
                    </li>
                    {% if SETTING.s('admin_public_profile_use_tab', 0) %}
                    <li><a href="#admin-profile" data-toggle="tab">{% lang admin_tab_profile = 'Hồ sơ cá nhân' %}</a></li>
                    {% endif %}
                    {% event 'admin/form/tab' %}
                </ul><!-- .nav nav-tabs -->
                <div class="tab-content">
                    <div id="admin-info" class="tab-pane active">
                        {% include 'Admin/form.tab.info.tpl' %}
                    </div>
                    {% if SETTING.s('admin_public_profile_use_tab', 0) %}
                        {% include 'Admin/form.tab.profile.tpl' %}
                    {% endif %}
                    {% event 'admin/form/tabcontent' admin %}
                </div>
            </div>
        </div>
        <!-- /.box-body -->
        <div class="box-footer">
            <div class="pull-right btn-group">
                <button type="button" class="btn btn-default vs-back"><i class="fa fa-close"></i> {% lang global_btn_cancel = 'Bỏ qua' %}</button>
                <button type="submit" class="pull-left btn btn-primary"><i class="fa fa-save"></i> {% if admin.getId %}{% lang global_btn_edit = 'Lưu' %}{% else %}{% lang global_btn_add = 'Thêm' %}{% endif %}</button>
            </div>
        </div>
        <!-- /.box-footer-->
    </div>
</div>
</form>
{% endblock %}
{% block custom_js %}
{% include 'Admin/form.js.tpl' %}
{% event 'admin/form/js' admin %}
{# {% include 'File/Input/container.js.tpl' %} #}
{% endblock %}
