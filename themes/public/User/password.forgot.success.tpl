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
				                <h4><i class="icon fa fa-check"></i> {% lang user_congratulation_restore_pass = 'Chúc mừng bạn' %}!</h4>
				                <p>{% lang user_send_restore_pass_success = 'Bạn đã gửi yêu cầu phục hồi mật khẩu thành công.
				                    Thông tin hướng dẫn phục hồi mật khẩu đã được gửi đến email %s.
				                    Vui lòng kiểm tra và làm theo hướng dẫn.' user.getEmail %}</p>
				                <p><b><u>* {% lang user_note = 'Lưu ý' %}:</u></b><br />
									- {% lang user_send_restore_pass_note_1 = 'Vui lòng kiểm tra kỹ trong inbox và spam.' %}<br />
									- {% lang user_send_restore_pass_note_2 = 'Thông tin phục hồi mật sẽ hết hiệu lực trong thời gian %d giờ.' SETTING.s('user_reset_password_expired_limit',24)|number_format %}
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
