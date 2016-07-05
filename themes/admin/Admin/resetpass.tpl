{% extends 'blank.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<div class="login-box">
    <div class="login-logo">
        {{ LANG.t('admin_resetpass_title','Phục hồi mật khẩu') }}
    </div>
    <!-- /.login-logo -->
    <div class="login-box-body">
        <form id="frm" name="frm" action="{{ MODULE_URL }}{{ BASE_ACTION }}" method="post">
            <div class="form-group has-feedback">
                <input type="password" class="form-control" id="password" name="password" placeholder="{{ LANG.t('admin_resetpass_password','Mật khẩu') }}" autofocus>
                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
            </div>
            <div class="form-group has-feedback">
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="{{ LANG.t('admin_resetpass_confirm_password','Nhập lại mật khẩu') }}">
                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                <input type="hidden" id="email" name="email" value="{{ email }}"/>
                <input type="hidden" id="token" name="token" value="{{ token }}"/>
            </div>
            <div class="row">
                <!-- /.col -->
                <div class="col-xs-12">
                    <button type="submit" class="btn btn-primary btn-block btn-flat">{{ LANG.t('admin_resetpass_send','Cập nhật') }}</button>
                </div>
                <!-- /.col -->
            </div>
        </form>
        <div class="social-auth-links text-center">
            <a href="{{ MODULE_URL }}login" class="text-center">{{ LANG.t('admin_resetpass_back_login','Đăng nhập') }}</a>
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
        $("#frm").validate({
            rules: {
                password: {
                    required: true,
                    minlength: 6
                },
                confirm_password: {
                    required: true,
                    minlength: 6,
                    equalTo: "#password"
                },
            }
        });
    });
});
</script>
{% endblock custom_js %}