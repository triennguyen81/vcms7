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
	            <div class="pull-right btn-group">
	                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default" onclick="javascript:location.href='{{ MODULE_URL }}'"><i class="fa fa-close"></i> {% lang global_cancel = 'Hủy' %}</button>
                </div>
	        </div><!-- .box-header -->
	        <div class="box-body">
	            <div class="col-md-6">
	                <div class="row">
                        <div class="form-group col-md-7">
    	                    <label>{% lang user_lastname = "Họ" %}</label>
    	                    <input tabindex=1 class="form-control" type="text" name="last_name" value="{{ data.getLastName }}" />
    	                </div>
                        <div class="form-group col-md-5">
    	                    <label>{% lang user_firstname = "Tên" %} <small class="label bg-red">{% lang global_required = "Bắt buộc" %}</small></label>
    	                    <input tabindex=1 class="form-control" type="text" name="first_name" value="{{ data.getFirstName }}" />
    	                </div>
                        <div class="form-group col-md-12">
    	                    <label>{% lang users_email = "Email" %} <small class="label bg-red">{% lang global_required = "Bắt buộc" %}</small></label>
    	                    <input tabindex=2 class="form-control" type="email" name="email" value="{{ data.getEmail }}" />
    	                </div>
                        <div class="form-group col-md-6">
    	                    <label>{% lang users_password = "Mật khẩu" %}{% if not data.getId %} <small class="label bg-red">{% lang global_required = "Bắt buộc" %}</small>{% endif %}</label>
    	                    <input tabindex=3 class="form-control" type="password" name="password" value="" />
    	                </div>
    	                <div class="form-group col-md-6">
    	                    <label>{% lang users_confirm_password = "Nhập lại mật khẩu" %}{% if not data.getId %} <small class="label bg-red">{% lang global_required = "Bắt buộc" %}</small>{% endif %}</label>
    	                    <input tabindex=3 class="form-control" type="password" name="confirm_password" value="" />
    	                </div>
                    </div>
	            </div>
	            <div class="col-md-6">
                    <div class="row">
                        <div class="form-group col-md-12">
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
    	                </div>
                        <div class="form-group col-md-6">
    	                    <label>{% lang users_phone = "Số điện thoại" %}</label>
    	                    <input tabindex=5 class="form-control" type="text" name="phone" value="{{ data.getPhone }}" />
    	                </div>
                        <div class="form-group col-md-6">
                            <label>{% lang users_gender = "Giới tính" %}</label>
                            <select name="gender" class="form-control">
                                <option value="1"{{ data.getGender == 1 ? ' selected="selected"' }}>{% lang user_gender_male = 'Nam' %}</option>
                                <option value="2"{{ data.getGender == 2 ? ' selected="selected"' }}>{% lang user_gender_female = 'Nữ' %}</option>
                                <option value="3"{{ data.getGender == 3 ? ' selected="selected"' }}>{% lang user_gender_others = 'Khác' %}</option>
                            </select>
                        </div>
                        <div class="form-group col-md-12">
    	                    <label>{% lang users_address = "Địa chỉ" %}</label>
    	                    <input tabindex=5 class="form-control" type="text" name="address" value="{{ data.getAddress }}" />
    	                </div>
                    </div>
            	</div>
                <div class="col-md-12 form-group">
                    <div class="row">
                    {% if provinces is not empty %}
                        <div class="col-md-3">
                            <label>{% lang user_province = "Tỉnh/Thành" %}</label>
                            <select data-id="{{ data.getProvince }}" id="province" name="province" class="form-control vs-select">
                                {% if not data.getProvince %}
                                <option value="">--{% lang user_province_choose = "Chọn Tỉnh/Thành"%}--</option>
                                {% endif %}
                                {% for province in provinces %}
                                <option value="{{ province.getId }}"{% if data.getProvince==province.getId %} selected{% endif %}>{{ province.getTitle }}</option>
                                {% endfor %}
                            </select>
                        </div>
                    {% endif %}
                    {% if districts is not empty %}
                        <div class="col-md-3">
                            <label>{% lang user_district = "Quận/Huyện" %}</label>
                            <select id="district" name="district" class="form-control vs-select"{{ data.getDistrict?'':' disabled'}}>
                                <option value="">--{% lang user_district_choose = "Chọn Quận/Huyện" %}--</option>
                                {% for district in districts %}
                                <option value="{{ district.getId }}"{% if data.getDistrict==district.getId %} selected{% endif %}>{{ district.getTitle }}</option>
                                {% endfor %}
                            </select>
                        </div>
                    {% endif %}
                    {% if wards is not empty %}
                        <div class="col-md-3">
                            <label>{% lang user_ward = "Phường/Xã" %}</label>
                            <select id="ward" name="ward" class="form-control vs-select"{{ data.getWard?'':' disabled' }}>
                                <option value="">--{% lang user_ward_choose = "Chọn Phường/Xã" %}--</option>
                                {% for ward in wards %}
                                <option value="{{ ward.getId }}"{% if data.getWard==ward.getId %} selected{% endif %}>{{ ward.getTitle }}</option>
                                {% endfor %}
                            </select>
                        </div>
                    {% endif %}
                    </div>
                </div>
                {% if SETTING.s('user_use_group', 0) %}
                <div class="col-md-12 form-group">
                	<label>{% lang user_group = "Nhóm thành viên" %}</label>
                    <div class="row">
                        {% for group in groups %}
                            <div class="col-md-3">
                                <div class="checkbox">
                                    <label>
                                        <input{{ data.childOf(group.getId) ? ' checked="checked"' }} name="user_groups[]" value="{{ group.getId }}" type="checkbox" class="{{ data.getId?'group-autosave ':'' }}minimal" /> {{ group.getTitle }}
                                    </label>
                                </div>
                            </div>
                        {% endfor %}
	                </div>
                </div>
                {% endif %}
            </div><!-- .box-body -->
        </div><!-- .box -->
	</form>
</div>
{% endblock %}
{% block custom_js %}
<script type="text/javascript">
{% if data.getId %}
$('.group-autosave').on('ifChecked ifUnchecked',function(e){
    var url = '{{ MODULE_URL }}';
    if(e.type == 'ifChecked') {
        url += 'addUserToGroup';
    }
    else {
        url += "removeUserFromGroup";
    }
    $.get(url,{ id: {{ data.getId }}, groupId: $(this).val() })
    .done(function(data){
        if(data.status != true) {
            notie.alert(3, data.message, 3);
        }
    })
    .fail(function( jqXHR, textStatus ) {
        notie.alert(3, "Request failed: " + textStatus,3 );
    });
});
{% endif %}
$('#date_choose').change(function() {
    if($(this).is(':checked')) {
        $('#datepicker').focus();
    }
});
</script>
{% include 'Location/area.js.tpl' %}
{% include 'partials/date.picker.tpl' %}
{% endblock %}
