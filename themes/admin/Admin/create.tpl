{% extends 'layout.tpl' %}
{% block body %}
<!-- Default box -->
<div class="box">
    <div class="box-header with-border">
        <h3 class="box-title">Quản trị Admin</h3>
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
			<div class="checkbox">
				<label>
					<input type="checkbox"> Check me out
				</label>
			</div>
		</div>
		<!-- /.box-body -->
		<div class="box-footer">
			<button type="submit" class="btn btn-primary">Submit</button>
		</div>
	</form>
    <!-- /.box-footer-->
</div>
<!-- /.box -->
{% endblock %}