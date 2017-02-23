{% extends 'blank.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<div class="login-box">
    <div class="login-logo">
        {{ LANG.t('admin_panel','Trang Quản Trị') }}
    </div>
    {% include 'partials/messages.tpl' %}
    <!-- /.login-logo -->
    <div class="login-box-body">
        <form id="frm" name="frm" action="{{ MODULE_URL }}login" method="post">
            <input type="hidden" name="current_url" value="{{ current_url }}">
            <div class="form-group has-feedback">
                <input type="email" class="form-control" id="email" name="email" placeholder="{{ LANG.t('admin_email','Email') }}" autofocus>
                <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
            </div>
            <div class="form-group has-feedback">
                <input type="password" class="form-control" id="password" name="password" placeholder="{{ LANG.t('admin_password','Mật khẩu') }}">
                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
            </div>
            <div class="row">
                <!-- /.col -->
                <div class="col-xs-12">
                    <button type="submit" class="btn btn-primary btn-block btn-flat">{{ LANG.t('admin_login','Đăng nhập') }}</button>
                </div>
                <!-- /.col -->
            </div>
        </form>
        <div class="social-auth-links text-center">
            <a href="{{ MODULE_URL }}forgotpassword" class="text-center">{{ LANG.t('admin_forgotpass','Quên mật khẩu?') }}</a>
        </div>
    </div>
    <!-- /.login-box-body -->
</div>
<!-- /.login-box -->
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
jQuery(function ($) {
    $(document).ready(function() {
        $('input').iCheck({
            checkboxClass: 'icheckbox_square-blue',
            radioClass: 'iradio_square-blue',
            increaseArea: '20%' // optional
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
            }
        });
    });
});
</script>
{% endblock custom_js %}
