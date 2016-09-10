{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('user_add_edit_header',"Quản lý thành viên") }} {% endblock %}
{% block body %}

<div class="col-md-12">
    <form method="post" action="{{ MODULE_URL }}save/{{ data.getId }}">
     	<div class="box">
     		<div class="box-header with-border">
	            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
	            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
	            <h3 class="box-title">
	                {% if not edit %}{% lang user_create_title = 'Tạo user mới' %}
	                {% else %}{% lang user_edit_title = 'Chỉnh sửa User: ' %} <b>{{ data.getName }}</b>{% endif %}
	            </h3>
	            <div class="pull-right">
	                <button type="submit" class="btn btn-primary">{% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default" onclick="javascript:location.href='{{ MODULE_URL }}'">{% lang global_cancel = 'Hủy' %}</button>
                </div>
	        </div><!-- .box-header -->
	        <div class="box-body">
	            <div class="col-md-6">
	                <div class="row">
                        <div class="col-md-7">
                            <div class="form-group">
        	                    <label>{% lang user_lastname = "Họ" %}</label>
        	                    <input tabindex=1 class="form-control" type="text" name="users_first_name" value="{{ data.getLastName }}" />
        	                </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group">
        	                    <label>{% lang user_firstname = "Tên" %} <small class="label bg-red">{% lang global_required = "Bắt buộc" %}</small></label>
        	                    <input tabindex=1 class="form-control" type="text" name="users_first_name" value="{{ data.getFirstName }}" />
        	                </div>
                        </div>
                    </div>
	                <div class="form-group">
	                    <label>{% lang users_email = "Email" %} <small class="label bg-red">{% lang global_required = "Bắt buộc" %}</small></label>
	                    <input tabindex=2 class="form-control" type="email" name="users_email" value="{{ data.getEmail }}" />
	                </div>

	                <div class="form-group">
	                    <label>{% lang users_password = "Mật khẩu" %} <small class="label bg-red">{% lang global_required = "Bắt buộc" %}</small></label>
	                    <input tabindex=3 class="form-control" type="text" name="users_password" value="" />
	                </div>

	                <div class="form-group">
	                    <label>{% lang users_confirm_password = "Nhập lại mật khẩu" %} <small class="label bg-red">{% lang global_required = "Bắt buộc" %}</small></label>
	                    <input tabindex=3 class="form-control" type="text" name="users_confirm_password" value="" />
	                </div>

					{% if SETTING.s('users_group', 0) %}
	                <div class="form-group">
	                	<label>{% lang users_group = "Nhóm" %}</label><br/>
	                	<select tabindex="3" class="form-control" name="users_group">
	                		<option>------{% lang users_group_chose = "Chọn nhóm" %}------</option>
	                		{% for gr in groups %}
	                			<option value="{{ gl.getId }}">{{ gr.getTitle }}</option>
	                		{% endfor %}
	                	</select>
	                </div>
	                {% endif %}
	            </div>

	            <div class="col-md-6">
	            	<div class="form-group">
		                <label>{% lang users_birthday = "Ngày sinh" %}</label>
		               	<div class="row">
			                <div class="col-md-4">
			                	<select name="day" class="form-control">
	                                <option value="">-- {% lang global_day = 'Ngày' %} --</option>
	                                {% for i in 1..31 %}
	                                    <option value="{{ i }}"{{ data.getBornDay == i ? ' selected="selected"' }}>{{ i }}</option>
	                                {% endfor %}
	                            </select>
			                </div>
			                <div class="col-md-4">
	                            <select name="month" class="form-control">
	                                <option value="">-- {% lang global_month = 'Tháng' %} --</option>
	                                {% for i in 1..12 %}
	                                    <option value="{{ i }}"{{ data.getBornMonth == i ? ' selected="selected"' }}>{{ i }}</option>
	                                {% endfor %}
	                            </select>
	                        </div>
	                        <div class="col-md-4">
	                            <select name="year" class="form-control">
	                                <option value="">-- {% lang global_year = 'Năm' %} --</option>
	                                {% for i in minBirthYear..maxBirthYear %}
	                                    <option value="{{ i }}"{{ data.getBornYear == i ? ' selected="selected"' }}>{{ i }}</option>
	                                {% endfor %}
	                            </select>
	                        </div>
	                    </div><!-- .row -->
		                {#<div class="input-group">
	                        <div class="input-group-addon">
	                            <i class="fa fa-calendar"></i>
	                        </div>
	                        <input tabindex="4" id="datepicker" value="{{ data.getBirthdayDate }}" type="text" name="users_birthday" class="datepicker form-control" placeholder="{{ SETTING.s('datetime_date_format',"dd/mm/yyyy") }}" />
	                    </div>#}
	                </div>

                	<div class="form-group">
                    	<label>{% lang users_gender = "Giới tính" %}</label>
	                    <select name="users_gender" class="form-control">
                            <option value="1"{{ data.getGender == 1 ? ' selected="selected"' }}>{% lang user_gender_male = 'Nam' %}</option>
                            <option value="2"{{ data.getGender == 2 ? ' selected="selected"' }}>{% lang user_gender_female = 'Nữ' %}</option>
                            <option value="3"{{ data.getGender == 3 ? ' selected="selected"' }}>{% lang user_gender_others = 'Khác' %}</option>
                        </select>
	                </div>

	                <div class="form-group">
	                    <label>{% lang users_phone = "Số điện thoại" %}</label>
	                    <input tabindex=5 class="form-control" type="text" name="users_phone" value="{{ data.getPhone }}" />
	                </div>

	                <div class="form-group">
	                    <label>{% lang users_address = "Địa chỉ" %}</label>
	                    <input tabindex=5 class="form-control" type="text" name="users_address" value="{{ data.getAddress }}" />
	                </div>
            	</div>
            </div><!-- .box-body -->
        </div><!-- .box -->
	</form>
</div>

{% endblock %}
{% block custom_js %}
<script type="text/javascript">
	$(document).ready(function(){
	    $('#date_choose').change(function() {
	        if($(this).is(':checked')) {
	            $('#datepicker').focus();
	        }
	    });
	 })
</script>
{% include 'partials/date.picker.tpl' %}
{% endblock %}
