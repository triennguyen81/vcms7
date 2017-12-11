{% extends 'layout.tpl' %}
{% block body %}
<section id="check-login"><!--check-login-->
	<div class="container">
		<div class="row">
			<div class="col-md-8"><!--col-md-8-->
				<div class="wrap-login"><!--wrap-login-->
					<p>Quên mật khẩu</p>
					<div class="wrap-form"><!--wrap form-->
                        <div class="left" style="width: 100% !important;">
                            <div class="alert alert-success">
                                <h4><i class="icon fa fa-check"></i> Chúc mừng bạn!</h4>
                                <p>Bạn đã gửi yêu cầu phục hồi mật khẩu thành công.
                                    Thông tin hướng dẫn phục hồi mật khẩu đã được gửi đến email {{ user.getEmail }}.
                                    Vui lòng kiểm tra và làm theo hướng dẫn.</p>
                                <p><b><u>* Lưu ý:</u></b><br />
									- Vui lòng kiểm tra kỹ trong inbox và spam.<br />
									- Thông tin phục hồi mật sẽ hết hiệu lực trong thời gian {{ SETTING.s('user_reset_password_expired_limit',24)|number_format }} giờ.
								</p>
                            </div>
                        </div>
					</div><!--wrap form-->
				</div><!--wrap-login-->
			</div><!--col-md-8-->
		</div>
	</div>
</section><!--check-login-->
{% endblock body %}
