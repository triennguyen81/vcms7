{% extends 'layout.tpl' %}
{% block header %}{{ LANG.t('collaborator_add_edit_header',"Quản lý thành viên") }} {% endblock %}
{% block body %}
<div class="col-md-12">
    <form method="post" action="{{ MODULE_URL }}save/{{ data.getId }}">
     	<div class="box">
     		<div class="box-header with-border">
	            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
	            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
	            <h3 class="box-title">
	                {% if not edit %}{% lang collaborator_create_title = 'Tạo CTV mới' %}
	                {% else %}{% lang collaborator_edit_title = 'Chỉnh sửa CTV: ' %} <b>{{ data.getName }}</b>{% endif %}
	            </h3>
	            <div class="pull-right btn-group">
	                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default" onclick="javascript:location.href='{{ MODULE_URL }}'"><i class="fa fa-close"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                </div>
	        </div><!-- .box-header -->
	        <div class="box-body">
                <div class="form-group col-md-4">
                    <label>{% lang collaborator_name = 'Họ Tên' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input tabindex=1 class="form-control" type="text" name="name" value="{{ data.getName }}" />
                </div>
                <div class="form-group col-md-4">
                    <label>{% lang collaborator_email = 'Email' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input tabindex=2 class="form-control" type="email" name="email" value="{{ data.getEmail }}" />
                </div>
                <div class="form-group col-md-4">
                    <label>{% lang collaborator_phone = 'Số điện thoại' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input tabindex=5 class="form-control" type="text" name="phone" value="{{ data.getPhone }}" />
                </div>
                <div class="form-group col-md-12">
                    <label>{% lang collaborator_address = 'Địa chỉ' %}</label>
                    <input tabindex=5 class="form-control" type="text" name="address" value="{{ data.getAddress }}" />
                </div>
                <div class="form-group col-md-12">
                    <label>{% lang collaborator_api_id = 'API ID của bên thứ ba' %}</label>
                    <input tabindex=5 class="form-control" type="text" name="api_id" value="{{ data.getApiId }}" />
                </div>
            </div><!-- .box-body -->
        </div><!-- .box -->
	</form>
</div>
{% endblock %}

{% block custom_js %}

{% endblock %}
