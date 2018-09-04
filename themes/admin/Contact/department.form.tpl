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
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}saveinformation/{{ information.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}" method="post" enctype="multipart/form-data">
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
                    <p class="help-block">{% lang contact_department_title_help = "Ví dụ: Hỗ trợ kỹ thuật, Phòng kinh doanh,..." %}.</p>
                </div>
                <div class="form-group col-md-3">
                    <label for="email">{% lang contact_department_email = 'Email' %}</label>
                    <input type="text" class="form-control" id="email" name="fields[string][emails][0]" value="{{ information.emails.first }}">
                    <p class="help-block">{% lang contact_department_email_help = "Ví dụ: sales@vietsol.net" %}.</p>
                </div>
                <div class="form-group col-md-3">
                    <label for="phone">{% lang contact_department_phone = 'Điện thoại' %}</label>
                    <input type="text" class="form-control" id="phone" name="fields[string][phones][0]" value="{{ information.phones.first }}">
                    <p class="help-block">{% lang contact_department_phone_help = "Ví dụ: +84-28-6296 2066" %}.</p>
                </div>
                <div class="form-group col-md-3">
                    <label for="fax">{% lang contact_department_fax = 'Fax' %}</label>
                    <input type="text" class="form-control" id="fax" name="fields[string][faxes][0]" value="{{ information.faxes.first }}">
                    <p class="help-block">{% lang contact_department_phone_help = "Ví dụ: +84-28-6296 2066" %}.</p>
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-6">
                    <div class="form-group">
                        <label>{% lang contact_department_address = 'Địa chỉ' %}</label>
                        <textarea placeholder="{% lang contact_department_address_placeholder = 'Ví dụ: Số 25 Đường 23 (Phạm Văn Đồng), KP5, Hiệp Bình Chánh, Thủ Đức, TP.HCM ' %}" class="form-control" name="fields[location][0][address]"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label>Tọa độ Latitude</label>
                            <input type="text" name="fields[location][0][latitude]" class="form-control" />
                        </div>
                        <div class="col-md-6">
                            <label>Tọa độ Longitude</label>
                            <input type="text" name="fields[location][0][longitude]" class="form-control" />
                        </div>
                        <div class="col-md-12">
                            <p class="help-block">{% lang contact_department_location_help = 'Tọa độ theo Google map, dịnh dạng số thập phân' %}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.box-body -->
    </div><!-- /.box -->
    </form>
</div>
{% endblock %}
