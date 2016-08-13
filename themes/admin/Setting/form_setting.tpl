{% extends 'layout.tpl' %}
{% block custom_css %}

{% endblock custom_css %}
{% block breadcrumb %}
	<li>
		<a href="{{ BASE_ADMIN }}" title="{{ LANG.t('global_home', 'Home') }}">
			<i class="fa fa-dashboard"></i> {{ LANG.t('global_home', 'Home') }}
		</a>
	</li>
	<li>
		<a href="{{ MODULE_URL }}" title="{{ LANG.t('setting_index_header',"Quản lý cấu hình") }}">
			{{ LANG.t('setting_index_header',"Quản lý cấu hình") }}
		</a>
	</li>
	<li class="active">
		{{ setting.settings_id ? LANG.t(REQUEST.vs(0) ~ '_edit',"Sửa cấu hình") : LANG.t(REQUEST.vs(0) ~ '_create', "Thêm mới cấu hình") }}
	</li>
{% endblock breadcrumb %}
{% block header %}{{ LANG.t('setting_index_header',"Quản lý cấu hình") }} {% endblock %}
{% block body %}
<div class="row">
	<form role="form" action="{{ MODULE_URL }}Save/{{ setting.settings_id ? setting.settings_id }}" method="post">
	    <div class="col-md-12">
	        <div class="box box-info">
	            <div class="box-header with-border">
	                <h3 class="box-title">
	                	{% if setting.settings_id %}
	                		<i class="fa fa-edit text-light-blue"></i> {{ LANG.t(REQUEST.vs(0) ~ '_edit', "Sửa cấu hình") }}
	                	{% else %}
	                		<i class="fa fa-plus-circle text-light-blue"></i> {{ LANG.t(REQUEST.vs(0) ~ '_create', "Thêm mới cấu hình") }}
	                	{% endif %}
	                </h3>
	            </div><!-- .box-header -->
	            <div class="box-body">
	                <div class="form-group">
	                    <label for="settings_key">{{ LANG.t(REQUEST.vs(0) ~ '_key',"Khóa cấu hình") }} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
	                    <input name="settings_key" class="form-control" id="settings_key" type="text" value="{{ setting.settings_key }}">
	                </div>
	                <div class="form-group">
	                    <label for="settings_value">{% lang global_title = "Tiêu đề" %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
	                    <input name="settings_title" class="form-control" id="settings_title" type="text" value="{{ setting.settings_title }}">
	                </div>
	                <div class="form-group">
	                    <label for="settings_value">{% lang global_description = "Mô tả" %}</label>
	                    <textarea name="settings_description" class="form-control" id="settings_description">{{ setting.settings_description }}</textarea>
	                </div>
	                <div class="form-group">
	                    <label for="settings_value">{{ LANG.t(REQUEST.vs(0) ~ '_value', "Nội dung cấu hình") }} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
	                    <textarea name="settings_value" class="form-control" id="settings_value">{{ setting.settings_value }}</textarea>
	                </div>
	                <div class="form-group">
	                    <label for="settings_value">{{ LANG.t(REQUEST.vs(0) ~ '_type', "Loại cấu hình") }}</label>
	                    <div class="radio" style="margin-top: 0">
                            <label class="no-padding">
                                <input type="radio" name="settings_type" value="{{ typeRoot }}"{{ setting.settings_type == typeRoot ? ' checked="checked"' }} class="minimal" />
                                {% lang setting_root = "Root developer" %}
                            </label>
                        </div>
                        <div class="radio">
                            <label class="no-padding">
                                <input type="radio" name="settings_type" value="{{ typeAdmin }}"{{ setting.settings_type == typeAdmin ? ' checked="checked"' }} class="minimal" />
                                {% lang global_admin = "Quản trị website" %}
                            </label>
                        </div>
	                </div>
	                <div class="form-group">
	                    <label for="settings_setting_groups_id">{{ LANG.t(REQUEST.vs(0) ~ '_group', "Nhóm cấu hình") }}</label>
	                    <select name="settings_setting_groups_id" class="form-control" id="settings_setting_groups_id">
                            {% for g1 in treeGroup %}
                                <option value="{{ g1.setting_groups_id }}"{{ setting.settings_setting_groups_id == g1.setting_groups_id or groupId == g1.setting_groups_id ? ' selected="selected"' }}>
                                    {{ g1.setting_groups_name }}
                                </option>
                                {% for g2 in g1.list_groups_lv2 %}
                                	<option value="{{ g2.setting_groups_id }}"{{ setting.settings_setting_groups_id == g2.setting_groups_id or groupId == g2.setting_groups_id ? ' selected="selected"' }}>
	                                    --- {{ g2.setting_groups_name }}
	                                </option>
                            	{% endfor %}
                            {% endfor %}
	                    </select>
	                </div>
	                <div class="form-group">
	                	<label for="settings_field_type">{{ LANG.t(REQUEST.vs(0) ~ '_field_type', "Loại dữ liệu cấu hình") }}</label>
	                	<select id="settings_field_type" class="form-control" name="settings_field_type">
	                		<option value="number"{{ setting.settings_field_type == 'number' ? ' selected="selected"' }}>
                                {{ LANG.t(REQUEST.vs(0) ~ '_field_type_number', "Kiểu số") }}
                            </option>
                            <option value="text"{{ setting.settings_field_type == 'text' ? ' selected="selected"' }}>
                                {{ LANG.t(REQUEST.vs(0) ~ '_field_type_text', "Văn bản") }}
                            </option>
                            <option value="textarea"{{ setting.settings_field_type == 'textarea' ? ' selected="selected"' }}>
                            	{{ LANG.t(REQUEST.vs(0) ~ '_field_type_textarea', "Đoạn văn bản") }}
                            </option>
                            <option value="rte"{{ setting.settings_field_type == 'rte' ? ' selected="selected"' }}>
                            	{{ LANG.t(REQUEST.vs(0) ~ '_field_type_rte', "Văn bản có chứa mã HTML") }}
                            </option>
                            <option value="boolean"{{ setting.settings_field_type == 'boolean' ? ' selected="selected"' }}>
                            	{{ LANG.t(REQUEST.vs(0) ~ '_field_type_boolean', "Kiểu logic Có/Không") }}
                            </option>
                            <option value="image"{{ setting.settings_field_type == 'image' ? ' selected="selected"' }}>
                            	{{ LANG.t(REQUEST.vs(0) ~ '_field_type_image', "Hình ảnh") }}
                            </option>
                            <option value="list"{{ setting.settings_field_type not in ['number', 'text', 'textarea', 'rte', 'boolean', 'image'] ? ' selected="selected"' }}>
                                {{ LANG.t(REQUEST.vs(0) ~ '_field_type_list', "Danh sách tùy chọn") }}
                            </option>
                        </select>
	                </div>
	                <div id="input_list_option" class="form-group">
	                    <label for="settings_value">{{ LANG.t(REQUEST.vs(0) ~ '_field_type_radio', "Danh sách tùy chọn") }}</label>
	                    <textarea name="settings_field_type" class="form-control">{{ setting.settings_field_type }}</textarea>
	                    <p class="help-block">{{ LANG.t(REQUEST.vs(0) ~ '_list_option_desc', "Mỗi hàng chứa 1 cặp key value theo định dạng sau: key = value") }}</p>
	                </div>
	            </div><!-- .box-body -->
	            <div class="box-footer">
	                <button class="btn btn-primary" type="submit"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
	                <a href="{{ MODULE_URL }}" class="btn btn-default"><i class="fa fa-close"></i> {% lang global_cancel = 'Hủy' %}</a>
	            </div><!-- .box-footer -->
	        </div><!-- .box-info -->
	    </div><!-- .col-md-12 -->
    </form>
</div><!-- .row -->
{% endblock body %}
{% block custom_js %}
<script type="text/javascript">
$(document).ready(function(){
	initSettingsFieldType();

	$('#settings_field_type').change(function() {
		initSettingsFieldType();
	})
});

function initSettingsFieldType() {
	var settings_field_type = $('#settings_field_type');

	if (settings_field_type.val() == 'list') {
		$('#input_list_option textarea').attr('name', 'settings_field_type');
		$('#input_list_option').show();
	} else {
		$('#input_list_option textarea').attr('name', '');
		$('#input_list_option').hide();
	}
}
</script>
{% endblock custom_js %}