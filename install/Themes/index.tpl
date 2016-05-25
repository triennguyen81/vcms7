{% extends 'layout.tpl' %}
{% block content_header %}{{ MENU.index }}{% endblock %}
{% block body %}
<form id="frm" name="frm" action="{{ INSTALL_URL }}index" method="post">
    <div class="form-group has-feedback">
        <label>Tên website</label>
        <input type="text" class="form-control" id="name" name="website_name" placeholder="Viet Solution VCMS" autofocus value="{{ data.website_name }}">
        <span class="glyphicon glyphicon-info-sign form-control-feedback"></span>
        <p class="help-block">Tối thiểu 3 ký tự</p>
    </div>
    <div class="form-group has-feedback">
        <label>Địa chỉ website</label>
        <input type="text" class="form-control" id="address" name="website_address" value="{{ data.website_address }}">
        <span class="glyphicon glyphicon-home form-control-feedback"></span>
        <p class="help-block">Ví dụ: http://www.yourdomain.come/</p>
    </div>
    <div class="form-group has-feedback">
        <label>Admin email</label>
        <input type="email" class="form-control" id="email" name="admin_email" placeholder="Email" value="{{ data.admin_email }}">
        <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
        <p class="help-block">Ví dụ: abc@yourdomain.com</p>
    </div>
    <div class="form-group has-feedback">
        <label>Admin password</label>
        <input type="password" class="form-control" id="password" name="admin_password" placeholder="Mật khẩu" value="{{ data.admin_password }}">
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
        <p class="help-block">Tối thiểu 6 ký tự</p>
    </div>
    <div class="row">
        <!-- /.col -->
        <div class="col-xs-12">
            <button type="submit" class="btn btn-primary btn-block btn-flat">Tiếp tục &gt;&gt;</button>
        </div>
        <!-- /.col -->
    </div>
</form>
{% endblock %}
