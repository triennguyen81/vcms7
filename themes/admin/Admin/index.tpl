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
    {% lang admin_profile_header = 'Tài khoản của bạn' %}
{% endblock %}
{% block body %}
<form id="frm-admin" name="frm_admin" role="form" action="{{ MODULE_URL }}savemine/{{ admin.id }}" method="post">
<div class="col-md-12">
    <div class="box">
        <div class="box-header">
            <i class="fa fa-info-circle text-light-blue"></i>
            <h3 class="box-title">
                {% lang admin_profile_title = 'Thông tin tài khoản: ' %} <b>{{ admin.getFirstName }} {{ admin.getLastName }}</b>
            </h3>
            <div class="pull-right">
                <div id="sticker" class="pull-right">
                    <div class="pull-right btn-group">
                        <button type="button" class="btn btn-default vs-back"><i class="fa fa-close"></i> {% lang global_btn_cancel = "Bỏ qua" %}</button>
                        <button type="submit" class="pull-left btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = "Lưu" %}</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="box-body">
            <div class="row">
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
                        {% if admin.getRestId is empty %}
                        <div class="col-lg-6 col-xs-6">
                            <div class="form-group">
                                <label for="password">{% lang admin_new_password = 'Mật khẩu mới' %}{% if not admin.getId %} <small class="label bg-red">{% lang admin_required = 'Bắt buộc' %}</small>{% endif %}</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="{% lang admin_password_help = "Tối thiểu 6 ký tự." %}">
                                <p class="help-block">{% lang admin_new_password_help = "Để trống nếu không muốn thay đổi." %}</p>
                            </div>
                        </div>
                        <div class="col-lg-6 col-xs-6">
                            <div class="form-group">
                                <label for="confirm_password">{% lang admin_confirm_password = 'Nhập lại Mật khẩu' %}{% if not admin.getId %} <small class="label bg-red">{% lang admin_required = 'Bắt buộc' %}</small>{% endif %}</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="">
                                <p class="help-block">{% lang admin_confirmpass_help = "Nhập mật khẩu bạn đã nhập trước đó." %}</p>
                            </div>
                        </div>
                        {% else %}
                        <div class="col-md-12">
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                <h4><i class="icon fa fa-warning"></i> {% lang admin_mine_rest_account_title = 'Bạn đang đăng nhập bằng VS Account!' %}</h4>
                                {% lang admin_mine_rest_password = 'Tại đây bạn <b>chỉ có thể thay đổi thông tin liên hệ cơ bản</b> và <b>không thể thay đổi mật khẩu</b>. Để thay đổi mật khẩu bạn cần phải đăng nhập vào hệ thống <b><u>Quản lý VS Account</u></b>.' %}
                            </div>
                        </div>
                        {% endif %}
                    </div>
                    {% hasperm 'admin/edit/changename' %}
                    <div class="row">
                        <hasperm>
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
                        </hasperm>
                    </div>
                    {% noperm %}
                        <input type="hidden" name="first_name" value="{{ admin.getFirstName }}">
                        <input type="hidden" name="last_name" value="{{ admin.getLastName }}">
                    {% endperm %}
                    <div class="form-group">
                        <label>{% lang admin_address = 'Địa chỉ' %}</label>
                        <textarea class="form-control"></textarea>
                    </div>
                </div>
                <div class="col-lg-4 col-md-5 col-sm-12 col-xs-12">
                    <div class="form-group">
                        <label for="languages_id">{% lang admin_language = 'Ngôn ngữ' %}</label>
                        <select style="width: 100%" class="form-control select2" name="languages_id">
                            {% for language in languages %}
                            <option value="{{ language.getId }}"{% if language.getId == admin.getLanguagesId %} selected{% endif %}>{{ language.getNative }}</option>
                            {% endfor %}
                        </select>
                        <p class="help-block">{% lang admin_language_help = "Ngôn ngữ sử dụng khi quản trị hệ thống." %}</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.box-body -->
        <div class="box-footer">
            <div class="pull-right btn-group">
                <button type="button" class="btn btn-default vs-back"><i class="fa fa-close"></i> {% lang global_btn_cancel = "Bỏ qua" %}</button>
                <button type="submit" class="pull-left btn btn-primary"><i class="fa fa-save"></i> {% lang global_btn_save = "Sửa" %}</button>
            </div>
        </div>
        <!-- /.box-footer-->
    </div>
</div>
</form>
{% endblock %}
{% block custom_js %}
{% include 'Admin/form.js.tpl' %}
{# {% include 'File/Input/container.js.tpl' %} #}
{% endblock %}
