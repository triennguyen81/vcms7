{% extends 'blank.tpl' %}
{% block body %}
<div class="login-box">
    <div class="login-logo">
        {% lang admin_resetpass_title = "Phục hồi mật khẩu" %}
    </div>
    <!-- /.login-logo -->
    <div class="login-box-body">
        <p class="login-box-msg">{% lang admin_reset_password_info = "Nhập vào mật khẩu mới dưới đây để bắt đầu thay đổi mật khẩu của bạn." %}</p>
        <form id="frm" name="frm" action="{{ MODULE_URL }}changepassword" method="post">
            <input type="hidden" name="email" value="{{ email }}" />
            <input type="hidden" name="token" value="{{ token }}" />
            <div class="form-group has-feedback">
                <label for="password">{% lang admin_password = "Mật khẩu" %}</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="{% lang admin_password_placeholder = "Nhập vào mật khẩu" %}" autofocus>
                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
            </div>
            <div class="form-group has-feedback">
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="{% lang admin_confirm_password_placeholder = "Nhập lại mật khẩu" %}">
                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
            </div>
            <div class="form-group">
                <label for="captcha">{% lang global_captcha = "Mã bảo mật" %}</label>
                <div class="row">
                    <div class="col-sm-5">
                        <div class="input-group">
                            <input type="text" class="form-control" name="captcha" />
                            <a href="#" class="input-group-addon" id="reload-captcha"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="col-sm-6" id="captcha-container"><img width="145" src="{{ captcha }}" /></div>
                </div>
            </div>
            <div class="row">
                <!-- /.col -->
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary btn-block btn-flat">{% lang admin_btn_update = "Cập nhật" %}</button>
                </div>
                <!-- /.col -->
            </div>
        </form>
        <div class="social-auth-links text-center">
            <a href="{{ MODULE_URL }}login" class="text-center">{% lang admin_btn_login = "Đăng nhập" %}</a>
        </div>
    </div>
    <!-- /.login-box-body -->
</div>
<!-- /.login-box -->
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
// Reload captcha
$('#reload-captcha').click(function(e){
    $.get("{{ MODULE_URL }}captcha", function(data, status){
        $('#captcha-container').html(data);
    });
    e.preventDefault();
});
// Validation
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
            required: "{% lang noedit admin_require_password = "Bạn chưa nhập vào mật khẩu" %}",
            minlength: "{% lang noedit admin_password_length = "Mật khẩu phải có ít nhất 6 ký tự" %}"
        },
        confirm_password: {
            equalTo: "{% lang noedit admin_password_not_match = "Mật khẩu không trùng khớp" %}"
        }
    }
});
</script>
{% endblock custom_js %}
