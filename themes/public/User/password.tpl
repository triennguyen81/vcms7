{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">

</style>
{% endblock custom_css %}

{% block body %}
<section id="user">
	<div class="container">
		<div class="row">
			<div class="col-md-3 col-sm-4">
				{% include 'User/sidebar.tpl' %}
			</div>
            <div class="col-md-9 col-sm-8 info-user">
				<p>{% lang user_change_password = "Thay đổi mật khẩu" %}</p>
				<div class="info">
                {% include 'partials/message.tpl' %}
				<form action="{{ MODULE_URL }}password" method="post">
					<div class="table-responsive">
						<table class='table table-user'>
							<tbody>
                                <tr>
									<td>{% lang user_current_password = "Mật khẩu hiện tại" %}</td>
									<td><input type="password" name="current_password"></td>
								</tr>
								<tr>
									<td>{% lang user_new_password = "Mật khẩu mới" %}</td>
									<td><input type="password" name="password"></td>
								</tr>
								<tr>
									<td>{% lang user_retype_password = "Nhập lại mật khẩu" %}</td>
									<td><input type="password" name="confirm_password"></td>
								</tr>
							</tbody>
						</table>
					</div>
					<button type="submit">{% lang user_edit_btn = "Chỉnh sửa" %}</button>
				</form>
				</div>
			</div>
		</div>
	</div><!-- .container -->
</section><!-- .account -->
{% endblock body %}

{% block custom_js %}

{% endblock custom_js %}
