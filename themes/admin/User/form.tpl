{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('user_add_edit_header',"Quản lý user") }} {% endblock %}
{% block body %}

<div class="col-md-12">
    <form method="post" action="{{ MODULE_URL }}save/{{ data.getId ? data.getId }}">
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
	                <div class="form-group">
	                    <label>{% lang global_name = "Tên" %} <small class="label bg-red">{% lang global_required = "Bắt buộc" %}</small></label>
	                    <input tabindex=1 class="form-control" type="text" name="users_name" value="{{ data.getName }}" />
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
		                <div class="input-group">
	                        <div class="input-group-addon">
	                            <i class="fa fa-calendar"></i>
	                        </div>
	                        <input tabindex="4" id="datepicker" value="{{ data.getBirthday }}" type="text" name="users_birthday" class="datepicker form-control" placeholder="{{ SETTING.s('datetime_date_format',"dd/mm/yyyy") }}" />
	                    </div>
	                </div>

	                	<div class="form-group">
	                    	<label>{% lang users_gender = "Giới tính" %} <small class="label bg-red">{% lang global_required = "Bắt buộc" %}</small></label><br/>
		                     <div class="btn-group" data-toggle="buttons">
				                <label class="btn btn-default">
				                    <input type="radio" name="users_gender" value="Nam" /> {% lang users_male = "Nam" %}
				                </label>
				                <label class="btn btn-default">
				                    <input type="radio" name="users_gender" value="Nữ" /> {% lang users_female = "Nữ" %}
				                </label>
				                <label class="btn btn-default">
				                    <input type="radio" name="users_gender" value="Khác" /> {% lang users_other = "Khác" %}
				                </label>
				            </div>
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
	            </div>
	        </div><!-- .box-body -->
	    </div>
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