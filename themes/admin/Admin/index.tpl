{% extends 'layout.tpl' %}
{% block body %}
<div class="col-md-6">
<!-- Default box -->
<div class="box">
    <div class="box-header with-border">
        <h3 class="box-title">Thêm mới Admin</h3>
    </div>
    <form role="form">
		<div class="box-body">
			<div class="form-group">
				<label for="admin_email">{{ LANG.get('email','Email') }}</label>
				<input type="email" class="form-control" id="admin_email" placeholder="">
			</div>
			<div class="form-group">
				<label for="admin_password">{{ LANG.get('password','Mật khẩu') }}</label>
				<input type="password" class="form-control" id="admin_password" placeholder="">
			</div>
		</div>
		<!-- /.box-body -->
		<div class="box-footer">
			<button type="submit" class="btn btn-primary">{{ LANG.get('app_save','Lưu') }}</button>
		</div>
		<!-- /.box-footer-->
	</form>
</div>
<!-- /.box -->
</div>
<div class="col-md-6">
<!-- Default box -->
<div class="box">
    <div class="box-header with-border">
        <h3 class="box-title">Danh sách Admin</h3>
    </div>
</div>
<!-- /.box -->
</div>
{% endblock %}