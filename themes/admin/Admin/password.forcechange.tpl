{% extends 'blank.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<div class="login-box">
    <div class="login-logo">
        {% if SETTING.s('cms_login_logo', '') is empty %}
        <b>Viet Solution</b> CMS {{ constant('VERSION') }}
        {% else %}<img src="{{ SETTING.s('cms_login_logo', '') }}" class="img-responsive">{% endif %}
    </div>
    {% include 'partials/messages.tpl' %}
    <!-- /.login-logo -->
    <div class="login-box-body">
        <p class="login-box-msg">{% lang admin_force_change_password_message = 'Tài khoản của bạn hiện đang ở tình trạng bắt buộc phải thay đổi mật khẩu vì lý do bảo mật. Vui lòng thay đổi mật khẩu của bạn theo thông tin yêu cầu bên dưới.' %}</p>
        <form id="frm" name="frm" action="{{ MODULE_URL }}forcechangepassword" method="post">
            <div class="form-group">
                <label>{% lang admin_new_password = 'Mật khẩu mới' %}</label>
            </div>
            <div class="form-group has-feedback">
                <input type="password" class="form-control" id="password" name="password" placeholder="{% lang admin_password_placeholder = 'Nhập vào mật khẩu' %}" autofocus>
                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
            </div>
            <div class="form-group has-feedback">
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="{% lang admin_confirm_password_placeholder = 'Nhập lại mật khẩu' %}">
                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
            </div>
            <div class="row">
                <!-- /.col -->
                <div class="col-xs-12">
                    <button type="submit" class="btn btn-primary btn-block btn-flat">{% lang admin_login = 'Đăng nhập' %}</button>
                </div>
                <!-- /.col -->
            </div>
        </form>
        <div class="social-auth-links text-center">
            <a href="{{ MODULE_URL }}forgotpassword" class="text-center">{% lang admin_forgotpass = 'Quên mật khẩu?' %}</a>
        </div>
    </div>
    <!-- /.login-box-body -->
</div>
<!-- /.login-box -->
{% endblock %}
{% block custom_js %}
<script>
$("#frm").validate({
    rules: {
        password: {
            required: true,
            minlength: 6
        },
        confirm_password: {
            equalTo: "#password"
        },
    },
    messages: {
        password: {
            required: "{% lang noedit admin_require_password = 'Bạn chưa nhập vào mật khẩu' %}",
            minlength: "{% lang noedit admin_password_length = 'Mật khẩu phải có ít nhất 6 ký tự' %}"
        },
        confirm_password: {
            equalTo: "{% lang noedit admin_password_not_match = 'Mật khẩu không trùng khớp' %}"
        }
    }
});
</script>
{% endblock custom_js %}
