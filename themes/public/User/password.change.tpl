{% extends 'layout.tpl' %}
{% block body %}
<section id="check-login"><!--check-login-->
	<div class="container">
		<div class="row">
			<div class="col-md-8"><!--col-md-8-->
				<div class="wrap-login"><!--wrap-login-->
					<p>Phụ hồi mật khẩu</p>
					<div class="wrap-form"><!--wrap form-->
                        <div class="left" style="width: 100% !important;">
    						{% include 'partials/message.tpl' %}
    						{% if user is not empty %}
                            <form id="frm-user" action="{{ MODULE_URL }}changepassword" method="post">
                                <label>Thay đổi mật khẩu cho tài khoản: <b>{{ user.getName }}</b></label>
                                <p class="help-block">Vui lòng nhập thông tin bên dưới để phục hồi mật khẩu của bạn.</p>
    							<div class="form-group">
    								<span>Mật khẩu:</span>
    								<div class="wraper-item">
    									<input type="password" name="password" style="width: 250px;" />
    								</div>
    							</div>
                                <div class="form-group">
    								<span>Nhập lại mật khẩu:</span>
    								<div class="wraper-item">
    									<input type="password" name="confirm_password" style="width: 250px;" />
    								</div>
    							</div>
    							<div class="form-group">
    								<span>&nbsp;</span>
    								<div class="wraper-item">
    									<button type="submit" style="width: 200px;">Tiếp tục <i class="fa fa-long-arrow-right" aria-hidden="true"></i></button>
    								</div>
    							</div>
    						</form>
                            {% endif %}
                        </div>
					</div><!--wrap form-->
				</div><!--wrap-login-->
			</div><!--col-md-8-->
		</div>
	</div>
</section><!--check-login-->
{% endblock %}
