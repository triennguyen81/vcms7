{% extends 'blank.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<div class="login-box">
    <div class="login-logo">
        {% lang admin_forgotpass_title = "Quên mật khẩu" %}
    </div>
    <!-- /.login-logo -->
    {% include 'partials/messages.tpl' %}
    <div class="login-box-body">
        <p class="login-box-msg">{% lang admin_forgotpass_info = "Nếu bạn quên mật khẩu, đừng lo lắng! Nhập email của bạn dưới đây và chúng tôi sẽ gửi đường dẫn khởi tạo lại mật khẩu mới." %}</p>
        <form id="frm" name="frm" action="{{ MODULE_URL }}forgotpassword" method="post">
            <div class="form-group has-feedback">
                <label for="email">{% lang admin_email = "Email" %}</label>
                <input type="email" class="form-control" id="email" name="email" autofocus placeholder="{% lang noedit admin_email_placeholder = "Nhập vào địa chỉ mail hợp lệ" %}"/>
                <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
            </div>
            <div class="form-group">
                <label for="captcha">{% lang global_captcha = "Mã bảo mật" %}</label>
                <div class="row">
                    <div class="col-xs-6">
                        <div class="input-group">
                            <input type="text" class="form-control" name="captcha" />
                            <a href="#" class="input-group-addon" id="reload-captcha"><i class="fa fa-refresh" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="col-xs-6" id="captcha-container"><img width="145" src="{{ captcha }}" /></div>
                </div>
            </div>
            <div class="row">
                <!-- /.col -->
                <div class="col-xs-12">
                    <button type="submit" class="btn btn-primary btn-block btn-flat">{% lang admin_forgotpass_send = "Gửi" %}</button>
                </div>
                <!-- /.col -->
            </div>
        </form>
        <div class="social-auth-links text-center">
            <a href="{{ MODULE_URL }}login" class="text-center">{% lang admin_forgotpass_back_login = "Quay lại Đăng nhập" %}</a>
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
        email: {
            required: true,
            email: true,
            remote: {
                url: "{{ MODULE_URL }}existed",
                type: "post",
            }
        }
    },
    messages: {
        email:{
            required: "{% lang noedit admin_required_email = "Bạn chưa nhập vào địa chỉ mail "%}",
            email: "{% lang noedit admin_invalid_email = "Địa chỉ email không hợp lệ" %}",
            remote: "{% lang noedit admin_forgotpass_not_existed_email = "Email này không tồn tại!" %}"
        }
    }
});
</script>
{% endblock custom_js %}
