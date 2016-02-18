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
	<form role="form" action="{{ MODULE_URL }}Save/{{ groupId ? groupId }}" method="post">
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
	                    <label for="settings_key">{{ LANG.t(REQUEST.vs(0) ~ '_key',"Khóa cấu hình") }} <small class="label bg-red">{{ LANG.t('global_required', 'Bắt buộc') }}</small></label>
	                    <input name="settings_key" class="form-control" id="settings_key" type="text" value="{{ setting.settings_key }}">
	                </div>
	                <div class="form-group">
	                    <label for="settings_value">{{ LANG.t(REQUEST.vs(0) ~ '_value', "Nội dung cấu hình") }} <small class="label bg-red">{{ LANG.t('global_required', 'Bắt buộc') }}</small></label>
	                    <textarea name="settings_value" class="form-control" id="settings_value">{{ setting.settings_value }}</textarea>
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
                            <option value="text">
                                {{ LANG.t(REQUEST.vs(0) ~ '_field_type_text', "Text") }}
                            </option>
                            <option value="radio">
                                {{ LANG.t(REQUEST.vs(0) ~ '_field_type_radio', "Danh sách tùy chọn") }}
                            </option>
                            <option value="textarea">
                            	{{ LANG.t(REQUEST.vs(0) ~ '_field_type_textarea', "Textarea") }}
                            </option>
                        </select>
	                </div>
	                <div class="form-group">
	                    <label for="settings_description">{{ LANG.t('global_description',"Mô tả") }}</label>
	                    <textarea name="settings_description" class="form-control" id="settings_description">{{ setting.settings_description }}</textarea>
	                </div>
	            </div><!-- .box-body -->
	            <div class="box-footer">
	                <button class="btn btn-primary" type="submit"><i class="fa fa-save"></i> {{ LANG.t('global_button_save', 'Lưu') }}</button>
	            </div><!-- .box-footer -->
	        </div><!-- .box-info -->
	    </div><!-- .col-md-12 -->
    </form>
</div><!-- .row -->
{% endblock body %}
{% block custom_js %}
{% endblock custom_js %}