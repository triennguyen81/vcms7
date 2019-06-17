{% extends 'layout.tpl' %}
{% block body %}
<h1>Phục hồi mật khẩu</h1>
{% include 'partials/message.tpl' %}
<form id="frm-user" action="{{ MODULE_URL }}resetpassword" method="post">
    <p class="help-block">Vui lòng nhập thông tin bên dưới để phục hồi mật khẩu của bạn.</p>
	<div class="form-group">
		<span>Email:</span>
		<div class="wraper-item">
			<input type="email" name="email" style="width: 250px;" />
		</div>
	</div>
    <div class="form-group">
		<span>Mã xác thực:</span>
		<div class="wraper-item">
			<input type="text" name="token" style="width: 250px;" />
		</div>
	</div>
	<div class="form-group" id="captcha">
		<span>Mã bảo mật</span>
		<div class="wraper-item">
            <img src="{{ captcha }}" /><br />
            <input type="text" name="captcha" placeholder="Nhập mã bảo mật" />
		</div>
	</div>
	<div class="form-group">
		<span>&nbsp;</span>
		<div class="wraper-item">
			<button type="submit" style="width: 200px;">Tiếp tục <i class="fa fa-long-arrow-right" aria-hidden="true"></i></button>
		</div>
	</div>
</form>
{% endblock body %}
