{% extends 'layout.tpl' %}
{% block header %}
    {{ LANG.t(REQUEST.vs(0) ~ '_doctor_header', 'Quản lý thông tin bác sĩ') }}
{% endblock %}
{% block custom_css %}
<link rel="stylesheet" href="{{ VENDOR_THEME_URL }}AdminLTE/plugins/timepicker/bootstrap-timepicker.min.css">
{% endblock custom_css %}

{% block body %}
<div class="col-md-12">
    <!-- Default box -->
    <form id="frm" name="frm" role="form" action="{{ MODULE_URL }}savedoctor/{{ doctor.getId }}{{ REQUEST.get('page') ? '&page=' ~ REQUEST.get('page') }}{{ paramsReturn is defined ? '&' ~ paramsReturn }}" method="post">
    <div class="box">
        <div class="box-header with-border">
            {% if not doctor.getId %}<i class="fa fa-plus-circle text-light-blue"></i>
            {% else %}<i class="fa fa-edit text-light-blue"></i>{% endif %}
            <h3 class="box-title">
                {% if not doctor.getId %}{% lang hospital_doctor_create_title = 'Tạo Hồ sơ mới' %}
                {% else %}{% lang hospital_doctor_edit_title = 'Chỉnh sửa Hồ sơ: ' %} <b>{{ doctor.fullname }}</b>{% endif %}
            </h3>
            <div id="sticker" class="pull-right">
                <div class="pull-right btn-group">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {% lang global_save = 'Lưu' %}</button>
                    {% hasperm REQUEST.vs(0)~'/all' %}<button type="button" name="cancel" class="btn btn-default pull-right" onclick="location.href='{{ MODULE_URL }}doctor'"><i class="fa fa-reply"></i> {% lang global_cancel = 'Bỏ qua' %}</button>{% endperm %}
                </div>
            </div>
        </div><!-- .box-header -->
        <div class="box-body">
            {% include 'Hospital/doctor.form.tab.info.tpl' %}
        </div><!-- /.box-body -->
        {% if doctor.getId %}<input type="hidden" id="id" name="id" value="{{ doctor.getId }}" />{% endif %}
    </div><!-- /.box -->
    </form>
</div>
{% endblock body %}
{% block custom_js %}
{% include 'Hospital/doctor.form.js.tpl' %}
{% endblock %}
