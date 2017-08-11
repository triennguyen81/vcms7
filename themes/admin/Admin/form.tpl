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
                        <button type="button" class="btn btn-default vs-back"><i class="fa fa-close"></i> {% lang global_btn_cancel = "Bỏ qua" %}</button>
                        <button type="submit" class="pull-left btn btn-primary"><i class="fa fa-save"></i> {% if admin.getId %}{% lang global_btn_edit = "Chỉnh sửa" %}{% else %}{% lang global_btn_add = "Thêm" %}{% endif %}</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="box-body">
            <div class="row">
                {#<div class="col-lg-2 col-md-3 col-sm-4 col-xs-3">
                    <div id="avatar" class="form-group">
                        {% set dataLimit = 1 %}
                        <div id="list_files_admin" class="list_files">
                            {% if listFiles|length < 1 %}
                            <div id="avatar-img"></div>
                            {% else %}{% include 'File/list.tpl' %}{% endif %}
                        </div>
                        <div style="text-align: center;" class="form-group">
                        	<a class="btn btn-info" href="{{ REQUEST.r }}file/index/&call-from=form&type=image&object=admin&item={{ fileItemId }}&setting=admin&limit={{ dataLimit }}" data-popup="vsbox" data-type="iframe" data-title="{% lang noedit admin_avatar_title = 'Cập nhật ảnh đại diện' %}" title="{% lang noedit admin_avatar_title = 'Cập nhật ảnh đại diện' %}">
                        		<i class="fa fa-1x fa-file"></i> {% lang admin_avatar = "Ảnh đại diện" %}
                        	</a>
                        </div>
                    </div>
                </div>#}
                <div class="col-lg-8 col-md-7 col-sm-12 col-xs-12">
                    <div class="row">
                        <div class="col-lg-6 col-xs-6">
                            <div class="form-group">
                                <label for="email">{% lang admin_email = 'Email' %} <small class="label bg-red">{% lang admin_required = 'Bắt buộc' %}</small></label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="" value="{{ admin.getEmail }}">
                                <p class="help-block">{% lang admin_email_help = "Nhập vào đúng địa chỉ email để thuận tiện cho việc lấy lại mật khẩu." %}</p>
                            </div>
                        </div>
                        <div class="col-lg-6 col-xs-6">
                            <div class="form-group">
                                <label for="email">{% lang admin_phone = 'Phone' %}</label>
                                <input type="text" class="form-control" id="phone" name="phone" placeholder="+84-24-0123-4567" value="{{ admin.getPhone }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-xs-6">
                            <div class="form-group">
                                <label for="password">{% lang admin_password = 'Mật khẩu' %}{% if not edit %} <small class="label bg-red">{% lang admin_required = 'Bắt buộc' %}</small>{% endif %}</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="">
                                <p class="help-block">{% lang admin_password_help = "Tối thiểu 6 ký tự." %}</p>
                            </div>
                        </div>
                        <div class="col-lg-6 col-xs-6">
                            <div class="form-group">
                                <label for="confirm_password">{% lang admin_confirm_password = 'Nhập lại Mật khẩu' %}{% if not edit %} <small class="label bg-red">{% lang admin_required = 'Bắt buộc' %}</small>{% endif %}</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="">
                                <p class="help-block">{% lang admin_confirmpass_help = "Nhập mật khẩu bạn đã nhập trước đó." %}</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-5 col-xs-5">
                            <div class="form-group">
                                <label for="first_name">{% lang admin_first_name = 'Tên' %} <small class="label bg-red">{% lang admin_required = 'Bắt buộc' %}</small></label>
                                <input type="text" class="form-control" id="first_name" name="first_name" placeholder="" value="{{ admin.getFirstName }}" required>
                                <p class="help-block">{% lang admin_firstname_help = "Tên của bạn. Ví dụ: Tony." %}</p>
                            </div>
                        </div>
                        <div class="col-lg-7 col-xs-7">
                            <div class="form-group">
                                <label for="last_name">{% lang admin_last_name = 'Họ' %}</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" placeholder="" value="{{ admin.getLastName }}">
                                <p class="help-block">{% lang admin_lastname_help = "Họ và chữ lót. Ví dụ: Nguyễn Văn." %}</p>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>{% lang admin_address = 'Địa chỉ' %}</label>
                        <textarea class="form-control"></textarea>
                    </div>
                </div>
                <div class="col-lg-4 col-md-5 col-sm-12 col-xs-12">
                    <div class="form-group">
                        <label>{% lang admin_force_change_password = "Yêu cầu thay đổi mật khẩu" %}</label>
                        <div class="checkbox">
                            <input type="hidden" name="force_change_password" value="0">
                            <input type="checkbox" name="force_change_password" class="minimal" value="1" {% if not data or admin.getForceChangePassword %} checked {% endif %}> {% lang admin_active = 'Kích hoạt' %}
                        </div>
                        <p class="help-block">{% lang admin_force_change_password_help = "Tài khoản này sẽ phải thay đổi mật khẩu ở lần đăng nhập kế tiếp." %}</p>
                    </div>
                    <div class="form-group">
                        <label for="languages_id">{% lang admin_language = 'Ngôn ngữ' %}</label>
                        <select style="width: 100%" class="form-control select2" name="languages_id">
                            {% for language in languages %}
                            <option value="{{ language.getId }}"{% if language.getId == admin.getLanguagesId %} selected{% endif %}>{{ language.getNative }}</option>
                            {% endfor %}
                        </select>
                        <p class="help-block">{% lang admin_language_help = "Ngôn ngữ sử dụng khi quản trị hệ thống." %}</p>
                    </div>
                    <div class="form-group">
                        <label>{% lang admin_status = 'Trạng thái' %}</label>
                        <div class="checkbox">
                            <input type="hidden" name="status" value="0">
                            <input type="checkbox" id="status" name="status" class="minimal" value="1" {% if not data or admin.getStatus %} checked {% endif %}> {% lang admin_active = 'Kích hoạt' %}
                        </div>
                    </div>
                </div>
            </div>
            {% if groups is not empty %}
            <div class="form-group">
                <label for="group_ids[]">{% lang admin_group = 'Nhóm' %}</label>
                <p class="help-block">{% lang admin_group_help = "Bấm chọn nhóm cho quản trị viên." %}</p>
                <div class="row">
                {% for group in groups %}
                    <div class="col-md-3">
                        <div class="checkbox">
                            <label>
                                <input{{ admin.isInGroup(group.getId)?' checked':'' }} name="group_ids[]" value="{{ group.getId }}" type="checkbox" {% if admin.getId %}data-id="{{ admin.getId }}" class="minimal group-autosave"{% else %}class="minimal"{% endif %} /> {{ group.getTitle }}
                            </label>
                        </div>
                    </div>
                {% endfor %}
                </div>
            </div>
            {% endif %}
            {% if roles %}
            <div class="form-group">
                <label for="group_ids[]">{% lang admin_roles = 'Nhóm quyền' %}</label>
                <select class="form-control" name="role_ids[]" multiple="multiple">
                {% for role in roles %}
                    <option value="{{ role.getId }}"{% if admin.hasRole(role.getId) %} selected{% endif %}>{{ role.getTitle }}</option>
                {% endfor %}
                </select>
                <p class="help-block">{% lang admin_role_help = "Bấm chọn nhóm quyền cho quản trị viên. Tính năng tương tự như chọn nhóm quản trị viên." %}</p>
            </div>
            {% endif %}
        </div>
        <!-- /.box-body -->
        <div class="box-footer">
            <div class="pull-right btn-group">
                <button type="button" class="btn btn-default vs-back"><i class="fa fa-close"></i> {% lang global_btn_cancel = "Bỏ qua" %}</button>
                <button type="submit" class="pull-left btn btn-primary"><i class="fa fa-save"></i> {% if admin.getId %}{% lang global_btn_edit = "Chỉnh sửa" %}{% else %}{% lang global_btn_add = "Thêm" %}{% endif %}</button>
            </div>
        </div>
        <!-- /.box-footer-->
    </div>
</div>
</form>
{% endblock %}
{% block custom_js %}
{% include 'Admin/form.js.tpl' %}
{# {% include 'partials/filer.tpl' %} #}
{% endblock %}
