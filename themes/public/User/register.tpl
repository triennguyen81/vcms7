{% extends 'layout.tpl' %}

{% block custom_css %}

{% endblock custom_css %}

{% block body %}
{% set errorRegisterMessages = SESSION.get('error_register_messages') %}
{% set postData = SESSION.get('post_data') %}
{{ SESSION.forget('error_register_messages') }}
{{ SESSION.forget('post_data') }}
<section class="container">
	<div class="register">
		<h1>{% lang global_label_register = 'Đăng ký' %}</h1>
		<form method="post" action="{{ BASE_URL }}user/register">
			<div class="col-md-12">
	            {% if errorRegisterMessages %}
	                <div class="alert alert-danger" role="alert">
	                {% for err in errorRegisterMessages %}
	                    <p>{{ err }}</p>
	                {% endfor %}
	                </div>
	            {% endif %}
	            <p><strong class="text-danger">*</strong> {% lang global_required = 'Thông tin bắt buộc' %}</p>
	        </div>
			<div class="col-md-6 register-top-grid">
				<div class="form-group">
					<label>{% lang global_email = 'Email' %} <strong class="text-danger">*</strong></label>
					<input name="email" type="text" class="form-control" value="{{ postData.email }}">
				</div>
				<div class="form-group">
                    <label>{% lang user_password = 'Mật khẩu' %} <strong class="text-danger">*</strong></label>
                    <input name="password" type="password" class="form-control" value="">
                </div>
                <div class="form-group">
                    <label>{% lang user_confirm_password = 'Nhập lại mật khẩu' %} <strong class="text-danger">*</strong></label>
                    <input name="confirm_password" type="password" class="form-control" value="">
                </div>
				<div class="clearfix"></div>
			</div>
			<div class="col-md-6 register-bottom-grid">
				<div class="form-group">
					<label>{% lang user_name = 'Họ và tên' %} <strong class="text-danger">*</strong></label>
					<input name="name" type="text" class="form-control" value="{{ postData.name }}">
				</div>
                <div class="form-group">
                    <label>{% lang user_gender = 'Giới tính' %}</label>
                    <select name="gender" class="form-control">
                        <option value="1">{% lang user_gender_male = 'Nam' %}</option>
                        <option value="2"{{ postData.gender == 2 ? ' selected="selected"' }}>{% lang user_gender_female = 'Nữ' %}</option>
                        <option value="3"{{ postData.gender == 3 ? ' selected="selected"' }}>{% lang user_gender_others = 'Khác' %}</option>
                    </select>
                </div>
			</div>
			<div class="col-md-12 form-group">
				<button type="submit" class="btn btn-primary">{% lang global_label_register = 'Đăng ký' %}</button>
			</div>
		</form>
	</div><!-- .register -->
</section><!-- .container -->
{% endblock body %}

{% block custom_js %}

{% endblock custom_js %}