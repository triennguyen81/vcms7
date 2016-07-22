{% extends 'layout.tpl' %}

{% block custom_css %}
<style type="text/css">

</style>
{% endblock custom_css %}

{% block body %}
<section class="account">
	<div class="container">
		<h1>{% lang user_account_info = 'Thông tin tài khoản' %}</h1>
		<div class="col-md-3">
			{% include 'User/sidebar.tpl' %}
		</div> <!-- end col-md-2 title-recruitment -->

		<div class="col-md-9">
			<div class="main-content-account">
				<div id="change-pass">
					<div class="change-address">
						<div class="form-change-address">
						<form method="post" class="form-horizontal">
							{% include 'partials/notification_errors.tpl' %}

							<div class="form-group">
								<label class="col-sm-4 control-label">{% lang user_full_name = 'Họ và tên' %} <strong class="text-danger">*</strong></label>
							    <div class="col-sm-8">
							    	<input name="name" type="text" class="form-control" value="{{ userLogined.getName }}">
							    </div>
							</div>
							<div class="form-group">
								<label class="col-sm-4 control-label">{% lang global_email = 'Email' %} <strong class="text-danger">*</strong></label>
							    <div class="col-sm-8">
							    	<input name="email" type="text" class="form-control" value="{{ userLogined.getEmail }}">
							    </div>
							</div>
							<div class="form-group">
								<label class="col-sm-4 control-label">{% lang user_password = 'Mật khẩu' %}</label>
							    <div class="col-sm-8">
							    	<input name="password" type="password" class="form-control">
							    </div>
							</div>
							<div class="form-group">
								<label class="col-sm-4 control-label">{% lang user_confirm_password = 'Nhập lại mật khẩu' %}</label>
							    <div class="col-sm-8">
							    	<input name="confirm_password" type="password" class="form-control">
							    </div>
							</div>
							<div class="form-group">
								<label class="col-sm-4 control-label">{% lang global_phone = 'Số điện thoại' %}</label>
							    <div class="col-sm-8">
							    	<input name="phone" type="text" class="form-control" value="{{ userLogined.getPhone }}">
							    </div>
							</div>
							<div class="form-group">
								<label class="col-sm-4 control-label">{% lang global_address = 'Địa chỉ' %}</label>
							    <div class="col-sm-8">
							    	<input name="address" type="text" class="form-control" value="{{ userLogined.getAddress }}">
							    </div>
							</div>
							<div class="form-group">
								<label class="col-sm-4 control-label">{% lang user_birthday = 'Ngày sinh' %}</label>
							    <div class="col-sm-8">
								    <div class="row">
							      		<div class="col-md-4">
							      			<select name="day" class="form-control">
                                                <option value="">-- {% lang global_day = 'Ngày' %} --</option>
                                                {% for i in 1..31 %}
                                                    <option value="{{ i }}"{{ userLogined.getBirthday|date('d') == i ? ' selected="selected"' }}>{{ i }}</option>
                                                {% endfor %}
                                            </select>
							      		</div>
							      		<div class="col-md-4">
							      			<select name="month" class="form-control">
                                                <option value="">-- {% lang global_month = 'Tháng' %} --</option>
                                                {% for i in 1..12 %}
                                                    <option value="{{ i }}"{{ userLogined.getBirthday|date('m') == i ? ' selected="selected"' }}>{{ i }}</option>
                                                {% endfor %}
                                            </select>
							      		</div>
							      		<div class="col-md-4">
							      			<select name="year" class="form-control">
                                                <option value="">-- {% lang global_year = 'Năm' %} --</option>
                                                {% for i in minBirthYear..maxBirthYear %}
                                                    <option value="{{ i }}"{{ userLogined.getBirthday|date('Y') == i ? ' selected="selected"' }}>{{ i }}</option>
                                                {% endfor %}
                                            </select>
							      		</div>
							      	</div>
							    </div>
							</div>
							<div class="form-group">
								<label class="col-sm-4 control-label">{% lang user_gender = 'Giới tính' %}</label>
							    <div class="col-sm-8">
								    <select name="gender" class="form-control">
                                        <option value="1">{% lang user_gender_male = 'Nam' %}</option>
                                        <option value="2"{{ userLogined.getGender == 2 ? ' selected="selected"' }}>{% lang user_gender_female = 'Nữ' %}</option>
                                        <option value="3"{{ userLogined.getGender == 3 ? ' selected="selected"' }}>{% lang user_gender_others = 'Khác' %}</option>
                                    </select>
							    </div>
							</div>
							<div class="form-group">
								<label class="col-sm-4 control-label"></label>
							    <div class="col-sm-8">
								    <button type="submit" class="btn btn-primary">
								    	<i class="fa fa-save" aria-hidden="true"></i> {% lang global_update = 'Cập nhật' %}
								    </button>
							    </div>
							</div>
						</form>
						</div><!-- .form-change-address -->
					</div><!-- .change-address -->
				</div> <!-- .change-pass -->
			</div><!-- #main-content-account -->
		</div><!-- .col-md-9 -->
	</div><!-- .container -->
</section><!-- .account -->
{% endblock body %}

{% block custom_js %}
{#<script type="text/javascript">
$(document).ready(function(){

});
</script>#}
{% endblock custom_js %}