{% extends 'layout.tpl' %}
{% block content_header %}{{ MENU.database }}{% endblock %}
{% block body %}
<form id="frm" name="frm" action="{{ INSTALL_URL }}database" method="post">
<div class="nav-tabs-custom">
    <ul class="nav nav-tabs">
        <li class="active"><a href="#tab_1" data-toggle="tab">CSDL Backend</a></li>
        <li><a href="#tab_2" data-toggle="tab">CSDL Public <small>(optional)</small></a></li>
    </ul>
</div>
<div class="tab-content">
    <div class="tab-pane active" id="tab_1">
        <p class="help-block">Bạn cần tạo database và tài khoản kết nối database trước khi điền vào các thông tin bên dưới.</p>
        <div class="form-group has-feedback">
            <label>Địa chỉ host server cho CSDL</label>
            <input type="text" class="form-control" id="name" name="dbb_host" placeholder="Database host" autofocus value="{{ data.dbb_host }}">
            <span class="glyphicon glyphicon-info-sign form-control-feedback"></span>
            <p class="help-block">Mặc định: localhost</p>
        </div>
        <div class="form-group has-feedback">
            <label>Tên database</label>
            <input type="text" class="form-control" id="address" name="dbb_name" placeholder="Database name" value="{{ data.dbb_name }}">
            <span class="glyphicon glyphicon-globe form-control-feedback"></span>
            <p class="help-block">Tên cơ sở dữ liệu mà bạn muốn cài đặt hệ thống</p>
        </div>
        <div class="form-group has-feedback">
            <label>Tài khoản database</label>
            <input type="text" class="form-control" id="email" name="dbb_user" placeholder="Database username" value="{{ data.dbb_user }}">
            <span class="glyphicon glyphicon-user form-control-feedback"></span>
            <p class="help-block">Tài khoản kết nối database</p>
        </div>
        <div class="form-group has-feedback">
            <label>Password</label>
            <input type="text" class="form-control" id="password" name="dbb_pass" placeholder="Password" value="{{ data.dbb_pass }}">
            <span class="glyphicon glyphicon-lock form-control-feedback"></span>
            <p class="help-block">Tối thiểu 6 ký tự</p>
        </div>
    </div>
    <div class="tab-pane" id="tab_2">
        <p class="help-block">Nội dung phần này có thể để trống nếu bạn muốn dùng chung tài khoản cho cả backend lẫn public.</h4>
        <div class="form-group has-feedback">
            <label>Tài khoản database</label>
            <input type="text" class="form-control" id="email" name="dbp_user" placeholder="Database username" value="{{ data.dbp_user }}">
            <span class="glyphicon glyphicon-user form-control-feedback"></span>
            <p class="help-block">Tài khoản kết nối database</p>
        </div>
        <div class="form-group has-feedback">
            <label>Password</label>
            <input type="text" class="form-control" id="password" name="dbp_pass" placeholder="Password" value="{{ data.dbp_password }}">
            <span class="glyphicon glyphicon-lock form-control-feedback"></span>
            <p class="help-block">Tối thiểu 6 ký tự</p>
        </div>
    </div>
    <div class="row">
        <!-- /.col -->
        <div class="col-xs-12">
            <button type="submit" class="btn btn-primary btn-block btn-flat">Tiếp tục &gt;&gt;</button>
        </div>
        <!-- /.col -->
    </div>
</div>
</form>
{% endblock %}
