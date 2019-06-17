{% extends 'blank.tpl' %}

{% block custom_css %}
<link rel="stylesheet" href="{{ ADMIN_THEME_URL }}assets/css/login.css">
{% endblock %}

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
        <form id="frm" name="frm" action="{{ MODULE_URL }}login" method="post">
            <input type="hidden" name="current_url" value="{{ current_url }}">
            <div class="form-group">
                <label>{% lang admin_login_title = 'Thông tin đăng nhập' %}</label>
            </div>
            <div class="form-group has-feedback">
                <input type="email" class="form-control" id="email" name="email" placeholder="{% lang admin_email = 'Email' %}" autofocus>
                <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
            </div>
            <div class="form-group has-feedback">
                <input type="password" class="form-control" id="password" name="password" placeholder="{% lang admin_password = 'Mật khẩu' %}">
                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
            </div>
            {% if constant('CAPTCHA') %}
                <div class="row form-group">
                    <div class="col-xs-12">
                        <label>{% lang global_captcha = 'Mã bảo mật' %}</label>
                        <p class="help-block">{% lang global_captcha_help = 'Nhập vào mã bảo mật bạn thấy trong hình bên dưới' %}.</p>
                    </div>
                    <div class="col-xs-6">
                        <div class="input-group">
                            <input type="text" class="form-control" name="captcha" />
                            <a href="#" class="input-group-addon" id="reload-captcha"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="col-xs-6" id="captcha-container">
                        <img width="145" src="{{ captcha }}" />
                    </div>

                </div>
            {% endif %}
            <div class="row">
                <!-- /.col -->
                <div class="col-sm-8 form-group checkbox">
                    <label class="no-padding"><input id="remember" name="remember" type="checkbox" class="minimal" checked value="1" /> {% lang admin_remember_login = 'Ghi nhớ đăng nhập' %}</label>
                </div>
                <div class="col-sm-4 form-group">
                    <button type="submit" class="btn btn-primary btn-block btn-flat">{% lang admin_login = 'Đăng nhập' %}</button>
                </div>
                <!-- /.col -->
            </div>
        </form>
        <div class="social-auth-links text-center">
            <a href="{{ MODULE_URL }}forgotpassword" class="text-center">{% lang admin_forgotpass = 'Quên mật khẩu?' %}</a>
        </div>
        <a href="{{ ROOT_URL }}"><i class="fa fa-angle-double-left"></i> {% lang admin_back_to_home = 'Quay về trang chủ' %}</a>
    </div>
    <!-- /.login-box-body -->
</div>
<!-- /.login-box -->
{% endblock %}
{% block custom_js %}
<script>
// Reload captcha
$('#reload-captcha').click(function(e){
    $.get("{{ MODULE_URL }}captcha", function(data, status){
        $('#captcha-container').html(data);
    });
    e.preventDefault();
});
$("#frm").validate({
    rules: {
        email: {
            required: true,
            email: true
        },
        password: {
            required: true,
            minlength: 6
        },
        captcha: {
            required: {{ constant('CAPTCHA')?'true':'false' }}
        }
    },
    messages: {
        email: {
            required: "{% lang noedit admin_required_email = 'Vui lòng nhập vào địa chỉ mail ' %}",
            email: "{% lang noedit admin_invalid_email = 'Địa chỉ email không hợp lệ' %}"
        },
        password: {
            required: "{% lang noedit admin_require_password = 'Vui lòng nhập vào mật khẩu' %}",
            minlength: "{% lang noedit admin_password_length = 'Mật khẩu phải có ít nhất 6 ký tự' %}"
        },
        captcha: {
            required: "{% lang noedit admin_required_captcha = 'Vui lòng nhập mã bảo mật' %}"
        }
    }
});
</script>
{% endblock custom_js %}
