{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}
{% set errorLoginMessages = SESSION.get('error_login_messages') %}
{% set postData = SESSION.get('post_data') %}
{{ SESSION.forget('error_login_messages') }}
{{ SESSION.forget('post_data') }}
<section class="account">
	<div class="container">
		<h1>{% lang global_label_login = 'Đăng nhập' %}</h1>
		<div class="account_grid">
			<div class="col-md-6 login-right">
				<form method="post" action="{{ BASE_URL }}user/login">
					{% if errorLoginMessages %}
                        <div class="alert alert-danger" role="alert">
                        {% for err in errorLoginMessages %}
                            <p>{{ err }}</p>
                        {% endfor %}
                        </div>
                    {% endif %}
                    <p><strong class="text-danger">*</strong> {% lang global_required = 'Thông tin bắt buộc' %}</p>
					<span>{% lang global_email = 'Email' %}</span>
					<input type="text" name="email">
					<span>{% lang user_password = 'Mật khẩu' %}</span>
					<input type="password" name="password">
					<div class="word-in">
				  		<a class="forgot" href="#">{% lang user_forgot_password = 'Quên mật khẩu?' %}</a>
				 		<input type="submit" value="{% lang global_label_login = 'Đăng nhập' %}">
				  	</div>
			    </form>
			</div>

			<div class="col-md-6 login-left">
				<h4>{% lang user_news = 'Thành viên mới' %}</h4>
				<p>{% lang user_register_intro = 'Tạo một tài khoản trên website sẽ giúp bạn mua hàng nhanh hơn, quản lý các đơn hàng bạn đã mua trên website này và nhiều chức năng tiện lợi hơn nữa.' %}</p>
				<a class="acount-btn" href="{{ BASE_URL }}user/register">
					{% lang user_create_account = 'Tạo một tài khoản mới' %}
				</a>
			</div>
			<div class="clearfix"> </div>
		</div>
	</div><!-- .container -->
</section><!-- .account -->
{% endblock body %}

{% block custom_js %}

{% endblock custom_js %}