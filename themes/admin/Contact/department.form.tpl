{% extends 'layout.tpl' %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
{% endblock %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_header', 'Quản lý Nhân Sự') }}
{% endblock %}
{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    <form id="frm-department" name="frm" role="form" action="{{ MODULE_URL }}saveinformation/{{ information.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" method="post">
    <div class="box">
        <div class="box-header with-border">
            {% if not edit %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not information.getId %}{% lang contact_create_title = 'Tạo bộ phận mới' %}
                {% else %}{% lang contact_edit_title = 'Chỉnh sửa Bộ phận: ' %} <b>{{ information.getName }}</b>{% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    <button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}department{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>
                </div>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            <div class="row">
                <div class="form-group col-md-3">
                    <label for="title">{% lang contact_department_title = 'Tên bộ phận' %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small></label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ information.getTitle }}">
                    <p class="help-block">{% lang contact_department_title_help = 'Ví dụ: Hỗ trợ kỹ thuật, Phòng kinh doanh,...' %}.</p>
                </div>
                <div class="form-group col-md-3">
                    <label for="email">{% lang contact_department_email = 'Email' %}</label>
                    <input type="text" class="{{ information.email is not empty?'field-string-autoupdate ' }}form-control" id="email" {% if information.email.getId is empty %}name="fields[string][emails][0]"{% else %}data-id="{{ information.email.getId }}"{% endif %} value="{{ information.email }}">
                    <p class="help-block">{% lang contact_department_email_help = 'Ví dụ: sales@vietsol.net' %}.</p>
                </div>
                <div class="form-group col-md-3">
                    <label for="phone">{% lang contact_department_phone = 'Điện thoại' %}</label>
                    <input type="text" class="{{ information.phone is not empty?'field-string-autoupdate ' }}form-control" id="phone" {% if information.phone.getId is empty %}name="fields[string][phones][0]"{% else %}data-id="{{ information.phone.getId }}"{% endif %} value="{{ information.phone }}">
                    <p class="help-block">{% lang contact_department_phone_help = 'Ví dụ: +84-28-6296 2066' %}.</p>
                </div>
                <div class="form-group col-md-3">
                    <label for="fax">{% lang contact_department_fax = 'Fax' %}</label>
                    <input type="text" class="{{ information.fax is not empty?'field-string-autoupdate ' }}form-control" id="fax" {% if information.fax.getId is empty %}name="fields[string][faxes][0]"{% else %}data-id="{{ information.fax.getId }}"{% endif %} value="{{ information.fax }}">
                    <p class="help-block">{% lang contact_department_phone_help = 'Ví dụ: +84-28-6296 2066' %}.</p>
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-6">
                    <div class="form-group">
                        <label>{% lang contact_department_address = 'Địa chỉ' %}{% if SETTING.s('contact_information_require_address', 0) %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small>{% endif %}</label>
                        <textarea id="field-location-0" {% if information.location.getId is empty %} name="fields[location][0][address]"{% else %} data-type="address" data-id="{{ information.location.getId }}"{% endif %} class="{{ information.location.getId is not empty?'field-location-autoupdate ' }}form-control" placeholder="{% lang contact_department_address_placeholder = 'Ví dụ: Số 25 Đường 23 (Phạm Văn Đồng), KP5, Hiệp Bình Chánh, Thủ Đức, TP.HCM ' %}">{{ information.location.getAddress }}</textarea>
                        <p id="msg-address-change" class="text-red" style="display: none;">{% lang contact_information_address_change = 'Lưu ý lấy lại tọa độ sau khi thay đổi địa chỉ!' %}</p>
                    </div>
                    <div class="row">
                        <div class="col-md-5">
                            <label>Tọa độ Latitude{% if SETTING.s('contact_information_require_latlng', 0) %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small>{% endif %}</label>
                            <input {% if information.location.getId is empty %} name="fields[location][0][latitude]"{% else %} data-type="latitude" data-id="{{ information.location.getId }}"{% endif %} value="{{ information.location.getLatitude }}" data-field-id="0" type="text" class="{{ information.location.getId is not empty?'field-location-autoupdate ' }}check-latlng form-control" />
                        </div>
                        <div class="col-md-5">
                            <label>Tọa độ Longitude{% if SETTING.s('contact_information_require_latlng', 0) %} <small class="label bg-red">{% lang global_required = 'Bắt buộc' %}</small>{% endif %}</label>
                            <input {% if information.location.getId is empty %} name="fields[location][0][longitude]"{% else %} data-type="longitude" data-id="{{ information.location.getId }}"{% endif %}  value="{{ information.location.getLongitude }}" data-field-id="0" type="text" name="fields[location][0][longitude]" class="{{ information.location.getId is not empty?'field-location-autoupdate ' }}check-latlng form-control" />
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label>
                            <button type="button" id="btn-latlng" class="btn btn-info">Lấy tọa độ</button>
                        </div>
                        <div class="col-md-12">
                            <p class="help-block">{% lang contact_department_location_help = 'Tọa độ theo Google map, dịnh dạng số thập phân' %}.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <label>&nbsp;</label>
                    {% fileinput REQUEST.vs(0)~'_information' = information.getId group = 'image'  responsive=false %}
                </div>
            </div>
        </div><!-- /.box-body -->
    </div><!-- /.box -->
    </form>
</div>
{% endblock %}
{% block custom_js %}
    {% include 'File/Input/container.js.tpl' %}
    {% include 'Contact/department.form.js.tpl' %}
{% endblock %}
