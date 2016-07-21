{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}
<section class="account">
	<div class="container">
		<h1>{% lang global_label_login = 'Đăng nhập' %}</h1>
		<div class="account_grid">
			<div class="col-md-6 login-right">
				<form>
					<span>{% lang global_email = 'Email' %}</span>
					<input type="text" name="email">
					<span>{% lang user_password = 'Mật khẩu' %}</span>
					<input type="text" name="password">
					<div class="word-in">
				  		<a class="forgot" href="#">{% lang user_forgot_password = 'Quên mật khẩu?' %}</a>
				 		<input type="submit" value="Login">
				  	</div>
			    </form>
			</div>

			<div class="col-md-6 login-left">
				<h4>{% lang user_news = 'Thành viên mới' %}</h4>
				<p>By creating an account with our store, you will be able to move through the checkout process faster, store multiple shipping addresses, view and track your orders in your account and more.</p>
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