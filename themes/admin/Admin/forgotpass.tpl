{% extends 'blank.tpl' %}
{% block custom_css %}
{% endblock custom_css %}
{% block body %}
<div class="login-box">
    <div class="login-logo">
        {{ LANG.t('admin_forgotpass_title','Quên mật khẩu') }}
    </div>
    <!-- /.login-logo -->
    <div class="login-box-body">
        <p class="login-box-msg">{{ LANG.t('admin_forgotpass_info','Nếu bạn quên mật khẩu, đừng lo lắng: nhập email của bạn dưới đây và chúng tôi sẽ gửi link khởi tạo lại mật khẩu mới.') }}</p>
        <form id="frm" name="frm" action="{{ MODULE_URL }}{{ BASE_ACTION }}" method="post">
            <div class="form-group has-feedback">
                <input type="email" class="form-control" id="email" name="email" placeholder="{{ LANG.t('admin_forgotpass_email','Email') }}" autofocus>
                <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
            </div>
            <div class="row">
                <!-- /.col -->
                <div class="col-xs-12">
                    <button type="submit" class="btn btn-primary btn-block btn-flat">{{ LANG.t('admin_forgotpass_send','Gửi') }}</button>
                </div>
                <!-- /.col -->
            </div>
        </form>
        <div class="social-auth-links text-center">
            <a href="{{ MODULE_URL }}login" class="text-center">{{ LANG.t('admin_forgotpass_back_login','Quay lại Đăng nhập') }}</a>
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
                    remote: "{{ LANG.t('admin_forgotpass_not_existed_email','Email này không tồn tại!') }}"
                }
            }
        });
    });
});
</script>
{% endblock custom_js %}